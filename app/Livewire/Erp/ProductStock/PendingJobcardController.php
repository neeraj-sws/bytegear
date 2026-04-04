<?php

namespace App\Livewire\Erp\ProductStock;

use App\Models\{AdminStock,Product,ProductSerial};
use App\Models\AdminProductStock;
use App\Models\ErpProductStock;
use App\Models\Jobcard;
use App\Models\JobCardProduct;
use App\Models\JobcardSerialNumberReject;
use App\Models\NotificationLog;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class PendingJobcardController extends Component
{
    protected $paginationTheme = 'bootstrap';
    use WithPagination;
    public $editId, $serailNumber = [], $showModal = false, $showUploadModal = false;
    public $isEdit = false, $isAdd = false;
    public $tranjectId, $dateOfDispach, $billNoDispach, $currierName, $productstock_id, $image_id, $uploadedImageId, $uniqueId;
    public $transferType_id, $status;
    public $pre_acceptance_file_id;

    public $jobcardProduct_id, $comment;
    public $activeState;
    public $activeCount;
    public $inactiveCount;
    public $search, $productType;
    public $perPage = 10;

    #[Layout('components.layouts.erp')]
    public function render()
    {   
         
        $query = Jobcard::with('jobcardProduct.jobcardSerialNumber', 'preAcceptanceFile')->where('is_erp',2)->where('is_dispatch',0);
        $active = Jobcard::where('transfer_type',1)->where('is_erp',2)->where('is_dispatch',0);
        $inactive = Jobcard::where('transfer_type',2)->where('is_erp',2)->where('is_dispatch',1);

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


        return view('livewire.erp.product_stock.pendingjobcard',compact('productstocks'));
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

    public function resetUploadForm()
    {
        $this->productstock_id = null;
        $this->pre_acceptance_file_id = null;
        $this->showUploadModal = false;
        $this->resetErrorBag();
    }

    public function closeUploadModal()
    {
        $this->resetUploadForm();
    }

    public function openUploadModal($id)
    {
        $jobcard = Jobcard::find($id);

        if (! $jobcard) {
            return;
        }

        $this->productstock_id = $jobcard->id;
        $this->pre_acceptance_file_id = $jobcard->pre_acceptance_file_id;
        $this->showUploadModal = true;
        $this->resetErrorBag();
    }

    public function savePreAcceptanceDocument()
    {
        $this->validate([
            'pre_acceptance_file_id' => 'required|integer',
        ]);

        $jobcard = Jobcard::find($this->productstock_id);

        if (! $jobcard) {
            $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'Job card not found.']);
            return;
        }

        $jobcard->update([
            'pre_acceptance_file_id' => $this->pre_acceptance_file_id,
        ]);

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Document uploaded successfully!']);
        $this->closeUploadModal();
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

        if (! $request || ! $this->ensurePreAcceptanceDocument($request)) {
            return;
        }

        $NotificationData = NotificationLog::with('NotificationMessages','jobcard')->where('is_admin',0)->where('receiver',3)->where('type_id',$id)->latest()->first();
        if($NotificationData){
            $NotificationData->is_erp = 1;
            $NotificationData->save();
        }

        if ($request) {
            addNotificationLog('job_card',$id,0,1,'accept',0,1,1,11,1,1);
            $request->status = 0;
            $request->is_erp = 1;
            $request->is_dispatch = 2;
            $request->save();
        
            foreach ($request->jobcardProduct as $jobcardProduct) {
                foreach ($jobcardProduct->jobcardSerialNumber as $serialNumber) {
                    $serialNumber->status = 0;
                    $serialNumber->is_erp = 1;
                    $serialNumber->save();
                }
            }
        }
        $this->dispatch('swal:toast',['type' => 'success','title'=>'','message'=>'Request Accepted!']);
    
    }

    public function declineRequest()
    {
        
        $id = $this->jobcardProduct_id->id;

        $NotificationData = NotificationLog::with('NotificationMessages','jobcard')->where('is_admin',0)->where('receiver',3)->where('type_id',$id)->latest()->first();
        // echo "<pre>";print_r($request->toArray());die;
        if($NotificationData){
            $NotificationData->is_erp = 1;
            $NotificationData->save();
        }

        $request = Jobcard::with('jobcardProduct.jobcardSerialNumber')->find($id);

        if (! $request || ! $this->ensurePreAcceptanceDocument($request)) {
            return;
        }

        $jobcardProducts = JobCardProduct::where('jobcard_id',$id)->first();

        if ($request) {
            addNotificationLog('job_card',$id,0,1,'declined',0,1,1,12,1,1);
            $request->status = 0;
            $request->is_admin = 1;
            $request->is_erp = 0;
            $request->is_dispatch = 3;
            $request->comment = $this->comment;
            $request->save();
            $sids = [];
            foreach ($request->jobcardProduct as $jobcardProduct) {

                $adminDataStock = AdminProductStock::where('product_id',$jobcardProduct->product_id)->first();
            
                $quantity = $adminDataStock->total_quantity;
                $purchased_quantity = $adminDataStock->purchased_quantity;
                $remaining = $adminDataStock->remaining;
                        
                $erptotal = $remaining -  $jobcardProduct->quantity;
                        
                $adminDataStock->remaining = $erptotal;
                $adminDataStock->purchased_quantity = $jobcardProduct->quantity + $adminDataStock->purchased_quantity;
                $adminDataStock->save();

                $erpStock = ErpProductStock::where('product_id',$jobcardProduct->product_id)->first();

                $adminquantity = $erpStock->total_quantity;
                $remaining = $erpStock->remaining;
            
                // $erpStock->total_quantity =  $erpStock->total_quantity + $jobcardProduct->quantity;
                // $erpStock->remaining =  $erpStock->remaining + $jobcardProduct->quantity;
                // $erpStock->save();
                
                $erpStock->purchased_quantity =  $erpStock->purchased_quantity - $jobcardProduct->quantity;
                $erpStock->remaining =  $erpStock->remaining + $jobcardProduct->quantity;
                $erpStock->save();

                if($request->product_type == 1){
                    $erpStock->fresh_product = $jobcardProduct->quantity;
                    $erpStock->save();
                }elseif($request->product_type == 2){
                    $erpStock->damage_product = $jobcardProduct->quantity;
                    $erpStock->save();
                }


                foreach ($jobcardProduct->jobcardSerialNumber as $serialNumber) {
                    $serialNumber->status = 0;
                    $serialNumber->is_admin = 1;
                    $serialNumber->is_erp = 0;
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
                        'status'       =>  $serialNumber->status,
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
        return redirect(route('erp.pending.jobcard.stock'));
    
    }

    #[On('imageUploaded')]
    public function handleImageUploaded($payload)
    {
        $this->uploadedImageId = $payload['imageId'];
        $this->uniqueId = $payload['uniqueId'];
        $uniq = $payload['uniqueId'];
        $this->$uniq = $this->uploadedImageId;
    }

    private function ensurePreAcceptanceDocument(Jobcard $jobcard): bool
    {
        if ((int) $jobcard->transfer_type !== 2) {
            return true;
        }

        if (! empty($jobcard->pre_acceptance_file_id)) {
            return true;
        }

        $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'Please upload a document before taking action on return products.']);
        return false;
    }
}
