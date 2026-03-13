<?php

namespace App\Http\Controllers\Cron\Today;

use App\Http\Controllers\Controller;
use App\Models\Distributor;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TodaySalseTargetCronController extends Controller
{

    public function getUsers()
    {
        // Get the current date
        $date = Carbon::now()->toDateString();
        //$date = '2025-03-06';
        $edmData = DB::table('distributor')
            ->select(
                'distributor.full_name',
                'distributor.id',
                'distributor.phone',
                'tourdetails.destination',
                'tourdetails.target as tour_target',
                DB::raw('GROUP_CONCAT(DISTINCT all_cities.city_name SEPARATOR ", ") as tour_city'),
                'targets.target as today_target',
                'city.city_name as today_city',
                'attendances.login_time',
                'attendances.target_id',
                'attendances.id as attendance_id'
            )
            ->leftJoin('tour', 'tour.sales_id', '=', 'distributor.id')
            ->leftJoin('tourdetails', function ($join) use ($date) {
                $join->on('tourdetails.tour_id', '=', 'tour.id')
                    ->where('tourdetails.date', '=', $date);
            })
            ->leftJoin('targets', function ($join) use ($date) {
                $join->on('targets.saler_id', '=', 'distributor.id')
                    ->where('targets.target_date', '=', $date);
            })
            ->leftJoin('attendances', function ($join) use ($date) {
                $join->on('attendances.seller_id', '=', 'distributor.id')
                    ->whereDate('attendances.login_time', '=', $date);
            })
            ->leftJoin('tour_city', 'tour_city.tourdetails_id', '=', 'tourdetails.id')
            ->leftJoin('all_cities', 'all_cities.id', '=', 'tour_city.city_id')
            ->leftJoin('all_cities as city', 'city.id', '=', 'targets.city_id')
            ->where('distributor.role', 1)
            ->where('distributor.status', 1)
            ->where('distributor.is_admin', 0)
            ->groupBy(
                'distributor.id',
                'distributor.full_name',
                'distributor.phone',
                'tourdetails.destination',
                'tourdetails.target',
                'targets.target',
                'city.city_name',
                'attendances.login_time',
                'attendances.target_id',
                'attendances.id'
            )
            ->get();


        // Format the results as per original structure
        $users = $edmData->map(function ($user, $index) {
            return [
                'sr_no' => $index + 1,
                'id' => $user->id,
                'name' => $user->full_name,
                'phone' => $user->phone,
                'plan' => $user->today_city ? $user->today_city : '-',
                'target' => '₹' . number_format($user->today_target ?: 0, 2),
                'tour_city' => $user->tour_city ? $user->tour_city : '-',
                'tour_target' => '₹' . number_format($user->tour_target ?: 0, 2),
                'login_time' => $user->attendance_id && $user->login_time ? Carbon::parse($user->login_time)->format('h:i A') : 'Absent',
            ];
        })->toArray();

        // Format the result to match the structure you need
        $newArray = [];
        foreach ($users as $user) {
            $newArray[][] = $user;
        }

        // Return the formatted data
        return $newArray;
    }



    public function create_table_image()
    {
       
        $users = $this->getUsers();

        // Path to font files (Ensure these fonts exist in public/fonts directory)
        $fontPath = public_path('assets/fonts/ARIAL.TTF');
        $boldFontPath = public_path('assets/fonts/ARIALBD.TTF');
        $italicBoldFontPath = public_path('assets/fonts/ARIALBI.TTF');

        // Check if the font files exist
        if (!file_exists($fontPath) || !file_exists($boldFontPath) || !file_exists($italicBoldFontPath)) {
            return response()->json(['error' => 'Font files are missing!'], 400);
        }

        foreach ($users as $user) {
            $this->generate_table_image($user, $fontPath, $boldFontPath, $italicBoldFontPath);
        }
    }

    private function generate_table_image($data, $fontPath, $boldFontPath, $italicBoldFontPath)
    {
        $imageWidth = 1540;
        $rowHeight = 40;
        $headerHeight = 50;
        $totalRows = count($data) + 1;
        $imageHeight = $headerHeight + ($totalRows * $rowHeight);

        // Create the image
        $image = imagecreatetruecolor($imageWidth, $imageHeight);

        // Define colors
        $bgColor = imagecolorallocate($image, 255, 255, 255);
        $borderColor = imagecolorallocate($image, 0, 0, 0);
        $headerColor = imagecolorallocate($image, 255, 165, 0);
        $columnColor = imagecolorallocate($image, 255, 255, 0);
        $textColor = imagecolorallocate($image, 0, 0, 0);
        $remarkRedColor = imagecolorallocate($image, 255, 0, 0);
        $greenColor = imagecolorallocate($image, 0, 128, 0);

        // Fill background
        imagefill($image, 0, 0, $bgColor);

        // Draw Header with Bold Text
        imagefilledrectangle($image, 0, 0, $imageWidth, $headerHeight, $headerColor);
        imagettftext($image, 12, 0, $imageWidth / 2 - 130, 35, $textColor, $boldFontPath, 'Target Report - ' . Carbon::now()->format('d/m/Y'));

        // Define columns and their widths
        $columns = ['Sr. No.', 'Employee Name', 'Today\'s Plan', 'Target', 'Tour Plan', 'Tour Plan Target', 'Att. Time'];
        $columnWidths = [105, 300, 350, 150, 300, 164, 170];

        // Draw columns
        $x = 0;
        foreach ($columns as $i => $col) {
            imagefilledrectangle($image, $x, $headerHeight, $x + $columnWidths[$i], $headerHeight + $rowHeight, $columnColor);
            $textBox = imagettfbbox(10, 0, $fontPath, $col);
            $textWidth = $textBox[2] - $textBox[0];
            $textX = $x + ($columnWidths[$i] - $textWidth) / 2;
            imagettftext($image, 12, 0, $textX, $headerHeight + 25, $textColor, $fontPath, $col);
            $x += $columnWidths[$i];
        }

        // Draw rows
        $y = $headerHeight + $rowHeight;
        foreach ($data as $row) {
            $x = 0;
            $rowData = [
                $row['sr_no'],
                $row['name'],
                $row['plan'],
                $row['target'],
                $row['tour_city'],
                $row['tour_target'],
                $row['login_time']
            ];

            foreach ($rowData as $i => $cell) {
                $textBox = imagettfbbox(10, 0, $fontPath, $cell);
                $textWidth = $textBox[2] - $textBox[0];
                $textX = $x + ($columnWidths[$i] - $textWidth) / 2;
                $font = ($i == 7) ? $italicBoldFontPath : $fontPath;
                $color = ($i == 7) ?
                    ($cell === '↑' ? $greenColor : ($cell === '↓' ? $remarkRedColor : ($cell === 'Absent' ? $remarkRedColor : $textColor))) : $textColor;

                imagettftext($image, 10, 0, $textX, $y + 25, $color, $font, $cell);
                $x += $columnWidths[$i];
            }

            imageline($image, 0, $y, $imageWidth, $y, $borderColor);
            $y += $rowHeight;
        }

        // Draw vertical lines
        $x = 0;
        foreach ($columnWidths as $width) {
            imageline($image, $x, $headerHeight, $x, $imageHeight, $borderColor);
            $x += $width;
        }

        // Draw the bottom line
        imageline($image, 0, $imageHeight - 1, $imageWidth, $imageHeight - 1, $borderColor);

        // Save the image
        $imageName = 'today_target_image_' . rand() . date('Y_m_d') . '.png';
        $imagePath = public_path('uploads/target_images/' . $imageName);

        if (!file_exists(public_path('uploads/target_images/'))) {
            mkdir(public_path('uploads/target_images/'), 0777, true);
        }

        // Save image to disk
        if (imagepng($image, $imagePath)) {
            imagedestroy($image);
            $imageUrl = asset('uploads/target_images/' . $imageName);
             $phone = $data[0]['phone'];
           
           // echo '<img src="'.$imageUrl.'">';DIE;

            sendDailyWhatsappNotification($phone,$imageUrl);  
            sendDailyWhatsappNotification(salesFollowUpReportPhoneTwo,$imageUrl);

            return true;
        } else {
            imagedestroy($image);
            return false;
        }
    }


    private function sendWhatsappNotification($phone, $templateId, $templateArgs = [])
    {
        $phone = '91' . $phone;

        $curl = curl_init();
        $payload = [
            'type' => 'template',
            'templateId' => $templateId,
            'templateLanguage' => 'en',
            'templateArgs' => $templateArgs,
            'sender_phone' => $phone,
        ];

        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://api.nextel.io/API_V2/Whatsapp/send_template/eXYyQnoySkpmQU1sNC9WR3dJbVRMdz09',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
            ],
        ]);

        curl_exec($curl);
        curl_close($curl);
    }
}
