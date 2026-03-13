<?php

namespace App\Http\Controllers\Cron\Campion;

use App\Http\Controllers\Controller;
use App\Models\Campion;
use App\Models\CampionCronLog;
use App\Models\CampionParty;
use App\Models\CampionTitle;
use App\Models\Distributor;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class CampionCronCronController extends Controller
{

    public function getUsers()
    {
        $campionTitles = CampionTitle::with(['CampionParty'])
            ->where('is_image', 0)
            ->where('is_send', 0)
            ->where('campion_party_id', '!=', 0)
            ->whereHas('campions', function ($query) {
                $query->where('is_start', 1);
            })
            ->get();


        $groupedData = [];

        foreach ($campionTitles as $title) {

            $party = $title->CampionParty;
            $campionId = $title->campion_id;

            if (!$party || !$campionId) continue;

            $partyId = $party->id;

            $groupKey = $campionId . '_' . $partyId;

            if (!isset($groupedData[$groupKey])) {
                $groupedData[$groupKey] = [
                    'campion_id' => $campionId,
                    'party_id' => $partyId,
                    'party_name' => $party->party_name ?? 'UNKNOWN',
                    'party_code' => $party->code ?? 'UNKNOWN',
                    'titles' => [],
                    'campion_ids' => [$campionId],
                    'total_amount' => 0,
                ];
            }

            $amount = floatval(str_replace(['₹', ','], '', $title->amount));
            $groupedData[$groupKey]['titles'][] = [
                'cdc_pdc' => $title->cdc_pdc,
                'invoice_date' => \Carbon\Carbon::parse($title->invoice_date)->format('m/d/Y'),
                'invoice_no' => $title->invoice_no,
                'due_days' => $title->due_days,
                'amount' => $title->amount,
                'title_id' => $title->id,
                'file' => $title->file ?? '',
                'is_send' => $title->is_send,
            ];

            $groupedData[$groupKey]['total_amount'] += $amount;
        }

        return array_values($groupedData);
    }



    public function create_table_image()
    {
        $users = $this->getUsers();
        $fontPath = public_path('assets/fonts/ARIAL.TTF');
        $boldFontPath = public_path('assets/fonts/ARIALBD.TTF');

        if (!file_exists($fontPath) || !file_exists($boldFontPath)) {
            return response()->json(['error' => 'Font files are missing!'], 400);
        }

        $imageUrls = [];

        foreach ($users as $user) {
            $imageResult = $this->generate_party_image($user, $fontPath, $boldFontPath);

            if ($imageResult && !empty($imageResult['path'])) {
                $generatedImagePath = $imageResult['path'];
                $partyId = $imageResult['party_id'];
                $campionIds = $imageResult['campion_ids'];
                $titleIdsForThisParty = $imageResult['title_ids'];

                CampionParty::where('id', $partyId)->update([
                    'total_amount' => $user['total_amount']
                ]);

                CampionTitle::whereIn('campion_id', $campionIds)
                    ->where('campion_party_id', $partyId)
                    ->whereIn('id', $titleIdsForThisParty)
                    ->update([
                        'is_image' => 1,
                        'file' => $generatedImagePath
                    ]);

                Campion::whereIn('id', $campionIds)->update(['is_image' => 1]);

                $imageUrls[] = asset($generatedImagePath);
            }
        }


        $this->sendImage();

        return response()->json([
            'status' => 'Images generated & WhatsApp notifications sent.',
            'images' => $imageUrls
        ]);
    }


    private function generate_party_image($partyData, $fontPath, $boldFontPath)
    {
        $columns = ['#', 'Party Name', 'CDC/PDC', 'Invoice Date', 'Invoice No', 'Due Days', 'Amount'];
        $columnWidths = [50, 400, 120, 180, 180, 120, 140];
        $maxPartyNameWidth = 0;

        foreach ($partyData['titles'] as $title) {
            $textWidth = strlen($partyData['party_name']) * 8;
            if ($textWidth > $maxPartyNameWidth) {
                $maxPartyNameWidth = $textWidth;
            }
        }

        $columnWidths[1] = max($columnWidths[1], $maxPartyNameWidth + 40);

        $rowHeight = 40;
        $headerHeight = 40;
        $totalRows = count($partyData['titles']) + 1;
        $imageWidth = array_sum($columnWidths);
        $imageHeight = ($totalRows + 1) * $rowHeight;

        $image = imagecreatetruecolor($imageWidth, $imageHeight);
        $white = imagecolorallocate($image, 255, 255, 255);
        $black = imagecolorallocate($image, 0, 0, 0);
        $yellow = imagecolorallocate($image, 255, 255, 0);
        $lightBlue = imagecolorallocate($image, 199, 217, 241);
        $grey = imagecolorallocate($image, 200, 200, 200);

        imagefill($image, 0, 0, $white);

        $x = 0;
        foreach ($columns as $i => $col) {
            imagefilledrectangle($image, $x, 0, $x + $columnWidths[$i], $headerHeight, $yellow);
            imagettftext($image, 12, 0, $x + 10, 25, $black, $boldFontPath, $col);
            imagerectangle($image, $x, 0, $x + $columnWidths[$i], $headerHeight, $black);
            $x += $columnWidths[$i];
        }

        $y = $headerHeight;
        $sr = 1;
        $firstRow = true;
        foreach ($partyData['titles'] as $title) {
            $x = 0;
            $row = [
                $sr++,
                $firstRow ? $partyData['party_name'] : '',
                $title['cdc_pdc'],
                $title['invoice_date'],
                $title['invoice_no'],
                $title['due_days'],
                '₹' . number_format(floatval(str_replace([',', '₹'], '', $title['amount'])), 2)
            ];

            foreach ($row as $i => $cell) {
                imagettftext($image, 12, 0, $x + 10, $y + 25, $black, $fontPath, $cell);
                imagerectangle($image, $x, $y, $x + $columnWidths[$i], $y + $rowHeight, $grey);
                $x += $columnWidths[$i];
            }

            $y += $rowHeight;
            $firstRow = false;
        }

        imagefilledrectangle($image, 0, $y, $imageWidth, $y + $rowHeight, $lightBlue);
        imagettftext($image, 12, 0, 10, $y + 25, $black, $boldFontPath, $partyData['party_name'] . ' Total');
        imagettftext($image, 12, 0, $imageWidth - 120, $y + 25, $black, $boldFontPath, '₹' . number_format(floatval($partyData['total_amount']), 2));
        imagerectangle($image, 0, $y, $imageWidth, $y + $rowHeight, $black);

        $imageName = 'campion_' . $partyData['party_code'] . '_' . time() . '.png';
        $relativePath = 'uploads/campion_images/' . $imageName;
        $fullPath = public_path($relativePath);

        if (!file_exists(public_path('uploads/campion_images/'))) {
            mkdir(public_path('uploads/campion_images/'), 0777, true);
        }

        imagepng($image, $fullPath);
        imagedestroy($image);

        return [
            'path' => $relativePath,
            'party_id' => $partyData['party_id'],
            'campion_ids' => $partyData['campion_ids'],
            'title_ids' => array_column($partyData['titles'], 'title_id')
        ];
    }

    
     public function sendImage()
    {

        $campionTitles = CampionTitle::with(['CampionParty'])
            ->where('is_image', 1)
            ->where('is_send', 0)
            ->where('is_party', 1)
            ->where('campion_party_id', '!=', 0)
            ->whereHas('campions', function ($query) {
                $query->where('is_start', 1)->where('is_send', 0);
            })
            ->get();

        $groupedData = [];

        foreach ($campionTitles as $title) {
            $party = $title->CampionParty;
            $campionId = $title->campion_id;

            if (!$party || !$campionId) continue;

            $partyId = $party->id;
            $groupKey = $campionId . '_' . $partyId;

            if (!isset($groupedData[$groupKey])) {
                $groupedData[$groupKey] = [
                    'campion_id' => $campionId,
                    'party_id' => $partyId,
                    'mobile_no' => $party->mobile_no,
                    'party_name' => $party->party_name ?? 'UNKNOWN',
                    'party_code' => $party->code ?? 'UNKNOWN',
                    'titles' => [],
                    'total_amount' => 0,
                    'title_ids' => [],
                    'selected_file' => '',
                ];
            }

            $amount = floatval(str_replace(['₹', ','], '', $title->amount));

            $groupedData[$groupKey]['titles'][] = [
                'cdc_pdc' => $title->cdc_pdc,
                'invoice_date' => \Carbon\Carbon::parse($title->invoice_date)->format('m/d/Y'),
                'invoice_no' => $title->invoice_no,
                'due_days' => $title->due_days,
                'amount' => $title->amount,
                'title_id' => $title->id,
                'file' => $title->file ?? '',
                'is_send' => $title->is_send,
            ];

            $groupedData[$groupKey]['total_amount'] += $amount;
            $groupedData[$groupKey]['title_ids'][] = $title->id;

            if (empty($groupedData[$groupKey]['selected_file']) && !empty($title->file)) {

                $groupedData[$groupKey]['selected_file'] = url($title->file);
                 $groupedData[$groupKey]['selected_file_title_id'] = $title->id;
            }
        }

        foreach ($groupedData as $group) {
            $payload = [
                "type" => "template",
                "templateId" => "genics_invoice_pending",
                "templateLanguage" => "en",
                "templateArgs" => [
                    $group['selected_file'],
                    $group['party_name'],
                    $group['total_amount'],
                    $group['selected_file_title_id'] ?? ''
                ],
                "sender_phone" =>$group['mobile_no']
            ];

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post('https://api.nextel.io/API_V2/Whatsapp/send_template/eXYyQnoySkpmQU1sNC9WR3dJbVRMdz09', $payload);

            Log::info('WhatsApp Full Response', [
                'status' => $response->status(),
                'headers' => $response->headers(),
                'body' => $response->json(),
            ]);

            Log::info('Message sent', [
                'number' => $group['mobile_no'],
                'message_id' => $response->json()['messageId'] ?? 'N/A',
            ]);

          
            CampionTitle::whereIn('id', $group['title_ids'])->update(['is_send' => 1]);

          
            $remaining = CampionTitle::where('campion_id', $group['campion_id'])
                ->where('is_send', 0)
                ->count();

            if ($remaining === 0) {
                Campion::where('id', $group['campion_id'])->update(['is_send' => 1]);
            }
        }


    }

    public function campionImageDownload($id)
    {
        $campion = CampionTitle::find($id);
        $filePath = public_path($campion->file);

        if (file_exists($filePath)) {
            return response()->download($filePath);
        } else {
            abort(404, 'File not found.');
        }
    }
}
