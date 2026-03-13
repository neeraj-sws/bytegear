<?php

namespace App\Livewire\Admin\ProductStock;

use App\Models\{AdminStock,Product,ProductSerial};
use App\Models\AdminProductStock;
use App\Models\ErpProductStock;
use App\Models\Jobcard;
use App\Models\JobCardProduct;
use App\Models\JobcardSerialNumberReject;
use App\Models\NotificationLog;
use App\Models\ServiceCenterProductStock;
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

    
    public $comment;
    public $jobcardProduct_id;
    public $activeState;
    public $activeCount;
    public $inactiveCount;
    public $search,$productType;
    public $perPage=10;

    #[Layout('components.layouts.adminapp')]
    public function render()
    {   
     
        // $productstocks = Jobcard::with('jobcardProduct.jobcardSerialNumber')->w here('transfer_type',$this->transferType_id)->orderBy('created_at', 'desc')->paginate(10);
    
        $query = Jobcard::with('jobcardProduct.jobcardSerialNumber')->where('is_admin',2)->where('is_dispatch',1);
        $active = Jobcard::where('transfer_type',1)->where('is_admin',2)->where('is_dispatch',1);
        $inactive = Jobcard::where('transfer_type',2)->where('is_admin',2)->where('is_dispatch',1);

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


        return view('livewire.admin.product_stock.pendingjobcard',compact('productstocks'));
    }

    public function resetFilter()
    {
        $this->status = $this->transferType_id = '';
        $this->activeState = "";
        $this->productType = "";
        $this->search = '';
    }

    public function addComment($id)
    { 
        $this->jobcardProduct_id = Jobcard::where('id',$id)->first();
        $this->isEdit = false; 
        $this->showModal = true; 
    }

    public function store()
    {

        $emp = JobCardProduct::find($this->productstock_id);
        $emp->update([
            'tranjectId' => $this->tranjectId,
            'dateOfDispach' => $this->dateOfDispach,
            'billNoDispach' => $this->billNoDispach,
            'currierName' => $this->currierName,
            'file_id' => $this->image_id,
            // 'status' => 1,
        ]);

        $serial_numbers = [];
        foreach ($emp->ProductChallan as $key => $product) {
            $ProductStockQty = Product::find($product->product_id);
            $serialcount = isset($product->serialNumber) ? count($product->serialNumber) : 0;
            $withoutSerialcount = $product->unknown_serial_qty ?? 0;

            if (count($product->serialNumber) > 0) {
                $serial_numbers[] = $product->serialNumber->pluck('product_serial_id')->toArray();
            }

            $ProductStockQty->update([
                'stock' => $ProductStockQty->stock - $serialcount,
                'unknown_serial_stock' => $ProductStockQty->unknown_serial_stock - $withoutSerialcount,
            ]);
            
            AdminStock::create([
                'product_id' => $product->product_id,
                'stock' => $serialcount,
                'without_serial_stock' => $withoutSerialcount,
                'status' => 'Out',
                'product_stock_id' => $emp->id,
            ]);
        }

        if (count($serial_numbers) > 0) {
            $serialNumber = call_user_func_array('array_merge', $serial_numbers);
            ProductSerial::whereIn('id', $serialNumber)->update([
                'user_id' => $emp->serviceCenter,
                'user_type' => 1,
            ]);
        }


        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Receipt added successfully!']);
        $this->resetForm();
        $this->showModal = false; 

    }

    #[On('imageUploaded')]
    public function handleImageUploaded($payload)
    {
        $this->uploadedImageId = $payload['imageId'];
        $this->uniqueId = $payload['uniqueId'];
        $uniq = $payload['uniqueId'];

        $this->$uniq = $this->uploadedImageId;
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

    public function acceptRequest($id)
    { 
        $notification = NotificationLog::with('NotificationMessages','jobcard')->where('is_admin',0)->where('type_id',$id)->where('receiver',1)->latest()->first();
        if($notification){
            $notification->is_admin = 1;
            $notification->save();
        }

        $request = Jobcard::with('jobcardProduct.jobcardSerialNumber')->find($id);
        $servicecenter = $request->servicecenter_id;
        if($request->transfer_type == 2){
            addNotificationLog('job_card',$id,1,1,'accept',$servicecenter,0,1,9,2,1);
        }else{
            addNotificationLog('job_card',$id,1,0,'accept',0,1,1,5,3,1);
        }

        if ($request) {
            $request->status = 0;
            $request->is_admin = 1;
            $request->is_dispatch = 2;
            $request->save();
        
            foreach ($request->jobcardProduct as $jobcardProduct) {

                if($request->transfer_type == 2){
                $ServicecenterStock = ServiceCenterProductStock::where('product_id',$jobcardProduct->product_id)->first();
                
                $quantity = $ServicecenterStock->total_quantity;
                $purchased_quantity = $ServicecenterStock->purchased_quantity;
                $remaining = $ServicecenterStock->remaining;
                
                $erptotal = $remaining -  $jobcardProduct->quantity;
                
                $ServicecenterStock->purchased_quantity = $jobcardProduct->quantity + $ServicecenterStock->purchased_quantity;
                $ServicecenterStock->remaining = $erptotal;
                $ServicecenterStock->save();

                $adminstock = AdminProductStock::where('product_id',$jobcardProduct->product_id)->first();
                $adminquantity = $adminstock->total_quantity;
                $remaining = $adminstock->remaining;
                        $adminstock->purchased_quantity =  $adminstock->purchased_quantity - $jobcardProduct->quantity;
                        $adminstock->remaining =  $adminstock->remaining + $jobcardProduct->quantity;
                        $adminstock->save();

                    if($request->product_type == 1){
                        $adminstock->fresh_product = $jobcardProduct->quantity;
                        $adminstock->save();
                    }elseif($request->product_type == 2){
                        $adminstock->damage_product = $jobcardProduct->quantity;
                        $adminstock->save();
                    }

                }else{

                    $erpStock = ErpProductStock::where('product_id',$jobcardProduct->product_id)->first();
           
                    $quantity = $erpStock->total_quantity;
                    $purchased_quantity = $erpStock->purchased_quantity;
                    $remaining = $erpStock->remaining;
        
                    
                    $erpStock->purchased_quantity = $jobcardProduct->quantity + $erpStock->purchased_quantity;
                    $erptotal = $erpStock->total_quantity - $jobcardProduct->quantity;
                    $erpStock->remaining = $erptotal;
                    $erpStock->save();

                    $adminstock = AdminProductStock::where('product_id',$jobcardProduct->product_id)->first();
                    if($adminstock){
                        $adminstock->total_quantity = $adminstock->total_quantity + $jobcardProduct->quantity;
                        $erpStock->purchased_quantity = $jobcardProduct->quantity + $erpStock->purchased_quantity;
                        $adminstock->remaining = $adminstock->remaining + $jobcardProduct->quantity;
                        $adminstock->save();
                    }else{
                        $adminStock = AdminProductStock::create([
                            'product_id' => $jobcardProduct->product_id, 
                            'total_quantity' => $jobcardProduct->quantity,
                            'remaining'  => $jobcardProduct->quantity,
                        ]);
                    }
                }

                foreach ($jobcardProduct->jobcardSerialNumber as $serialNumber) {
                    $serialNumber->status = 0;
                    $serialNumber->is_admin = 1;
                    $serialNumber->save();
                }
            }
        }
        $this->dispatch('swal:toast',['type' => 'success','title'=>'','message'=>'Request Accepted!']);
        return redirect(route('admin.pending.jobcard.stock'));
    }

    public function declineRequest()
    { 
        $id = $this->jobcardProduct_id->id;

        $notification = NotificationLog::with('NotificationMessages','jobcard')->where('is_admin',0)->where('type_id',$id)->where('receiver',1)->latest()->first();
        if($notification){
            $notification->is_admin = 1;
            $notification->save();
        }

        $this->validate([
            'comment' => 'required|string',
        ]);

        $request = Jobcard::with('jobcardProduct.jobcardSerialNumber')->find($id);
        $jobcardProducts = JobCardProduct::where('jobcard_id',$id)->first();
        $serviceCenterId = $request->servicecenter_id;
        if ($request) {
            if($request->transfer_type == 2){
                addNotificationLog('job_card',$id,1,$serviceCenterId,'declined',$serviceCenterId,0,1,6,2,2);
                $request->status = 0;
                $request->is_servicecenter = 1;
                $request->is_admin = 0;
                $request->comment = $this->comment;
                $request->is_dispatch = 3;
                $request->save();
                
                $sids = [];
                foreach ($request->jobcardProduct as $jobcardProduct) {
                    foreach ($jobcardProduct->jobcardSerialNumber as $serialNumber) {
                       $serialNumber->status = 0;
                       $serialNumber->is_servicecenter = 1;
                       $serialNumber->is_admin = 0;
                       $serialNumber->save();
                       $rejectSn = JobcardSerialNumberReject::create([
                            'product_id'    => $jobcardProduct->product_id,
                            'serial_number' => $serialNumber->serial_number,
                            'jobcard_product_id' => $serialNumber->jobcard_product_id,
                            'is_erp'      => 0,
                            'is_admin'        => 0,
                            'is_servicecenter'       => 1,
                            'servicecenter_id'       => $serviceCenterId,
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

            }else{
                addNotificationLog('job_card',$id,1,0,'declined',0,1,1,6,3,1);
                $request->status = 0;
                $request->is_erp = 1;
                $request->is_admin = 0;
                $request->transfer_type = 2;
                $request->comment = $this->comment;
                $request->is_dispatch = 3;
                $request->save();
                $sids = [];
                foreach ($request->jobcardProduct as $jobcardProduct) {
                   
                    foreach ($jobcardProduct->jobcardSerialNumber as $serialNumber) {
                        $rejectSn = JobcardSerialNumberReject::create([
                            'product_id'    => $jobcardProduct->product_id,
                            'serial_number' => $serialNumber->serial_number,
                            'jobcard_product_id' => $serialNumber->jobcard_product_id,
                            'is_erp'      => 1,
                            'is_admin'        => 0,
                            'is_servicecenter'       => $serialNumber->is_servicecenter,
                            'servicecenter_id'       => $serialNumber->servicecenter_id,
                            'is_customer'       => $serialNumber->is_customer,
                            'customer_id'       => $serialNumber->customer_id,
                            'is_fresh'       => $serialNumber->is_fresh,
                            'is_damage'       => $serialNumber->is_damage,
                            'status'       => $serialNumber->status,
                        ]);
                        $sids[] = $rejectSn->id;
                        $serialNumber->delete();
                    }
                }
            }
                $existingSerials = json_decode($jobcardProducts->jobcard_serial_numbers, true) ?? [];
                $existingSerials = []; 
                $jobcardProducts->jobcard_serial_numbers = json_encode($sids);
                $jobcardProducts->save();
        }

        $this->dispatch('swal:toast',['type' => 'success','title'=>'','message'=>'Request Declined!']);
        return redirect(route('admin.pending.jobcard.stock'));
    }
}
