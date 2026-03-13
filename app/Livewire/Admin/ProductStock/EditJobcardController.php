<?php

namespace App\Livewire\Admin\ProductStock;
use Illuminate\Http\Request;
use App\Models\{Product, ProductStockChallan, ProductStockChallanSerial, ServiceCenter};
use App\Models\AdminProductStock;
use App\Models\ErpProductStock;
use App\Models\Jobcard;
use App\Models\JobCardProduct;
use App\Models\JobcardSerialNumber;
use App\Models\JobcardSerialNumberReject;
use App\Models\NotificationLog;
use App\Models\ServiceCenterProductStock;
use App\Models\TransactionDetail;
use Livewire\Attributes\Layout;
use Livewire\Component;

class EditJobcardController extends Component
{
    public $stoa_date,$vertical_mobile,$remark,$date, $serviceCenter,$product_id,$materialCode,$stockWithSerailNumber,$stockWithOutSerailNumber,$unknownSerialQty,$productStock_id,$plant="Indore Hub",$productStockChallan_id,$time;
    public $selectedProducts = [], $selectedSerialNumbers = [], $allocatedQty = [] ,$productStockChallans=[],$services = [],$serailNumber =[],$productSerialNumber=[],$products = [],$productstock;
    public $showModal=false,$isEdit=false,$viewData= false;
    
    public $jobcardProduct_id,$reason,$transaction;
    protected $listeners = ['productstockdelete'];

    #[Layout('components.layouts.adminapp')]
    public function mount($id,$view = null)
    {
        $this->dispatch('livewire:init');
        $this->productStock_id = $id;
        if($view == 1){
            $this->viewData = true;
        }
    }

    #[Layout('components.layouts.erp')]
    public function render()
    {  
        $request = NotificationLog::with('NotificationMessages','jobcard')->where('is_admin',0)->where('type_id',$this->productStock_id)->where('receiver',1)->latest()->first();
        if($request){
            $request->is_admin = 1;
            $request->save();
        }
        $this->productstock = JobCard::with('jobcardProduct')
        ->where('id', $this->productStock_id)
        ->first();
         $this->transaction = TransactionDetail::where('jobcard_id', $this->productStock_id)->first();
        return view('livewire.admin.product_stock.editproductstock');
    }

   
    public function acceptRequest($id)
    { 
       // $id= 1316;
        $request = Jobcard::with('jobcardProduct.jobcardSerialNumber')->find($id);
        
        $servicecenter = $request->servicecenter_id;
        JobCardProduct::where('jobcard_id',$id)->where('jobcard_id', '!=', 0)->update(['is_dispatch' => 1]);
        if($request->transfer_type == 2){
            addNotificationLog('job_card',$id,1,1,'accept',$servicecenter,0,1,9,2,1);
        }else{
            addNotificationLog('job_card',$id,1,0,'accept',0,1,1,5,3,1);
        }

        if ($request) {
            if($request->reciever_type == 9){
                $request->status = 0;
                $request->is_admin = 0;
                 $request->is_supplier = 1;
                  $request->accept_date = date('Y-m-d H:i:s');
                $request->is_dispatch = 2;
                $request->save();
            }elseif($request->reciever_type == 10){
                $request->status = 0;
                $request->is_admin = 1;
                 $request->is_supplier = 0;
                 $request->supplier_id = 0;
                $request->accept_date = date('Y-m-d H:i:s');
                $request->is_dispatch = 2;
                $request->save();
            }else{
                $request->status = 0;
                $request->is_admin = 1;
                $request->is_servicecenter = 0;
                $request->servicecenter_id = 0;
                $request->is_erp = 0;
                $request->accept_date = date('Y-m-d H:i:s');
                $request->is_dispatch = 2;
                $request->save();
            }
            
            
            
       // echo $request->transfer_type;die;
            foreach ($request->jobcardProduct as $jobcardProduct) {

                if($request->transfer_type == 2){ 
                    if($request->reciever_type == 10){
                          JobcardSerialNumber::where('jobcard_product_id',$jobcardProduct->id)->where('is_admin',2)->where('is_supplier',3)->update(['is_admin'=>1,'is_supplier' => 0,'supplier_id'=>0]);
                     }else{
                       JobcardSerialNumber::where('jobcard_product_id',$jobcardProduct->id)->where('is_servicecenter',1)->update(['is_servicecenter' => 0,'servicecenter_id' => 0]);
               
                    }

                }else{ 
                     if($request->reciever_type == 9){ 
                          JobcardSerialNumber::where('jobcard_product_id',$jobcardProduct->id)->where('is_supplier',2)->where('is_admin',3)->update(['is_supplier'=>1,'is_admin' => 0]);
                     }else{     
                            foreach ($jobcardProduct->jobcardSerialNumber as $serialNumber) {
                                $serialNumber->status = 0;
                                $serialNumber->is_erp = 0;
                                $serialNumber->save();
                            }
                     }
                }
                
                if (!in_array($request->reciever_type, [9, 10])) {
                    foreach ($jobcardProduct->jobcardSerialNumber as $serialNumber) {
                        $serialNumber->status = 0;
                        $serialNumber->is_admin = 1;
                        $serialNumber->is_erp = 0;
                        $serialNumber->is_servicecenter = 0;
                        $serialNumber->servicecenter_id = 0;
                        $serialNumber->save();
                    }
                }
            }
        }
        $this->dispatch('swal:toast',['type' => 'success','title'=>'','message'=>'Request Accepted!']);
        return redirect(route('admin.Intransit.jobcard.history'));
    }

