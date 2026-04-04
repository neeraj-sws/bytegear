<?php

namespace App\Livewire\Erp\ProductStock;


use App\Helpers\FileUploadHelper;
use App\Models\Admin;
use App\Models\ErpProductStock;
use App\Models\Jobcard;
use App\Models\Product;
use App\Models\JobcardSerialNumber;
use App\Models\JobCardProduct;
use App\Models\ServiceCenter;
use App\Models\Setting;
use DB;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Http\Request;
use App\Imports\ProductStockImport;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;


class AddJobcardController extends Component
{

    public $stoa_date,$vertical_mobile,$remark,$date, $serviceCenter,$product_id,$materialCode,$stockWithSerailNumber,$stockWithOutSerailNumber,$unknownSerialQty,$productStock_id,$plant="Indore Hub",$productStockChallan_id,$time,$quantity,$file,$admin_id,$code;
    public $selectedProducts = [], $selectedSerialNumbers = [], $allocatedQty = [] ,$productStocks,$serailNumber =[],$productSerialNumber=[],$products = [];
    public $showModal=false,$isEdit=false,$user_id,$productIdss,$AllserialNumbers=[];
    
    public $unknownsSerialNumber,$type = 'manual';
 

    
    public $serialNumbers = [];
    public $tags;
    public $setting;
    protected $listeners = ['productstockdelete','productSelected' => 'selectData'];

    use WithFileUploads;
    protected $rules = [
        // 'remark' => 'required|string',
        'date' => 'required|date',
    ];
    
    public function mount($type,$editId = null)
    {
       $this->dispatch('livewire:init');
       $this->time = time().'-'.mt_rand(100000, 999999);
       $this->user_id=Auth::guard('erp')->user()->id;
       $this->date = date('Y-m-d');
       $this->setting  =  Setting::where('meta_key','quantity')->first();
       $this->productStocks = collect();
       $this->code = time() . random_int(1000, 9999);
    }
    
    #[Layout('components.layouts.erp')]
    public function render()
    {
        $this->productStocks = JobCardProduct::with('Product.jobcardProductSn')
        ->where('time',$this->time)->where('reciever_type',1)->whereNotNull('jobcard_serial_numbers')
        ->get();
        
        
         $this->productIdss = JobCardProduct::with('Product.jobcardProductSn')->whereNotNull('jobcard_serial_numbers')
        ->where('time',$this->time)->where('reciever_type',1)->pluck('product_id')->toArray();
         
        return view('livewire.erp.product_stock.addproductstock');
    }
   
   
    public function updatedProductId($id)
    {
        $this->product_id = $id;
        $product = Product::find($id);

         if ($product) {
            $this->materialCode = $product->hsn_number;
            $this->unknownsSerialNumber = $product->unknown_serial_number;
         }
    }

    public function addItems(){
        
        $this->products = Product::whereNotIn('id',$this->productIdss) 
        ->get();
            
        $this->isEdit = false; 
        $this->showModal = true;
        $this->dispatch('init-tags');

    }

    public function selectData($id)
    {
        $this->product_id = $id;

        $product = Product::with(['serialNumber' => function ($query) { 
            $query->where('user_id', 0);
            $query->where('user_type', 0);
        }])->find($id);

        if ($product) {
            $this->materialCode = $product->hsn_number;
            $this->stockWithSerailNumber = $product->getCountOfSerialNumbers() ?? 0;
            $this->stockWithOutSerailNumber = $product->unknown_serial_stock ?? 0;
            $this->productSerialNumber = $product->serialNumber;
        }
    }
 
