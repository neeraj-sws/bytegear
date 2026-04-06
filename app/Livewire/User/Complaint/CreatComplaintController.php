<?php

namespace App\Livewire\User\Complaint;

use App\Models\City;
use App\Models\BlockSerialNumber;
use App\Models\Complaint;
use App\Models\ComplaintSerialNumber;
use App\Models\Customer;
use App\Models\Jobcard;
use App\Models\JobCardProduct;
use App\Models\JobcardSerialNumber;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductSerial;
use App\Models\ServiceCenter;
use App\Models\ServiceCenterStock;
use App\Models\TransactionDetail;
use App\Models\DummyComplaintProduct;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Livewire\WithFileUploads;
use App\Models\Setting;
use App\Models\UploadImage;
use Illuminate\Support\Facades\Http;

class CreatComplaintController extends Component
{

    use WithFileUploads;

    public $isEdit = false;
    public $jobSheetDate,$product_category,$product_id,$modelNumber,$hsmNumber,$serialNo,$invoiceNo,$invoiceDate,$inWarranty,$remark,$searchCustomer,$name,$email,$mobile,$address,$customerType,$receiveType,$courierName,$docketNumber,$walkinNumber,$walkinName,$products=[];
    public $productMsg = '';
    public $productMsgVisible = false,$is_courier =false;
    public $showModal = false,$showProductModal = false, $cs_name,$cs_email,$cs_mobile_number,$cs_city_id,$cs_status,$cities=[],$showSerial= false,$showUnknownSerial= false,$serialNoFile,$serialNoCount,$uniqueCode,$fileValidation = false,$showSerailNumberModel = false,$AllserialNumbers= [],$serialNumbers =[];
    public $materialCode,$unknownsSerialNumber,$productIdss,$quantity,$setting,$file,$tags,$productStocks,$time,$user_ids,$ComplaintIds =[],$productStockChallan_id,$code,$type = 'manual',$service_complaint_code;
     public $invoiceFile, $invoiceFileUrl,$showInvoiceInput = false;
     
     protected $listeners = ['productstockdelete'];
      protected function rules()
    {
        $rules = [
            'invoiceNo'     => 'required',
            'invoiceDate'   => 'required',
            'inWarranty'    => 'required',
            'searchCustomer'=> 'required',
            'receiveType'   => 'required',
        ];
    
        if ($this->receiveType === 'courier') {
            $rules['courierName']  = 'required|string';
            $rules['docketNumber'] = 'required|string';
        }
    
        if ($this->receiveType === 'walkin') {
            $rules['walkinNumber'] = 'required|digits:10|numeric';
            $rules['walkinName']   = 'required|string';
        }
    
        return $rules;
    }
    
    protected function messages()
    {
        return [
            'walkinNumber.required' => 'Phone number is required.',
            'walkinNumber.digits'   => 'Phone number must be exactly 10 digits.',
            'walkinNumber.numeric'  => 'Phone number must contain only numbers.',
    
            'walkinName.required' => 'Name is required.',
            'walkinName.regex'    => 'Name must contain only letters and spaces.',
        ];
    }

