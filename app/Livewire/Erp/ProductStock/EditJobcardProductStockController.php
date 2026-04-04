<?php

namespace App\Livewire\Erp\ProductStock;

use App\Models\{Product, ProductStockChallan, ProductStockChallanSerial, ServiceCenter};
use App\Models\AdminProductStock;
use App\Models\ErpProductStock;
use App\Models\Jobcard;
use App\Models\JobCardProduct;
use App\Models\JobcardSerialNumber;
use App\Models\JobcardSerialNumberReject;
use App\Models\NotificationLog;
use App\Models\TransactionDetail;
use Livewire\Attributes\Layout;
use Livewire\Component;
use App\Models\UploadImage;
use Livewire\WithFileUploads;

class EditJobcardProductStockController extends Component
{
    use WithFileUploads;

    public $stoa_date, $vertical_mobile, $remark, $date, $serviceCenter, $product_id, $materialCode, $stockWithSerailNumber, $stockWithOutSerailNumber, $unknownSerialQty, $productStock_id, $plant = 'Indore Hub', $productStockChallan_id, $time;
    public $selectedProducts = [], $selectedSerialNumbers = [], $allocatedQty = [], $productStockChallans = [], $services = [], $serailNumber = [], $productSerialNumber = [], $products = [], $productstock;
    public $showModal = false, $showUploadModal = false, $isEdit = false, $viewData = false;

    public $jobcardProduct_id, $reason, $transaction;
    public $pre_acceptance_file_id, $uploadedImageId, $uniqueId;
    public $icon, $iconName, $icon_id;
    protected $listeners = ['productstockdelete'];

    protected $rules = [
        'remark' => 'required|string',
        'plant' => 'required',
        'date' => 'required|date',
        // 'serviceCenter' => 'required',
        // 'selectedProducts' => 'required|array|min:1',
    ];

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
        $request = NotificationLog::with('NotificationMessages','jobcard')->where('is_admin',0)->where('receiver',3)->where('type_id',$this->productStock_id)->latest()->first();
        if($request){
            $request->is_erp = 1;
            $request->save();
        }

         $this->productstock = Jobcard::with('jobcardProduct.product', 'preAcceptanceFile')->where('id', $this->productStock_id)->first();
         $this->transaction = TransactionDetail::where('jobcard_id', $this->productStock_id)->first();

        return view('livewire.erp.product_stock.editproductstock');
    }

    public function addComment($id)
    {   
        $this->jobcardProduct_id = Jobcard::where('id',$id)->first();
        //echo "<pre>";print_r($this->jobcardProduct_id->toArray());die;
        $this->isEdit = false; 
        $this->showModal = true; 
    }

    public function openUploadModal($id)
    {
        $jobcard = Jobcard::find($id);

        if (! $jobcard) {
            return;
        }

        $this->productStock_id = $jobcard->id;
        $this->pre_acceptance_file_id = $jobcard->pre_acceptance_file_id;
        $this->icon = null;
        $this->icon_id = $jobcard->pre_acceptance_file_id;
        $this->iconName = $jobcard->preAcceptanceFile->file ?? '';
        $this->showUploadModal = true;
        $this->resetErrorBag();
    }

    public function closeUploadModal()
    {
        $this->pre_acceptance_file_id = null;
        $this->icon = null;
        $this->iconName = '';
        $this->icon_id = null;
        $this->showUploadModal = false;
        $this->resetErrorBag();
    }

    public function savePreAcceptanceDocument()
    {
        $this->validate([
            'icon_id' => 'required|integer',
        ]);

        $jobcard = Jobcard::find($this->productStock_id);

        if (! $jobcard) {
            $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'Job card not found.']);
            return;
        }

        $jobcard->update([
            'pre_acceptance_file_id' => $this->icon_id,
        ]);

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Document uploaded successfully!']);
        $this->closeUploadModal();
    }

    public function updatedIcon()
    {
        $this->validate([
            'icon' => 'required|file|mimes:jpg,jpeg,png,webp,pdf,doc,docx|max:2048',
        ]);

        if (! empty($this->icon)) {
            $this->iconName = $this->icon->store('transaction_image', 'public_root');
            $uploadid = UploadImage::create([
                'file' => $this->iconName,
            ]);
            $this->iconName = $uploadid->file;
            $this->icon_id = $uploadid->id;
            $this->pre_acceptance_file_id = $uploadid->id;
        }

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => 'Transaction details image uploaded']);
    }

    public function acceptRequest($id)
    {
        $request = Jobcard::with('jobcardProduct.jobcardSerialNumber')->find($id);

        if (! $request || ! $this->ensurePreAcceptanceDocument($request)) {
            return;
        }

        JobCardProduct::where('jobcard_id', $id)->where('jobcard_id', '!=', 0)->update(['is_dispatch' => 1]);
        addNotificationLog('job_card', $id, 0, 1, 'accept', 0, 1, 1, 11, 1, 1);
        $request->status = 0;
        $request->is_erp = 1;
        $request->is_dispatch = 2;
        $request->accept_date = date('Y-m-d H:i:s');
        $request->save();

        foreach ($request->jobcardProduct as $jobcardProduct) {
            foreach ($jobcardProduct->jobcardSerialNumber as $serialNumber) {
                $serialNumber->status = 0;
                $serialNumber->is_erp = 1;
                $serialNumber->is_admin = 0;
                $serialNumber->save();
            }
        }

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Request Accepted!']);
        return redirect(route('erp.Intransit.jobcard.history'));
    }

   public function declineRequest()
    {

        $this->validate([
            'reason' => 'required|string',
        ]);
        
        $id = $this->jobcardProduct_id->id;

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
            $request->comment = $this->reason;
            $request->is_dispatch = 3;
             $request->decline_date = date('Y-m-d H:i:s');
            $request->save();
            $sids = [];
            foreach ($request->jobcardProduct as $jobcardProduct) {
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
        return redirect(route('erp.Intransit.jobcard.history'));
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
