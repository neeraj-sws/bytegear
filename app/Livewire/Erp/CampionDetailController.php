<?php

namespace App\Livewire\Erp;

use App\Models\Campion;
use App\Models\CampionParty;
use App\Models\CampionTitle;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class CampionDetailController extends Component
{
    use WithPagination;
    public $campion_id;
    public $item;
    public $campion_titles;

    public $send;
    public $status;
    public $partyname;
    public $code;
    public $showModal = false;

    public $partId, $code_tittel, $part_name, $mobile, $al_mobile;

    protected $paginationTheme = 'bootstrap';
    protected $rules = [
        'code_tittel' => 'required',
        'part_name' => 'required|string',
        'mobile' => 'required|max:10',
    ];

    public function mount()
    {
        $this->campion_id = request('id');

        $this->item = Campion::where('id', $this->campion_id)
            ->withCount([
                'CampionImportLog as status_0_count' => function ($query) {
                    $query->where('status', 0);
                },
                'CampionImportLog as status_1_count' => function ($query) {
                    $query->where('status', 1);
                },
                'CampionTitle as is_send_0_count' => function ($query) {
                    $query->where('is_send', 0);
                },
                'CampionTitle as is_send_1_count' => function ($query) {
                    $query->where('is_send', 1);
                },
                'CampionTitle as total' => function ($query) {
                    $query->where('is_send', 1);
                }
            ])
            ->first();

        // echo "<pre>";
        // print_r($this->campion_titles->toArray());
        // echo "</pre>";
        // die;
    }

    #[Layout('components.layouts.erp')]
    public function render()
    {
        $this->item = Campion::where('id', $this->campion_id)
            ->withCount([
                'CampionImportLog as status_0_count' => function ($query) {
                    $query->where('status', 0);
                },
                'CampionImportLog as status_1_count' => function ($query) {
                    $query->where('status', 1);
                },
                'CampionTitle as is_send_0_count' => function ($query) {
                    $query->where('is_send', 0);
                },
                'CampionTitle as is_send_1_count' => function ($query) {
                    $query->where('is_send', 1);
                },
                'CampionTitle as total' => function ($query) {
                    $query->where('is_send', 1);
                }
            ])
            ->first();

        $query = CampionTitle::where('campion_id', $this->campion_id);
        if ($this->partyname) {
            $query->whereHas('CampionParty', function ($subquery) {
                $subquery->where('party_name', 'LIKE', '%' . $this->partyname . '%');
            });
        }
        if ($this->code) {
            $query->whereHas('CampionParty', function ($subquery) {
                $subquery->where('code', 'LIKE', '%' . $this->code . '%');
            });
        }
        if ($this->send) {
            $query->where('is_send', $this->send);
        }
        if ($this->status) {
            $query->where('is_party', $this->status);
        }
        $data = $query->get();

        $this->campion_titles = $data;
        // echo '<pre>';print_r($this->campion_titles->toArray());die;
        return view('livewire.erp.campiondetail');
    }

    public function store()
    {
        $this->validate();
        CampionParty::find($this->partId)->update([
            'code' => $this->code_tittel,
            'party_name' => $this->part_name,
            'mobile_no' => $this->mobile,
            'alternate_no' => $this->al_mobile,
        ]);
        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Campion Info Change successfully!']);
        $this->resetForm();
        $this->showModal = false;
    }

    public function clearfilter()
    {
        $this->send = '';
        $this->status = '';
        $this->partyname = '';
        $this->code = '';
    }

    private function resetForm()
    {
        $this->partId = '';
        $this->code_tittel = '';
        $this->part_name = '';
        $this->mobile = '';
        $this->al_mobile = '';
        $this->resetErrorBag();
    }

    public function create($id)
    {
        $this->resetForm();
        $this->resetErrorBag();
        $this->partId = $id;
        $data = CampionParty::where('id', $id)->first();
        $this->code_tittel = $data->code;
        $this->part_name = $data->party_name;
        $this->mobile = $data->mobile_no;
        $this->al_mobile = $data->alternate_no;
        $this->showModal = true;
    }


    public function download($campion_id, $id)
    {
       
        $titles = CampionTitle::where('campion_id', $campion_id)
            ->where('campion_party_id', $id)
            ->with('CampionParty')
            ->get();

        if ($titles->isEmpty()) {
            return response()->json(['error' => 'No data found.'], 404);
        }

        $party = $titles->first()->CampionParty;
        $partyName = $party?->party_name ?? 'Unknown Party';
        $partyCode = $party?->party_code ?? 'unknown_code';

        $totalAmount = 0;
        $titleData = [];
    
        foreach ($titles as $title) {
            $amount = floatval(str_replace([',', '₹'], '', $title->amount));
            $totalAmount += $amount;

            $titleData[] = [
                'title_id'    => $title->id,
                'cdc_pdc'     => $title->cdc_pdc,
                'invoice_date' => $title->invoice_date,
                'invoice_no'  => $title->invoice_no,
                'due_days'    => $title->due_days,
                'amount'      => $title->amount,
            ];
        }
      
        $partyData = [
            'party_id'     => $id,
            'party_name'   => $partyName,
            'party_code'   => $partyCode,
            'total_amount' => $totalAmount,
            'titles'       => $titleData,
            'campion_ids'  => [$campion_id],
        ];
         
         $fontPath = public_path('assets/fonts/ARIAL.TTF');
        $boldFontPath = public_path('assets/fonts/ARIALBD.TTF');


        if (!file_exists($fontPath) || !file_exists($boldFontPath)) {
            return response()->json(['error' => 'Font file(s) not found.'], 400);
        }

        $result = $this->generate_party_image($partyData, $fontPath, $boldFontPath);
        $fullPath = public_path($result['path']);

        return response()->download($fullPath)->deleteFileAfterSend(true);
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


    public function sendInvoice($campion_id, $id)
    {
        $titles = CampionTitle::where('campion_id', $campion_id)
            ->where('campion_party_id', $id)
            ->with('CampionParty')
            ->get();

        if ($titles->isEmpty()) {
            return response()->json(['error' => 'No data found.'], 404);
        }

        $party = $titles->first()->CampionParty;
        $partyName = $party?->party_name ?? 'Unknown Party';
        $partyCode = $party?->party_code ?? 'unknown_code';
        $mobileNo = $party?->mobile_no ?? null;

        if (!$mobileNo) {
             $this->dispatch('swal:toast', [
                'type' => 'error',
                'title' => '',
                'message' =>'Mobile number not found for party',
            ]);
            return;
        }

        $totalAmount = 0;
        $titleData = [];

        foreach ($titles as $title) {
            $amount = floatval(str_replace([',', '₹'], '', $title->amount));
            $totalAmount += $amount;

            $titleData[] = [
                'title_id' => $title->id,
                'cdc_pdc' => $title->cdc_pdc,
                'invoice_date' => $title->invoice_date,
                'invoice_no' => $title->invoice_no,
                'due_days' => $title->due_days,
                'amount' => $title->amount,
            ];
        }

        $partyData = [
            'party_id' => $id,
            'party_name' => $partyName,
            'party_code' => $partyCode,
            'total_amount' => $totalAmount,
            'titles' => $titleData,
            'campion_ids' => [$campion_id],
        ];
    

          $fontPath = public_path('assets/fonts/ARIAL.TTF');
        $boldFontPath = public_path('assets/fonts/ARIALBD.TTF');

     

        if (!file_exists($fontPath) || !file_exists($boldFontPath)) {
            $this->dispatch('swal:toast', [
                'type' => 'error',
                'title' => 'WhatsApp API failed.',
                'message' =>'Font file(s) not found',
            ]);
            return ;
        }

        $result = $this->generate_party_image($partyData, $fontPath, $boldFontPath);

        $relativePath = $result['path'];
        $publicUrl = asset($relativePath);
        $titleIds = $result['title_ids'];
        $campionIds = $result['campion_ids'];

        $payload = [
            "type" => "template",
            "templateId" => "genics_invoice_pending",
            "templateLanguage" => "en",
            "templateArgs" => [
                $publicUrl,
                $partyName,
                number_format($totalAmount, 2),
                $titleIds[0] ?? ''
            ],
            "sender_phone" => 7987223064
        ];

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post('https://api.nextel.io/API_V2/Whatsapp/send_template/eXYyQnoySkpmQU1sNC9WR3dJbVRMdz09', $payload);

        Log::info('WhatsApp Full Response', [
            'status' => $response->status(),
            'headers' => $response->headers(),
            'body' => $response->json(),
        ]);

        if ($response->successful()) {

            CampionTitle::whereIn('id', $titleIds)->update(['is_send' => 1]);
            foreach ($campionIds as $campionId) {
                $remaining = CampionTitle::where('campion_id', $campionId)
                    ->where('is_send', 0)
                    ->count();
                if ($remaining === 0) {
                    Campion::where('id', $campionId)->update(['is_send' => 1]);
                }
            }
            Log::info('Message sent', [
                'number' => $mobileNo,
                'message_id' => $response->json()['messageId'] ?? 'N/A',
            ]);
            $this->dispatch('swal:toast', [
                'type' => 'success',
                'title' => '',
                'message' => 'Invoice sent successfully',
            ]);
            return;
        } else {
            $this->dispatch('swal:toast', [
                'type' => 'error',
                'title' => 'WhatsApp API failed.',
                'message' => $response->json()['message'] ?? 'Unknown error occurred.',
            ]);

            return;
        }
    }
}
