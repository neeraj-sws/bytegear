<?php

namespace App\Livewire\User\Complaint;

use App\Models\Complaint;
use App\Models\Jobcard;
use App\Models\JobCardProduct;
use App\Models\BlockSerialNumber;
use App\Models\JobcardSerialNumber;
use App\Models\Product;
use App\Models\ProductSerial;
use Livewire\Attributes\On;
use App\Models\Replace;
use App\Models\SCProduct;
use App\Models\ServiceCenterProductStock;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Models\ServiceCenterStock;
use App\Models\ComplaintSerialNumber;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Mpdf\Mpdf;
use Illuminate\Support\Facades\View;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Livewire\WithFileUploads;
use App\Models\ServiceCenter;


class DetailController extends Component
{
    use WithFileUploads;

    protected $paginationTheme = 'bootstrap';
    public $complaints,$productStocks,$jobcards,$complaintSerialNumbers,$secondJobcard,$secondproductStocks =[],$thirdJobcard,$thirdproductStocks = [],$id;
    public $releasedJobcard;
    public $releasedproductStocks = [];

    public $readyDispatchHistory = [];

    public $releasedHistory = [];

    public $replacementHistory = [];

    public $activityTimeline = [];

    public $complaintNumber;

    public $serialNoFile;

    public $unknownSerialQty = 1;

    public $isSerialNumber = false;

    public $maxQuantity;

    public $product_id;

    public $showModal = false;

    public $defectiveSerialNumber;

    public $defectiveproduct;

    public $selectreplacenos = [];

    public $isBlockedSerialComplaint = false;

    protected $listeners = [
        'refreshParent' => 'refreshComponent',
        'refreshParent1' => 'refreshComponent',
        'releaseReadyDispatch' => 'releaseReadyDispatch',
        'sendDispatchMessage' => 'sendDispatchMessage',
    ];

    public function refreshComponent()
    {
        return $this->dispatch('swal:toast', ['type' => 'success', 'message' => 'Dispatch Details Added Successfully!']);
    }

    public function refreshComponent1()
    {
        return $this->dispatch('swal:toast', ['type' => 'success', 'message' => 'Product Replace Successfully!']);
    }

    public function mount($id)
    {
        $this->id = base64_decode($id);
        // dd($this->id);

    }

