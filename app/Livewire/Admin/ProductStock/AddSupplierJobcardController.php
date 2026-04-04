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
            $this->maxQuantity = JobcardSerialNumber::where('product_id', $this->product_id)
                ->where('is_supplier', 1)->where('is_admin', 0)
                ->where('is_damage', 1)->where('is_garbage', 0)->where('is_replaced', 0)->count();
        }
        $this->serailNumber = [];
        $this->quantity = 0;
        $this->productSerialNumber = [];
        // Dropdown only for damage (product_type=2) — load supplier's damage serials
        if ($this->product_type == 2 && $this->unknownsSerialNumber == 0 && $this->product_id && $this->supplier_id) {
            $alreadyUsedIds = JobCardProduct::where('time', $this->time)
                ->where('product_id', $this->product_id)->pluck('id');
            $excludeSerialIds = JobcardSerialNumber::whereIn('jobcard_product_id', $alreadyUsedIds)
                ->pluck('id')->toArray();
            $this->productSerialNumber = JobcardSerialNumber::where('is_unknown_serailnumber', 0)
                ->where('product_id', $this->product_id)
                ->where('is_supplier', 1)->where('supplier_id', $this->supplier_id)
                ->where('is_damage', 1)->where('is_garbage', 0)->where('is_replaced', 0)
                ->whereNotIn('id', $excludeSerialIds)
                ->get();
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
    $validations = [
        'product_id' => 'required',
        'quantity'   => 'required',
    ];

    if ($this->unknownsSerialNumber == 0) {
        if ($this->type == 'excel') {
            $validations['file'] = 'required|mimes:xlsx,xls';
        } elseif ($this->type == 'dropdown' && $this->product_type == 2) {
            $validations['serailNumber'] = 'required|array|min:1';
        } else {
            $validations['tags'] = 'required|string';
        }
    }

    // For dropdown (damage only): set quantity from selected count
    if ($this->unknownsSerialNumber == 0 && $this->type == 'dropdown' && $this->product_type == 2) {
        $this->quantity = is_array($this->serailNumber) ? count($this->serailNumber) : 0;
        if ($this->quantity == 0) {
            $this->dispatch('swal:toast', ['type' => 'error', 'message' => 'Please select stock serial numbers.']);
            return;
        }
    }

    $this->validate($validations);

    // Quantity check against available supplier stock
    $supplierSerials = JobcardSerialNumber::where('product_id', $this->product_id)
        ->where('is_garbage', 0)->where('is_replaced', 0)
        ->where('is_supplier', 1)->where('supplier_id', $this->supplier_id)->get();

    if ($this->product_type == 2) {
        $available = $supplierSerials->where('is_damage', 1)->count();
        if ($this->quantity > $available || $this->quantity == 0) {
            $this->dispatch('swal:toast', ['type' => 'error', 'message' => "The quantity must be equal to {$available}." ]);
            return;
        }
    }

    $productData = Product::find($this->product_id);
    $product_stock_id = JobCardProduct::create([
        'product_id'    => $this->product_id,
        'quantity'      => $this->quantity,
        'time'          => $this->time,
        'price'         => $productData->price,
        'tax'           => $productData->tex,
        'commission'    => $productData->commission ?? 0,
        'is_id'         => $this->user_id,
        'reciever_type' => 10,
        'is_damage'     => $this->is_product_type == 1 ? 0 : 1,
    ]);

    $sids = [];

    if ($this->unknownsSerialNumber == 0) {

        if ($this->type == 'dropdown' && $this->product_type == 2) {
            // Damage dropdown: verify selected IDs belong to this supplier
            $selectedIds = array_values(array_unique(array_map('intval', $this->serailNumber)));
            $dbSerials = JobcardSerialNumber::where('is_unknown_serailnumber', 0)
                ->where('product_id', $this->product_id)
                ->where('is_supplier', 1)->where('supplier_id', $this->supplier_id)
                ->where('is_damage', 1)->where('is_garbage', 0)->where('is_replaced', 0)
                ->whereIn('id', $selectedIds)->get();
            if ($dbSerials->count() != count($selectedIds)) {
                $this->dispatch('swal:toast', ['type' => 'error', 'message' => 'Serial number not matched.']);
                return;
            }
            foreach ($dbSerials as $record) {
                $sids[] = $record->id;
                $record->update(['jobcard_product_id' => $product_stock_id->id]);
            }

        } else {
            $serialNumbers = [];
            $duplicates = [];

            if ($this->type == 'excel') {
                $spreadsheet = IOFactory::load($this->file->getRealPath());
                $sheet = $spreadsheet->getActiveSheet();
                $highestRow = $sheet->getHighestDataRow();
                for ($row = 2; $row <= $highestRow; $row++) {
                    $serialNumber = trim($sheet->getCell('A' . $row)->getValue());
                    if ($serialNumber) {
                        in_array($serialNumber, $serialNumbers) ? $duplicates[] = $serialNumber : $serialNumbers[] = $serialNumber;
                    }
                }
            } else {
                foreach (explode(',', $this->tags) as $row) {
                    $serialNumber = trim($row);
                    if ($serialNumber) {
                        in_array($serialNumber, $serialNumbers) ? $duplicates[] = $serialNumber : $serialNumbers[] = $serialNumber;
                    }
                }
            }

            if (!empty($duplicates)) {
                $this->dispatch('swal:toast', ['type' => 'error', 'message' => 'Duplicate serial number found!']);
                return;
            }

            $count = count($serialNumbers);
            if ($count !== (int) $this->quantity) {
                $this->dispatch('swal:toast', ['type' => 'error', 'message' => 'Quantity is not match.']);
                return;
            }

            if ($this->product_type == 1) {
                // Fresh: serials must be brand new (not exist anywhere)
                $existing = JobcardSerialNumber::whereIn('serial_number', $serialNumbers)->count();
                if ($existing > 0) {
                    $this->dispatch('swal:toast', ['type' => 'error', 'message' => 'Serial number must be unique.']);
                    return;
                }
                foreach ($serialNumbers as $serial) {
                    $sn = JobcardSerialNumber::create([
                        'product_id'             => $this->product_id,
                        'jobcard_product_id'      => $product_stock_id->id,
                        'is_admin'               => 2,
                        'serial_number'          => $serial,
                        'is_damage'              => 0,
                        'is_fresh'               => 1,
                        'is_supplier'            => 3,
                        'is_unknown_serailnumber'=> 0,
                        'supplier_id'            => $this->supplier_id,
                        'new_item'               => 1,
                        'in_progress'            => 1,
                    ]);
                    $sids[] = $sn->id;
                }

            } else {
                // Damage manual/excel: must exist in supplier's stock
                $dbSerials = JobcardSerialNumber::where('is_unknown_serailnumber', 0)
                    ->where('product_id', $this->product_id)
                    ->where('is_supplier', 1)->where('supplier_id', $this->supplier_id)
                    ->whereIn('serial_number', $serialNumbers)
                    ->where('is_damage', 1)->where('is_garbage', 0)->where('is_replaced', 0)->get();
                if ($dbSerials->count() != $count || $dbSerials->count() <= 0) {
                    $this->dispatch('swal:toast', ['type' => 'error', 'message' => 'Serial number not matched.']);
                    return;
                }
                foreach ($serialNumbers as $serial) {
                    $rec = $dbSerials->firstWhere('serial_number', $serial);
                    if ($rec) {
                        $sids[] = $rec->id;
                        $rec->update(['jobcard_product_id' => $product_stock_id->id]);
                    }
                }
            }
        }

    } else {
        // Unknown serial number product
        if ($this->product_type == 1) {
            for ($i = 1; $i <= $this->quantity; $i++) {
                $sn = JobcardSerialNumber::create([
                    'product_id'             => $this->product_id,
                    'jobcard_product_id'      => $product_stock_id->id,
                    'is_admin'               => 2,
                    'is_supplier'            => 3,
                    'supplier_id'            => $this->supplier_id,
                    'serial_number'          => creatUnknownSerialNumber($this->product_id),
                    'is_damage'              => 0,
                    'is_fresh'               => 1,
                    'is_unknown_serailnumber'=> 1,
                    'new_item'               => 1,
                    'in_progress'            => 1,
                ]);
                $sids[] = $sn->id;
            }
        } elseif ($this->product_type == 2) {
            for ($i = 1; $i <= $this->quantity; $i++) {
                $rec = JobcardSerialNumber::where('is_unknown_serailnumber', 1)
                    ->where('product_id', $this->product_id)
                    ->where('is_supplier', 1)->where('supplier_id', $this->supplier_id)
                    ->where('is_damage', 1)->where('is_garbage', 0)->where('is_replaced', 0)
                    ->whereNot('jobcard_product_id', $product_stock_id->id)->first();
                if ($rec) {
                    $sids[] = $rec->id;
                    $rec->update(['jobcard_product_id' => $product_stock_id->id]);
                }
            }
        }
    }

    $product_stock_id->jobcard_serial_numbers = json_encode($sids);
    $product_stock_id->save();

    $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Item added successfully!']);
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
        $this->reset(['product_id', 'materialCode', 'quantity', 'file', 'unknownsSerialNumber', 'showModal', 'tags', 'serailNumber', 'productSerialNumber']);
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
