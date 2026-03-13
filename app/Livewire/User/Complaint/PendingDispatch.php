<?php

namespace App\Livewire\User\Complaint;

use App\Models\Complaint;
use App\Models\Jobcard;
use App\Models\JobCardProduct;
use App\Models\JobcardSerialNumber;
use App\Models\Product;
use App\Models\ProductSerial;
use App\Models\Replace;
use App\Models\SCProduct;
use App\Models\ServiceCenterProductStock;
use App\Models\ServiceCenterStock;
use Livewire\Component;
use App\Models\UploadImage;
use App\Models\TransactionDetail;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Mpdf\Mpdf;
use Illuminate\Support\Facades\View;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Livewire\WithFileUploads;
use App\Models\Customer;
use Illuminate\Support\Facades\Http;


class PendingDispatch extends Component
{
    use WithPagination;
    use WithFileUploads;

    protected $paginationTheme = 'bootstrap';
    public $isEdit = false;
    public $isAdd = false;
    public $showModal = false;
    public $showReplacement = false;
    public $RWR = false;
    public $editId =0;
    public $defectiveproduct,$defectiveSerialNumber,$product,$complaintNumber,$replacementSerialNumber,$without_serial_number,$RwrRemark,$isSerialNumber=false,$unknownSerialQty = 1,$serialNoFile,$user_ids,$product_id,$maxQuantity,$selectreplacenos;
    
    public $walkinName,$walkinNumber,$receiveType,$courierName,$docketNumber;
    public $tranjectId,$dateOfDispach,$billNoDispach,$currierName,$dispatch_img;
    public $uploadedImageId,$uniqueId;
    public $iconName, $icon_id,$icon,$iconImage=[],$complaint;
    public $otp = "", $OTPText = "Send OTP", $ShowCreditNotes;
    public $creditNoteFile, $creditNoteFileUrl,$coustomerNumber;
     
    protected $listeners = ['openRDispatch' => 'showModel'];

    public function mount($editId = null)
    {
       $this->iconName = '';
       $this->iconImage = '';
       $this->user_ids=Auth::guard('web')->user()->id;

    }

    public function render()
    {
      
        return view('livewire.user.complaint.pending-dispatch');
    }

    public function create()
    {
        $this->isAdd = true;
    }

    public function downloadJobsheet($code)
    {
     
         $complaint = Complaint::with('ProductDetails','serviceCenter.CsProfile','serviceCenter.State','serviceCenter.City')->where('complain_code',$code)->first();
            // echo "<pre>"; print_r($complaint->toArray()); die;
            if (!$complaint) {
                return back()->with('error', 'Complaint not found.');
            }
            $complaint->description = mb_convert_encoding($complaint->description, 'UTF-8', 'UTF-8');
            $data = ['complaints' => $complaint, ];

            $html = View::make('livewire.user.complaint.complaintDocument', $data)->render();

            $mpdf = new Mpdf([
                'default_font' => 'dejavusans',
                'format' => 'A4',
            ]);
            $mpdf->WriteHTML($html);

            return response($mpdf->Output('complaint_' . $complaint->id . '.pdf', 'S'))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="complaint_' . $complaint->id . '.pdf"');
    }

