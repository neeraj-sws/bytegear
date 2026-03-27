<?php

namespace App\Livewire\Admin\ProductStock;

use App\Helpers\FileUploadHelper;
use App\Models\Admin;
use App\Models\AdminProductStock;
use App\Models\Jobcard;
use App\Models\Product;
use App\Models\JobcardSerialNumber;
use App\Models\JobCardProduct;
use App\Models\ServiceCenter;
use App\Models\Supplier;
use App\Models\ErpProductStock;
use App\Models\ServiceCenterProductStock;
use DB;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Http\Request;
use App\Imports\ProductStockImport;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\Exception;
use Illuminate\Support\Facades\Auth;
use App\Models\Setting;
use Illuminate\Support\Facades\Log;

class AddJobcardController extends Component
{

    public $stoa_date,$vertical_mobile,$remark,$date, $serviceCenter,$product_id,$materialCode,$stockWithSerailNumber,$stockWithOutSerailNumber,$unknownSerialQty,$productStock_id,$plant="Indore Hub",$productStockChallan_id,$time,$quantity,$file,$admin_id,$servicecenter_id,$supplier_id,$transfertype_id,$transfer_type;
    
    public $selectedProducts = [], $selectedSerialNumbers = [], $allocatedQty = [] ,$productStocks=[],$services = [],$suppliers = [],$serailNumber =[],$productSerialNumber=[],$products = [],$admins=[];
    
    public $showModal=false,$isEdit=false,$showServiceCenter = false;

    public $product_type,$send_type;
    public $unknownsSerialNumber,$maxQuantity,$quantity_data,$user_id,$is_disable,$is_product_type,$is_send_disable,$is_send_type,$is_show = 0,$productStocksdata,$productIdss;
     public $tags;
     public $setting,$type = 'manual';
    protected $listeners = ['productstockdelete','productSelected' => 'selectData'];

    use WithFileUploads;

    protected function rules()
    {
        $rules = [
        //  'remark' => 'required|string',
         'date' => 'required|date',
         'transfertype_id' => 'required',
        ];

        if ($this->transfertype_id == '1') {
            if ($this->send_type == '1') {
                $rules['servicecenter_id'] = 'required';
            }elseif($this->send_type == '2'){
                $rules['supplier_id'] = 'required';
            }
            
        } elseif ($this->transfertype_id == '2') {
            $rules['product_type'] = 'required';
        }

        return $rules;
    }
    public function mount($type,$editId = null)
    {
       
       $this->dispatch('livewire:init');
       $this->time = time().'-'.mt_rand(100000, 999999);
       $this->setting  =  Setting::where('meta_key','quantity')->first();
       $this->productStocks = collect(); 
       $this->user_id=Auth::guard('admin')->user()->id;
    }
    
    #[Layout('components.layouts.adminapp')]
    public function render()
    {   
        $reciever_type=1;
        if($this->transfertype_id == 1){
            if($this->send_type == 1){
                $reciever_type=2;
            }
            if($this->send_type == 2){
                $reciever_type=9;
            }
        }
         if($this->transfertype_id == 2){
              $reciever_type=4;
         }
        
        $this->productStocks = JobCardProduct::with('Product.jobcardProductSn')
        ->where('time',$this->time)->where('reciever_type',$reciever_type)->whereNotNull('jobcard_serial_numbers')
        ->get();
        
         $this->productIdss = JobCardProduct::with('Product.jobcardProductSn')
        ->where('time',$this->time)->where('reciever_type',$reciever_type)->whereNotNull('jobcard_serial_numbers')
        ->pluck('product_id')->toArray();
        
      
    
          $counts = $this->productStocks->count();
       
        if ($counts > 0) {  
            $this->is_show = 1;
        } else {
            $this->is_show = 0;
        }
       
        $this->admins = Admin::get();
        $this->services = ServiceCenter::where('status',2)->where('login_on',1)->get();
        $this->suppliers = Supplier::where('status',1)->get();
        $this->date = date('Y-m-d');
        return view('livewire.admin.product_stock.addproductstock');
    }

