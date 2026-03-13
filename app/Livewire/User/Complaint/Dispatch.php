<?php

namespace App\Livewire\User\Complaint;

use App\Models\Complaint;
use App\Models\Jobcard;
use App\Models\JobCardProduct;
use App\Models\JobcardSerialNumber;
use App\Models\Product;
use App\Models\ServiceCenterProductStock;
use App\Models\TransactionDetail;
use App\Models\UploadImage;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;

class Dispatch extends Component
{
    use WithFileUploads;

    public $showModal=false;   
    public $tranjectId,$dateOfDispach,$billNoDispach,$currierName,$dispatch_img,$complaint_id; 
    public $uploadedImageId,$uniqueId;
    public $iconName, $icon_id,$icon,$iconImage=[];
    protected $listeners = ['openDispatch' => 'showModel'];

    public function mount(){
        $this->iconName = '';
        $this->iconImage = '';
    }

    public function render()
    {
        $complaints = Complaint::where('service_center_id', Auth::guard('web')->user()->id)->where('status', 1)->where('dispatch_status', 0)->paginate(10);
        return view('livewire.user.complaint.dispatch',compact('complaints'));
    }

    public function showModel($id)
    {
       
        $this->resetErrorBag();
        $this->complaint_id = $id;
        $this->showModal = true;
    }