    public function showModel($value, $id)
    {
        $this->showReplacement = false;
        $this->RWR = false;
        $this->ShowCreditNotes = false;
            
        if($value == 'replacement'){
            $defectiveserialnumber = [];
            $this->showReplacement = true;
           
            $this->complaint = $complaint =  Complaint::with('ProductDetails','complaintSerialNumbers')->find($id);
            $this->defectiveproduct = $complaint->ProductDetails->product_name;
            $this->product_id = $complaint->product_id;
            $this->OTPText = !empty($this->complaint->otp) ? " Resend OTP" : "Send OTP";
            if($complaint->ProductDetails->unknown_serial_number == 0){

                foreach($complaint->complaintSerialNumbers as $defectiveserialnumbers){
                    $defectiveserialnumber[] = $defectiveserialnumbers->serial_number;
                }
                $this->defectiveSerialNumber = implode(', ',$defectiveserialnumber);
            }else{
                $this->defectiveSerialNumber = $complaint->serialNo; // complain product  qty
            }
           
            
           
            $this->selectreplacenos = JobcardSerialNumber::where('is_unknown_serailnumber',0)->where('is_fresh',1)->where('product_id',$this->product_id)->where('is_admin',0)->where('is_erp',0)->where('is_servicecenter',1)->where('is_fresh',1)->where('is_customer',0)->where('servicecenter_id',$this->user_ids)->get();
            
            $this->complaintNumber = $complaint->complain_code;
            if($complaint->ProductDetails->unknown_serial_number == 0){
                $this->isSerialNumber = true;
            }
            $productstock=ServiceCenterProductStock::where('product_id',$this->product_id)->where('servicecenter_id',$this->user_ids)->first();
            $this->maxQuantity = $productstock->remaining ?? 0;
            

        }elseif($value == 'RWR'){
            $complaint =  Complaint::with('ProductDetails')->find($id);
            $this->complaintNumber = $complaint->complain_code;
           
            $this->RWR = true;
            $this->OTPText = !empty($complaint->otp) ? "Resend OTP" : "Send OTP";
        } elseif ($value == 'creditNotes') {
            $complaint = Complaint::with('ProductDetails')->find($id);
            $this->complaintNumber = $complaint->complain_code;
          
            $this->ShowCreditNotes = true;
            $this->OTPText = !empty($complaint->otp) ? "Resend OTP" : "Send OTP";
        }
        
        $coustomer = Customer::find($complaint->searchCustomer);
        $this->coustomerNumber = '91' . $coustomer->phone;
        $this->resetErrorBag();
        $this->isEdit = false; 
        $this->showModal = true; 
    }

    
    