    public function mount()
    {
        $this->time = time();
        $this->jobSheetDate = date('Y-m-d');
        $this->uniqueCode = $this->jobSheetDate.time();
         $id = Auth::guard('web')->user()->id;
        $this->code = rand(0,9999).'-'.$id;
       
        $serviceCenter = ServiceCenter::find($id);
       $prefix = strtoupper(substr($serviceCenter->name, 0, 2));
        $lastCode = Complaint::where('service_complaint_code', 'like', $prefix . '-%')
            ->orderByDesc('id')
            ->value('service_complaint_code');
        
        if ($lastCode) {
            $lastNumber = (int) substr($lastCode, strlen($prefix) + 1);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        // always 2 digit number (01, 02, 03...)
        $this->service_complaint_code = $prefix . '-' . str_pad($newNumber, 2, '0', STR_PAD_LEFT);
        $this->setting  =  Setting::where('meta_key','quantity')->first();
    }
    
     public function addItems(){
     
    
     $productIds =JobCardProduct::with('Product.jobcardProductSn')
        ->where('time',$this->time)->where('is_id',$this->searchCustomer)->where('reciever_type',7)
        ->pluck('product_id')
        ->toArray();
        $this->products =  Product::whereNotIn('id', $productIds)->get();
        $this->showProductModal = true;
    }
    
    
    public function selectData($id)
    {
        $product= Product::find($id);
        $this->materialCode = $product->hsn_number;
    }

    public function render()
    {
        $serviceCenters = ServiceCenter::where('status',2)->get();
        
         $this->productStocks = DummyComplaintProduct::with('Product')
        ->where('code',$this->code)->get();
       
        $productCategories = ProductCategory::get();
        $customers = Customer::where('is_complaint_user',1)->where('status',1)->get();
        return view('livewire.user.complaint.creatComplaintcontroller',compact('serviceCenters','productCategories','customers'));
    }
    
    
    
    
    
   public function storeSerialNumber()
    { 
        
        $id = Auth::guard('web')->user()->id;
        $serviceCenter = ServiceCenter::find($id);
        $complainCode = generateSequentialComplaintNumber();
        
        $validations = [
            'product_id' => 'required',
            'quantity' => 'required',
        ];
        
         if ($this->unknownsSerialNumber == 0) {
             if($this->type == 'excel'){
                $validations['file'] = 'required|mimes:xlsx,xls';
            }else{
                $validations['tags'] = 'required|string';
            }
        } 
        $this->validate($validations);
            
        
        if($this->unknownsSerialNumber != 1){
              if($this->type == 'excel'){ 
                $spreadsheet = IOFactory::load($this->file->getRealPath());
                $sheet = $spreadsheet->getActiveSheet();
           
                foreach ($sheet->getRowIterator() as $row) {
                    if ($row->getRowIndex() == 1) {
                        continue;
                    }
                
                    $rowData = [];
                    foreach ($row->getCellIterator() as $cell) {
                        $rowData[] = $cell->getFormattedValue();
                    }
                    if (!empty($rowData[0])) {
                        $serialNumbers[] = $rowData[0]; 
                    }
                    $serialNumber = $rowData[0];
                    }
            }else{  
                $tags_arr = explode(',',$this->tags);
                foreach ($tags_arr as $row) {
                    $serialNumber = $row;
                    $serialNumbers[] = $serialNumber;
                }
            }
            $count = count($serialNumbers);
              if ($count !== (int) $this->quantity) {
                $this->dispatch('swal:toast', [
                    'type' => 'error',
                    'message' => "The quantity in the Excel file must be exactly {$this->quantity}!"
                ]);
                return;
            }
            
            $serviceSenterSerialNumber =  JobcardSerialNumber::whereIn('serial_number',$serialNumbers)->get();
             if(!empty($serviceSenterSerialNumber)){
                 if(count($serviceSenterSerialNumber) > 0){
                       $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Check the serial number it is already available.']);
                        return;
                 }
             }
             
             
            foreach($serialNumbers as $serialNumber){
                $serialNumber = trim($serialNumber);
                if ($serialNumber) {
                    if (in_array($serialNumber, $this->AllserialNumbers)) {
                        $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Duplicate value found.']);
                        return;
                    } else {
                        $this->AllserialNumbers[] = $serialNumber;
                    }
                }
            }
                
           
                 foreach($serialNumbers as $serialNumber){
                    if(!empty($serialNumber)){
                        DummyComplaintProduct::create([
                            'code' => $this->code,
                            'serial_number' => $serialNumber,
                            'unknown_serial_number' =>0,
                            'product_id' => $this->product_id,
                            'modelNumber' => $this->modelNumber,
                            'hsmNumber' => $this->materialCode,
                            'seral_type' => 1,
                        ]);
                    }
                }
            
        }else{
            $quantity = $this->quantity;
           
             for($i = 1; $i <=$quantity; $i++){
                     DummyComplaintProduct::create([
                        'code' => $this->code,
                        'serial_number' => creatUnknownSerialNumber($this->product_id).'_'.$i,
                        'unknown_serial_number' =>1,
                        'product_id' => $this->product_id,
                        'modelNumber' => $this->modelNumber,
                        'hsmNumber' => $this->materialCode,
                        'seral_type' => 0,
                    ]);
                }
        }
        
        $this->dispatch('swal:toast',['type' => 'success','title'=>'','message'=>'Added successfully!']);
        $this->resetModelForm();
        $this->showProductModal = false;
        
    }

  public function store()
    {  
        $productId = '';
        if($this->showInvoiceInput){
            if(empty($this->invoiceFile)){
               return $this->addError('invoiceFile',"The invoice file field is required.");
            }
         }
        $this->validate();
        $id = Auth::guard('web')->user()->id;
        $serviceCenter = ServiceCenter::find($id);
        $coustomer = Customer::find($this->searchCustomer);
        $complainCode = generateSequentialComplaintNumber();
        $dummycomplaints = DummyComplaintProduct::where('code',$this->code)->get();
        $complainCodes=array();
        foreach($dummycomplaints as $dummycomplaint)
        {
            $complainCode = generateSequentialComplaintNumber();
        $cate = Product::find($dummycomplaint->product_id);
        $emp = Complaint::create([
            'inWarranty' => $this->inWarranty,
            'productCategory' => $cate->product_category,
            'jobSheetDate' => $this->jobSheetDate,
            'product_id' => $dummycomplaint->product_id,
            'modelNumber' => $dummycomplaint->modelNumber,
            'hsmNumber' => $dummycomplaint->hsmNumber,
            'invoiceNo' => $this->invoiceNo,
            'invoiceDate' => $this->invoiceDate,
            'serialNo' =>$this->serialNoCount ?? 1, // storing count of serial number
            'remark' => $this->remark,
            'searchCustomer' => $this->searchCustomer, // customer id
            'customerType' => $this->customerType == 0 ? 'customer' : ($this->customerType == 1 ? 'distributor' : 'dealer'),
            'receiveType' => $this->receiveType,
            'courierName' => $this->courierName,
            'docketNumber' => $this->docketNumber,
            'complain_code' => $complainCode,
            'service_center_id' =>$serviceCenter->id,
            'walkinname' => $this->walkinName,
            'walkinnumber' => $this->walkinNumber,
            'service_complaint_code' => $this->service_complaint_code,
            'code' => $this->code,
            'invoice_file_id' => $this->invoiceFileUrl?->id ?? 0,
        ]);
        
           
       
           if(!empty($dummycomplaint->serial_number)){
                ComplaintSerialNumber::create([
                    'serial_number' => $dummycomplaint->serial_number,
                    'unknown_serial_number' =>$dummycomplaint->unknown_serial_number,
                    'seral_type' =>1,
                    'unique_code' =>$this->uniqueCode,
                    'complaint_id' => $emp->id,
                ]);
                
                
                $this->createJobCardForDefectiveProduct($emp->id, $dummycomplaint);

                $blockedSerials = $this->getBlockedSerialsForComplaint($emp);
                if (! empty($blockedSerials)) {
                    $templateId = 'blocked_serial_number_notification';
                    $templateArgs = [
                        $serviceCenter->name ?? 'Service Center',
                        $emp->complain_code,
                        ucfirst(optional($coustomer)->full_name ?? '-'),
                        trim(($cate->product_name ?? '-') . ' ' . ($cate->model_num ?? '')),
                        implode(', ', $blockedSerials),
                    ];

                    self::sendWhatsappNotification(blockedSerialNumberNotificationPhone, $templateId, $templateArgs);
                }
               
            }
                
            $complainCodes[] = $complainCode;
    }
    
        $phone = '91' . $coustomer->phone;
        $templateId = "complaint_raised_service_center_07_new";
        $templateArgs = [
            ucfirst($coustomer->full_name),
            implode(',',$complainCodes),
            $emp->service_complaint_code,
            $emp->complain_code
        ];

        self::sendWhatsappNotification($phone, $templateId, $templateArgs);
    
    //  DummyComplaintProduct::where('code', $this->code)->delete();
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Complaint added successfully!']);
        $this->resetForm();
        return redirect('complaints');

    }
    
    public function openSerialNumber(){
        $this->validate([
            'serialNoCount' => 'required|numeric|min:1',
        ]);
        $this->showSerailNumberModel = true;

        $this->reset('serialNumbers');  
        for ($i=0; $i < $this->serialNoCount; $i++) { 
            $this->serialNumbers[] = '';
        }
    }
    public function closeSerailNumberModel(){
        $this->showSerailNumberModel = false;

    }

    public function storeSerailCSNumber(){
        // dd($this->serialNumbers);
        $this->validate([
                'serialNumbers' => 'required|array',
                'serialNumbers.*' => 'required',
        ],[
            'serialNumbers.*' => 'This field is required.',
        ]);
         $serviceSenterSerialNumber =  JobcardSerialNumber::where('is_unknown_serailnumber',0)->whereIn('serial_number',$this->serialNumbers)->get();
         if(!empty($serviceSenterSerialNumber)){
             if(count($serviceSenterSerialNumber) > 0){
                   $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Check the serial number it is already available.']);
                    return;
             }
         }
        $this->AllserialNumbers = [];
        $serialNumber = [];
        foreach($this->serialNumbers as $serialNumber){
            $serialNumber = trim($serialNumber);
            if ($serialNumber) {
                if (in_array($serialNumber, $this->AllserialNumbers)) {
                    $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Duplicate value found.']);
                    return;
                } else {
                    $this->AllserialNumbers[] = $serialNumber;
                }
            }
        }
        $this->showSerailNumberModel = false;
    }

    public function createJobCardForDefectiveProduct($complaintId,$democomplaintId){
       
        $complaint =  Complaint::with('complaintSerialNumbers')->find($complaintId);
         $productData = Product::where('id',$complaint->product_id)->first();

        $complaintSerials = collect($complaint->complaintSerialNumbers)
            ->pluck('serial_number')
            ->map(fn ($serial) => strtoupper(trim((string) $serial)))
            ->filter()
            ->unique()
            ->values()
            ->toArray();

        $blockedSerials = $this->getBlockedSerialsForComplaint($complaint);
        $isBlockedSerial = ! empty($blockedSerials);
        
        $quantity = 1;
      
        
        $product_stock_id = JobCardProduct::create([
            'product_id' => $complaint->product_id, 
            'quantity' =>  $quantity, 
            'time'=>$this->time,
            'price' => $productData->price,
            'tax'=> $productData->tex,
            'commission'=> $productData->commission ?? 0,
            'is_id' => $this->searchCustomer ?? '',
            'reciever_type' =>7,
            'is_fresh' => 1,
            'is_dispatch' => 1,
        ]);
        $sids = [];
        foreach($complaint->complaintSerialNumbers as $serialNumber){
                $sn= JobcardSerialNumber::create([
                    'product_id' => $complaint->product_id,
                    'jobcard_product_id' => $product_stock_id->id,
                    'is_customer' => 0,
                    'customer_id' =>$this->searchCustomer ?? '',
                    'serial_number' => $serialNumber->serial_number, 
                    'is_damage' => 1, 
                    'is_fresh' => 0, 
                    'is_servicecenter' =>1, 
                    'is_unknown_serailnumber' => $serialNumber->unknown_serial_number, 
                    'servicecenter_id' => $complaint->service_center_id,
                    'is_blocked_serial_number' => $isBlockedSerial ? 1 : 0, 
                ]);
    
                $sids[] = $sn->id;
            }
        
            $product_stock_id->jobcard_serial_numbers = json_encode($sids);
           
            $uniqueCode = generateSequentialPO('Jobcard','jobcard_unicode','ASC');

            $productStock =  Jobcard::create([
                'date' => date('Y-m-d'),
                'from' => 0, //ERP = 0,
                'to' =>$this->searchCustomer ?? '', // customer id
                'transfer_type' => 1,
                'reciever_type' =>7,
                'is_accept' => 0,
                'product_type' =>2,//Fresh = 1,Defective = 2;
                'status' => 0,
                'remark' =>'Complaint received from customer for this product',
                'jobcard_unicode' => $uniqueCode,
                'is_customer' =>0,
                'customer_id'=> $this->searchCustomer ?? '',
                'complaint_id' => $complaint->id,
                'servicecenter_id' => $complaint->service_center_id, 
                'is_servicecenter' => 1, 
            ]);
                if($this->receiveType == 'courier'){
                    $currierName = $this->courierName;
                    $docketNumber = $this->docketNumber;
                    $walkin_name = 'Not available';
                    $walkin_number = 'Not available';
                }else{
                    $currierName = 'Not available';
                    $docketNumber = 'Not available';
                   $walkin_name = $this->walkinName;
                    $walkin_number = $this->walkinNumber;
                }
            $sn = TransactionDetail::create([
                'walkintranjectId' =>$walkin_number,
                'tranjectId' =>$docketNumber,
                'dateOfDispach' =>date('Y-m-d'),
                'billNoDispach' => 'Not available',
                'currierName' =>$currierName,
                'walkinname' =>$walkin_name,
                'file_id' => 0,
                'jobcard_id' => $productStock->id,
                'status' => 1,
            ]);

            $productStock->update([
                'dispatch_id' => $sn->id,
                'is_dispatch' =>2,
            ]);
            $product_stock_id->jobcard_id  = $productStock->id;
            $product_stock_id->save();
            invoiceErpToCustomer($productStock->id);
            if($democomplaintId){
          
            }
    }

    private function getBlockedSerialsForComplaint(Complaint $complaint): array
    {
        $complaintSerials = collect($complaint->complaintSerialNumbers)
            ->pluck('serial_number')
            ->map(fn ($serial) => strtoupper(trim((string) $serial)))
            ->filter()
            ->unique()
            ->values()
            ->toArray();

        if (empty($complaintSerials)) {
            return [];
        }

        return BlockSerialNumber::whereIn('seral_number', $complaintSerials)
            ->whereHas('blockSerialProduct', function ($q) use ($complaint) {
                $q->where('is_active', 1)
                    ->where('product_id', $complaint->product_id);
            })
            ->pluck('seral_number')
            ->map(fn ($serial) => strtoupper(trim((string) $serial)))
            ->filter()
            ->unique()
            ->values()
            ->toArray();
    }

    public function updatedProductCategory()
    {
        if ($this->product_category) {
            $this->products =  Product::where('product_category_id',$this->product_category)->get();
           
        } else {
            $this->products = [];
           
        }
    }

    public function updatedProductId()
    {
        if ($this->product_id) {
           
            $product = Product::find($this->product_id);
              if($product){
                $this->materialCode = $product->hsn_number;
                $this->product_category = $product->product_category_id;
                $this->modelNumber = $product->model_num;
                $this->unknownsSerialNumber = $product->unknown_serial_number;
                if($this->unknownsSerialNumber == 0){
                     $this->showSerial = true;
                }else{
                     $this->showSerial = false;
                }
               
              }

           
        }
    }

    public function updatedSearchCustomer()
    {
        if ($this->searchCustomer) {
            $customer =Customer::find($this->searchCustomer);
          
            $this->name = $customer->full_name;
            $this->email = $customer->email;
            $this->mobile = $customer->phone;
            $this->address = $customer->address;
            $this->showInvoiceInput = $customer->claim_user_type == 0 ? true : false;
        } 
    }
    public function updatedReceiveType()
    {
        if ($this->receiveType == 'courier') {
            $this->is_courier = true;
        } else{
            $this->is_courier = false;
        }
    }

    public function showCsForm(){
        $this->showModal = true;
        // $this->customerType = 0;
        $this->cities = City::all();
    }

    public function closeCsForm(){
        $this->reset(['cs_name', 'cs_email', 'cs_mobile_number', 'cs_city_id', 'cs_status','customerType']);
        $this->resetErrorBag(); 
        $this->showModal = false;
        
    }

    public function storeCustomer(){

        $this->validate([
            'cs_name' => 'required|string',
            // 'cs_email' => 'required|email|unique:receipt,email',
            'cs_mobile_number' => 'required|numeric|digits:10',
            'cs_city_id' => 'required',
            'customerType' => 'required',
        ], [
            'cs_name.required' => 'Name is required',
            // 'cs_email.required' => 'Email is required',
            // 'cs_email.email' => 'Enter a valid email address',
            // 'cs_email.unique' => 'This email already exists',
            'cs_mobile_number.required' => 'Mobile number is required',
            'cs_mobile_number.numeric' => 'Mobile number must be numeric',
            'cs_mobile_number.digits' => 'Mobile number must be 10 digits',
            'cs_city_id.required' => 'City is required',
            'customerType.required' => 'Customer Type is required',
        ]);

      $customer =  Customer::create([
            'full_name' => $this->cs_name,
            'email' => $this->cs_email,
            'phone' => $this->cs_mobile_number,
            'city' => $this->cs_city_id,
            'status' => 1,
            'is_claim_user' =>1,
            'is_complaint_user' => 1,
            'claim_user_type' =>$this->customerType,
            'role' =>0,
        ]);
        
          $this->name = $customer->full_name;
            $this->email = $customer->email;
            $this->mobile = $customer->phone;
            $this->address = $customer->address;
            $this->searchCustomer = $customer->id;
            $this->dispatch('setSearchCustomer', ['id' => $customer->id]);

        
        $this->reset(['cs_name', 'cs_email', 'cs_mobile_number', 'cs_city_id', 'cs_status','customerType']);
        $this->resetErrorBag(); 
        $this->showModal = false;
    }


    public function updatedSerialNoFile()
    {
        $totalDataRows = 0;
        $this->validate([
            'serialNoFile' => 'required|mimes:xlsx,xls|max:10240', 
        ]);

        try {
          
            
            $spreadsheet = IOFactory::load($this->serialNoFile->getRealPath());
            $sheet = $spreadsheet->getActiveSheet();
            $highestRow = $sheet->getHighestDataRow();
            $totalDataRows = $highestRow - 1;
            if($this->serialNoCount != $totalDataRows){
                return $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Count not match correct is '.$totalDataRows.'.']);
            }
            
            $serialNumbers = [];
            $duplicates = [];
            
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
            if(empty($duplicates)){
                $complaintSerialNumber = ComplaintSerialNumber::whereIn('serial_number',$serialNumbers)->get();
                if($complaintSerialNumber->count() > 0){
                    foreach($complaintSerialNumber as $serialNumber){
                        if($serialNumber->serial_number != null){
                            $duplicates[] = $serialNumber->serial_number;
                        }
                    }
                    $duplicatesSerialnumber =  implode(',',$duplicates);
                    return $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Serial number already exists. '.$duplicatesSerialnumber.'']);
                }
                $this->fileValidation = true;
                return $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'No issue found in excel.']);
            }else{

               return $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Duplice value found in excel. '.implode(',',$duplicates).'']);
            }
    
        } catch (\Exception $e) {
            return $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Error reading file: '.$e->getMessage().'']);
        }
    }
    
    public function resetModelForm()
    {
        $this->reset(['product_id', 'materialCode', 'quantity', 'file','unknownsSerialNumber', 'showProductModal','tags']);
        $this->resetErrorBag(); 
    }


    private function resetForm()
    {
        $this->inWarranty="";
        $this->jobSheetDate="";
        $this->serialNo="";
        $this->invoiceNo="";
        $this->invoiceDate="";
        $this->searchCustomer="";
        $this->customerType="";
        $this->name="";
        $this->mobile="";
        $this->address="";
        $this->email="";
        $this->receiveType="";
        $this->remark="";
       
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
    
      public function productstockdelete()
      {
          $item = DummyComplaintProduct::select('serial_number')->where('unknown_serial_number',0)->where('id',$this->productStockChallan_id)->first();
                if($item){
                    $serialNumber = trim($item->serial_number);
                    if ($serialNumber) {
                        if (in_array($serialNumber, $this->AllserialNumbers)) {
                            $this->AllserialNumbers = array_values(array_diff($this->AllserialNumbers, [$serialNumber]));
                        }
                    }
                }
        DummyComplaintProduct::destroy($this->productStockChallan_id);
       
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Product deleted successfully!']);
      }
      
      
      private function sendWhatsappNotification($phone, $templateId, $templateArgs = [])
    {
        $payload = [
            "type" => "template",
            "templateId" => $templateId,
            "templateLanguage" => "en",
            "templateArgs" => $templateArgs,
            "sender_phone" => $phone,
        ];

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post('https://api.nextel.io/API_V2/Whatsapp/send_template/eXYyQnoySkpmQU1sNC9WR3dJbVRMdz09', $payload);
        if ($response->successful()) {
            return true;
        }

        $statusCode = $response->status();
        $errorMessage = $response->body();
        return false;
    }

    public function updatedInvoiceFile()
    {

        $this->validate([
            'invoiceFile' => ['required'],
        ]);

        if (!empty($this->invoiceFile)) {
            $path = $this->invoiceFile->store("complaint/invoice/", "public_root");
            $uploadid = UploadImage::create([
                "file" => $path,
            ]);
            $this->invoiceFileUrl  = $uploadid;
        }

         $this->dispatch('swal:toast', ['type' => 'success', 'title' => 'Invoice uploaded Successfully',]);
    }
}