    public function render()
    {
        $this->complaints = Complaint::with(['Customer', 'ProductDetails', 'complaintSerialNumbers', 'serviceCenter'])->where('id', $this->id)->first();

        $jobcard = Jobcard::where('complaint_id', $this->id)->pluck('id');
        $this->productStocks = JobCardProduct::with('Product.jobcardProductSn')->whereIn('jobcard_id', $jobcard)->get();

        $this->isBlockedSerialComplaint = $this->syncBlockedSerialFlagsForComplaint($this->complaints);

        $this->complaintSerialNumbers = ComplaintSerialNumber::where('complaint_id', $this->id)->get();
        $this->secondJobcard = null;
        $this->thirdJobcard = null;
        $this->releasedJobcard = null;
        $this->secondproductStocks = [];
        $this->releasedproductStocks = [];
        $this->readyDispatchHistory = [];
        $this->releasedHistory = [];
        $this->replacementHistory = [];
        $this->activityTimeline = [];

        $activeReplacementJobcard = Jobcard::where('complaint_id', $this->id)
            ->where('reciever_type', 3)
            ->where('transfer_type', 1)
            ->whereIn('is_dispatch', [1, 2])
            ->orderByDesc('id')
            ->first();

        if ($activeReplacementJobcard) {
            $this->secondJobcard = $activeReplacementJobcard;
        } elseif (! empty($this->complaints?->jobcard_id)) {
            $this->secondJobcard = Jobcard::find($this->complaints->jobcard_id);
        }

        if ($this->secondJobcard) {
            $this->secondproductStocks = JobCardProduct::with('Product.jobcardProductSn')->where('jobcard_id', $this->secondJobcard->id)->get();
            $this->secondproductStocks = JobCardProduct::with('Product.jobcardProductSn')
                ->where('jobcard_id', $this->secondJobcard->id)
                ->get();

            // Dispatched stage also refers to the same replacement jobcard for this complaint.
            if (in_array((int) $this->complaints->status, [1, 2], true)) {
                $this->thirdJobcard = $this->secondJobcard;
            }
        }

        $this->releasedJobcard = Jobcard::where('complaint_id', $this->id)
            ->where('reciever_type', 3)
            ->where('transfer_type', 1)
            ->where('is_dispatch', 3)
            ->orderByDesc('id')
            ->first();

        if ($this->releasedJobcard) {
            $this->releasedproductStocks = JobCardProduct::with('Product.jobcardProductSn')
                ->where('jobcard_id', $this->releasedJobcard->id)
                ->get();
        }

        $replacementFlowJobcards = Jobcard::where('complaint_id', $this->id)
            ->where('reciever_type', 3)
            ->where('transfer_type', 1)
            ->orderBy('id')
            ->get();

        foreach ($replacementFlowJobcards as $flowJobcard) {
            $flowProducts = JobCardProduct::with('Product.jobcardProductSn')
                ->where('jobcard_id', $flowJobcard->id)
                ->get();

            // Every replacement-flow jobcard is first created in ready-to-dispatch stage.
            $this->readyDispatchHistory[] = [
                'jobcard' => $flowJobcard,
                'products' => $flowProducts,
            ];
            $this->activityTimeline[] = [
                'type' => 'ready',
                'jobcard' => $flowJobcard,
                'products' => $flowProducts,
                'event_at' => $flowJobcard->created_at,
            ];
            if ((int) $flowJobcard->is_dispatch === 3) {
                $this->releasedHistory[] = [
                    'jobcard' => $flowJobcard,
                    'products' => $flowProducts,
                ];
                $this->activityTimeline[] = [
                    'type' => 'released',
                    'jobcard' => $flowJobcard,
                    'products' => $flowProducts,
                    'event_at' => $flowJobcard->updated_at,
                ];
            }

            if ((int) $flowJobcard->is_dispatch === 2) {
                $this->replacementHistory[] = [
                    'jobcard' => $flowJobcard,
                    'products' => $flowProducts,
                ];
                $this->activityTimeline[] = [
                    'type' => 'replacement',
                    'jobcard' => $flowJobcard,
                    'products' => $flowProducts,
                    'event_at' => $flowJobcard->updated_at,
                ];
            }
        }

        if ((int) ($this->complaints->status ?? 0) === 2) {
            $this->activityTimeline[] = [
                'type' => 'rwr',
                'jobcard' => null,
                'products' => [],
                'event_at' => $this->complaints->updated_at,
            ];
        }

        if ((int) ($this->complaints->status ?? 0) === 3) {
            $this->activityTimeline[] = [
                'type' => 'credit_note',
                'jobcard' => null,
                'products' => [],
                'event_at' => $this->complaints->updated_at,
            ];
        }

        usort($this->activityTimeline, static function ($a, $b): int {
            $aTime = ! empty($a['event_at']) ? strtotime((string) $a['event_at']) : 0;
            $bTime = ! empty($b['event_at']) ? strtotime((string) $b['event_at']) : 0;

            if ($aTime === $bTime) {
                $priority = [
                    'ready' => 1,
                    'released' => 2,
                    'replacement' => 3,
                    'credit_note' => 4,
                    'rwr' => 5,
                ];

                $aType = $priority[$a['type'] ?? 'ready'] ?? 99;
                $bType = $priority[$b['type'] ?? 'ready'] ?? 99;

                return $aType <=> $bType;
            }

            return $aTime <=> $bTime;
        });

        return view('livewire.user.complaint.detail');
    }

