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
use App\Models\ComplaintSerialNumber;
use App\Models\Setting;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Mpdf\Mpdf;
use Illuminate\Support\Facades\View;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Livewire\WithFileUploads;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class ComplaintController extends Component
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
    public $defectiveproduct,$defectiveSerialNumber,$product,$complaintNumber,$replacementSerialNumber,$without_serial_number,$RwrRemark,$isSerialNumber=false,$unknownSerialQty,$serialNoFile,$user_ids,$product_id,$maxQuantity,$all,$pending,$complete,$replacement,$rws,$status =1,$products,$customers,$customer_id,$productId,$customer_id1,$productId1,$startDate,$endDate,$startDate1,$endDate1,$complaint_no,$complaint_no1,$serviceCodes,$service_code,$service_code1,$credit_note,$ready_dispatch;
      

    public function mount($type,$editId = null)
    {
        $id = Auth::guard('web')->user()->id;
       $this->user_ids=Auth::guard('web')->user()->id;
       $this->all = Complaint::where('service_center_id',$id)->count();
       $this->pending = Complaint::where('service_center_id',$id)->where('status',0)->where('ready_to_dispatch', 0)->count();
       $this->ready_dispatch = Complaint::where('service_center_id',$id)->where('status',0)->where('ready_to_dispatch', 1)->count();
       $this->replacement = Complaint::where('service_center_id',$id)->where('status', 1)->where('dispatch_status', 1)->count();
       $this->credit_note   = Complaint::where('service_center_id',$id)->where('status',3)->where('dispatch_status',1)->count();
       $this->rws = Complaint::where('service_center_id',$id)->where('status', 2)->where('dispatch_status',1)->count();
       
       $complaints =  Complaint::where('service_center_id',$id)->where('status',0)->orderBy('Updated_at','Desc')->paginate(10); 
       $this->products = Complaint::where('service_center_id',$id)->orderBy('Updated_at','Desc')->groupBy('product_id')->get();
       $this->customers = Complaint::where('service_center_id',$id)->orderBy('Updated_at','Desc')->groupBy('searchCustomer')->get();
       $this->serviceCodes = Complaint::where('service_center_id',$id)->where('service_complaint_code','!=','')->groupBy('service_complaint_code')->get();
       
       if(!empty(request('status'))){
           $this->status = request('status');
       }
    }
    
    
     public function updateStatus($status)
    {
        $this->status = $status;
        $this->resetPage();
    }
    
        public function filter()
    {
        $this->startDate1 = $this->startDate;
        $this->endDate1 =  $this->endDate;
        $this->productId1 =  $this->productId;
        $this->customer_id1 =  $this->customer_id;
        $this->service_code1 =  $this->service_code;
        $this->complaint_no1 =  $this->complaint_no;
        $this->resetPage();
    }
    
        public function clear()
    {
        $this->productId = $this->productId1 = '';
        $this->customer_id = $this->customer_id1 = '';
        $this->service_code = $this->service_code1 = '';
        $this->complaint_no = $this->complaint_no1 = '';
        $this->startDate = $this->startDate1 = '';
        $this->endDate = $this->endDate1 = '';
        $this->status = 1;
        $this->resetPage(); 
    }
    

    public function render()
    {
       $id = Auth::guard('web')->user()->id;
       $query = Complaint::where('service_center_id',$id)
           ->orderBy('Updated_at','Desc')
           ->addSelect([
               'has_blocked_serial' => JobcardSerialNumber::query()
                   ->selectRaw('1')
                   ->join('jobcard_products as jp', 'jp.id', '=', 'jobcard_serial_numbers.jobcard_product_id')
                   ->join('jobcards as j', 'j.id', '=', 'jp.jobcard_id')
                   ->whereColumn('j.complaint_id', 'complaints.id')
                   ->where('jobcard_serial_numbers.is_blocked_serial_number', 1)
                   ->limit(1),
           ]);
       if(!empty($this->productId1)){
          $query->where('product_id', $this->productId1);
       }
       
       if(!empty($this->customer_id1)){
          $query->where('searchCustomer', $this->customer_id1);
       }
       
       if(!empty($this->service_code1)){
          $query->where('service_complaint_code', $this->service_code1);
       }
       
       if (!empty($this->complaint_no1)) {
            $query->where('complain_code', 'like', '%' . $this->complaint_no1 . '%');
       }

       
       if(!empty($this->startDate1) && !empty($this->endDate1)){
          $query ->whereRaw('DATE(created_at) BETWEEN ? AND ?', [$this->startDate1, $this->endDate1]);
       }
       
       if($this->status == 2){
         $query->where('status', 0)->where('ready_to_dispatch', 0);
       }elseif($this->status == 6){
           $query->where('status', 0)->where('ready_to_dispatch', 1);
       }elseif($this->status == 3){
           $query->where('status', 1)->where('dispatch_status', 1);
       }elseif($this->status == 4){
           $query->where('status',3)->where('dispatch_status',1);
       }elseif($this->status == 5){
           $query->where('status',2)->where('dispatch_status',1);
       }
        // $complaints = $query->dd();
        $complaints = $query->paginate(10)->withQueryString();

        return view('livewire.user.complaint.complaint',compact('complaints'));
    }
    
    public function redirectToDetail($complaintId)
    {
        return redirect()->route('complaint.detail', base64_encode($complaintId));
    }

    public function create()
    {
        $this->isAdd = true;
    }

    public function downloadJobsheetold($code)
    {

     
         $complaint = Complaint::with('ProductDetails','serviceCenter.CsProfile','serviceCenter.State','serviceCenter.City')->where('complain_code',$code)->first();
          $jobcard = Jobcard::where('complaint_id',$complaint->id)->pluck('id');
          $productStocks = JobCardProduct::with('Product.jobcardProductSn')->whereIn('jobcard_id',$jobcard)->get();
            $complaintSerialNumbers = ComplaintSerialNumber::where('complaint_id',$complaint->id)->get();
            
          $secondJobcard = Jobcard::where('complaint_id', $complaint->id)->orderBy('id')->skip(1)->take(1)->first();
    $secondproductStocks = [];
          if($secondJobcard){
            $secondproductStocks = JobCardProduct::with('Product.jobcardProductSn')->where('jobcard_id',$secondJobcard->id)->get();
         }
           $complaintCodes = Complaint::where('service_complaint_code', $complaint->service_complaint_code)
    ->get(['id', 'complain_code', 'status'])
    ->keyBy('id');

$jobcardnew = Jobcard::whereIn('complaint_id', $complaintCodes->keys())->pluck('id');

$productStocks = JobCardProduct::with([
        'Product.jobcardProductSn',
        'jobcard.complaint:id,complain_code,status'
    ])
    ->whereIn('jobcard_id', $jobcardnew)
    ->get()
    ->map(function ($item) {
        $item->complain_code = $item->jobcard->complaint->complain_code ?? null;
        $item->status = $item->jobcard->complaint->status ?? null;
        return $item;
    });

// अब complain_code से group कर लो
$groupedProductStocks = $productStocks->groupBy('complain_code');

// हर complain_code का last stock लो
$lastStocks = $groupedProductStocks->map(function ($group) {
    return $group->last(); // सिर्फ़ आख़िरी वाला
});

// अगर collection चाहिए तो values() use करो
$lastStocks = $lastStocks->values();

// dd($lastStocks);
        
      
            if (!$complaint) {
                return back()->with('error', 'Complaint not found.');
            }
            $complaint->description = mb_convert_encoding($complaint->description, 'UTF-8', 'UTF-8');
            $data = ['complaints' => $complaint,'productStocks' => $lastStocks,'secondproductStocks' => $secondproductStocks,'complaintSerialNumbers' => $complaintSerialNumbers];
//  return view('livewire.user.complaint.complaintDocument', $data);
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
    
    
    
    
    public function downloadJobsheet($code)
{
    try {
        $complaint = Complaint::with(
            'ProductDetails',
            'serviceCenter.CsProfile',
            'serviceCenter.State',
            'serviceCenter.City'
        )
        ->where('complain_code', $code)
        ->first();

        if (!$complaint) {
            return back()->with('error', 'Complaint not found.');
        }

        $jobcard = Jobcard::where('complaint_id', $complaint->id)->pluck('id');
        $setting = Setting::where('meta_key','invoice_footer_content')->first();

        $complaintSerialNumbers = ComplaintSerialNumber::where('complaint_id', $complaint->id)->get();

        $secondJobcard = Jobcard::where('complaint_id', $complaint->id)
            ->orderBy('id')
            ->skip(1)
            ->take(1)
            ->first();

        $secondproductStocks = [];
        if ($secondJobcard) {
            $secondproductStocks = JobCardProduct::with('Product.jobcardProductSn')
                ->where('jobcard_id', $secondJobcard->id)
                ->get();
        }

      
        $complaintCodes = Complaint::where('service_complaint_code', $complaint->service_complaint_code)
            ->get(['id', 'complain_code', 'status'])
            ->keyBy('id');

      //  $jobcardnew = Jobcard::whereIn('complaint_id', $complaintCodes->keys())->pluck('id');
        
        $jobcardnew = Jobcard::whereIn('complaint_id', $complaintCodes->keys())
    ->selectRaw('MIN(id) as id')
    ->groupBy('complaint_id')
    ->pluck('id');

        $productStocks = JobCardProduct::with([
                'Product.jobcardProductSn',
                'jobcard.complaint:id,complain_code,status'
            ])
            ->whereIn('jobcard_id', $jobcardnew)
            ->get()
            ->map(function ($item) {
                $item->complain_code = $item->jobcard->complaint->complain_code ?? null;
                $item->status = $item->jobcard->complaint->status ?? null;
                return $item;
            });

// dd($productStocks);
        $groupedProductStocks = $productStocks->groupBy('complain_code');

        
        $lastStocks = $groupedProductStocks->map(function ($group) {
            return $group->last();
        })->values();

       
        $complaint->description = mb_convert_encoding($complaint->description ?? '', 'UTF-8', 'UTF-8');

        $data = [
            'complaints'            => $complaint,
            'setting'            => $setting,
            'productStocks'         => $lastStocks,
            'secondproductStocks'   => $secondproductStocks,
            'complaintSerialNumbers'=> $complaintSerialNumbers
        ];

    //   return view('livewire.user.complaint.complaintDocument', $data);
        $html = View::make('livewire.user.complaint.complaintDocument', $data)->render();
      //  echo  $html;die;
        $mpdf = new \Mpdf\Mpdf([
            'default_font' => 'dejavusans',
            'format'       => 'A4',
        ]);
        $mpdf->WriteHTML($html);

        return response($mpdf->Output('complaint_' . $complaint->id . '.pdf', 'S'))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="complaint_' . $complaint->id . '.pdf"');

    } catch (\Throwable $e) {
        \Log::error('Jobsheet PDF Error: ' . $e->getMessage(), [
            'code' => $code,
            'trace' => $e->getTraceAsString()
        ]);

        return back()->with('error', 'Something went wrong while generating the jobsheet.');
    }
}

    
    
    

    public function showModel($value,$id)
    {
        if($value == 'replacement'){
            $defectiveserialnumber = [];
            $this->showReplacement = true;
            $this->RWR = false;
            $complaint =  Complaint::with('ProductDetails','complaintSerialNumbers')->find($id);
            $this->defectiveproduct = $complaint->ProductDetails->product_name;
            $this->product_id = $complaint->product_id;
            if($complaint->ProductDetails->unknown_serial_number == 0){

                foreach($complaint->complaintSerialNumbers as $defectiveserialnumbers){
                    $defectiveserialnumber[] = $defectiveserialnumbers->serial_number;
                }
                $this->defectiveSerialNumber = implode(', ',$defectiveserialnumber);
            }else{
                $this->defectiveSerialNumber = $complaint->serialNo; // complain product  qty
            }
            $this->complaintNumber = $complaint->complain_code;
            if($complaint->ProductDetails->unknown_serial_number == 0){
                $this->isSerialNumber = true;
            }
            $productstock=ServiceCenterProductStock::where('product_id',$this->product_id)->where('servicecenter_id',$this->user_ids)->first();
            $this->maxQuantity = $productstock->remaining ?? 0;
            // $this->product = Product::with([
            //     'jobcardProductSerialNumber' => function ($query) use($complaint){
            //         $query->where('servicecenter_id',$complaint->service_center_id);
            //         $query->where('is_servicecenter', 1);
            //         $query->where('is_fresh', 1);
            //         // $query->where('is_damage', 0);
            //     },
            //     // 'scProduct' => function($query) use($complaint){
            //     //     $query->where('user_id', $complaint->service_center_id);
            //     // }
            //     ])->find($complaint->product_id);

                // echo "<pre>"; print_r($this->product->toArray()); die;

        }elseif($value == 'RWR'){
            $complaint =  Complaint::with('ProductDetails')->find($id);
            $this->complaintNumber = $complaint->complain_code;
            $this->showReplacement = false;
            $this->RWR = true;
        }
        $this->resetErrorBag();
        $this->isEdit = false; 
        $this->showModal = true; 
    }

    public function store()
    { 
        $userId = Auth::guard('web')->user()->id;
        $complaint = Complaint::where('complain_code', $this->complaintNumber)->first();
        $uniqueCode = generateSequentialPO('Jobcard','jobcard_unicode','ASC');
    
        if($this->isSerialNumber){
            $this->validate([
                'serialNoFile' => 'required|mimes:xlsx,xls|max:10240', 
            ]);
            $adminKnownSerialCunt =  JobcardSerialNumber::where('is_unknown_serailnumber',0)->where('product_id',$this->product_id)->where('is_admin',0)->where('is_erp',0)->where('is_servicecenter',1)->where('is_customer',0)->count();

            if($adminKnownSerialCunt < (int) $complaint->serialNo){
                $this->dispatch('swal:toast', [
                    'type' => 'error',
                    'message' => "You do not have sufficient stock for this product!"
                ]);
                return;
            }
            
            $spreadsheet = IOFactory::load($this->serialNoFile->getRealPath());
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
            $adminKnownSerialCuntStock =  JobcardSerialNumber::where('is_unknown_serailnumber',0)->where('product_id',$this->product_id)->where('is_admin',0)->where('is_erp',0)->where('is_servicecenter',1)->where('is_customer',0)->WhereIn('serial_number',$serialNumbers)->count();
            
            if($adminKnownSerialCuntStock != (int) $complaint->serialNo){
                $this->dispatch('swal:toast', [
                    'type' => 'error',
                    'message' => "Check the serial number"
                ]);
                return;
            }
        }else{
            $adminKnownSerialCunt =  JobcardSerialNumber::where('is_unknown_serailnumber',1)->where('product_id',$this->product_id)->where('is_admin',0)->where('is_erp',0)->where('is_servicecenter',1)->where('is_customer',0)->count();
         
            if($adminKnownSerialCunt < (int) $complaint->serialNo){
                $this->dispatch('swal:toast', [
                    'type' => 'error',
                    'message' => "You do not have sufficient stock for this product!"
                ]);
                return;
            }
        
            $this->validate([
                'unknownSerialQty' => ['required', 'integer', 'in:' . $complaint->serialNo],
            ], [
                'unknownSerialQty.required' => 'The replacement serial number is required.',
                'unknownSerialQty.integer' => 'Only whole numbers are allowed.',
                'unknownSerialQty.in' => 'You must enter exactly ' . $complaint->serialNo . '.',
            ]);
        }
       
        $totalDataRows = 0;
        if($this->isSerialNumber){

            $spreadsheet = IOFactory::load($this->serialNoFile->getRealPath());
            $sheet = $spreadsheet->getActiveSheet();
            $totalDataRows = $sheet->getHighestRow() - 1; 
        }else{
            $totalDataRows = $complaint->serialNo;
        }

        $productData = Product::where('id',$this->product_id)->first();

        $serialNumbers = [];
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
                $existingRecord = JobcardSerialNumber::where('product_id',$this->product_id)->where('serial_number', $serialNumber)->first();
                if ($existingRecord) {
                    $sids[] = $existingRecord->id;
                    $existingRecord->update([
                        'jobcard_product_id' => $product_stock_id->id,
                        'is_customer' =>2,
                        'customer_id' => $complaint->searchCustomer,
                    ]);
                }
            }
        }else{
            for($i = 1; $i <=$totalDataRows; $i++){
                $adminSerialNumber =  JobcardSerialNumber::where('is_unknown_serailnumber',1)->where('product_id',$this->product_id)->where('is_admin',0)->where('is_erp',0)->where('is_servicecenter',1)->whereNot('jobcard_product_id',$product_stock_id->id)->where('is_customer',0)->first();
                if ($adminSerialNumber) {
                    $sids[] = $adminSerialNumber->id;
                    $adminSerialNumber->update([
                        'jobcard_product_id' => $product_stock_id->id,
                        'is_customer' =>2,
                        'customer_id' => $complaint->searchCustomer,
                    ]);
                }
            }
        }
        
            $product_stock_id->jobcard_serial_numbers = json_encode($sids);
            

            $productStock =  Jobcard::create([
                'date' =>date('Y-m-d'),
                'from' => $userId,
                'to' =>$complaint->searchCustomer,
                'reciever_type' => 3,
                'transfer_type' =>1,
                'is_accept' => 0,
                'product_type' =>1,
                'status' => 0,
                'remark' =>'Complaint Product Replacement of '.$complaint->complain_code.'',
                'jobcard_unicode' => $uniqueCode,
                'is_customer' =>2,
                'customer_id' => $complaint->searchCustomer,
                'is_dispatch' => 1,
                 'complaint_id'=>$complaint->id
            ]);

            $product_stock_id->jobcard_id = $productStock->id;
            $product_stock_id->save();

            $complaint?->update(['status' => 1,'dispatch_status'=>0,'jobcard_id' =>$productStock->id]);

        $this->resetform();
        $this->showModal = false; 
        return $this->dispatch('swal:toast', ['type' => 'success', 'message' => 'Product Replace Successfully!']);
    }

    public function storeRWR(){
        $this->validate([
            'RwrRemark'=>'required',
        ]);
        $complaint = Complaint::where('complain_code', $this->complaintNumber)->first();
        if($complaint){
    
                $complaint->status =2;
                $complaint->dispatch_status =1;
                $complaint->RwrRemark =$this->RwrRemark;
                $complaint->save();
                $this->RwrRemark = '';
                $this->showModal = false; 
                return $this->dispatch('swal:toast', ['type' => 'success', 'message' => 'Product Replace Successfully!']);
            }else{
                return $this->dispatch('swal:toast', ['type' => 'error', 'message' => 'Product not match!']);
            }
    }

    public function UpdatedSerialNoFile(){
     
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
            'serialNoFile' => 'required|mimes:xlsx,xls|max:10240', 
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
            $serviceSenterSerialNumber =  JobcardSerialNumber::where('is_unknown_serailnumber',0)->where('product_id',$this->product_id)->where('is_customer',0)->where('is_erp',0)->where('is_admin',0)->where('is_servicecenter',1)->where('servicecenter_id',$this->user_ids)->whereIn('serial_number',$serialNumbers)->get();
      
            $count = count($serialNumbers);
        if (count($serviceSenterSerialNumber) <= 0 || count($serviceSenterSerialNumber) !== $count) {
                $this->dispatch('swal:toast', [
                    'type' => 'error',
                    'message' => "Serial number not match. Check the serial number in the excel file!"
                   ]);
                   return;
               }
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
    
 private function rrmdir($dir)
    {
        if (is_dir($dir)) {
            $objects = scandir($dir);
            foreach ($objects as $object) {
                if ($object != "." && $object != "..") {
                    if (is_dir($dir . "/" . $object)) {
                        $this->rrmdir($dir . "/" . $object);
                    } else {
                        unlink($dir . "/" . $object);
                    }
                }
            }
            rmdir($dir);
        }
    }

    /**
     * Export complaints to an Excel file
     */
    public function exportData()
    {
        set_time_limit(0);
        ini_set('memory_limit', '2048M');

        $start = microtime(true);
        $memoryStart = memory_get_usage();

        // 1) Prepare temp dirs/files
        $tmpDir = sys_get_temp_dir() . '/xlsx_stream_' . uniqid();
        if (!mkdir($tmpDir, 0777, true) && !is_dir($tmpDir)) {
            throw new \RuntimeException("Failed to create tmp dir: {$tmpDir}");
        }
        $xlDir = $tmpDir . '/xl';
        $worksheetsDir = $xlDir . '/worksheets';
        $relsDir = $tmpDir . '/_rels';
        $xlRelsDir = $xlDir . '/_rels';
        mkdir($xlDir, 0777, true);
        mkdir($worksheetsDir, 0777, true);
        mkdir($relsDir, 0777, true);
        mkdir($xlRelsDir, 0777, true);

        $sheetFile = $worksheetsDir . '/sheet1.xml';
        $workbookFile = $xlDir . '/workbook.xml';
        $stylesFile = $xlDir . '/styles.xml';
        $contentTypesFile = $tmpDir . '/[Content_Types].xml';
        $relsRootFile = $relsDir . '/.rels';
        $workbookRelsFile = $xlRelsDir . '/workbook.xml.rels';
        $zipPath = $tmpDir . '/complaint_report_' . date('Ymd_His') . '.xlsx';

        // Helpers
        $colName = function ($index) {
            return \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($index + 1);
        };

        $xmlEscape = function ($v) {
            $s = (string)($v ?? '');
            return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        };

        // 2) Write Complaints Sheet (sheet1.xml)
        $sheetHandle = fopen($sheetFile, 'w');
        if ($sheetHandle === false) {
            $this->rrmdir($tmpDir);
            throw new \Exception("Cannot open sheet file for writing: {$sheetFile}");
        }

        $sheetHeader = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"
           xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
  <cols>
    <col min="1" max="1" width="10"/>
    <col min="2" max="2" width="20"/>
    <col min="3" max="3" width="30"/>
    <col min="4" max="4" width="30"/>
    <col min="5" max="5" width="20"/>
    <col min="6" max="6" width="20"/>
  </cols>
  <sheetData>
XML;
        fwrite($sheetHandle, $sheetHeader . PHP_EOL);

        $rowNum = 1;
        $writeRow = function (array $cells, int $r, $sheetHandle, $styleId = 0) use ($colName, $xmlEscape) {
            $rowXml = '<row r="' . $r . '">';
            foreach ($cells as $i => $cellValue) {
                $col = $colName($i);
                $ref = $col . $r;
                $escaped = $xmlEscape($cellValue);
                $rowXml .= '<c r="' . $ref . '" s="' . $styleId . '" t="inlineStr"><is><t>' . $escaped . '</t></is></c>';
            }
            $rowXml .= '</row>' . PHP_EOL;
            fwrite($sheetHandle, $rowXml);
        };

        // Write title and headers
        $writeRow(['Complaint Report'], $rowNum, $sheetHandle, 1); // Bold title
        $rowNum += 2;
        $headers = ['S.No.', 'Complaint Number', 'Product', 'Customer', 'Service Code','Status', 'Date'];
        $writeRow($headers, $rowNum, $sheetHandle, 1); // Bold headers
        $rowNum++;

        // Stream Complaint Data
        $id = Auth::guard('web')->user()->id;
        $query = Complaint::where('service_center_id', $id)->orderBy('updated_at', 'desc');

        // Apply filters
        if (!empty($this->productId1)) {
            $query->where('product_id', $this->productId1);
        }
        if (!empty($this->customer_id1)) {
            $query->where('searchCustomer', $this->customer_id1);
        }
        if (!empty($this->service_code1)) {
            $query->where('service_complaint_code', $this->service_code1);
        }
        if (!empty($this->complaint_no1)) {
            $query->where('complain_code', 'like', '%' . $this->complaint_no1 . '%');
        }
        if (!empty($this->startDate1) && !empty($this->endDate1)) {
            $query->whereRaw('DATE(created_at) BETWEEN ? AND ?', [$this->startDate1, $this->endDate1]);
        }
        if ($this->status == 2) {
            $query->where('status', 0)->where('ready_to_dispatch', 0);
        } elseif ($this->status == 6) {
            $query->where('status', 0)->where('ready_to_dispatch', 1);
        } elseif ($this->status == 3) {
            $query->where('status', 1)->where('dispatch_status', 1);
        } elseif ($this->status == 4) {
            $query->where('status', 3)->where('dispatch_status', 1);
        } elseif ($this->status == 5) {
            $query->where('status', 2)->where('dispatch_status', 1);
        }

        $serial = 1;
        $writeBlockCount = 1000;
        $block = '';
        $count = 0;

        Log::info("Starting Complaint export for service_center_id={$id}, writeBlockCount={$writeBlockCount}");

        $complaintsCount = $query->count();
        if ($complaintsCount === 0) {
            Log::info("No complaints found for export");
            $writeRow(['No data found'], $rowNum, $sheetHandle);
            fwrite($sheetHandle, '</sheetData></worksheet>' . PHP_EOL);
            fclose($sheetHandle);
            gc_collect_cycles();
        } else {
            $query->chunk(1000, function ($complaints) use ($writeRow, &$rowNum, &$serial, &$block, &$count, $sheetHandle, $xmlEscape, $colName, $writeBlockCount) {
                Log::info("Processing chunk with " . count($complaints) . " complaints, writeBlockCount={$writeBlockCount}");
                foreach ($complaints as $complaint) {
                    $customerInfo = ucwords($complaint->Customer->full_name ?? 'N/A') . ($complaint->Customer->phone ? ' ' . $complaint->Customer->phone : '');
                    if ($complaint->status == 1) {
                        $status = 'Replacement';
                    } elseif ($complaint->status == 2) {
                        $status = 'Return Without Replace';
                    } elseif ($complaint->status == 3) {
                        $status = 'Credit Note';
                    } elseif ($complaint->status == 0 && $complaint->ready_to_dispatch == 1) {
                        $status = 'Ready to Dispatch';
                    } else {
                        $status = 'Pending';
                    }
                    $vals = [
                        $serial++,
                        $complaint->complain_code ?? 'N/A',
                        ($complaint->ProductDetails->product_name ?? 'N/A') . ' - ' . ($complaint->ProductDetails->model_num ?? 'N/A'),
                        $customerInfo,
                        $complaint->service_complaint_code ?? 'N/A',
                        $status,
                        Carbon::parse($complaint->created_at)->format('d/m/Y h:i A')
                    ];

                    $rowXml = '<row r="' . $rowNum . '">';
                    foreach ($vals as $i => $v) {
                        $col = $colName($i);
                        $ref = $col . $rowNum;
                        $escaped = $xmlEscape($v);
                        $rowXml .= '<c r="' . $ref . '" t="inlineStr"><is><t>' . $escaped . '</t></is></c>';
                    }
                    $rowXml .= '</row>' . PHP_EOL;

                    $block .= $rowXml;
                    $rowNum++;
                    $count++;

                    if ($writeBlockCount > 0 && $count % $writeBlockCount === 0) {
                        fwrite($sheetHandle, $block);
                        $block = '';
                        gc_collect_cycles();
                    }
                }
            });

            if ($block !== '') {
                fwrite($sheetHandle, $block);
                $block = '';
            }
        }

        $sheetFooter = '</sheetData></worksheet>';
        fwrite($sheetHandle, $sheetFooter . PHP_EOL);
        fclose($sheetHandle);
        gc_collect_cycles();

        // 3) Write other XML files
        $contentTypesXml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  <Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>
  <Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
  <Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>
</Types>
XML;
        file_put_contents($contentTypesFile, $contentTypesXml);

        $relsRootXml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>
</Relationships>
XML;
        file_put_contents($relsRootFile, $relsRootXml);

        $workbookXml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"
          xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
  <sheets>
    <sheet name="Complaints" sheetId="1" r:id="rId1"/>
  </sheets>
</workbook>
XML;
        file_put_contents($workbookFile, $workbookXml);

        $workbookRelsXml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>
  <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
</Relationships>
XML;
        file_put_contents($workbookRelsFile, $workbookRelsXml);

        $stylesXml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
  <fonts count="2">
    <font><sz val="11"/><name val="Calibri"/></font>
    <font><sz val="11"/><name val="Calibri"/><b/></font>
  </fonts>
  <fills count="1"><fill><patternFill patternType="none"/></fill></fills>
  <borders count="1"><border/></borders>
  <cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>
  <cellXfs count="2">
    <xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>
    <xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"/>
  </cellXfs>
</styleSheet>
XML;
        file_put_contents($stylesFile, $stylesXml);

        // 4) Create zip (.xlsx)
        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            $this->rrmdir($tmpDir);
            throw new \Exception("Could not create zip archive at {$zipPath}");
        }
        $zip->addFile($contentTypesFile, '[Content_Types].xml');
        $zip->addFile($relsRootFile, '_rels/.rels');
        $zip->addFile($workbookFile, 'xl/workbook.xml');
        $zip->addFile($workbookRelsFile, 'xl/_rels/workbook.xml.rels');
        $zip->addFile($sheetFile, 'xl/worksheets/sheet1.xml');
        $zip->addFile($stylesFile, 'xl/styles.xml');
        $zip->close();

        $duration = microtime(true) - $start;
        $memoryUsed = (memory_get_usage() - $memoryStart) / 1024 / 1024; // MB
        Log::info("Complaint export completed: rows={$count}, time={$duration}s, memory={$memoryUsed}MB");

        // Stream download and cleanup
        $fileName = "Complaint_Report_" . date('Y-m-d_H-i-s') . ".xlsx";
        return response()->streamDownload(function () use ($zipPath, $tmpDir) {
            readfile($zipPath);
            $this->rrmdir($tmpDir);
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Length' => filesize($zipPath),
        ]);
    }
}

