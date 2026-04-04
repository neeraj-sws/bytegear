<?php

namespace App\Livewire\User\ProductStock;

use App\Helpers\FileUploadHelper;
use App\Models\Admin;
use App\Models\Customer;
use App\Models\Jobcard;
use App\Models\Product;
use App\Models\JobcardSerialNumber;
use App\Models\JobCardProduct;
use App\Models\ServiceCenter;
use App\Models\ServiceCenterProductStock;
use App\Models\User;
use App\Models\Setting;
use DB;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Http\Request;
use App\Imports\ProductStockImport;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\Exception;
use Illuminate\Support\Facades\Auth;

class AddJobcardController extends Component
{

    public $stoa_date,$vertical_mobile,$remark,$date, $serviceCenter,$product_id,$materialCode,$stockWithSerailNumber,$stockWithOutSerailNumber,$unknownSerialQty,$productStock_id,$plant="Indore Hub",$productStockChallan_id,$time,$quantity,$file,$user_id,$admin_id;
    public $selectedProducts = [], $selectedSerialNumbers = [], $allocatedQty = [] ,$productStocks=[],$serailNumber =[],$productSerialNumber=[],$products = [],$admins=[],$users = [];
    public $showModal=false,$isEdit=false,$user_ids;

    public $transfertype_id,$product_type,$customer_id,$unknownsSerialNumber,$maxQuantity,$productIds,$AllserialNumbers=[];
    protected $listeners = ['productstockdelete','productSelected' => 'selectData'];
    public $tags;
    public $setting,$type = 'manual';
    use WithFileUploads;
    protected $rules = [
        // 'remark' => 'required|string',
        'date' => 'required|date',
        'product_type' => 'required',

    ];

    
    public function mount($type,$editId = null)
    {
        // $this->dispatch('livewire:init');
       $this->time = time().'-'.mt_rand(100000, 999999);
       $this->user_ids=Auth::guard('web')->user()->id;
      $this->setting = Setting::where('meta_key','quantity')->first();

    }
    
    public function render()
    {
        $this->productStocks = JobCardProduct::with('Product.jobcardProductSn')->whereNotNull('jobcard_serial_numbers')
        ->where('time',$this->time)->where('is_id',$this->user_ids)->where('reciever_type',5)
        ->get();
        
        $this->productIds =JobCardProduct::with('Product.jobcardProductSn')->whereNotNull('jobcard_serial_numbers')
        ->where('time',$this->time)->where('is_id',$this->user_ids)->where('reciever_type',5)
        ->pluck('product_id')
        ->toArray();
        
        
         $userid = Auth::guard('web')->user()->id;
         $column = $this->product_type == 1 ? 'is_fresh' : 'is_damage';
   
        $this->users = Customer::where('role',0)->get();
        $this->date = date('Y-m-d');
        return view('livewire.user.product_stock.addproductstock');
    }