        private function syncBlockedSerialFlagsForComplaint(?Complaint $complaint): bool
    {
        if (! $complaint) {
            return false;
        }

        $complaintSerials = collect($complaint->complaintSerialNumbers ?? [])
            ->pluck('serial_number')
            ->map(fn ($serial) => strtoupper(trim((string) $serial)))
            ->filter()
            ->unique()
            ->values()
            ->toArray();

        if (empty($complaintSerials)) {
            return false;
        }

        $blockedSerials = BlockSerialNumber::whereIn('seral_number', $complaintSerials)
            ->whereHas('blockSerialProduct', function ($q) use ($complaint) {
                $q->where('is_active', 1)
                    ->where('product_id', $complaint->product_id);
            })
            ->pluck('seral_number')
            ->map(fn ($serial) => strtoupper(trim((string) $serial)))
            ->filter()
            ->unique()
            ->values()
            ->toArray();

        $isBlockedSerial = ! empty($blockedSerials);

        $jobcardIds = Jobcard::where('complaint_id', $complaint->id)->pluck('id');
        if ($jobcardIds->isEmpty()) {
            return false;
        }

        $jobcardProductIds = JobCardProduct::whereIn('jobcard_id', $jobcardIds)->pluck('id');
        if ($jobcardProductIds->isEmpty()) {
            return false;
        }

        $alreadyNotifiedOrFlagged = JobcardSerialNumber::whereIn('jobcard_product_id', $jobcardProductIds)
            ->whereIn('serial_number', $complaintSerials)
            ->where('is_blocked_serial_number', 1)
            ->exists();

        if ($isBlockedSerial) {
            JobcardSerialNumber::whereIn('jobcard_product_id', $jobcardProductIds)
                ->whereIn('serial_number', $complaintSerials)
                ->update(['is_blocked_serial_number' => 1]);

            if (! $alreadyNotifiedOrFlagged) {
                $templateId = 'blocked_serial_number_notification';
                $templateArgs = [
                    $complaint->serviceCenter->name ?? 'Service Center',
                    $complaint->complain_code ?? 'NA',
                    $complaint->Customer->full_name ?? $complaint->name ?? 'Customer',
                    trim(($complaint->ProductDetails->product_name ?? '-') . ' ' . ($complaint->ProductDetails->model_num ?? '')),
                    implode(', ', $blockedSerials),
                ];

                $this->sendWhatsappNotification(blockedSerialNumberNotificationPhone, $templateId, $templateArgs);
            }
        } elseif ((int) $complaint->status === 0) {
            JobcardSerialNumber::whereIn('jobcard_product_id', $jobcardProductIds)
                ->whereIn('serial_number', $complaintSerials)
                ->where('is_blocked_serial_number', 1)
                ->update(['is_blocked_serial_number' => 0]);
        }

        return JobcardSerialNumber::whereIn('jobcard_product_id', $jobcardProductIds)
            ->whereIn('serial_number', $complaintSerials)
            ->where('is_blocked_serial_number', 1)
            ->exists();
    }

    public function readyToDispatch()
    {
        if (! $this->complaints || ! $this->complaints->ProductDetails) {
            return $this->dispatch('swal:toast', [
                'type' => 'error',
                'message' => 'Complaint details not found.',
            ]);
        }

        $this->reset([
            'defectiveSerialNumber',
            'defectiveproduct',
            'complaintNumber',
            'serialNoFile',
            'unknownSerialQty',
        ]);
        $this->selectreplacenos = [];
        $this->isSerialNumber = false;

        $customerPhone = $this->complaints->Customer->phone
           ?? $this->complaints->mobile
           ?? null;

        if (! $customerPhone) {
            return $this->dispatch('swal:toast', [
                'type' => 'error',
                'message' => 'Customer phone number not found.',
            ]);
        }
        $this->defectiveproduct = $this->complaints->ProductDetails->product_name;
        $this->product_id = $this->complaints->product_id;
        $serviceCenterId = (int) ($this->complaints->service_center_id ?: Auth::guard('web')->id());
        $unknownSerialType = ((int) $this->complaints->ProductDetails->unknown_serial_number === 0) ? 0 : 1;

        if ($this->complaints->ProductDetails->unknown_serial_number == 0) {
            $defectiveserialnumber = [];

            foreach ($this->complaintSerialNumbers as $defectiveserialnumbers) {
                $defectiveserialnumber[] = $defectiveserialnumbers->serial_number;
            }
            $this->defectiveSerialNumber = implode(', ', $defectiveserialnumber);
        } else {
            $this->defectiveSerialNumber = $this->complaints->serialNo; // complain product  qty
        }

        $this->selectreplacenos = JobcardSerialNumber::where('is_unknown_serailnumber', $unknownSerialType)
            ->where('is_fresh', 1)
            ->where('product_id', $this->complaints->product_id)
            ->where('is_admin', 0)
            ->where('is_erp', 0)
            ->where('is_servicecenter', 1)
            ->where('is_customer', 0)
            ->where('servicecenter_id', $serviceCenterId)
            ->get();

        $this->complaintNumber = $this->complaints->complain_code;
        if ($this->complaints->ProductDetails->unknown_serial_number == 0) {
            $this->isSerialNumber = true;
        }

        if ($this->isSerialNumber) {
            $this->maxQuantity = count($this->selectreplacenos);
        } else {
            $this->maxQuantity = JobcardSerialNumber::where('is_unknown_serailnumber', 1)
                ->where('is_fresh', 1)
                ->where('product_id', $this->complaints->product_id)
                ->where('is_admin', 0)
                ->where('is_erp', 0)
                ->where('is_servicecenter', 1)
                ->where('is_customer', 0)
                ->where('servicecenter_id', $serviceCenterId)
                ->count();
        }
        $this->showModal = true;

    }

