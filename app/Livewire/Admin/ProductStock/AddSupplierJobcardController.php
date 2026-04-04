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

class AddSupplierJobcardController extends Component
{

    public $stoa_date,$vertical_mobile,$remark,$date, $serviceCenter,$product_id,$materialCode,$stockWithSerailNumber,$stockWithOutSerailNumber,$unknownSerialQty,$productStock_id,$plant="Indore Hub",$productStockChallan_id,$time,$quantity,$file,$admin_id,$servicecenter_id,$supplier_id,$transfertype_id,$transfer_type;
    
    public $selectedProducts = [], $selectedSerialNumbers = [], $allocatedQty = [] ,$productStocks=[],$services = [],$suppliers = [],$serailNumber =[],$productSerialNumber=[],$products = [];
    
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
         'date' => 'required|date',
         'transfertype_id' => 'required',
         'supplier_id' => 'required',
         'product_type' => 'required',
        ];

        return $rules;
    }
    public function mount($type,$editId = null)
    {
      
        $this->dispatch('livewire:init');
       $this->time = time().'-'.mt_rand(100000, 999999);
       $this->user_id=Auth::guard('admin')->user()->id;
      
       $this->transfertype_id=2;
       $this->transfer_type=2;
       $this->send_type=2;
       
       $this->setting  =  Setting::where('meta_key','quantity')->first();

    }
    
    #[Layout('components.layouts.adminapp')]
    public function render()
    {   
        $this->productStocks = JobCardProduct::with('Product.jobcardProductSn')->whereNotNull('jobcard_serial_numbers')
        ->where('time',$this->time)->where('reciever_type',10)
        ->get();
         $this->productIdss = JobCardProduct::with('Product.jobcardProductSn')->whereNotNull('jobcard_serial_numbers')
        ->where('time',$this->time)->where('reciever_type',10)
        ->pluck('product_id')->toArray();
       
          $counts = $this->productStocks->count();
       
        if ($counts > 0) {  
            $this->is_show = 1;
        } else {
            $this->is_show = 0;
        }
       
        
        $this->suppliers = Supplier::where('status',1)->get();
        $this->date = date('Y-m-d');
        return view('livewire.admin.product_stock.addsupplierproductstock');
    }

    public function addItems(){
      
        
        $column = 'is_damage';
      
       $this->products = JobcardSerialNumber::with('product')
        ->whereNotIn('product_id',$this->productIdss)
        ->where('is_supplier',1)
        ->where('supplier_id',$this->supplier_id)->where('is_garbage',0)->where($column,1)->where('is_replaced',0) 
        ->groupBy('product_id')
        ->get();
     //   echo "<pre>";print_r($this->products->toArray());die;
        $this->isEdit = false; 
        $this->showModal = true;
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
        
            $productstock=JobcardSerialNumber::where('product_id',$this->product_id)->where('is_supplier',1)->where('is_admin',0)->where('is_damage',1)->where('is_garbage',0)->where('is_replaced',0)->count();
            $this->maxQuantity = $productstock;
        }
        
    }
    
    public function updatedSupplierId($value)
    {
         $this->is_disable = 0;
         if(!empty($value) AND $this->is_product_type != 0){
            $this->is_disable=1;
         }
    }
    
    public function updatedProductType($value)
    {
       $this->is_disable = $this->is_product_type = 0;
        if(!empty($value)){
            $this->is_disable=1;
            $this->is_product_type=1;
        }
        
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
        } else {
            $validations['tags'] = 'required|string';
        }
    } 
  
    // ---------------------------
    // STEP 2: Fetch available serials for validation
    // ---------------------------
    $unknownsSerialNumber = JobcardSerialNumber::where('product_id',$this->product_id)->where('is_garbage',0)->where('is_replaced',0)
        ->where('is_supplier',1)->where('supplier_id',$this->supplier_id)->get();

    // ---------------------------
    // STEP 3: Validate quantity based on transfer type
    // ---------------------------
    
        if($this->product_type == 1){
            if($this->quantity > $unknownsSerialNumber->where('is_damage',1)->count() || $this->quantity == 0){
                $message = "The quantity must be equal to " . $unknownsSerialNumber->where('is_damage',1)->count() . ".";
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

    // ---------------------------
    // STEP 4: Run the validation
    // ---------------------------
    $this->validate($validations);
    
    
    
      // ---------------------------------------------------
    // STEP 6: Create JobCardProduct entry
    // ---------------------------------------------------
    $productData = Product::where('id',$this->product_id)->first();
        
    $product_stock_id = JobCardProduct::create([
        'product_id' => $this->product_id, 
        'quantity' => $this->quantity,
        'time'=>$this->time,
        'price' => $productData->price,
        'tax'=> $productData->tex,
        'commission'=> $productData->commission ?? 0,
        'is_id' => $this->user_id,
        'reciever_type' => 10,
        'is_damage' => $this->is_product_type == 1 ? 0 : 1,
    ]);

    $serialNumbers = [];
    $sids = [];

    // ---------------------------------------------------
    // STEP 5: Handle case when unknown serial number = 0
    // ---------------------------------------------------
    if($this->unknownsSerialNumber == 0){
        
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
                ->where('is_supplier',1)
                ->where('supplier_id',$this->supplier_id)
                ->whereIn('serial_number',$serialNumbers)->where('is_garbage',0)->where('is_replaced',0)
                ->get();
                
                
                
            $adminSendcount = 0;    
            $needToCheck=1;    
                
                
       
        if($this->product_type == 1){
             $adminSerialNumber = JobcardSerialNumber::whereIn('serial_number',$serialNumbers)->get();
                
            $adminSendcount = $adminSerialNumber->count();
             $needToCheck=0;  
            if ($adminSendcount > 0) {
                
                $this->dispatch('swal:toast', [
                    'type' => 'error',
                    'message' => "Serial number must be unique."
                ]);
                return;
            }
            
        } elseif($this->product_type == 2){
             $adminSendcount = $adminSerialNumber->where('is_damage',1)->count();
        }
           
                
                //echo $count.'-'.$adminSendcount;die;
                
                
        if($needToCheck == 1){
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
        }
// echo $count.'-'.$adminSendcount;die;
        } else {
            // Duplicate serials in file
            $this->dispatch('swal:toast', ['type' => 'error', 'message' => "Duplicate serial number found in the Excel file!"]);
            return;
        }
  
      
        if($this->product_type == 1){
             foreach ($serialNumbers as $serial) {
                       $sn= JobcardSerialNumber::create([
                            'product_id' => $product_stock_id->product_id,
                            'jobcard_product_id' => $product_stock_id->id,
                            'is_admin' => 2,
                            'serial_number' =>$serial, 
                            'is_damage' => 0, 
                            'is_fresh' => 1, 
                            'is_supplier' => 3, 
                            'is_unknown_serailnumber' => 0, 
                            'supplier_id' => $this->supplier_id, 
                            'new_item'=>1,
                            'in_progress'=>1
                        ]);
                        
                        $sids[] = $sn->id;
                        
                     }
            
        }else{
             foreach ($serialNumbers as $serial) {
               $existingRecord = JobcardSerialNumber::where('product_id',$this->product_id)
                    ->where('serial_number', $serial)->where('is_garbage',0)->where('is_replaced',0)
                    ->first();
    
                if ($existingRecord) {
                    $sids[] = $existingRecord->id;
                    $existingRecord->update(['jobcard_product_id' => $product_stock_id->id]);
                }
             }
            // NOTE: Agar record nahi mila → koi new insert nahi hota
        }
        
      

   
    } else {
        
           if($this->product_type == 1){
                for($i = 1; $i  <= $this->quantity; $i++){
                     $sn = JobcardSerialNumber::create([
                            'product_id' => $this->product_id,
                            'jobcard_product_id' => $product_stock_id->id,
                            'is_admin' => 2,
                            'is_supplier'=>3,
                            'supplier_id' => $this->supplier_id,
                            'serial_number' => creatUnknownSerialNumber($this->product_id),
                            'is_damage' => 0,
                            'is_fresh' => 1, 
                            'is_unknown_serailnumber' => 1,
                            'new_item'=>1,
                            'in_progress' => 1,
                        ]);
                        
                      $sids[] = $sn->id;
                }
            } elseif($this->product_type == 2){
                for($i = 1; $i  <= $this->quantity; $i++){
                    $adminSerialNumber = JobcardSerialNumber::where('is_unknown_serailnumber',1)
                        ->where('product_id',$this->product_id)
                        ->where('is_supplier',1)->where('supplier_id',$this->supplier_id)->where('is_damage',1)->whereNot('jobcard_product_id',$product_stock_id->id)->where('is_garbage',0)->where('is_replaced',0)->first();
       
                    if ($adminSerialNumber) {
                        $sids[] = $adminSerialNumber->id;
                        $adminSerialNumber->update(['jobcard_product_id' => $product_stock_id->id]);
                    }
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
         if($this->transfertype_id == 2 AND $this->product_type == 1){
             JobcardSerialNumber::where('jobcard_product_id', $this->productStockChallan_id)->delete();
         }
         
         if($this->transfertype_id == 2 AND $this->product_type == 2){
             JobcardSerialNumber::where('jobcard_product_id',$this->productStockChallan_id)->update(['is_supplier' => 1,'is_admin' => 0]);
         }
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Receipt deleted successfully!']);
      }


    public function resetModelForm()
    {
        $this->reset(['product_id', 'materialCode', 'quantity', 'file','unknownsSerialNumber', 'showModal','tags']);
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
   
      
         
          
                $to_id = $this->supplier_id;
                $typeproduct = $this->product_type;
               
                $reciever_type=10;
            
            $productStock =  Jobcard::create([
                'date' => $this->date,
                'from' => $to_id, //ERP = 1,
                'to' => 1,
                'transfer_type' => 2,
                'reciever_type' =>$reciever_type,
                'send_type' => $this->send_type,
                'is_admin' => 2,
                'is_accept' => 0,
                'product_type' => $typeproduct,
                'status' => 0,
                'remark' => $this->remark,
                'jobcard_unicode' => $uniqueCode,
                 'is_supplier' =>3,
                 'supplier_id' => $this->supplier_id,
              ]);
          
            
            foreach ($jobcards as $jobcard) {
                $jobcard->update([
                    'jobcard_id' => $productStock->id,
                ]);
                
                $existingRecord = JobcardSerialNumber::where('jobcard_product_id',$jobcard->id)->get();
                //  echo "<pre>";print_r($jobcard->toArray());
                
                foreach($existingRecord as $record){
                    $is_rejected=0;
                   if($this->transfertype_id == 2 AND $this->product_type == 2){
                     $is_rejected = $record->is_damage = 1 ? 1 : 0;
                   }
                    $record->update([
                        'is_admin' => 2,
                        'is_supplier'=>3,
                        'send_type' => $this->send_type,
                        'is_rejected' =>$is_rejected,
                    ]);
                    
                     if($this->transfertype_id == 2 AND $this->product_type == 1){    
                        $oldS = JobcardSerialNumber::where('product_id',$record->product_id)->where('new_item',0)->where('is_supplier',1)->where('supplier_id',$this->supplier_id)->where('is_damage',1)->where('is_garbage',0)->where('is_replaced',0)->first();
                        $oldS->is_replaced = 1;
                        $oldS->replaced_id=$record->id;
                        $oldS->save();
                        
                        $record->in_progress=0;
                        $record->save();
                     }
                    
                }
            }
            
            invoiceSuppliersToAdmin($productStock->id);
             
            // addNotificationLog('job_card',$productStock->id,1,$this->servicecenter_id,'create',$this->servicecenter_id,0,0,2,2,1);
       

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