       public function storeSerialNumber()
        { 
            $validations = [
                'product_id' => 'required',
                'quantity' => 'required',
            ];
            // dd($this->tags);
            if ($this->unknownsSerialNumber == 0) {
                if($this->type == 'excel'){
                $validations['file'] = 'required|mimes:xlsx,xls';
                 }else{
                    $validations['tags'] = 'required|string';
                 }
            } 
            $this->validate($validations);
            
            $totalQuantity = 0;
            $productData = Product::where('id', $this->product_id)->first();
            
             $product_stock_id = JobCardProduct::create([
                'product_id' => $this->product_id, 
                'quantity' => $this->quantity,
                'time' => $this->time,
                'price' => $productData->price,
                'tax' => $productData->tex,
                'commission' => $productData->commission ?? 0,
                'is_id' => $this->user_id,
                'reciever_type' => 1,
            ]);
           
            $sids = [];

            if ($this->unknownsSerialNumber == 0) {
               

                $serialNumbers = [];
                $duplicates = [];
                
                if($this->type == 'excel'){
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
                }else{
                   
                    $tags_arr = explode(',',$this->tags);
    
                    foreach ($tags_arr as $row) {
                        $serialNumber = $row;
                        if ($row) {
                            if (in_array($serialNumber, $serialNumbers)) {
                                $duplicates[] = $serialNumber; 
                            } else {
                                $serialNumbers[] = $serialNumber;
                            }
                        }
                      
                    }
                }
                
                
                
                if(empty($duplicates)){
                     $count = count($serialNumbers);
                    if ($count !== (int) $this->quantity) {
                        $this->dispatch('swal:toast', [
                            'type' => 'error',
                            'message' => "Quantity is not match"
                        ]);
                        return;
                    }
                    
                    $jobcardSerialNumber = JobcardSerialNumber::where('product_id',$this->product_id)->where('is_fresh','!=',1)->whereIn('serial_number',$serialNumbers)->get();
                   
                    if($jobcardSerialNumber->count() > 0){ 
                        $existingSerialNumbers = $jobcardSerialNumber->pluck('serial_number')->toArray();

                         $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Serial number already exists: '. implode(', ', $existingSerialNumbers)]);
                         return;
                    }
                    
                   
                    JobcardSerialNumber::where('is_unknown_serailnumber', 0)
                    ->where('in_progress', 1)
                    ->where('is_erp',3)
                    ->whereIn('serial_number', $serialNumbers)
                    ->where(function ($query) {
                            $query->where('code', '!=', $this->code)->orWhereNull('code');
                     })
                    ->delete();
                    
                     $newSerial2 = JobcardSerialNumber::where('is_unknown_serailnumber',0)->where('in_progress',1)->whereIn('serial_number',$serialNumbers)->whereNot('jobcard_product_id',$product_stock_id->id)->get();
                    
                     if($newSerial2->count() > 0){ 
                        $existingSerialNumbers = $newSerial2->pluck('serial_number')->toArray();

                         $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Serial number already exists.'. implode(', ', $existingSerialNumbers)]);
                         return;
                    }
                    
                    
                    $newSerial3 = JobcardSerialNumber::where('is_erp',0)->whereIn('serial_number',$serialNumbers)->get();
                    
                     if($newSerial3->count() > 0){ 
                        $existingSerialNumbers = $newSerial3->pluck('serial_number')->toArray();

                         $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Serial number already exists: '. implode(', ', $existingSerialNumbers)]);
                         return;
                    }
            
                     if($serialNumbers){     
                      foreach($serialNumbers as $serialNumber){
                        $serialNumber = trim($serialNumber);
                       
                            if (in_array($serialNumber, $this->AllserialNumbers)) {
                                $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Duplicate value found:'. $serialNumber]);
                                return;
                            } else {
                                $this->AllserialNumbers[] = $serialNumber;
                            }
                        }
                     }
                             
 
                
                

                }else{
                     $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Duplice value found. '.implode(',',$duplicates).'']);
                     return;
                }
                
        
                foreach ($serialNumbers as $serial) {
                     $newSerial = JobcardSerialNumber::where('is_unknown_serailnumber',0)->where('product_id',$this->product_id)->where('is_erp',1)->where('is_fresh',1)->where('serial_number',$serial)->whereNot('jobcard_product_id',$product_stock_id->id)->first();
                     if($newSerial){
                         $newSerial->is_admin=2;
                         $newSerial->is_erp=3;
                         $newSerial->in_progress = 1;
                         $newSerial->jobcard_product_id = $product_stock_id->id;
                         $newSerial->code = $this->code;
                         $newSerial->save();
                     }else{
                     $newSerial = JobcardSerialNumber::create([
                            'product_id' => $this->product_id,
                            'jobcard_product_id' => $product_stock_id->id,
                            'is_admin' => 2,
                            'is_erp'=>3,
                            'serial_number' => $serial,
                            'is_fresh' => 1,
                            'in_progress' => 1,
                            'code'=>$this->code
                        ]);
                    }
            
                        $sids[] = $newSerial->id;
                }
            
            } else {
                 
                    
                
                for ($i = 1; $i <= $this->quantity; $i++) {
                     $unknownSerialnumber =  JobcardSerialNumber::where('is_unknown_serailnumber',1)->where('product_id', $this->product_id)->where('is_erp', 1)->where('is_fresh',1)->whereNot('jobcard_product_id',$product_stock_id->id)->first();
                    if(!empty($unknownSerialnumber)){
                        $unknownSerialnumber->update([
                            'jobcard_product_id' => $product_stock_id->id,
                            'is_admin' => 2,
                            'is_erp' => 3,
                            'in_progress' => 1,
                            'code'=>$this->code
                        ]);
                        $sids[] = $unknownSerialnumber->id;
                    }else{
                        $sn = JobcardSerialNumber::create([
                            'product_id' => $this->product_id,
                            'jobcard_product_id' => $product_stock_id->id,
                            'is_admin' => 2,
                            'is_erp'=>3,
                            'serial_number' => creatUnknownSerialNumber($this->product_id),
                            'is_fresh' => 1,
                            'is_unknown_serailnumber' => 1,
                            'in_progress' => 1,
                            'code'=>$this->code
                        ]);
                
                        $sids[] = $sn->id;
                                
                    }
                }        
               
            }  
            
            $product_stock_id->jobcard_serial_numbers = json_encode($sids);
            $product_stock_id->save();
                
            $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Excel file uploaded successfully!']);
            $this->resetModelForm();
            $this->showModal = false; 
        }
        
        