    public function addItems(){
      
        $is_reject_check=0;
        if($this->transfertype_id == 1){
            if($this->send_type == 1){
                $column = 'is_fresh';
            }elseif($this->send_type == 2){
                $column = 'is_damage';
                 $is_reject_check=1;
            }
        }elseif($this->transfertype_id == 2){
            $column = $this->product_type == 2 ? 'is_damage' : 'is_fresh';
        }
        
    
       $query = JobcardSerialNumber::with('product')
        ->whereNotIn('product_id',$this->productIdss)
        ->where('is_admin',1)->where('is_garbage',0)
        ->where($column,1); 
        
        if( $is_reject_check == 1){
            $query->where('is_rejected',0); 
        }
        
         $this->products = $query->groupBy('product_id')->get();
     //   echo "<pre>";print_r($this->products->toArray());die;
        $this->isEdit = false; 
        $this->showModal = true;
        $this->type = "manual";
    }
    

    public function sendOrReturn(){
        $this->products = Product::get();
        $this->isEdit = false; 
        $this->showModal = true;
    }

   


    public function selectData($id)
    {
        $product= Product::find($id);
        $this->materialCode = $product->hsn_number;
        $this->stockWithSerailNumber = $product->getCountOfSerialNumbers() ?? 0;
       
    }

    public function updatedProductId($id)
    {
        $this->product_id = $id;
        $product = Product::find($id);
        if ($product) {
            $this->materialCode = $product->hsn_number;
            $this->unknownsSerialNumber = $product->unknown_serial_number;           
        
        if($this->is_product_type == 1){
              $this->maxQuantity = JobcardSerialNumber::where('product_id',$this->product_id)->where('is_admin',1)->where('is_fresh',1)->where('is_garbage',0)->count();
         }else{
              $this->maxQuantity =  JobcardSerialNumber::where('product_id',$this->product_id)->where('is_admin',1)->where('is_damage',1)->where('is_garbage',0)->count();
         }

            $this->serailNumber = [];
            $this->quantity = 0;
            $this->productSerialNumber = [];
            if ($this->unknownsSerialNumber == 0) {
                $column = 'is_fresh';
                $is_reject_check = 0;
                if($this->transfertype_id == 1){
                    if($this->send_type == 1){
                        $column = 'is_fresh';
                    }elseif($this->send_type == 2){
                        $column = 'is_damage';
                        $is_reject_check = 1;
                    }
                }elseif($this->transfertype_id == 2){
                    $column = $this->product_type == 2 ? 'is_damage' : 'is_fresh';
                }

                // Exclude serials already added in current session for this product
                $alreadyUsedIds = JobCardProduct::where('time', $this->time)
                    ->where('product_id', $this->product_id)
                    ->pluck('id');
                $excludeSerialIds = JobcardSerialNumber::whereIn('jobcard_product_id', $alreadyUsedIds)
                    ->pluck('id')->toArray();

                $query = JobcardSerialNumber::where('is_unknown_serailnumber', 0)
                    ->where('product_id', $this->product_id)
                    ->where('is_admin', 1)->where('is_garbage', 0)
                    ->where($column, 1)
                    ->whereNotIn('id', $excludeSerialIds);
                if($is_reject_check == 1){
                    $query->where('is_rejected', 0);
                }
                $this->productSerialNumber = $query->get();
            }
        }
        
    }

    public function updatedSerailNumber($value)
    {
        if($this->type == 'dropdown') {
            $this->quantity = is_array($this->serailNumber) ? count($this->serailNumber) : 0;
        }
    }
    public function updatedServicecenterId($value)
    {
        $this->is_disable=1;
        $this->is_product_type=1;
    }
    
    public function updatedSupplierId($value)
    {
        $this->is_disable=1;
        $this->is_product_type=1;
    }
    
    public function updatedProductType($value)
    {
       $this->is_disable = $this->is_product_type = 0;
        if(!empty($value)){
            $this->is_disable=1;
            $this->is_product_type=1;
        }
        
    }
    