    public function store()
    {
        
        $userId = Auth::guard('web')->user()->id;
        $complaint = Complaint::find($this->complaint_id);
        $this->validate([
            'tranjectId'=>'required',
            'dateOfDispach'=>'required',
            'billNoDispach'=>'required',
            'currierName'=>'required',
        ]);

        if($complaint){
            $complaint->tranjectId = $this->tranjectId;
            $complaint->dateOfDispach = $this->dateOfDispach;
            $complaint->billNoDispach = $this->billNoDispach;
            $complaint->currierName = $this->currierName;
            $complaint->dispatch_img =$this->icon->id ?? 0;
            $complaint->dispatch_status =1;
            $complaint->save();
            $freshJobCard =  Jobcard::find($complaint->jobcard_id);
            $sn = TransactionDetail::create([
                'tranjectId' =>$this->tranjectId,
                'dateOfDispach' =>$this->dateOfDispach,
                'billNoDispach' =>$this->billNoDispach,
                'currierName' =>$this->currierName,
                'file_id' =>$this->icon->id ?? 0,
                'jobcard_id' => $freshJobCard->id,
                'status' => 1,
            ]);
            $freshJobCardProduct = JobCardProduct::where('jobcard_id',$freshJobCard->id)->first();
            $freshJobCardProduct->is_dispatch = 1;
            $freshJobCardProduct->save();
            $freshJobcardSerialNumber = JobcardSerialNumber::where('jobcard_product_id',$freshJobCardProduct->id)->get();
            foreach($freshJobcardSerialNumber as $serial){
                $serial->is_customer = 1;
                $serial->is_servicecenter =0;
                $serial->servicecenter_id =0;
                $serial->save();
            }
            $freshJobCard->update([
                'dispatch_id' => $sn->id,
                'is_dispatch' =>2,
                'is_customer' =>1,
            ]);
            invoiceServiceCenterToCustomer($freshJobCard->id);

            $damageJobCard = Jobcard::where('complaint_id',$complaint->id)->first();
            $damageJobCardProduct = JobCardProduct::where('jobcard_id',$damageJobCard->id)->first();
            $productData = Product::where('id',$damageJobCardProduct->product_id)->first();
            $uniqueCode = generateSequentialPO('Jobcard','jobcard_unicode','ASC');
            $jobcard = Jobcard::create([
                'date' =>date('Y-m-d'),
                'from' => $complaint->searchCustomer,
                'to' =>$userId,
                'reciever_type' =>6,
                'transfer_type' =>2,
                'is_accept' => 0,
                'product_type' =>2,
                'status' => 0,
                'remark' =>'Damaged Product of Complaint number '.$complaint->complain_code.'',
                'jobcard_unicode' => $uniqueCode,
                'is_servicecenter' =>1,
                'servicecenter_id' =>$userId,
                'is_dispatch' => 2,
                'dispatch_id'=>$damageJobCard->dispatch_id,
                 'complaint_id'=>$complaint->id
            ]);

            $JobCardProduct  =  JobCardProduct::create([
                'product_id' => $productData->id, 
                'quantity' => $damageJobCardProduct->quantity,
                'time'=>time(),
                'price' => $productData->price,
                'tax'=> $productData->tex,
                'commission'=> $productData->commission ?? 0,
                'is_id' => $userId,
                'reciever_type' =>6,
                'jobcard_id' =>$jobcard->id,
                'is_id' =>$userId,
                'is_dispatch' =>1,
            ]);
        
        $existingRecord = JobcardSerialNumber::where('jobcard_product_id', $damageJobCardProduct->id)->get();
        $sids = [];
        foreach($existingRecord as $serial){
            $sids[] = $serial->id;
            $serial->update([
                'jobcard_product_id' => $JobCardProduct->id,
                'is_customer' =>0,
                'customer_id' =>0,
                'is_fresh' =>0,
                'is_damage' =>1,
                'is_servicecenter' =>1,
                'servicecenter_id' =>$userId,
                
            ]);
          }
         
          $JobCardProduct->jobcard_serial_numbers = json_encode($sids);
          $JobCardProduct->save();
          invoiceCustomerToServiceCenter($jobcard->id);

           $serviceCenterProductStock = ServiceCenterProductStock::where('product_id',$productData->id)->where('servicecenter_id',$userId)->first();
          
           if ($serviceCenterProductStock) {
            $serviceCenterProductStock->fresh_product -= $damageJobCardProduct->quantity;
            $serviceCenterProductStock->damage_product += $damageJobCardProduct->quantity;
            $serviceCenterProductStock->purchased_quantity += $damageJobCardProduct->quantity;
            $serviceCenterProductStock->purchased_quantity += $damageJobCardProduct->quantity;
            $serviceCenterProductStock->save();
        } else {
            // Agar record nahi mila to error ya fallback
            $this->dispatch('swal:toast', [
                'type' => 'error',
                'message' => 'Stock record not found for this product in your service center!'
            ]);
            return;
        }
        
           

            $this->tranjectId ='';
            $this->dateOfDispach ='';
            $this->billNoDispach ='';
            $this->currierName ='';
            $this->dispatch_img ='';
            $this->resetErrorBag();
            $this->showModal = false;
            // return $this->dispatch('swal:toast', ['type' => 'success', 'message' => 'Dispatch Details Added Successfully!']);
             $this->dispatch('refreshParent');
        }else{
            $this->showModal = false;
            return $this->dispatch('swal:toast', ['type' => 'error', 'message' => 'Complaint Does Not Match']);
        }
        
       
    }

    #[On('imageUploaded')]
    public function handleImageUploaded($payload)
    {
        $this->uploadedImageId = $payload['imageId'];
        $this->uniqueId = $payload['uniqueId'];
        $uniq = $payload['uniqueId'];

        $this->$uniq = $this->uploadedImageId;
    }

    public function iconImage() {
        return $this->belongsTo(UploadImage::class, 'icon');
    } 

    public function updatedIcon()
    {
        
        $this->validate([
            'icon' => ['required'], // 1MB Max
        ]);
            
         if (!empty($this->icon)) {
              $this->iconName = $this->icon->store("transaction_image", "public_root");
              $uploadid = UploadImage::create([
                "file" => $this->iconName,
            ]);
            $this->icon = $uploadid;
           // echo $this->icon->file; die;
         } 
    
        $this->dispatch('swal:toast', ['type' => 'success', 'title' => 'Service icon uploaded',]); 
    }

}
