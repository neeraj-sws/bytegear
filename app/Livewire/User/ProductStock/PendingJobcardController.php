<?php

namespace App\Livewire\User\ProductStock;

use App\Models\{AdminStock,Product,ProductSerial};
use App\Models\AdminProductStock;
use App\Models\Jobcard;
use App\Models\JobCardProduct;
use App\Models\JobcardSerialNumberReject;
use App\Models\NotificationLog;
use App\Models\ServiceCenterProductStock;
use Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class PendingJobcardController extends Component
{
    protected $paginationTheme = 'bootstrap';
    use WithPagination;
    public $editId,$serailNumber =[],$showModal= false;
    public $isEdit = false, $isAdd = false;
    public $tranjectId,$dateOfDispach,$billNoDispach,$currierName,$productstock_id,$image_id,$uploadedImageId,$uniqueId;
    public $transferType_id, $status;

    public $jobcardProduct_id,$comment;
    public $activeState;
    public $activeCount;
    public $inactiveCount;
    public $search,$productType;
    public $perPage=10;

    public function render()
    {   
     
        $query = Jobcard::with('jobcardProduct.jobcardSerialNumber')->where('is_servicecenter',2)->where('is_dispatch',1);
        $active = Jobcard::where('transfer_type',1)->where('is_servicecenter',2)->where('is_dispatch',1);
        $inactive = Jobcard::where('transfer_type',2)->where('is_servicecenter',2)->where('is_dispatch',1);

        if($this->search){
                $query->where('jobcard_unicode', 'like', '%' . $this->search . '%');
                $active->where('jobcard_unicode', 'like', '%' . $this->search . '%');
                $inactive->where('jobcard_unicode', 'like', '%' . $this->search . '%');
        }
        if($this->productType){
                $query->where('product_type',$this->productType);

                $active->where('product_type',$this->productType);
                $inactive->where('product_type',$this->productType);
        }
        if($this->activeState){
            $query->where('transfer_type',$this->activeState);
        
        }
        $this->activeCount = $active->count();
        $this->inactiveCount = $inactive->count();
         $productstocks = $query->orderBy('created_at', 'desc')->paginate($this->perPage);


        return view('livewire.user.product_stock.pendingjobcard',compact('productstocks'));
    }

    public function resetFilter()
    {
        $this->status = $this->transferType_id = '';
        $this->activeState = "";
        $this->productType = "";
        $this->search = '';
    }

    public function resetForm()
    {
        $this->tranjectId = '';
        $this->dateOfDispach='';
        $this->billNoDispach='';
        $this->currierName= '';
        $this->image_id= '';
        $this->resetErrorBag();
    }

    public function addComment($id)
    { 
        $this->jobcardProduct_id = Jobcard::where('id',$id)->first();
        $this->isEdit = false; 
        $this->showModal = true; 
    }

    public function acceptRequest($id)
    {
        $userid = Auth::guard('web')->user()->id;
        $notification = NotificationLog::with('NotificationMessages','jobcard')->where('is_servicecenter',0)->
        where('servicecenter_id',$userid)->where('type_id',$id)->latest()->first();
        if($notification){
            $notification->is_servicecenter = 1;
            $notification->save();
        }

        $request = Jobcard::with('jobcardProduct.jobcardSerialNumber')->find($id);
        addNotificationLog('job_card',$id,$userid,1,'accept',$userid,0,1,8,1,1);
        if ($request) {
            $request->status = 0;
            $request->is_servicecenter = 1;
            $request->is_dispatch = 2;
            $request->save();
            
            foreach ($request->jobcardProduct as $jobcardProduct) {

                $adminStock = AdminProductStock::where('product_id',$jobcardProduct->product_id)->first();
                
                $quantity = $adminStock->total_quantity;
                $purchased_quantity = $adminStock->purchased_quantity;
                $remaining = $adminStock->remaining;
                
                $erptotal = $remaining -  $jobcardProduct->quantity;
                
                $adminStock->purchased_quantity = $jobcardProduct->quantity + $adminStock->purchased_quantity;
                $adminStock->remaining = $erptotal;
                $adminStock->save();

                $serviceCenterStocks = ServiceCenterProductStock::where('servicecenter_id',$request->servicecenter_id)->where('product_id',$jobcardProduct->product_id)->first();
               
                if($serviceCenterStocks){
                    $purchase = $serviceCenterStocks->total_quantity;
                    $remaining = $serviceCenterStocks->remaining;

                    $serviceCenterStocks->total_quantity = $jobcardProduct->quantity + $purchase; 

                    $serviceCenterStocks->remaining = $serviceCenterStocks->remaining + $jobcardProduct->quantity;
                    // $serviceCenterStocks->servicecenter_id = $request->servicecenter_id;
                    $serviceCenterStocks->save();
                }else{
                    $serviceCenter = ServiceCenterProductStock::create([
                        'product_id' => $jobcardProduct->product_id, 
                        'total_quantity' => $jobcardProduct->quantity,
                        'remaining'  => $jobcardProduct->quantity,
                        'servicecenter_id'  => $request->servicecenter_id,
                    ]);
                }
                foreach ($jobcardProduct->jobcardSerialNumber as $serialNumber) {
                    $serialNumber->status = 0;
                    $serialNumber->is_servicecenter = 1;
                    $serialNumber->save();
                }
            }
        }
        $this->dispatch('swal:toast',['type' => 'success','title'=>'','message'=>'Request Accepted!']);
        return redirect(route('pending.jobcard.stock'));
    
    }

    public function declineRequest()
    {
        $id = $this->jobcardProduct_id->id;

        $userid = Auth::guard('web')->user()->id;
        $notification = NotificationLog::with('NotificationMessages','jobcard')->where('is_servicecenter',0)->
        where('servicecenter_id',$userid)->where('type_id',$id)->latest()->first();
        if($notification){
            $notification->is_servicecenter = 1;
            $notification->save();
        }

        $this->validate([
            'comment' => 'required|string',
        ]);
     

        $request = Jobcard::with('jobcardProduct.jobcardSerialNumber')->find($id);
        $jobcardProducts = JobCardProduct::where('jobcard_id',$id)->first();

        if ($request) {
            addNotificationLog('job_card',$id,$userid,1,'declined',$userid,0,1,7,1,1);
            $request->status = 0;
            $request->is_admin = 1;
            $request->is_servicecenter = 0;
            $request->comment = $this->comment;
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
                        'servicecenter_id'       => $serialNumber->servicecenter_id,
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
                $jobcardProducts->save();
             
        }
        $this->dispatch('swal:toast',['type' => 'success','title'=>'','message'=>'Request Declined!']);
        return redirect(route('pending.jobcard.stock'));
    }
   
}
