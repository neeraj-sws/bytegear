<?php

namespace App\Http\Controllers\Cron\MonthalyTarget;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class MonthalyTragetCronController extends Controller
{

    public function getUsers()
    {
        $date = date('Y-m-d');
        //$date = '2025-03-06';
        $users = DB::table('distributor')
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
            ->groupBy('distributor.id')
            ->get();


        $users = $users->map(function ($user) {
            $user->mdt = $this->getMdt($user->id);
            $user->customer = $this->getCustomer($user->id);
            $user->achivement = $this->getAchievement($user->id);
            return $user;
        });

        $formattedUsers = $users->map(function ($user, $index) {
            return [
                'sr_no' => $index + 1,
                'name' => $user->full_name,
                'plan' => $user->today_city ? $user->today_city : '-',
                'target' => '₹' . number_format($user->today_target ?: 0, 2),
                'achievement' => '₹' . number_format($user->achivement ?: 0, 2),
                'calls' => $user->customer,
                'sales' => $user->mdt . ' Lacs',
                'remark' => $this->getRemark($user),
            ];
        });

        return $formattedUsers;
    }

    private function getRemark($user)
    {
        if ($user->attendance_id && $user->login_time) {
            if ($user->today_target <= $user->achivement && $user->achivement > 0) {
                return '↑';
            } else {
                return '↓';
            }
        } else {
            return 'Absent';
        }
    }

    private function getMdt($userId)
    {
        $firstDayOfMonth = date('Y-m-01');
        $lastDayOfMonth = date('Y-m-t');

        $sales = Order::where('user_id', $userId)
            ->whereBetween('created_at', [$firstDayOfMonth, $lastDayOfMonth])
            ->where('is_cancel', 0)
            ->with('items')
            ->get();

        $currentMonthSalesCount = $sales->sum(function ($order) {
            return $order->items->sum(function ($item) {
                return $item->price * $item->quantity;
            });
        });

        $currentMonthSalesInLakhs = $currentMonthSalesCount / 100000;
        return rtrim(number_format($currentMonthSalesInLakhs, 2), '0');
    }

    private function getCustomer($userId)
    {
        $date = date('Y-m-d');
        $count = DB::table('orders')
            ->where('user_id', $userId)
            ->whereDate('created_at', $date)
            ->where('is_cancel', 0)
            ->distinct()
            ->count('party_id');

        return $count;
    }

    private function getAchievement($userId)
    {
        $date = date('Y-m-d');
        $total = DB::table('orders')
            ->where('user_id', $userId)
            ->whereDate('created_at', $date)
            ->where('is_cancel', 0)
            ->sum('amount');

        return $total;
    }

    public function createTableImage()
    {
        $users = $this->getUsers();
        $fontPath = public_path('assets/fonts/ARIAL.TTF');
        $boldFontPath = public_path('assets/fonts/ARIALBD.TTF');
        $italicBoldFontPath = public_path('assets/fonts/ARIALBI.TTF');
        if (!file_exists($fontPath) || !file_exists($boldFontPath) || !file_exists($italicBoldFontPath)) {
            die("Font files missing. Ensure fonts are placed in storage/fonts.");
        }

        $this->generateTableImage($users, $fontPath, $boldFontPath, $italicBoldFontPath);
    }

    public function generateTableImage($data, $fontPath, $boldFontPath, $italicBoldFontPath)
    {
        $imageWidth = 1540;
        $rowHeight = 40;
        $headerHeight = 50;
        $totalRows = count($data) + 1;
        $imageHeight = $headerHeight + ($totalRows * $rowHeight);

        $image = imagecreatetruecolor($imageWidth, $imageHeight);

        $bgColor = imagecolorallocate($image, 255, 255, 255); // White
        $borderColor = imagecolorallocate($image, 0, 0, 0);   // Black
        $headerColor = imagecolorallocate($image, 255, 165, 0); // Orange
        $columnColor = imagecolorallocate($image, 255, 255, 0); // Yellow
        $textColor = imagecolorallocate($image, 0, 0, 0);     // Black
        $remarkRedColor = imagecolorallocate($image, 255, 0, 0); // Red (for down arrow and remark)
        $greenColor = imagecolorallocate($image, 0, 128, 0);  // Dark Green (for up arrow)

        imagefill($image, 0, 0, $bgColor);

        imagefilledrectangle($image, 0, 0, $imageWidth, $headerHeight, $headerColor);
        imagettftext($image, 12, 0, $imageWidth / 2 - 130, 35, $borderColor, $boldFontPath, 'Achievement Report - ' . date('d/m/Y'));

        $columns = ['Sr. No.', 'Employee Name', 'Today\'s Plan', 'Target', 'Achievement', 'Productive Calls', 'MTD Sales', 'Remark'];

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

        $x = 0;
        foreach ($columns as $i => $col) {
            imagefilledrectangle($image, $x, $headerHeight, $x + $columnWidths[$i], $headerHeight + $rowHeight, $columnColor);
            $textBox = imagettfbbox(10, 0, $fontPath, $col);
            $textWidth = $textBox[2] - $textBox[0];
            $textX = $x + ($columnWidths[$i] - $textWidth) / 2; // Center the text in each column
            imagettftext($image, 12, 0, $textX, $headerHeight + 25, $textColor, $fontPath, $col);

            $x += $columnWidths[$i];
        }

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

            foreach ($rowData as $i => $cell) {
                $textBox = imagettfbbox(10, 0, $fontPath, $cell); // Get the width of the text box
                $textWidth = $textBox[2] - $textBox[0];
                $textX = $x + ($columnWidths[$i] - $textWidth) / 2; // Calculate the X position for centering the text
                $font = ($i == 7) ? $italicBoldFontPath : $fontPath; // Use bold font for "Remark"

                $color = ($i == 7) ?
                    ($cell === '↑' ? $greenColor : ($cell === '↓' ? $remarkRedColor : ($cell === 'Absent' ? $remarkRedColor : $textColor))) : $textColor; // Apply green color for "↑", red for "↓" and "Absent" in Remark

                imagettftext($image, 10, 0, $textX, $y + 25, $color, $font, $cell); // Slightly larger font for better readability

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

        $imageName = 'monthly_target_image_' . rand() . date('Y_m_d') . '.png';
        $imagePath = public_path('uploads/target_images/' . $imageName);

        if (!file_exists(public_path('uploads/target_images/'))) {
            mkdir(public_path('uploads/target_images/'), 0777, true);
        }

        if (imagepng($image, $imagePath)) {
            imagedestroy($image);
            $imageUrl = asset('uploads/target_images/' . $imageName);

            // echo '<img src="'.$imageUrl.'">';
            // echo $imageUrl;
            // die;
    
            sendDailyWhatsappNotification(salesFollowUpReportPhone,$imageUrl);  
            sendDailyWhatsappNotification(salesFollowUpReportPhoneTwo,$imageUrl);
        }

        return true; 
    }


}