      public function productstockdelete()
      {
        $jobcardssno = JobcardSerialNumber::where('jobcard_product_id', $this->productStockChallan_id)->get();
        
        foreach($jobcardssno as $jobcards){
                if($jobcards){
                    $serialNumber = trim($jobcards->serial_number);
                    if ($serialNumber) {
                        if (in_array($serialNumber, $this->AllserialNumbers)) {
                            $this->AllserialNumbers = array_values(array_diff($this->AllserialNumbers, [$serialNumber]));
                        }
                    }
                }
        }
        
        JobcardSerialNumber::where('jobcard_product_id', $this->productStockChallan_id)->where('in_progress',1)->update(['is_admin'=>0,'is_erp'=>1,'in_progress'=>0,'status'=>1]);
        JobCardProduct::destroy($this->productStockChallan_id);
        
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Receipt deleted successfully!']);
      }

    public function resetModelForm()
    {
        $this->reset(['product_id', 'materialCode', 'quantity','unknownsSerialNumber', 'file','showModal','tags']);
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
            
        if ($jobcards->isNotEmpty()) {
            $jobcardProductIds = $jobcards->pluck('id');
            JobcardSerialNumber::whereIn('jobcard_product_id', $jobcardProductIds)->update(['status' => 1,'in_progress' => 0]);
        
    
            $productStock =  Jobcard::create([
                'date' => $this->date,
                'from' => 0, //ERP = 0,
                'to' => 1,
                'transfer_type' => 1,
                'reciever_type' => 1,
                'is_accept' => 0,
                'product_type' => 1,//Fresh = 1,Defective = 2;
                'status' => 0,
                'remark' => $this->remark,
                'jobcard_unicode' => $uniqueCode,
                'is_admin' => 2,
                'is_erp' => 3,
            ]);

            // addNotificationLog('job_card',$productStock->id,0,1,'create',0,1,1,1,1,1);
            foreach ($jobcards as $jobcard) {
                $jobcard->update([
                    'jobcard_id' => $productStock->id,
                ]);
            }
            invoiceErpToAdmin($productStock->id);
            $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Stock Added Successfully.']);
            $this->resetForm();
            return redirect(route('erp.job_card'));
        }
    }
    
    private function resetForm()
    {
        $this->stoa_date = "";
        $this->vertical_mobile = "";
        $this->remark = "";
        $this->plant = "";
        $this->date = "";
        $this->file = '';
        $this->quantity = '';
        $this->product_id = '';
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