    public function updatedSendType($value)
    {
       $this->supplier_id = $this->servicecenter_id = '';
       $this->is_send_disable = $this->is_send_type = 0;
       $this->product_type = '';
        if(!empty($value)){
            $this->is_send_disable=1;
            $this->is_send_type=1;
            $this->product_type=2;
        }
        
    }
      public function updatedTransferType($value)
    {
        $this->product_type = '';
    }

    public function storeSerialNumber()
{ 
    // ---------------------------
    // STEP 1: Validation Rules
    // ---------------------------
    $validations = [
        'product_id' => 'required',
        'quantity' => 'required',
    ];
    
    // Agar unknown serial number 0 hai to user ko excel ya manual serial numbers dene honge
    if ($this->unknownsSerialNumber == 0) {
        if($this->type == 'excel'){
            $validations['file'] = 'required|mimes:xlsx,xls';
        } elseif($this->type == 'dropdown') {
            $validations['serailNumber'] = 'required|array|min:1';
        } else {
            $validations['tags'] = 'required|string';
        }
    }
  
    // ---------------------------
    if ($this->unknownsSerialNumber == 0 && $this->type == 'dropdown') {
        $this->quantity = is_array($this->serailNumber) ? count($this->serailNumber) : 0;
        if ($this->quantity == 0) {
            $this->dispatch('swal:toast', ['type' => 'error', 'message' => 'Please select stock serial numbers.' ]);
            return; 
        }
    }

    // STEP 2: Run validation before creating any DB records
    // ---------------------------
    $this->validate($validations);

    // STEP 3: Fetch available serials for quantity validation
    // ---------------------------
    $unknownsSerialNumber = JobcardSerialNumber::where('product_id',$this->product_id)
        ->where('is_admin',1)->where('is_garbage',0)->get();

    // ---------------------------
    // STEP 4: Validate quantity based on transfer type
    // ---------------------------
    if($this->transfertype_id == 1){
        if($this->send_type == 1){
            // Fresh transfer
            if($this->quantity > $unknownsSerialNumber->where('is_fresh',1)->count() || $this->quantity == 0){
                $message = "The quantity must be equal to " . $unknownsSerialNumber->where('is_fresh',1)->count() . ".";
                $this->dispatch('swal:toast', ['type' => 'error', 'message' => $message]);
                return;
            }
        }elseif($this->send_type == 2){
            if($this->quantity > $unknownsSerialNumber->where('is_damage',1)->where('is_rejected',0)->count() || $this->quantity == 0){
                $message = "The quantity must be equal to " . $unknownsSerialNumber->where('is_damage',1)->where('is_rejected',0)->count() . ".";
                $this->dispatch('swal:toast', ['type' => 'error', 'message' => $message]);
                return;
            }
        }
    } elseif($this->transfertype_id == 2){
        // ERP transfer
        if($this->product_type == 1){
            if($this->quantity > $unknownsSerialNumber->where('is_fresh',1)->count() || $this->quantity == 0){
                $message = "The quantity must be equal to " . $unknownsSerialNumber->where('is_fresh',1)->count() . ".";
                $this->dispatch('swal:toast', ['type' => 'error', 'message' => $message]);
                return;
            }
        } elseif($this->product_type == 2){
            if($this->quantity > $unknownsSerialNumber->where('is_damage',1)->count() || $this->quantity == 0){
                $message = "The quantity must be equal to " . $unknownsSerialNumber->where('is_damage',1)->count() . ".";
                $this->dispatch('swal:toast', ['type' => 'error', 'message' => $message]);
                return;
            }
        }
    }

    // ---------------------------------------------------
    // STEP 5: Create JobCardProduct entry
    // ---------------------------------------------------
    $productData = Product::where('id',$this->product_id)->first();

    $reciever_type = 1;
    if($this->transfertype_id == 1){
        if($this->send_type == 1){
            $reciever_type = 2;
        }
        if($this->send_type == 2){
            $reciever_type = 9;
        }
    }
    if($this->transfertype_id == 2){
        $reciever_type = 4;
    }

    $product_stock_id = JobCardProduct::create([
        'product_id'  => $this->product_id,
        'quantity'    => $this->quantity,
        'time'        => $this->time,
        'price'       => $productData->price,
        'tax'         => $productData->tex,
        'commission'  => $productData->commission ?? 0,
        'is_id'       => $this->user_id,
        'reciever_type' => $reciever_type,
        'is_damage'   => $this->is_product_type == 1 ? 0 : 1,
    ]);

    $sids = [];

    // ---------------------------------------------------
    // STEP 5: Handle case when unknown serial number = 0
    // ---------------------------------------------------
    if($this->unknownsSerialNumber == 0){
        
        if($this->type == 'dropdown'){
            $selectedIds = is_array($this->serailNumber) ? array_values(array_unique(array_map('intval', $this->serailNumber))) : [];
            $count = count($selectedIds);
            if ($count !== (int) $this->quantity) {
                $this->dispatch('swal:toast', ['type' => 'error', 'message' => 'Quantity is not match.' ]);
                return;
            }

            $column = 'is_fresh';
            $is_reject_check = 0;
            if($this->transfertype_id == 1){
                if($this->send_type == 1){
                    $column = 'is_fresh';
                }elseif($this->send_type == 2){
                    $column = 'is_damage';
                    $is_reject_check = 1;
                }
            } elseif($this->transfertype_id == 2){
                $column = $this->product_type == 2 ? 'is_damage' : 'is_fresh';
            }

            $query = JobcardSerialNumber::where('is_unknown_serailnumber',0)
                ->where('product_id',$this->product_id)
                ->where('is_admin',1)->where('is_garbage',0)
                ->whereIn('id',$selectedIds)
                ->where($column,1);
            if($is_reject_check == 1){
                $query->where('is_rejected',0);
            }
            $adminSerialNumber = $query->get();
            if($adminSerialNumber->count() != $count){
                $this->dispatch('swal:toast', ['type' => 'error', 'message' => 'Serial number not matched' ]);
                return;
            }

            foreach ($adminSerialNumber as $record) {
                $sids[] = $record->id;
                $record->update(['jobcard_product_id' => $product_stock_id->id]);
            }
        } else {
        $serialNumbers = [];
        $duplicates = [];

        // ---------------------------
        // 5A: Collect serial numbers
        // ---------------------------
        if($this->type == 'excel'){
            // Excel import
            $spreadsheet = IOFactory::load($this->file->getRealPath());
            $sheet = $spreadsheet->getActiveSheet();
            $highestRow = $sheet->getHighestDataRow();
            for ($row = 2; $row <= $highestRow; $row++) {
                $serialNumber = trim($sheet->getCell('A' . $row)->getValue());
                if ($serialNumber) {
                    if (in_array($serialNumber, $serialNumbers)) {
                        $duplicates[] = $serialNumber; 
                    } else {
                        $serialNumbers[] = $serialNumber;
                    }
                }
            }
        } else {
            // Manual entry
            $tags_arr = explode(',',$this->tags);
            foreach ($tags_arr as $row) {
                $serialNumber = trim($row);
                if ($serialNumber) {
                    if (in_array($serialNumber, $serialNumbers)) {
                        $duplicates[] = $serialNumber; 
                    } else {
                        $serialNumbers[] = $serialNumber;
                    }
                }
            }
        }

        // ---------------------------
        // 5B: Check for duplicates & quantity match
        // ---------------------------
        if(empty($duplicates)){
            $count = count($serialNumbers);

            if ($count !== (int) $this->quantity) {
                $this->dispatch('swal:toast', ['type' => 'error', 'message' => "Quantity is not match."]);
                return;
            }

            // Check serial numbers in JobcardSerialNumber (existing records only)
            $adminSerialNumber = JobcardSerialNumber::where('is_unknown_serailnumber',0)
                ->where('product_id',$this->product_id)
                ->where('is_admin',1)
                ->where('is_garbage',0)
                ->whereIn('serial_number',$serialNumbers)
                ->get();
                
                
                
            $adminSendcount = 0;    
                
                
                
                 if($this->transfertype_id == 1){
        if($this->send_type == 1){
           $adminSendcount = $adminSerialNumber->where('is_fresh',1)->count();
        }elseif($this->send_type == 2){
            $adminSendcount = $adminSerialNumber->where('is_damage',1)->where('is_rejected',0)->count();
            
        }
    } elseif($this->transfertype_id == 2){
        // ERP transfer
        if($this->product_type == 1){
            $adminSendcount = $adminSerialNumber->where('is_fresh',1)->count();
        } elseif($this->product_type == 2){
             $adminSendcount = $adminSerialNumber->where('is_damage',1)->count();
        }
    }
                
                
                //echo $count.'-'.$adminSendcount;die;
                
                

            // Agar Excel ke serials ka count aur DB count mismatch kare
            if($adminSendcount != $count){ 
                $this->dispatch('swal:toast', [
                    'type' => 'error',
                    'message' => "Serial number not matched"
                ]);
                return;
            }

            if ($adminSendcount <= 0) {  
                $this->dispatch('swal:toast', [
                    'type' => 'error',
                    'message' => "Serial number not matched"
                ]);
                return;
            }
// echo $count.'-'.$adminSendcount;die;
        } else {
            // Duplicate serials in file
            $this->dispatch('swal:toast', ['type' => 'error', 'message' => "Duplicate serial number found in the Excel file!"]);
            return;
        }
 
        foreach ($serialNumbers as $serial) {
                     $existingRecord = JobcardSerialNumber::where('product_id',$this->product_id)
                    ->where('serial_number', $serial)->where('is_garbage',0)
                    ->first();

                if ($existingRecord) {
                    $sids[] = $existingRecord->id;
                    $existingRecord->update(['jobcard_product_id' => $product_stock_id->id]);
                }
            
         }

   
        }
    } else {
        $column = 'is_fresh';
         
        if($this->transfertype_id == 1){
            $column = $this->send_type == 2 ? 'is_damage' : 'is_fresh';
        } elseif($this->transfertype_id == 2){
            $column = $this->product_type == 2 ? 'is_damage' : 'is_fresh';
        }

        
         for($i = 1; $i  <= $this->quantity; $i++){
            $adminSerialNumber = JobcardSerialNumber::where('is_unknown_serailnumber',1)->where('product_id',$this->product_id)->where('is_admin',1)->whereNot('jobcard_product_id',$product_stock_id->id)->where('is_garbage',0)->where($column,1)->first();

            if (!empty($adminSerialNumber)) {
                $sids[] = $adminSerialNumber->id;
                $adminSerialNumber->update(['jobcard_product_id' => $product_stock_id->id]);
            }
           
         }
        
    }
    
    $product_stock_id->jobcard_serial_numbers = json_encode($sids);
    $product_stock_id->save();

    // ---------------------------
    // STEP 9: Final response
    // ---------------------------
    $this->dispatch('swal:toast', [
        'type' => 'success',
        'title'=>'',
        'message'=>'Excel file uploaded successfully!'
    ]);

    $this->resetModelForm();
    $this->showModal = false; 
}

      
      public function productstockdelete()
      {
       
        JobCardProduct::destroy($this->productStockChallan_id);
       
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Receipt deleted successfully!']);
      }


