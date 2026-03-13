<?php

namespace App\Http\Controllers\Cron\MonthalyTarget;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class MonthalySalseTargetCronController extends Controller
{
    public $date;

    public function __construct()
    {
        $this->date = Carbon::today()->toDateString();
    }

    public function getUsers()
    {
        $date = now()->toDateString();  // Carbon helper for today's date
        //$date = '2025-03-06';
        // Fetching the data with joins similar to your CI code
        $edmData = DB::table('distributor')
            ->select([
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
            ])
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

        // Map over the data and apply additional fields (like achievement, mdt, etc.)
        $edmData = $edmData->map(function ($edm) {
            $edm->mdt = $this->getMdt($edm->id);
            $edm->customer = $this->getCustomer($edm->id);
            $edm->achivement = $this->getAchievement($edm->id);
            return $edm;
        });
        
       // echo '<pre>';print_R($edmData);die;

        // Format the user data similar to your original structure
        $users = $edmData->map(function ($user, $index) {
            return [
                'sr_no' => $index + 1,
                'name' => $user->full_name,
                'id' => $user->id,
                'phone' => $user->phone,
                'plan' => $user->today_city ?: '-',
                'target' => '₹' . number_format($user->today_target ?: 0, 2),
                'achievement' => '₹' . number_format($user->achivement ?: 0, 2),
                'calls' => $user->customer,
                'sales' => $user->mdt . ' Lacs',
                'remark' => $this->getRemark($user),
            ];
        });

        // Convert to the final format you want
        $new_arra = $users->chunk(1)->map(function ($chunk) {
            return array_values($chunk->toArray()); // Reset inner indices
        })->toArray();


        return $new_arra;
    }



    private function getMdt($user_id)
    {
        // Get the first and last day of the current month
        $firstDayOfMonth = now()->startOfMonth()->toDateString();  // Carbon helper for first day of the month
        $lastDayOfMonth = now()->endOfMonth()->toDateString();  // Carbon helper for last day of the month

        // Fetch current month's sales orders
        $currentMonthSales = DB::table('orders')
            ->where('user_id', $user_id)
            ->whereBetween('created_at', [$firstDayOfMonth, $lastDayOfMonth])
            ->where('is_cancel', 0)  // Assuming is_cancel is stored as 0 or 1 (not as string '0' or '1')
            ->get();

        $currentMonthSalesCount = 0;

        // Loop through the orders and calculate the total sales
        foreach ($currentMonthSales as $order) {
            $itemscount = DB::table('order_item')
                ->where('order_code', $order->code)
                ->get();

            foreach ($itemscount as $item) {
                $total = ($item->price * $item->quantity);
                $currentMonthSalesCount += $total;
            }
        }

        // Convert to lakhs (1 lakh = 100,000)
        $currentMonthSalesInLakhs = $currentMonthSalesCount / 100000;

        // Ensure precision of 2 decimals, but trim trailing zeroes for 1-decimal format
        return rtrim(number_format($currentMonthSalesInLakhs, 2), '0');
    }

    private function getCustomer($user_id)
    {
        // Get today's date
        $date = now()->toDateString();  // Using Carbon for today's date

        // Perform the query to count distinct party_ids for the given user and today's date
        $userCount = DB::table('orders')
            ->where('user_id', $user_id)
            ->whereDate('created_at', $date)  // Filter by today's date
            ->where('is_cancel', 0)
            ->distinct()
            ->count('party_id');  // Count distinct party_id

        // Return the count, or 0 if no records found
        return $userCount > 0 ? $userCount : 0;
    }

    private function getAchievement($user_id)
    {
        // Get today's date
        $date = now()->toDateString();  // Using Carbon for today's date

        // Perform the query to sum the amount for the given user and today's date
        $totalAmount = DB::table('orders')
            ->where('user_id', $user_id)
            ->whereDate('created_at', $date)  // Filter by today's date
            ->where('is_cancel', 0)
            ->sum('amount');  // Sum the 'amount' field

        // Return the total amount, or 0 if no records found
        return $totalAmount > 0 ? $totalAmount : 0;
    }