    #[On('sendDispatchMessage')]
    public function sendDispatchMessage()
    {
        $complaint = Complaint::with(['Customer', 'ProductDetails', 'serviceCenter'])
            ->where('complain_code', $this->complaintNumber)
            ->first();

        if (! $complaint) {
            return $this->dispatch('swal:toast', [
                'type' => 'error',
                'message' => 'Complaint not found.',
            ]);
        }

        $userId = Auth::guard('web')->user()->id;
        $serviceCenterId = (int) ($complaint->service_center_id ?: $userId);
        $uniqueCode = generateSequentialPO('Jobcard', 'jobcard_unicode', 'ASC');
        $requiredQty = (int) $complaint->serialNo;

        if ($this->isSerialNumber) {
            $availableQty = JobcardSerialNumber::where('is_unknown_serailnumber', 0)
                ->where('is_fresh', 1)
                ->where('product_id', $this->product_id)
                ->where('is_admin', 0)
                ->where('is_erp', 0)
                ->where('is_servicecenter', 1)
                ->where('is_customer', 0)
                ->where('servicecenter_id', $serviceCenterId)
                ->count();
        } else {
            $availableQty = JobcardSerialNumber::where('is_unknown_serailnumber', 1)
                ->where('is_fresh', 1)
                ->where('product_id', $this->product_id)
                ->where('is_admin', 0)
                ->where('is_erp', 0)
                ->where('is_servicecenter', 1)
                ->where('is_customer', 0)
                ->where('servicecenter_id', $serviceCenterId)
                ->count();
        }

        if ($availableQty < $requiredQty) {
            return $this->dispatch('swal:toast', [
                'type' => 'error',
                'message' => 'You do not have sufficient stock for this product!',
            ]);
        }

        $rules = [];

        if ($this->isSerialNumber) {
            $rules['serialNoFile'] = 'required';

            $adminKnownSerialCunt = JobcardSerialNumber::where('is_unknown_serailnumber', 0)
                ->where('is_fresh', 1)
                ->where('product_id', $this->product_id)
                ->where('is_servicecenter', 1)
                ->where('servicecenter_id', $serviceCenterId)
                ->count();

            if ($adminKnownSerialCunt < $requiredQty) {
                $this->dispatch('swal:toast', [
                    'type' => 'error',
                    'message' => 'You do not have sufficient stock for this product!',
                ]);

                return;
            }

            $serialNumbers = [];
            $serialNumbers[] = $this->serialNoFile;

            $adminKnownSerialCuntStock = JobcardSerialNumber::where('is_unknown_serailnumber', 0)
                ->where('is_fresh', 1)
                ->where('product_id', $this->product_id)
                ->where('is_servicecenter', 1)
                ->where('servicecenter_id', $serviceCenterId)
                ->whereIn('serial_number', $serialNumbers)
                ->count();

            if ($adminKnownSerialCuntStock !== 1) {
                return $this->dispatch('swal:toast', [
                    'type' => 'error',
                    'message' => 'Selected serial number is not available in service center stock.',
                ]);
            }

        } else {
            $adminKnownSerialCunt = JobcardSerialNumber::where('is_unknown_serailnumber', 1)
                ->where('is_fresh', 1)
                ->where('product_id', $this->product_id)
                ->where('is_servicecenter', 1)
                ->where('servicecenter_id', $serviceCenterId)
                ->count();

            if ($adminKnownSerialCunt < $requiredQty) {
                $this->dispatch('swal:toast', [
                    'type' => 'error',
                    'message' => 'You do not have sufficient stock for this product!',
                ]);

                return;
            }
            $rules['unknownSerialQty'] = ['required', 'integer', 'in:'.$complaint->serialNo];

        }

        $messages = [
            'unknownSerialQty.required' => 'The replacement serial number is required.',
            'unknownSerialQty.integer' => 'Only whole numbers are allowed.',
            'unknownSerialQty.in' => 'You must enter exactly '.$complaint->serialNo.'.',
        ];

        $this->validate($rules, $messages);

        $totalDataRows = 0;
        if ($this->isSerialNumber) {
            $totalDataRows = 1;
        } else {
            $totalDataRows = $requiredQty;
        }

        $productData = Product::where('id', $this->product_id)->first();

        $serialNumbers = $serialNumbers = [];
        $sids = [];
        $product_stock_id = JobCardProduct::create([
            'product_id' => $productData->id,
            'quantity' => $totalDataRows,
            'time' => time(),
            'price' => $productData->price,
            'tax' => $productData->tex,
            'commission' => $productData->commission ?? 0,
            'is_id' => $serviceCenterId,
            'reciever_type' => 3,

        ]);

        if ($this->isSerialNumber) {
            $jobCardSerialNumber = $existingRecord = JobcardSerialNumber::where('product_id', $this->product_id)
                ->where('serial_number', $this->serialNoFile)
                ->where('is_fresh', 1)
                ->where('is_servicecenter', 1)
                ->where('servicecenter_id', $serviceCenterId)
                ->whereNot('jobcard_product_id', $product_stock_id->id)
                ->first();
            if ($existingRecord) {
                $sids[] = $existingRecord->id;
                $existingRecord->update([
                    'jobcard_product_id' => $product_stock_id->id,
                    'is_customer' => 1,
                    'customer_id' => $complaint->searchCustomer,
                    'ready_to_dispatch' => 1,
                    'is_servicecenter' => 0,
                ]);
            }

            if (! $existingRecord) {
                $product_stock_id->delete();

                return $this->dispatch('swal:toast', [
                    'type' => 'error',
                    'message' => 'Selected serial number is not available in service center stock.',
                ]);
            }

        } else {
            for ($i = 1; $i <= $totalDataRows; $i++) {
                $jobCardSerialNumber = $adminSerialNumber = JobcardSerialNumber::where('is_unknown_serailnumber', 1)
                    ->where('product_id', $this->product_id)
                    ->where('is_fresh', 1)
                    ->where('is_servicecenter', 1)
                    ->where('servicecenter_id', $serviceCenterId)
                    ->whereNot('jobcard_product_id', $product_stock_id->id)
                    ->first();
                if ($adminSerialNumber) {
                    $sids[] = $adminSerialNumber->id;
                    $adminSerialNumber->update([
                        'jobcard_product_id' => $product_stock_id->id,
                        'is_customer' => 1,
                        'customer_id' => $complaint->searchCustomer,
                        'ready_to_dispatch' => 1,
                        'is_servicecenter' => 0,
                    ]);
                }
            }

            if (count($sids) !== $totalDataRows) {
                $product_stock_id->delete();

                return $this->dispatch('swal:toast', [
                    'type' => 'error',
                    'message' => 'You do not have sufficient stock for this product!',
                ]);
            }
        }

        $product_stock_id->jobcard_serial_numbers = json_encode($sids);

        $productStock = Jobcard::create([
            'date' => date('Y-m-d'),
            'from' => $userId,
            'to' => $complaint->searchCustomer,
            'reciever_type' => 3,
            'transfer_type' => 1,
            'is_accept' => 0,
            'product_type' => 1,
            'status' => 0,
            'remark' => 'Complaint Product Replacement of '.$complaint->complain_code.'',
            'jobcard_unicode' => $uniqueCode,
            'is_customer' => 1,
            'customer_id' => $complaint->searchCustomer,
            'is_dispatch' => 1,
            'complaint_id' => $complaint->id,
            'ready_to_dispatch_due_date' => now()->addDays(READY_TO_DISPATCH_DUE_DATE_DAYS)->format('Y-m-d'),
        ]);

        $product_stock_id->jobcard_id = $productStock->id;
        $product_stock_id->save();

        $complaint?->update(['status' => 0, 'dispatch_status' => 0, 'jobcard_id' => $productStock->id]);

        $replace = Replace::where('complaint_number', $complaint->complain_code)
            ->latest('id')
            ->first();

        $customerName = $complaint->Customer->full_name
            ?? $complaint->name
            ?? 'Customer';

        $complaintNo = $complaint->complain_code ?? 'NA';

        $replacementItemName = $replace->material_code
            ?? $complaint->ProductDetails->product_name
            ?? 'Replacement Item';

        $serviceCenterMobile = $complaint->serviceCenter->phone ?? 'NA';

        $customerPhone = $complaint->Customer->phone
            ?? $complaint->mobile
            ?? null;

        if (empty($customerPhone)) {
            return $this->dispatch('swal:toast', [
                'type' => 'error',
                'message' => 'Customer phone number not found.',
            ]);
        }

        $phone = '91'.preg_replace('/\D+/', '', $customerPhone);
        $templateId = 'replacement_processed';
        $templateArgs = [
            $customerName,
            $replacementItemName,
            $complaintNo,
            $serviceCenterMobile,
        ];

        $this->complaints->ready_to_dispatch = 1;
        $this->complaints->save();

        $isSent = $this->sendWhatsappNotification($phone, $templateId, $templateArgs);

        if (! $isSent) {
            return $this->dispatch('swal:toast', [
                'type' => 'error',
                'message' => 'WhatsApp message could not be sent.',
            ]);
        }
        
        $this->showModal = false;

        return $this->dispatch('swal:toast', [
            'type' => 'success',
            'message' => 'WhatsApp message sent successfully.',
        ]);

    }