    public function resetModelForm()
    {
        $this->reset(['product_id', 'materialCode', 'quantity', 'file','unknownsSerialNumber', 'showModal','tags','serailNumber','productSerialNumber']);
        $this->resetErrorBag(); 
    }

    public function store()
    {  
       
       
        $this->validate();
       $uniqueCode = generateSequentialPO('Jobcard','jobcard_unicode','ASC');
        $jobcards = JobCardProduct::where('time', $this->time)->whereNotNull('jobcard_serial_numbers')->get();

        
     if($jobcards-> count() == 0){
            
            return $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Add on stock']);
            }
   
        if($this->transfertype_id == 1){  
            $to_id = '';
             $reciever_type=2;
            $is_servicecenter = $is_supplier = 0;
            if($this->send_type == 1){ 
                $to_id = $this->servicecenter_id ;
                $is_servicecenter = 2;
                $typeproduct = 1;
                $reciever_type=2;
            }elseif($this->send_type == 2){
                $to_id = $this->supplier_id;
                $typeproduct = 2;
                $is_supplier = 2;
                $reciever_type=9;
            }
            // echo $is_supplier.'---'.$this->supplier_id;die;
            $productStock =  Jobcard::create([
                'date' => $this->date,
                'from' => 1, //ERP = 1,
                'to' => $to_id,
                'transfer_type' => 1,
                'reciever_type' =>$reciever_type,
                'send_type' => $this->send_type,
                'is_admin' => 3,
                'is_accept' => 0,
                'product_type' => $typeproduct,
                'status' => 0,
                'remark' => $this->remark,
                'jobcard_unicode' => $uniqueCode,
                'is_servicecenter' => $is_servicecenter,
                'servicecenter_id' => $this->servicecenter_id ?? 0,
                'is_supplier' => $is_supplier,
                'supplier_id' => $this->supplier_id ?? 0,
            ]);
          
            
            foreach ($jobcards as $jobcard) {
                $jobcard->update([
                    'jobcard_id' => $productStock->id,
                ]);
                
                $existingRecord = JobcardSerialNumber::where('jobcard_product_id',$jobcard->id)->get();
                //  echo "<pre>";print_r($jobcard->toArray());
                foreach($existingRecord as $record){
                    $record->update([
                        'is_admin' => 3,
                        'is_servicecenter' => $is_servicecenter,
                        'servicecenter_id' => $this->servicecenter_id ?? 0,
                        'is_supplier' => $is_supplier,
                        'supplier_id' => $this->supplier_id ?? 0,
                        'send_type' => $this->send_type,
                    ]);
                }
            }
            
            if($this->send_type == 1){ 
                invoiceAdminToServiceCenter($productStock->id);
            }
            
            if($this->send_type == 2){ 
             invoiceAdminToSuppliers($productStock->id);
            }
             
            // addNotificationLog('job_card',$productStock->id,1,$this->servicecenter_id,'create',$this->servicecenter_id,0,0,2,2,1);
        }elseif($this->transfertype_id == 2){

            $stockType = $this->product_type == 1 ? 'fresh_product' : 'damage_product';

        

           
            $productStock =  Jobcard::create([
                'date' => $this->date,
                'from' => 1, //ERP = 4,
                'to' => 0,
                'transfer_type' => $this->transfertype_id,//transfer_type = 1 Send,2 = Return//
                'reciever_type' => 4,
                'is_admin' => 3,
                'product_type' => $this->product_type, // Product type 1 = Fresh,2 = Defective,
                'status' => 0,
                'remark' => $this->remark,
                'jobcard_unicode' => $uniqueCode,
                'is_erp' => 2,
            ]);
            foreach ($jobcards as $jobcard) {
                $jobcard->update([
                    'jobcard_id' => $productStock->id,
                ]);
            $existingRecord = JobcardSerialNumber::where('jobcard_product_id',$jobcard->id)->get();
            
            $is_fresh = ($this->product_type == '1') ? 1 : 0;
            $is_damage = ($this->product_type == '2') ? 1 : 0;

                foreach($existingRecord as $record){
                    $record->update([
                        'is_erp' => 2,
                        'is_admin' => 3,
                        'is_fresh' => $is_fresh,
                        'is_damage' => $is_damage,
                    ]);
                }
            }
            invoiceAdminToErp($productStock->id);
            // addNotificationLog('job_card',$productStock->id,1,0,'return',0,1,1,4,3,2);
        }


        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Stock Added Successfully.']);
        $this->resetForm();
        return redirect(route('admin.jobcard.productstock'));
    }
    private function resetForm()
    {
        $this->stoa_date = "";
        $this->vertical_mobile = "";
        $this->remark = "";
        $this->plant = "";
        $this->admins = "";
        $this->date = "";
        $this->resetErrorBag();
    }

    public function confirmDelete($id)
    {
        $this->productStockChallan_id = $id;

       

        $this->dispatch('swal:confirm', [
            'title' => 'Are you sure?',
            'text' => 'This action cannot be undone.',
            'icon' => 'warning',
            'showCancelButton' => true,
            'confirmButtonText' => 'Yes, delete it!',
            'cancelButtonText' => 'Cancel',
            'action'=>'productstockdelete'
        ]);
        
    }
                      
}