    private function getRemark($result)
    {  //echo '<pre>';print_R($result);die;
        if ($result->attendance_id && $result->login_time) {
            if ($result->today_target <= $result->achivement && $result->achivement > 0) {
                return '↑';
            } else {
                return '↓';
            }
        } else {
            return 'Absent';
        }
    }

    public function createTableImage()
    {
        $users = $this->getUsers();
        $fontPath = public_path('assets/fonts/ARIAL.TTF');
        $boldFontPath = public_path('assets/fonts/ARIALBD.TTF');
        $italicBoldFontPath = public_path('assets/fonts/ARIALBI.TTF');

        foreach ($users as $user) {
            $this->generateTableImage($user, $fontPath, $boldFontPath, $italicBoldFontPath);
        }

        return response()->json(['message' => 'Images generated successfully']);
    }

   

    public function generateTableImage($data, $fontPath, $boldFontPath, $italicBoldFontPath)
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
        imagettftext($image, 12, 0, $imageWidth / 2 - 130, 35, $textColor, $boldFontPath, 'Achievement Report - ' . date('d/m/Y'));

        // Column headers
        $columns = ['Sr. No.', 'Employee Name', 'Today\'s Plan', 'Target', 'Achievement', 'Productive Calls', 'MTD Sales', 'Remark'];

        // Adjusted column widths (30% decrease for "Sr. No." and "Productive Calls", reset "Remark" to 180)
        $columnWidths = [
            105,  // Sr. No. (30% less from 150)
            300,  // Employee Name
            350,  // Today's Plan
            150,  // Target
            150,  // Achievement
            164,  // Productive Calls (30% less from 220)
            150,  // MTD Sales
            180   // Remark (reset to previous width of 180)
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
                $row['achievement'],
                $row['calls'],
                $row['sales'],
                $row['remark']
            ];

            // Center-align all columns' data (headers are already centered)
            foreach ($rowData as $i => $cell) {
                // Center-align all text
                $textBox = imagettfbbox(10, 0, $fontPath, $cell); // Get the width of the text box
                $textWidth = $textBox[2] - $textBox[0];
                $textX = $x + ($columnWidths[$i] - $textWidth) / 2; // Calculate the X position for centering the text
                // Apply bold font for Remark
                $font = ($i == 7) ? $italicBoldFontPath : $fontPath; // Use bold font for "Remark"

                // Different color for "Remark"
                $color = ($i == 7) ?
                    ($cell === '↑' ? $greenColor : ($cell === '↓' ? $remarkRedColor : ($cell === 'Absent' ? $remarkRedColor : $textColor))) : $textColor; // Apply green color for "↑", red for "↓" and "Absent" in Remark

                imagettftext($image, 10, 0, $textX, $y + 25, $color, $font, $cell); // Slightly larger font for better readability

                $x += $columnWidths[$i];
            }

            // Draw horizontal line for each row
            imageline($image, 0, $y, $imageWidth, $y, $borderColor);
            $y += $rowHeight;
        }

        // Draw vertical lines (only in the table, not the header)
        $x = 0;
        foreach ($columnWidths as $width) {
            imageline($image, $x, $headerHeight, $x, $imageHeight, $borderColor); // Vertical lines from header down
            $x += $width;
        }

        // Draw Bottom Line
        imageline($image, 0, $imageHeight - 1, $imageWidth, $imageHeight - 1, $borderColor); // Bottom line

        // Save the image
        $imageName = 'target_report_' . rand() . date('Y_m_d') . '.png';
        $imagePath = public_path('assets/uploads/target_images/' . $imageName); // Image upload path

        // Ensure the upload directory exists
        if (!File::exists(public_path('assets/uploads/target_images'))) {
            File::makeDirectory(public_path('assets/uploads/target_images'), 0777, true);
        }

        // Save the image to the path
        if (imagepng($image, $imagePath)) {
            imagedestroy($image);

            $phone = $data[0]['phone'];
            
            $imageUrl = asset('assets/uploads/target_images/' . $imageName); // Use the Laravel `asset` function to generate the URL
            
            sendDailyWhatsappNotification($phone,$imageUrl);  
            sendDailyWhatsappNotification(salesFollowUpReportPhoneTwo,$imageUrl);
            return true;
        } else {
            imagedestroy($image);
            return false;
        }
    }
   
}
