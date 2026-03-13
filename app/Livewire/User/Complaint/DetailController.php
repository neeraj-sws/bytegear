<?php

namespace App\Livewire\User\Complaint;

use App\Models\Complaint;
use App\Models\ComplaintSerialNumber;
use App\Models\Jobcard;
use App\Models\JobCardProduct;
use App\Models\Replace;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Http;

class DetailController extends Component
{
    use WithFileUploads;

    protected $paginationTheme = 'bootstrap';

    public $complaints;

    public $productStocks;

    public $jobcards;

    public $complaintSerialNumbers;

    public $secondJobcard;

    public $secondproductStocks = [];

    public $thirdJobcard;

    public $thirdproductStocks = [];

    public $id;

    protected $listeners = [
        'refreshParent' => 'refreshComponent',
        'refreshParent1' => 'refreshComponent',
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
        $this->complaints = Complaint::with(['Customer', 'ProductDetails'])->where('id', $this->id)->first();

        $jobcard = Jobcard::where('complaint_id', $this->id)->pluck('id');
        $this->productStocks = JobCardProduct::with('Product.jobcardProductSn')->whereIn('jobcard_id', $jobcard)->get();

        $this->complaintSerialNumbers = ComplaintSerialNumber::where('complaint_id', $this->id)->get();
        $this->secondJobcard = Jobcard::where('complaint_id', $this->id)->orderBy('id')->skip(1)->take(1)->first();

        if ($this->secondJobcard) {
            $this->secondproductStocks = JobCardProduct::with('Product.jobcardProductSn')->where('jobcard_id', $this->secondJobcard->id)->get();
        }

        $this->thirdJobcard = Jobcard::where('complaint_id', $this->id)->orderBy('id')->skip(2)->take(1)->first();

        return view('livewire.user.complaint.detail');
    }

    public function readyToDispatch()
    {
         $customerPhone =  $this->complaints->Customer->phone
            ?? $this->complaints->mobile
            ?? null;

        if (! $customerPhone) {
            return $this->dispatch('swal:toast', [
                'type' => 'error',
                'message' => 'Customer phone number not found.',
            ]);
        }
        $this->dispatch('swal:confirm', [
            'title' => 'Are you sure?',
            'text' => 'This action send message to '.$customerPhone,
            'icon' => 'warning',
            'showCancelButton' => true,
            'confirmButtonText' => 'Yes, Send it!',
            'cancelButtonText' => 'Cancel',
            'action' => 'sendDispatchMessage',
        ]);

    }

    #[On('sendDispatchMessage')]
    public function sendDispatchMessage()
    {
        $complaint = $this->complaints;
        if (! $complaint) {
            return $this->dispatch('swal:toast', [
                'type' => 'error',
                'message' => 'Complaint not found.',
            ]);
        }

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

        $isSent = $this->sendWhatsappNotification($phone, $templateId, $templateArgs);

        if (! $isSent) {
            return $this->dispatch('swal:toast', [
                'type' => 'error',
                'message' => 'WhatsApp message could not be sent.',
            ]);
        }
         $this->complaints->ready_to_dispatch =1;
         $this->complaints->save();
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
}