    public function addItems(){
        
        $userid = Auth::guard('web')->user()->id;
        $column = $this->product_type == 1 ? 'is_fresh' : 'is_damage';
         $query = JobcardSerialNumber::with('product')
        ->whereNotIn('product_id',$this->productIds)
        ->where('is_servicecenter',1)->where('servicecenter_id',$this->user_ids)
        ->where($column,1); 
         $this->products = $query->groupBy('product_id')->get();
        $this->isEdit = false; 
        $this->showModal = true;
    }
    public function sendOrReturn(){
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
        }
        $this->serailNumber = [];
        $this->quantity = 0;
        $this->productSerialNumber = [];
        if ($this->unknownsSerialNumber == 0 && $this->product_id) {
            $column = $this->product_type == 2 ? 'is_damage' : 'is_fresh';
            $alreadyUsedIds = JobCardProduct::where('time', $this->time)
                ->where('product_id', $this->product_id)->pluck('id');
            $excludeSerialIds = JobcardSerialNumber::whereIn('jobcard_product_id', $alreadyUsedIds)
                ->pluck('id')->toArray();
            $this->productSerialNumber = JobcardSerialNumber::where('is_unknown_serailnumber', 0)
                ->where('product_id', $this->product_id)
                ->where('is_servicecenter', 1)
                ->where('servicecenter_id', $this->user_ids)
                ->where($column, 1)
                ->whereNotIn('id', $excludeSerialIds)
                ->get();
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
            } elseif ($this->type == 'dropdown') {
                $validations['serailNumber'] = 'required|array|min:1';
            } else {
                $validations['tags'] = 'required|string';
            }
        }

        if ($this->unknownsSerialNumber == 0 && $this->type == 'dropdown') {
            $this->quantity = is_array($this->serailNumber) ? count($this->serailNumber) : 0;
            if ($this->quantity == 0) {
                $this->dispatch('swal:toast', ['type' => 'error', 'message' => 'Please select stock serial numbers.']);
                return;
            }
        }

        $this->validate($validations);

        $jobcardSerailNumber = JobcardSerialNumber::where('product_id', $this->product_id)
            ->where('is_servicecenter', 1)->where('servicecenter_id', $this->user_ids)->get();

        $column = $this->product_type == 2 ? 'is_damage' : 'is_fresh';
        $available = $jobcardSerailNumber->where($column, 1)->count();
        if ($this->quantity > $available || $this->quantity == 0) {
            $this->dispatch('swal:toast', ['type' => 'error', 'message' => "The quantity must be equal to {$available}."]);
            return;
        }

        $productData = Product::find($this->product_id);
        $product_stock_id = JobCardProduct::create([
            'product_id'   => $this->product_id,
            'quantity'     => $this->quantity,
            'time'         => $this->time,
            'price'        => $productData->price,
            'tax'          => $productData->tex,
            'commission'   => $productData->commission ?? 0,
            'is_id'        => $this->user_ids,
            'reciever_type'=> 5,
        ]);

        $sids = [];

        if ($this->unknownsSerialNumber == 0) {

            if ($this->type == 'dropdown') {
                $selectedIds = is_array($this->serailNumber) ? array_values(array_unique(array_map('intval', $this->serailNumber))) : [];
                $count = count($selectedIds);
                $dbSerials = JobcardSerialNumber::where('is_unknown_serailnumber', 0)
                    ->where('product_id', $this->product_id)
                    ->where('is_servicecenter', 1)
                    ->where('servicecenter_id', $this->user_ids)
                    ->whereIn('id', $selectedIds)
                    ->where($column, 1)
                    ->get();
                if ($dbSerials->count() != $count) {
                    $this->dispatch('swal:toast', ['type' => 'error', 'message' => 'Serial number not matched.']);
                    return;
                }
                foreach ($dbSerials as $record) {
                    $sids[] = $record->id;
                    $record->update(['jobcard_product_id' => $product_stock_id->id]);
                }

            } elseif ($this->type == 'excel') {
                $serialNumbers = [];
                $duplicates = [];
                $spreadsheet = IOFactory::load($this->file->getRealPath());
                $sheet = $spreadsheet->getActiveSheet();
                $highestRow = $sheet->getHighestDataRow();
                for ($row = 2; $row <= $highestRow; $row++) {
                    $serialNumber = trim($sheet->getCell('A' . $row)->getValue());
                    if ($serialNumber) {
                        in_array($serialNumber, $serialNumbers) ? $duplicates[] = $serialNumber : $serialNumbers[] = $serialNumber;
                    }
                }
                if (!empty($duplicates)) {
                    $this->dispatch('swal:toast', ['type' => 'error', 'message' => 'Duplicate serial number found in the Excel file!']);
                    return;
                }
                $count = count($serialNumbers);
                if ($count !== (int) $this->quantity) {
                    $this->dispatch('swal:toast', ['type' => 'error', 'message' => 'Quantity is not match.']);
                    return;
                }
                $dbSerials = JobcardSerialNumber::where('is_unknown_serailnumber', 0)
                    ->where('product_id', $this->product_id)
                    ->where('is_servicecenter', 1)
                    ->where('servicecenter_id', $this->user_ids)
                    ->whereIn('serial_number', $serialNumbers)
                    ->where($column, 1)
                    ->get();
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

            } else {
                $serialNumbers = [];
                $duplicates = [];
                $tags_arr = explode(',', $this->tags);
                foreach ($tags_arr as $row) {
                    $serialNumber = trim($row);
                    if ($serialNumber) {
                        in_array($serialNumber, $serialNumbers) ? $duplicates[] = $serialNumber : $serialNumbers[] = $serialNumber;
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
                $dbSerials = JobcardSerialNumber::where('is_unknown_serailnumber', 0)
                    ->where('product_id', $this->product_id)
                    ->where('is_servicecenter', 1)
                    ->where('servicecenter_id', $this->user_ids)
                    ->whereIn('serial_number', $serialNumbers)
                    ->where($column, 1)
                    ->get();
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

        } else {
            for ($i = 1; $i <= $this->quantity; $i++) {
                $adminSerialNumber = JobcardSerialNumber::where('is_unknown_serailnumber', 1)
                    ->where('product_id', $this->product_id)
                    ->where('is_servicecenter', 1)
                    ->where('servicecenter_id', $this->user_ids)
                    ->whereNot('jobcard_product_id', $product_stock_id->id)
                    ->where($column, 1)
                    ->first();
                if (!empty($adminSerialNumber)) {
                    $sids[] = $adminSerialNumber->id;
                    $adminSerialNumber->update(['jobcard_product_id' => $product_stock_id->id]);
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
        JobCardProduct::destroy($this->productStockChallan_id);
        
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Receipt deleted successfully!']);
      }

      public function resetModelForm()
      {
          $this->reset(['product_id', 'materialCode', 'quantity', 'file', 'showModal', 'unknownsSerialNumber', 'tags', 'serailNumber', 'productSerialNumber']);
          $this->resetErrorBag();
      }
      
    public function store()
    { 
        $this->validate();
          if (empty($this->productStocks) || count($this->productStocks) === 0) {
                $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'No Job Card Product found!']);
                return;
            }
       $uniqueCode = generateSequentialPO('Jobcard','jobcard_unicode','ASC');
        $jobcards = JobCardProduct::where('time', $this->time)->whereNotNull('jobcard_serial_numbers')->get();
     
        $userid = Auth::guard('web')->user()->id;

        $productStock =  Jobcard::create([
            'date' => $this->date,
            'from' => $userid,
            'to' => 1,//Admin = 1;
            'reciever_type' => 5,//Return From Service center to Admin
            'transfer_type' => 2,
            'is_accept' => 0,
            'product_type' => $this->product_type,
            'status' => 0,
            'remark' => $this->remark,
            'jobcard_unicode' => $uniqueCode,
            'is_admin' => 2,
            'servicecenter_id' => $userid,
            'is_servicecenter'=>3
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
                    'is_admin' => 2,
                    'is_servicecenter' => 3,
                    'is_fresh' => $is_fresh,
                    'is_damage' => $is_damage,
                ]);
            }
        // }
    }  
    
   
     invoiceServiceCenterToAdmin($productStock->id);
        // addNotificationLog('job_card',$productStock->id,$userid,1,'return',$userid,0,1,3,1,2);
    
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Stock Added Successfully.']);
        $this->resetForm();
        return redirect(route('jobcard.productstock'));
    }
    private function resetForm()
    {
        $this->stoa_date = "";
        $this->vertical_mobile = "";
        $this->remark = "";
        $this->plant = "";
        $this->admins = "";
        $this->date = "";
        $this->file = "";
        $this->quantity = "";
        $this->product_id = "";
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
