<?php

namespace App\Livewire\User\Complaint;

use App\Models\Complaint;
use App\Models\Jobcard;
use App\Models\JobCardProduct;
use App\Models\JobcardSerialNumber;
use App\Models\Product;
use App\Models\ProductSerial;
use App\Models\Replace;
use App\Models\SCProduct;
use App\Models\ServiceCenterProductStock;
use App\Models\ServiceCenterStock;
use App\Models\ComplaintSerialNumber;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Mpdf\Mpdf;
use Illuminate\Support\Facades\View;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Livewire\WithFileUploads;
use Livewire\Attributes\On;


class DetailController extends Component
{
    use WithFileUploads;

    protected $paginationTheme = 'bootstrap';
    public $complaints,$productStocks,$jobcards,$complaintSerialNumbers,$secondJobcard,$secondproductStocks =[],$thirdJobcard,$thirdproductStocks = [],$id;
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
         $this->complaints =  Complaint::with(['Customer','ProductDetails'])->where('id',$this->id)->first(); 
         
       $jobcard = Jobcard::where('complaint_id',$this->id)->pluck('id');
          $this->productStocks = JobCardProduct::with('Product.jobcardProductSn')->whereIn('jobcard_id',$jobcard)->get();
       
       $this->complaintSerialNumbers = ComplaintSerialNumber::where('complaint_id',$this->id)->get();
       $this->secondJobcard = Jobcard::where('complaint_id', $this->id)->orderBy('id')->skip(1)->take(1)->first();
    
      if($this->secondJobcard){
        $this->secondproductStocks = JobCardProduct::with('Product.jobcardProductSn')->where('jobcard_id',$this->secondJobcard->id)->get();
     }
    
     $this->thirdJobcard = Jobcard::where('complaint_id', $this->id)->orderBy('id')->skip(2)->take(1)->first();
        return view('livewire.user.complaint.detail');
    }

    public function readyToDispatch(){
        $this->dispatch('swal:confirm', [
            'title' => 'Are you sure?',
            'text' => 'This action cannot be undone.',
            'icon' => 'warning',
            'showCancelButton' => true,
            'confirmButtonText' => 'Yes, Send it!',
            'cancelButtonText' => 'Cancel',
            'action'=>'sendDispatchMessage'
        ]);
    
    }

    #[On('sendDispatchMessage')]
    public function sendDispatchMessage()
    {
       
    }

  
}