    private function sendWhatsappNotification($phone, $templateId, $templateArgs = [])
    {
        $payload = [
            'type' => 'template',
            'templateId' => $templateId,
            'templateLanguage' => 'en',
            'templateArgs' => $templateArgs,
            'sender_phone' => $phone,
        ];

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post('https://api.nextel.io/API_V2/Whatsapp/send_template/eXYyQnoySkpmQU1sNC9WR3dJbVRMdz09', $payload);

        return $response->successful();
    }

    public function confirmReleaseReadyDispatch()
    {
        return $this->dispatch('swal:confirm', [
            'title' => 'Are you sure?',
            'text' => 'This will release replacement back to service center stock.',
            'icon' => 'warning',
            'showCancelButton' => true,
            'confirmButtonText' => 'Yes, release it!',
            'cancelButtonText' => 'Cancel',
            'action' => 'releaseReadyDispatch',
        ]);
    }
    #[On('releaseReadyDispatch')]
    public function releaseReadyDispatch()
    {
        $complaint = Complaint::with(['Customer', 'ProductDetails', 'serviceCenter'])->find($this->id);

        if (! $complaint) {
            return $this->dispatch('swal:toast', [
                'type' => 'error',
                'message' => 'Complaint not found.',
            ]);
        }

        if ((int) $complaint->status !== 0 || (int) $complaint->ready_to_dispatch !== 1) {
            return $this->dispatch('swal:toast', [
                'type' => 'error',
                'message' => 'Release is allowed only for ready-to-dispatch complaints.',
            ]);
        }

        $serviceCenterId = (int) ($complaint->service_center_id ?: Auth::guard('web')->id());

        $replace = Replace::where('complaint_number', $complaint->complain_code)
            ->latest('id')
            ->first();

        $customerName = $complaint->Customer->full_name
            ?? $complaint->name
            ?? 'Customer';

        $complaintNo = $complaint->complain_code ?? 'NA';

        $replacementItemName = $replace->material_code
            ?? $complaint->ProductDetails->product_name
            ?? 'Replacement Item';

        $serviceCenterMobile = $complaint->serviceCenter->phone ?? 'NA';

        $customerPhone = $complaint->Customer->phone
            ?? $complaint->mobile
            ?? null;

        $phone = null;
        if (! empty($customerPhone)) {
            $sanitizedPhone = preg_replace('/\D+/', '', $customerPhone);
            $phone = ! empty($sanitizedPhone) ? '91'.$sanitizedPhone : null;
        }

        try {
            DB::transaction(function () use ($complaint, $serviceCenterId): void {
                $readyJobcard = Jobcard::where('complaint_id', $complaint->id)
                    ->where('reciever_type', 3)
                    ->where('transfer_type', 1)
                    ->where('is_dispatch', 1)
                    ->orderByDesc('id')
                    ->first();

                if (! $readyJobcard) {
                    throw new \RuntimeException('Ready-to-dispatch jobcard not found.');
                }

                if ((int) $readyJobcard->reciever_type !== 3 || (int) $readyJobcard->is_dispatch !== 1) {
                    throw new \RuntimeException('Only pending replacement dispatch can be released.');
                }

                $jobCardProducts = JobCardProduct::where('jobcard_id', $readyJobcard->id)->get();

                foreach ($jobCardProducts as $jobCardProduct) {
                    $serialIds = json_decode($jobCardProduct->jobcard_serial_numbers, true);
                    $serialIds = is_array($serialIds) ? array_filter($serialIds) : [];

                    if (count($serialIds) > 0) {
                        $serials = JobcardSerialNumber::whereIn('id', $serialIds)->get();
                    } else {
                        $serials = JobcardSerialNumber::where('jobcard_product_id', $jobCardProduct->id)->get();
                    }

                    foreach ($serials as $serial) {
                        $serial->update([
                            'jobcard_product_id' => 0,
                            'is_customer' => 0,
                            'customer_id' => 0,
                            'is_servicecenter' => 1,
                            'servicecenter_id' => $serviceCenterId,
                            'ready_to_dispatch' => 0,
                        ]);
                    }
                }

                $readyJobcard->update([
                    'is_dispatch' => 3,
                    'status' => 1,
                    'ready_to_dispatch_due_date' => null,
                    'remark' => trim(($readyJobcard->remark ?? '').' [Released back to Service Center]'),
                ]);

                $complaint->update([
                    'ready_to_dispatch' => 0,
                    'dispatch_status' => 0,
                    'jobcard_id' => null,
                ]);
            });
        } catch (\Throwable $e) {
            report($e);

            return $this->dispatch('swal:toast', [
                'type' => 'error',
                'message' => 'Unable to release replacement. Please try again.',
            ]);
        }

       
        $complaint->loadMissing(['Customer', 'ProductDetails', 'serviceCenter']);

        $customerName = $complaint->Customer->full_name
            ?? $complaint->name
            ?? 'Customer';

        $complaintNo = $complaint->complain_code ?? 'NA';

        $replace = Replace::where('complaint_number', $complaintNo)
            ->latest('id')
            ->first();

        $replacementItemName = $replace->material_code
            ?? $complaint->ProductDetails->product_name
            ?? 'Replacement Item';

        $serviceCenterMobile = $complaint->serviceCenter->phone
            ?? ServiceCenter::find((int) ($complaint->service_center_id ?: 0))?->phone
            ?? 'NA';

        $customerPhone = $complaint->Customer->phone
            ?? $complaint->mobile
            ?? null;

        if (! empty($customerPhone)) {
            $phone = '91'.preg_replace('/\D+/', '', $customerPhone);
            $templateId = 'released_ready_to_dispatch';
            $templateArgs = [
                $customerName,
                $replacementItemName,
                $complaintNo,
                $serviceCenterMobile,
            ];

            $this->sendWhatsappNotification($phone, $templateId, $templateArgs);
        }

        return $this->dispatch('swal:toast', [
            'type' => 'success',
            'message' => 'Replacement released back to service center successfully.',
        ]);
    }
}
