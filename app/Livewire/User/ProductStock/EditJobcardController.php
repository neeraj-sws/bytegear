<?php

namespace App\Livewire\User\ProductStock;

use App\Models\{Product, ProductStockChallan, ProductStockChallanSerial, ServiceCenter};
use App\Models\AdminProductStock;
use App\Models\Jobcard;
use App\Models\JobCardProduct;
use App\Models\JobcardSerialNumber;
use App\Models\JobcardSerialNumberReject;
use App\Models\NotificationLog;
use App\Models\ServiceCenterProductStock;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

class EditJobcardController extends Component
{
    public $stoa_date,$vertical_mobile,$remark,$date, $serviceCenter,$product_id,$materialCode,$stockWithSerailNumber,$stockWithOutSerailNumber,$unknownSerialQty,$productStock_id,$plant="Indore Hub",$productStockChallan_id,$time;
    public $selectedProducts = [], $selectedSerialNumbers = [], $allocatedQty = [] ,$productStockChallans=[],$services = [],$serailNumber =[],$productSerialNumber=[],$products = [],$productstock;
    public $showModal=false,$isEdit=false,$viewData= false;
    
    public $jobcardProduct_id,$reason,$transaction;
    protected $listeners = ['productstockdelete'];

    public function mount($id,$view = null)
    {
        $this->dispatch('livewire:init');
        $this->productStock_id = $id;
        if($view == 1){
            $this->viewData = true;
        }
       
       
    }

    public function render()
    {
        $userid = Auth::guard('web')->user()->id;
        $request = NotificationLog::with('NotificationMessages','jobcard')->where('is_servicecenter',0)->
        where('servicecenter_id',$userid)->where('type_id',$this->productStock_id)->latest()->first();
        if($request){
            $request->is_servicecenter = 1;
            $request->save();
        }

        $this->productstock = JobCard::with('jobcardProduct')
        ->where('id', $this->productStock_id)
        ->first();
        
        $this->transaction = TransactionDetail::where('jobcard_id', $this->productStock_id)->first();
        return view('livewire.user.product_stock.editproductstock');
    }

    public function addComment($id)
    { 
        $this->jobcardProduct_id = Jobcard::where('id',$id)->first();
        $this->isEdit = false; 
        $this->showModal = true; 
    }

     public function acceptRequest($id)
    { 
        $request = Jobcard::with('jobcardProduct.jobcardSerialNumber')->find($id);
        $userid = Auth::guard('web')->user()->id;
        addNotificationLog('job_card',$id,$userid,1,'accept',$userid,0,1,8,1,1);
        JobCardProduct::where('jobcard_id',$id)->where('jobcard_id', '!=', 0)->update(['is_dispatch' => 1]);

        if ($request) {
            $request->status = 0;
            $request->is_servicecenter = 1;
            $request->is_admin = 0;
            $request->is_dispatch = 2;
            $request->accept_date = date('Y-m-d H:i:s');
            $request->save();
            
            foreach ($request->jobcardProduct as $jobcardProduct) {

                foreach ($jobcardProduct->jobcardSerialNumber as $serialNumber) {
                    $serialNumber->status = 0;
                    $serialNumber->is_servicecenter = 1;
                    $serialNumber->is_admin = 0;
                    $serialNumber->save();
                }
            }
        }
        $this->dispatch('swal:toast',['type' => 'success','title'=>'','message'=>'Request Accepted!']);
         return redirect(route('Intransit.jobcard.history'));
    }
    
    public function declineRequest()
    {
        $this->validate([
            'reason' => 'required|string',
        ]);
        $id = $this->jobcardProduct_id->id;
        $userid = Auth::guard('web')->user()->id;

        $request = Jobcard::with('jobcardProduct.jobcardSerialNumber')->find($id);
        $jobcardProducts = JobCardProduct::where('jobcard_id',$id)->first();

        if ($request) {
            addNotificationLog('job_card',$id,$userid,1,'declined',$userid,0,1,7,1,1);
            $request->status = 0;
            $request->is_admin = 1;
            $request->is_servicecenter = 0;
            $request->servicecenter_id = 0;
            $request->comment = $this->reason;
            $request->decline_date = date('Y-m-d H:i:s');
            $request->is_dispatch = 3;
            $request->save();
            $sids = [];
            foreach ($request->jobcardProduct as $jobcardProduct) {
                foreach ($jobcardProduct->jobcardSerialNumber as $serialNumber) {
                    $serialNumber->status = 0;
                    $serialNumber->is_servicecenter = 0;
                    $serialNumber->is_admin = 1;
                    $serialNumber->save();
                   $rejectSn = JobcardSerialNumberReject::create([
                        'product_id'    => $jobcardProduct->product_id,
                        'serial_number' => $serialNumber->serial_number,
                        'jobcard_product_id' => $serialNumber->jobcard_product_id,
                        'is_erp'      => 0,
                        'is_admin'        => 1,
                        'is_servicecenter'       => 0,
                        'servicecenter_id'       =>0,
                        'is_customer'       => $serialNumber->is_customer,
                        'customer_id'       => $serialNumber->customer_id,
                        'is_fresh'       => $serialNumber->is_fresh,
                        'is_damage'       => $serialNumber->is_damage,
                        'status'       => $serialNumber->status,
                    ]);
                    $sids[] = $rejectSn->id;
                    // $serialNumber->delete();
                }
            }
                $existingSerials = json_decode($jobcardProducts->jobcard_serial_numbers, true) ?? [];
                $existingSerials = []; 
                $jobcardProducts->jobcard_serial_numbers = json_encode($sids);
                $jobcardProducts->is_dispatch = 3;
                $jobcardProducts->save();
             
        }
        $this->dispatch('swal:toast',['type' => 'success','title'=>'','message'=>'Request Declined!']);
        return redirect(route('Intransit.jobcard.history'));
    }
   

}
