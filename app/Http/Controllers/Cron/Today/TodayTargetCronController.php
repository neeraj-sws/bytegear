<?php

namespace App\Http\Controllers\Cron\Today;

use App\Http\Controllers\Controller;
use App\Models\Distributor;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TodayTargetCronController extends Controller
{
    public function getUsers()
    {
        $date = Carbon::today()->toDateString();
        //$date = '2025-03-06';
        $edmData = DB::table('distributor')
        ->select(
            'distributor.full_name',
            'distributor.id',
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
        ->leftJoin('tourdetails', function($join) use ($date) {
            $join->on('tourdetails.tour_id', '=', 'tour.id')
                 ->where('tourdetails.date', '=', $date);
        })
        ->leftJoin('targets', function($join) use ($date) {
            $join->on('targets.saler_id', '=', 'distributor.id')
                 ->where('targets.target_date', '=', $date);
        })
        ->leftJoin('attendances', function($join) use ($date) {
            $join->on('attendances.seller_id', '=', 'distributor.id')
                 ->whereDate('attendances.login_time', '=', $date);
        })
        ->leftJoin('tour_city', 'tour_city.tourdetails_id', '=', 'tourdetails.id')
        ->leftJoin('all_cities', 'all_cities.id', '=', 'tour_city.city_id')
        ->leftJoin('all_cities as city', 'city.id', '=', 'targets.city_id')
        ->where('distributor.role', 1)
        ->where('distributor.status', 1)
        ->where('distributor.is_admin', 0)
        ->groupBy('distributor.id')
        ->get();
    

        $users = $edmData->map(function ($user, $index) {
            return [
                'sr_no' => $index + 1,
                'name' => $user->full_name,
                'plan' => $user->today_city ? $user->today_city : '-',
                'target' => '₹' . number_format($user->today_target ?: 0, 2),
                'tour_city' => $user->tour_city ? $user->tour_city : '-',
                'tour_target' => '₹' . number_format($user->tour_target ?: 0, 2),
                'login_time' => $user->attendance_id && $user->login_time ? Carbon::parse($user->login_time)->format('h:i A') : 'Absent',
            ];
        });

        return $users;
    }

    public function createTableImage()
    {
        $users = $this->getUsers();

        // Path to font files (adjust paths for your server)
        $fontPath = public_path('assets/fonts/ARIAL.TTF');
        $boldFontPath = public_path('assets/fonts/ARIALBD.TTF');
        $italicBoldFontPath = public_path('assets/fonts/ARIALBI.TTF');

        // Ensure the font files exist
        if (!file_exists($fontPath) || !file_exists($boldFontPath) || !file_exists($italicBoldFontPath)) {
            return response()->json(['error' => 'Font files missing. Please upload required fonts.'], 400);
        }

        // Generate the table image
        $this->generateTableImage($users, $fontPath, $boldFontPath, $italicBoldFontPath);
    }

    private function generateTableImage($data, $fontPath, $boldFontPath, $italicBoldFontPath)
    {
        // Image dimensions (set to width 1250)
        $imageWidth = 1540;  // Image width (adjusted to 1250)
        $rowHeight = 40;
        $headerHeight = 50;
        $totalRows = count($data) + 1;
        $imageHeight = $headerHeight + ($totalRows * $rowHeight);

        // Create the image
        $image = imagecreatetruecolor($imageWidth, $imageHeight);

        // Colors
        $bgColor = imagecolorallocate($image, 255, 255, 255); // White
        $borderColor = imagecolorallocate($image, 0, 0, 0);   // Black
        $headerColor = imagecolorallocate($image, 255, 165, 0); // Orange
        $columnColor = imagecolorallocate($image, 255, 255, 0); // Yellow
        $textColor = imagecolorallocate($image, 0, 0, 0);     // Black
        $remarkRedColor = imagecolorallocate($image, 255, 0, 0); // Red (for down arrow and remark)
        $greenColor = imagecolorallocate($image, 0, 128, 0);  // Dark Green (for up arrow)

        // Fill background
        imagefill($image, 0, 0, $bgColor);

        // Draw Header with Bold Text
        imagefilledrectangle($image, 0, 0, $imageWidth, $headerHeight, $headerColor);
       // imagettftext($image, 12, 0, $imageWidth / 2 - 130, 35, $textColor, $boldFontPath, 'Target Report - ' . Carbon::today()->format('d/m/Y'));
       
        imagettftext($image, 12, 0, $imageWidth / 2 - 130, 35, $borderColor, $boldFontPath, 'Target Report - ' . Carbon::today()->format('d/m/Y'));
        
        // Column headers
        $columns = ['Sr. No.', 'Employee Name', 'Today\'s Plan', 'Target', 'Tour Plan', 'Tour Plan Target', 'Att. Time'];

        // Adjusted column widths (30% decrease for "Sr. No." and "Productive Calls", reset "Remark" to 180)
        $columnWidths = [
            105,  // Sr. No. (30% less from 150)
            300,  // Employee Name
            350,  // Today's Plan
            150,  // Target
            300,  // Achievement
            164,  // Productive Calls (30% less from 220)
            170,  // MTD Sales
        ];

        // Draw Column Headers with proper gap
        $x = 0;
        foreach ($columns as $i => $col) {
            // Increase gap between columns for better spacing
            imagefilledrectangle($image, $x, $headerHeight, $x + $columnWidths[$i], $headerHeight + $rowHeight, $columnColor);

            // Center-align column headers
            $textBox = imagettfbbox(10, 0, $fontPath, $col);
            $textWidth = $textBox[2] - $textBox[0];
            $textX = $x + ($columnWidths[$i] - $textWidth) / 2; // Center the text in each column
            imagettftext($image, 12, 0, $textX, $headerHeight + 25, $textColor, $fontPath, $col);

            $x += $columnWidths[$i];
        }

        // Draw Rows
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

            // Center-align all columns' data (headers are already centered)
            foreach ($rowData as $i => $cell) {
                // Center-align all text
                $textBox = imagettfbbox(10, 0, $fontPath, $cell); // Get the width of the text box
                $textWidth = $textBox[2] - $textBox[0];
                $textX = $x + ($columnWidths[$i] - $textWidth) / 2; // Calculate the X position for centering the text
                // Apply bold font for Remark
                $font = ($i == 6) ? $italicBoldFontPath : $fontPath;
                imagettftext($image, 10, 0, $textX, $y + 25, $textColor, $font, $cell);

                $x += $columnWidths[$i];
            }
            imageline($image, 0, $y, $imageWidth, $y, $borderColor);
            $y += $rowHeight;
        }

       $x = 0;
        foreach ($columnWidths as $width) {
            imageline($image, $x, $headerHeight, $x, $imageHeight, $borderColor); // Vertical lines from header down
            $x += $width;
        }

        imageline($image, 0, $imageHeight - 1, $imageWidth, $imageHeight - 1, $borderColor); // Bottom line

        $imageName = 'today_target_image_' . rand() . date('Y_m_d') . '.png';
        $imagePath = public_path('uploads/target_images/' . $imageName);

        if (!file_exists(public_path('uploads/target_images/'))) {
            mkdir(public_path('uploads/target_images/'), 0777, true);
        }

        if (imagepng($image, $imagePath)) {
            imagedestroy($image);

            $imageUrl = asset('uploads/target_images/' . $imageName);

            // echo '<img src="'.$imageUrl.'">';
            //echo $imageUrl;
           // die;

            sendDailyWhatsappNotification(salesFollowUpReportPhone,$imageUrl);  
            sendDailyWhatsappNotification(salesFollowUpReportPhoneTwo,$imageUrl);
        }

        return false;
    }


}