    public function store()
    {    
        $userId = Auth::guard('web')->user()->id;
        $complaint = Complaint::where('complain_code', $this->complaintNumber)->first();
        $uniqueCode = generateSequentialPO('Jobcard','jobcard_unicode','ASC');
        $otpValidationRequired = $this->receiveType == "walkin" ?  'required|digits:6|numeric' : 'nullable|digits:6|numeric';

    
    
         $rules = [
            // 'tranjectId'=>'required',
            'dateOfDispach'=>'required',
            'receiveType'=>'required',
            'otp' => $otpValidationRequired,
            // 'currierName'=>'required',
        ];
        
        
        
        if ($this->receiveType === 'courier') {
            $rules['courierName']  = 'required|string';
            $rules['docketNumber'] = 'required|string';
         }

        if ($this->receiveType === 'walkin') {
            $rules['walkinNumber'] = ['required', 'digits:10', 'numeric'];
            $rules['walkinName']   = ['required', 'regex:/^[a-zA-Z\s]+$/'];
        }
    
        
    
        if($this->isSerialNumber){
            
              $rules['serialNoFile']  = 'required';

            $adminKnownSerialCunt =  JobcardSerialNumber::where('is_unknown_serailnumber',0)->where('is_fresh',1)->where('product_id',$this->product_id)->where('is_servicecenter',1)->where('servicecenter_id',$this->user_ids)->count();
            
            

            if($adminKnownSerialCunt < (int) $complaint->serialNo){
                $this->dispatch('swal:toast', [
                    'type' => 'error',
                    'message' => "You do not have sufficient stock for this product!"
                ]);
                return;
            }
            
            
            $serialNumbers =[];
            $serialNumbers[] =  $this->serialNoFile;
         
            $adminKnownSerialCuntStock =  JobcardSerialNumber::where('is_unknown_serailnumber',0)->where('is_fresh',1)->where('product_id',$this->product_id)->where('is_servicecenter',1)->where('servicecenter_id',$this->user_ids)->WhereIn('serial_number',$serialNumbers)->count();
            
             
            
           
        }else{ 
            $adminKnownSerialCunt =  JobcardSerialNumber::where('is_unknown_serailnumber',1)->where('is_fresh',1)->where('product_id',$this->product_id)->where('is_servicecenter',1)->where('servicecenter_id',$this->user_ids)->count();
         
            if($adminKnownSerialCunt < (int) $complaint->serialNo){
                $this->dispatch('swal:toast', [
                    'type' => 'error',
                    'message' => "You do not have sufficient stock for this product!"
                ]);
                return;
            }
           $rules['unknownSerialQty'] = ['required', 'integer', 'in:' . $complaint->serialNo];
           
        }
        
         $messages = [
            'unknownSerialQty.required' => 'The replacement serial number is required.',
            'unknownSerialQty.integer'  => 'Only whole numbers are allowed.',
            'unknownSerialQty.in'       => 'You must enter exactly ' . $complaint->serialNo . '.',
            
            'walkinNumber.required' => 'Phone number is required.',
            'walkinNumber.digits'   => 'Phone number must be exactly 10 digits.',
            'walkinNumber.numeric'  => 'Phone number must contain only numbers.',
            'walkinName.required' => 'Name is required.',
            'walkinName.regex'    => 'Name must contain only letters and spaces.',
            
            'otp.required' => 'OTP is required.',
            'otp.digits' => 'OTP  must be exactly 6 digits.',
            'otp.numeric' => 'OTP must contain only numbers.',
        ];

         $this->validate($rules, $messages);
         
         if ((!empty($this->otp)) && ($complaint->otp != $this->otp)) {
                return $this->addError('otp', 'Incorrect OTP. Please check your OTP.');
            }
       
        $totalDataRows = 0;
        if($this->isSerialNumber){
            $totalDataRows = 1; 
        }else{
            $totalDataRows = $complaint->serialNo;
        }

        $productData = Product::where('id',$this->product_id)->first();

        $serialNumbers = $serialNumbers = [];
        $sids = [];
         $product_stock_id = JobCardProduct::create([
                'product_id' => $productData->id, 
                'quantity' => $totalDataRows,
                'time'=>time(),
                'price' => $productData->price,
                'tax'=> $productData->tex,
                'commission'=> $productData->commission ?? 0,
                'is_id' => $this->user_ids,
                'reciever_type' =>3,
               
            ]);
   
        if($this->isSerialNumber){
            
                
              $serialNumber[] =  $this->serialNoFile;
                
                 $jobCardSerialNumber = $existingRecord = JobcardSerialNumber::where('product_id',$this->product_id)->where('serial_number', $serialNumber)->where('is_fresh',1)->whereNot('jobcard_product_id',$product_stock_id->id)->first();
                if ($existingRecord) {
                    $sids[] = $existingRecord->id;
                    $existingRecord->update([
                        'jobcard_product_id' => $product_stock_id->id,
                        'is_customer' =>1,
                        'customer_id' => $complaint->searchCustomer,
                    ]);
                }
           
        }else{
            for($i = 1; $i <=$totalDataRows; $i++){
                 $jobCardSerialNumber = $adminSerialNumber =  JobcardSerialNumber::where('is_unknown_serailnumber',1)->where('product_id',$this->product_id)->where('is_fresh',1)->where('is_servicecenter',1)->where('servicecenter_id',$this->user_ids)->whereNot('jobcard_product_id',$product_stock_id->id)->first();
                if ($adminSerialNumber) {
                    $sids[] = $adminSerialNumber->id;
                    $adminSerialNumber->update([
                        'jobcard_product_id' => $product_stock_id->id,
                        'is_customer' =>1,
                        'customer_id' => $complaint->searchCustomer,
                    ]);
                }
            }
        }
        
            $product_stock_id->jobcard_serial_numbers = json_encode($sids);
            

            $productStock =  Jobcard::create([
                 'date' => date('Y-m-d'),
                'from' => $userId,
                'to' =>$complaint->searchCustomer,
                'reciever_type' => 3,
                'transfer_type' =>1,
                'is_accept' => 0,
                'product_type' =>1,
                'status' => 0,
                'remark' =>'Complaint Product Replacement of '.$complaint->complain_code.'',
                'jobcard_unicode' => $uniqueCode,
                'is_customer' =>1,
                'customer_id' => $complaint->searchCustomer,
                'is_dispatch' => 1,
                 'complaint_id'=>$complaint->id
            ]);

            $product_stock_id->jobcard_id = $productStock->id;
            $product_stock_id->save();

            $complaint?->update(['status' => 1,'dispatch_status'=>0,'jobcard_id' =>$productStock->id]);
            $this->storeDispatch($complaint);
            
            
         $this->tranjectId ='';
         $this->dateOfDispach ='';
         $this->billNoDispach ='';
         $this->currierName ='';
         $this->dispatch_img ='';
         $this->resetErrorBag();
         $this->resetform();
         $this->showModal = false; 
         
         
         $complaint->otp = 0;
         $complaint->without_otp = empty($this->otp) ? 1: 0;
         $complaint->save();

        $coustomer = Customer::find($complaint->searchCustomer);
        $phone = '91' . $coustomer->phone;
        $templateId = "complaint_status_replacement_07_01";

       $templateArgs = [
            ucfirst($coustomer->full_name),
            $complaint->complain_code,
            $productData?->product_name ?? "Na",
            $jobCardSerialNumber->serial_number ?? "Na",
            $complaint->complain_code
        ];

        self::sendWhatsappNotification($phone, $templateId, $templateArgs);
        
        // return $this->dispatch('swal:toast', ['type' => 'success', 'message' => 'Product Replace Successfully!']);
         $this->dispatch('refreshParent1');
       
    }
    