    public function addComment($id)
    {   
        $this->jobcardProduct_id = Jobcard::where('id',$id)->first();
        //echo "<pre>";print_r($this->jobcardProduct_id->toArray());die;
        $this->isEdit = false; 
        $this->showModal = true; 
    }
    
     public function declineRequest()
    { 

        $id = $this->jobcardProduct_id->id;
        // $this->validate([
        //     'reason' => 'required|string',
        // ]);
         $this->validate([
            'reason' => 'required|string',
        ]);

        $request = Jobcard::with('jobcardProduct.jobcardSerialNumber')->find($id);
        $jobcardProducts = JobCardProduct::where('jobcard_id',$id)->first();
        
        
        $serviceCenterId = $request->servicecenter_id;
        if ($request) {
            if($request->transfer_type == 2){
                addNotificationLog('job_card',$id,1,$serviceCenterId,'declined',$serviceCenterId,0,1,6,2,2);
                
                if($request->reciever_type == 10){
                     $request->status = 0;
                    $request->is_supplier = 1;
                    $request->is_admin = 0;
                    $request->comment = $this->reason;
                    $request->is_dispatch = 3;
                     $request->decline_date = date('Y-m-d H:i:s');
                    $request->save();
                    $sids = [];
                    foreach ($request->jobcardProduct as $jobcardProduct) {
                        foreach ($jobcardProduct->jobcardSerialNumber as $serialNumber) {
                            if($request->reciever_type == 10 AND $request->product_type == 1){
                                
                             $serialNumber->is_admin = 0;
                             $serialNumber->is_garbage = 1;  
                             $serialNumber->save();
                            
                             JobcardSerialNumber::where('replaced_id',$serialNumber->id)->where('is_damage',1)->where('is_supplier',1)->update(['is_replaced'=>0,'replaced_id' => 0]);
                                
                            }else{
                             JobcardSerialNumber::where('jobcard_product_id',$jobcardProduct->id)->where('is_admin',2)->where('is_supplier',3)->update(['is_supplier'=>1,'is_admin'=>0,'is_rejected'=>0,'status'=>0]);
                            }
                           
                            $rejectSn = JobcardSerialNumberReject::create([
                                'product_id'    => $jobcardProduct->product_id,
                                'serial_number' => $serialNumber->serial_number,
                                'jobcard_product_id' => $serialNumber->jobcard_product_id,
                                'is_supplier'      => 0,
                                'is_admin'        => 1,
                                'is_servicecenter'  => $serialNumber->is_servicecenter,
                                'servicecenter_id'  => 0,
                                'is_customer'   => $serialNumber->is_customer,
                                'customer_id' => $serialNumber->customer_id,
                                'is_fresh'  => $serialNumber->is_fresh,
                                'is_damage'  => $serialNumber->is_damage,
                                'status'  => $serialNumber->status,
                                'is_supplier'  => $serialNumber->is_supplier,
                                'supplier_id'  => $serialNumber->supplier_id,
                            ]);
                            $sids[] = $rejectSn->id;
                        }
                    }
                 }else{
                $request->status = 0;
                $request->is_servicecenter = 1;
                $request->is_admin = 0;
                $request->comment = $this->reason;
                $request->is_dispatch = 3;
                 $request->decline_date = date('Y-m-d H:i:s');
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
                 }

            }else{
                addNotificationLog('job_card',$id,1,0,'declined',0,1,1,6,3,1);
                 if($request->reciever_type == 9){
                     $request->status = 0;
                    $request->is_supplier = 0;
                    $request->is_admin = 1;
                    $request->comment = $this->reason;
                    $request->is_dispatch = 3;
                     $request->decline_date = date('Y-m-d H:i:s');
                    $request->save();
                    $sids = [];
                    foreach ($request->jobcardProduct as $jobcardProduct) {
                        foreach ($jobcardProduct->jobcardSerialNumber as $serialNumber) {
                             JobcardSerialNumber::where('jobcard_product_id',$jobcardProduct->id)->where('is_supplier',2)->where('is_admin',1)->update(['is_supplier'=>0]);
                            $rejectSn = JobcardSerialNumberReject::create([
                                'product_id'    => $jobcardProduct->product_id,
                                'serial_number' => $serialNumber->serial_number,
                                'jobcard_product_id' => $serialNumber->jobcard_product_id,
                                'is_supplier'      => 0,
                                'is_admin'        => 1,
                                'is_servicecenter'  => $serialNumber->is_servicecenter,
                                'servicecenter_id'  => 0,
                                'is_customer'   => $serialNumber->is_customer,
                                'customer_id' => $serialNumber->customer_id,
                                'is_fresh'  => $serialNumber->is_fresh,
                                'is_damage'  => $serialNumber->is_damage,
                                'status'  => $serialNumber->status,
                                'is_supplier'  => $serialNumber->is_supplier,
                                'supplier_id'  => $serialNumber->supplier_id,
                            ]);
                            $sids[] = $rejectSn->id;
                            $serialNumber->is_supplier = 0;
                            $serialNumber->is_admin = 1;
                            $serialNumber->status = 0;
                            $serialNumber->save();
                            // $serialNumber->delete();
                        }
                    }
                 }else{
                    $request->status = 0;
                    $request->is_erp = 1;
                    $request->is_admin = 0;
                    $request->comment = $this->reason;
                    $request->is_dispatch = 3;
                     $request->decline_date = date('Y-m-d H:i:s');
                    $request->save();
                    $sids = [];
                    foreach ($request->jobcardProduct as $jobcardProduct) {
                        foreach ($jobcardProduct->jobcardSerialNumber as $serialNumber) {
    
                            $rejectSn = JobcardSerialNumberReject::create([
                                'product_id'    => $jobcardProduct->product_id,
                                'serial_number' => $serialNumber->serial_number,
                                'jobcard_product_id' => $serialNumber->jobcard_product_id,
                                'is_erp'      => 0,
                                'is_admin'        => 0,
                                'is_servicecenter'  => $serialNumber->is_servicecenter,
                                'servicecenter_id'  => $serviceCenterId,
                                'is_customer'   => $serialNumber->is_customer,
                                'customer_id' => $serialNumber->customer_id,
                                'is_fresh'  => $serialNumber->is_fresh,
                                'is_damage'  => $serialNumber->is_damage,
                                'status'  => $serialNumber->status,
                            ]);
                            $sids[] = $rejectSn->id;
                            $serialNumber->is_erp = 1;
                            $serialNumber->is_admin = 0;
                            $serialNumber->status = 0;
                            $serialNumber->save();
                            // $serialNumber->delete();
                        }
                    }
                 }
            }
                $existingSerials = json_decode($jobcardProducts->jobcard_serial_numbers, true) ?? [];
                $existingSerials = []; 
                $jobcardProducts->jobcard_serial_numbers = json_encode($sids);
                $jobcardProducts->is_dispatch = 3;
                $jobcardProducts->save();
        }

        $this->dispatch('swal:toast',['type' => 'success','title'=>'','message'=>'Request Declined!']);
        return redirect(route('admin.Intransit.jobcard.history'));
   
    }
   

}