    public function storeDispatch($complaint){
      
       if($this->receiveType == 'courier'){
            $ctranjectId = $this->tranjectId;
            $currierName = $this->courierName;
            $docketNumber = $this->docketNumber;
            $walkin_name = 'Not available';
            $walkin_number = 'Not available';
             $wtranjectId = '';
        }else{
            $ctranjectId = '';
            $currierName = 'Not available';
            $docketNumber = 'Not available';
            $walkin_name = $this->walkinName;
            $walkin_number = $this->walkinNumber;
            $wtranjectId = $this->tranjectId;
        }
        
         $userId = Auth::guard('web')->user()->id;
         $complaint->tranjectId = $this->tranjectId;
        $complaint->dateOfDispach = $this->dateOfDispach;
        $complaint->billNoDispach = $this->billNoDispach;
        $complaint->currierName = $this->currierName;
        $complaint->dispatch_img =$this->icon->id ?? 0;
        $complaint->dispatch_status =1;
        $complaint->RwrNumber = $walkin_number;
        $complaint->delivery_receiveType = $this->receiveType;
        $complaint->RwrwalkinName = $walkin_name;
        $complaint->RwrcourierName = $currierName;
        $complaint->RwrdocketNumber = $docketNumber;
        $complaint->save();
            
            
          
            
            $freshJobCard =  Jobcard::find($complaint->jobcard_id);
            $sn = TransactionDetail::create([
                'tranjectId' =>$ctranjectId,
                'walkintranjectId' =>$wtranjectId,
                'dateOfDispach' =>$this->dateOfDispach,
                'billNoDispach' =>$this->billNoDispach,
                'currierName' => $currierName,
                'docketnumber' => $docketNumber,
                'dispachnumber' => $walkin_number,
                'walkinname' => $walkin_name,
                'receiveType' => $this->receiveType,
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
                 'date' => date('Y-m-d'),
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
   
    }
    
    

    public function storeRWR(){
       $otpValidationRequired = $this->receiveType == "walkin" ?  'required|digits:6|numeric' : 'nullable|digits:6|numeric';
       $rules = [
            'RwrRemark'=>'required',
            'receiveType'    => 'required',
            'otp' => $otpValidationRequired,
        ];
        
        
        if ($this->receiveType === 'courier') {
        $rules['courierName']  = 'required|string';
        $rules['docketNumber'] = 'required|string';
    }

    if ($this->receiveType === 'walkin') {
        $rules['walkinNumber'] = ['required', 'digits:10', 'numeric'];
        $rules['walkinName']   = ['required', 'regex:/^[a-zA-Z\s]+$/'];
    }

    $messages = [
        'walkinNumber.required' => 'Phone number is required.',
        'walkinNumber.digits'   => 'Phone number must be exactly 10 digits.',
        'walkinNumber.numeric'  => 'Phone number must contain only numbers.',
        
        'otp.required' => 'OTP is required.',
        'otp.digits' => 'OTP  must be exactly 6 digits.',
        'otp.numeric' => 'OTP must contain only numbers.',
            
        'walkinName.required' => 'Name is required.',
        'walkinName.regex'    => 'Name must contain only letters and spaces.',
    ];

    $this->validate($rules, $messages);
    
        $complaint = Complaint::where('complain_code', $this->complaintNumber)->first();
        if($complaint){
            if ((!empty($this->otp)) && ($complaint->otp != $this->otp)) {
                return $this->addError('otp', 'Incorrect OTP. Please check your OTP.');
            }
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
    
                $complaint->status =2;
                $complaint->dispatch_status =1;
                $complaint->RwrRemark =$this->RwrRemark;
                $complaint->RwrNumber = $walkin_number;
                $complaint->RwrwalkinName = $walkin_name;
                $complaint->RwrcourierName = $currierName;
                $complaint->RwrdocketNumber = $docketNumber;
                $complaint->delivery_receiveType =$this->receiveType;
                $complaint->without_otp = empty($this->otp) ? 1: 0;
                $complaint->save();
                
              
                 $freshJobCard =  Jobcard::where('complaint_id',$complaint->id)->first();
                 
                 $freshJobCardProduct = JobCardProduct::where('jobcard_id',$freshJobCard->id)->first();
            $freshJobcardSerialNumber = JobcardSerialNumber::where('jobcard_product_id',$freshJobCardProduct->id)->get();
            foreach($freshJobcardSerialNumber as $serial){
                $serial->is_customer = 1;
                $serial->is_servicecenter =0;
                $serial->servicecenter_id =0;
                $serial->save();
            }
                
                
                $this->RwrRemark = '';
                $this->receiveType = '';
                $this->walkinName = '';
                $this->walkinNumber = '';
                $this->courierName = '';
                $this->docketNumber = '';
                $this->showModal = false; 
                
                $complaint->otp = 0;
                $complaint->save();
    
                $coustomer = Customer::find($complaint->searchCustomer);
                $phone = '91' . $coustomer->phone;
                $templateId = "complaint_status_07_01";
                $templateArgs = [
                    ucfirst($coustomer->full_name),
                    "Return Without Repair (RWR)",
                    $complaint->complain_code,
                    $freshJobCardProduct?->product?->product_name ?? "",
                    $complaint->complain_code
                ];
    
                self::sendWhatsappNotification($phone, $templateId, $templateArgs);
                
                // return $this->dispatch('swal:toast', ['type' => 'success', 'message' => 'Product Replace Successfully!']);
                 $this->dispatch('refreshParent1');
            }else{
                return $this->dispatch('swal:toast', ['type' => 'error', 'message' => 'Product not match!']);
            }
           
    }

    public function UpdatedSerialNoFileolld(){
     
       $serviceSenterStock =  ServiceCenterProductStock::with('productStock')->where('servicecenter_id',$this->user_ids)->whereNot('remaining',0) 
        ->where('product_id',$this->product_id) 
        ->first();
        if(empty($serviceSenterStock)){
            $this->dispatch('swal:toast', [
                'type' => 'error',
                'message' => "No stock available for this product!"
            ]);
            return;
        }
        $totalDataRows = 0;
        $this->validate([
            'serialNoFile' => 'required', 
        ]);
        $productDatas = JobCardProduct::where('jobcard_id',0)
        ->where('product_id', $this->product_id)->where('is_id',$this->user_ids)->where('reciever_type',2)
        ->get();
      
        $productDispatchs = JobCardProduct::where('is_dispatch',0)->where('jobcard_id', '!=', 0)
        ->where('product_id', $this->product_id)->where('is_id',$this->user_ids)->where('reciever_type',2)
        ->get();
       
        $maxqty=0;
        $data_qtys=0;
        $data_qty=0;
        $qty=0;

        if ($productDispatchs->isNotEmpty()) {
            foreach ($productDispatchs as $productDispatch) {
            $dataJobCard=Jobcard::where('id',$productDispatch->jobcard_id)->where('reciever_type',2)->first();
            if( $dataJobCard){
               
            }else{
                $maxqty+= $productDispatch->quantity;
            }
            }
            $data_qtys=$maxqty;
        }

        if ($productDatas->isNotEmpty()) {
            foreach ($productDatas as $productData) {
                $data_qty += $productData->quantity;
            }
        }
        if ($productDispatchs->isNotEmpty() && $productDatas->isNotEmpty()) {
            $qty = $this->maxQuantity-($data_qtys + $data_qty);
        } elseif ($productDispatchs->isNotEmpty()) {
            $qty = $this->maxQuantity - $data_qtys;
        } elseif ($productDatas->isNotEmpty()) {
            $qty = $this->maxQuantity - $data_qty;
        } else {
            $qty = $this->maxQuantity;
        }

        $spreadsheet = IOFactory::load($this->serialNoFile->getRealPath());
        $sheet = $spreadsheet->getActiveSheet();
        $totalDataRows = $sheet->getHighestRow() - 1; 
        
        if ($totalDataRows != count(explode(',',$this->defectiveSerialNumber))) {
            $message = "Quantity is not match.";
            $this->dispatch('swal:toast', [
                    'type' => 'error',
                    'message' => $message,
                ]);
                return;        
        }

        if ($totalDataRows > $qty) {
            if($qty==0){
                $message = "No quantity remaining in this product's stock!";
                $this->dispatch('swal:toast', [
                        'type' => 'error',
                        'message' => $message,
                    ]);
                    return;
            }else{
            $message = "The quantity must be less than or equal to " . $qty . "!";
            $this->dispatch('swal:toast', [
                    'type' => 'error',
                    'message' => $message,
                ]);
                return;
            }
        }
      
        $productData = Product::where('id',$this->product_id)->first();

        $serialNumbers = [];
        $sids = [];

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
            $serviceSenterSerialNumber =  JobcardSerialNumber::where('is_unknown_serailnumber',0)->where('is_fresh',1)->where('product_id',$this->product_id)->where('is_customer',0)->where('is_erp',0)->where('is_admin',0)->where('is_servicecenter',1)->where('servicecenter_id',$this->user_ids)->whereIn('serial_number',$serialNumbers)->get();
      
            $count = count($serialNumbers);
       
            if ($count !== (int) $totalDataRows) {
                $this->dispatch('swal:toast', [
                    'type' => 'error',
                    'message' => "Quantity is not match."
                ]);
                return;
            }

             $this->dispatch('swal:toast',['type' => 'success','title'=>'','message'=>'No error Found!']);
    }

    public function resetform(){
        $this->replacementSerialNumber = '';
        $this->without_serial_number = '';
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
    
        // $this->dispatch('swal:toast', ['type' => 'success', 'title' => 'Service icon uploaded',]); 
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

    public function resendOTP($complaintnumber)
    {
        $complaint = Complaint::where('complain_code', $complaintnumber)->select('id', 'complain_code', 'searchCustomer', 'product_id', 'otp')->first();
        do {
            $otp = rand(100000, 999999);
        } while (Complaint::where('otp', $otp)->exists());

        $phone = '91' . $complaint->Customer->phone;
        $templateId = "complaint_otp";
        $templateArgs = [
            $otp
        ];
        self::sendWhatsappNotification($phone, $templateId, $templateArgs);
        $complaint->otp = $otp;
        $complaint->save();
        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => $this->OTPText . ' Successfully']);
        $this->OTPText = "Resend OTP";
    }
    
    
    public function storeCreditNotes()
    {

        if (empty($this->creditNoteFile)) {
            return $this->addError('creditNoteFile', "The Credit Notes file field is required.");
        }

        $complaint = Complaint::where('complain_code', $this->complaintNumber)->first();
        if ($complaint) {

            if ($this->receiveType == 'courier') {
                $currierName = $this->courierName;
                $docketNumber = $this->docketNumber;
                $walkin_name = 'Not available';
                $walkin_number = 'Not available';
            } else {
                $currierName = 'Not available';
                $docketNumber = 'Not available';
                $walkin_name = $this->walkinName;
                $walkin_number = $this->walkinNumber;
            }

            $complaint->status = 3;
            $complaint->dispatch_status = 0;
            $complaint->RwrRemark = $this->RwrRemark;
            $complaint->RwrNumber = $walkin_number;
            $complaint->RwrwalkinName = $walkin_name;
            $complaint->RwrcourierName = $currierName;
            $complaint->RwrdocketNumber = $docketNumber;
            $complaint->delivery_receiveType = $this->receiveType;
            $complaint->save();


            $this->RwrRemark = '';
            $this->receiveType = '';
            $this->walkinName = '';
            $this->walkinNumber = '';
            $this->courierName = '';
            $this->docketNumber = '';
            $this->showModal = false;
            $complaint->otp = 0;
            $complaint->save();

            $freshJobCard =  Jobcard::where('complaint_id',$complaint->id)->first();
            $freshJobCardProduct = JobCardProduct::where('jobcard_id',$freshJobCard->id)->first();
            $coustomer = Customer::find($complaint->searchCustomer);
            $phone = '91' . $coustomer->phone;
            $templateId = "complaint_status_07_01";
            $templateArgs = [
                ucfirst($coustomer->full_name),
                "Credit Note",
                $complaint->complain_code,
                $freshJobCardProduct?->product?->product_name ?? "",
                $complaint->complain_code
            ];
          
            self::sendWhatsappNotification($phone, $templateId, $templateArgs);
             $this->dispatch('refreshParent1');
            return $this->dispatch('swal:toast', ['type' => 'success', 'message' => 'Product Credit Notes Successfully!']);;
        } else {
            return $this->dispatch('swal:toast', ['type' => 'error', 'message' => 'Product not match!']);
        }
    }
    
    
    public function updatedCreditNoteFile()
    {
        $this->validate([
            'creditNoteFile' => ['required'],
        ]);

        if (!empty($this->creditNoteFile)) {
            $path = $this->creditNoteFile->store("complaint/credit_note/", "public_root");
            $uploadid = UploadImage::create([
                "file" => $path,
            ]);
            $this->creditNoteFileUrl  = $uploadid;
        }

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => 'File uploaded Successfully',]);
    }
    
}
