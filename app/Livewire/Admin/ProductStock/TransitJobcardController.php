<?php

namespace App\Livewire\Admin\ProductStock;

use App\Models\{AdminStock,Product,ProductSerial,JobcardSerialNumber};
use App\Models\AdminProductStock;
use App\Models\ErpProductStock;
use App\Models\Jobcard;
use App\Models\JobCardProduct;
use App\Models\JobcardSerialNumberReject;
use App\Models\NotificationLog;
use App\Models\ServiceCenterProductStock;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\View;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransitJobcardController extends Component
{
    protected $paginationTheme = 'bootstrap';
    use WithPagination;
    public $editId,$serailNumber =[],$showModal= false;
    public $isEdit = false, $isAdd = false;
    public $tranjectId,$dateOfDispach,$billNoDispach,$currierName,$productstock_id,$image_id,$uploadedImageId,$uniqueId;
    public $transferType_id, $status;

    public $jobcardProduct_id,$comment;
    public $activeState=1;
    public $sendCount;
    public $returnCount;
    public $supplierJobCount;
    public $search,$productType;
    public $perPage=10;
    
        protected $listeners = ['addComment'];
    public $jobcard_id;

    #[Layout('components.layouts.adminapp')]
    public function render()
    {   
         
        $query = Jobcard::with('jobcardProduct.jobcardSerialNumber')->where('is_dispatch',1);
         if($this->activeState == 4){
            $query->where('is_supplier',2);
        }else{
             $query->whereIn('is_admin',[2,3])->where('reciever_type','!=',9);
        }   
        
        $send = Jobcard::where('transfer_type',1)->whereIn('is_admin',[2,3])->where('reciever_type','!=',9)->where('is_dispatch',1);
        $return = Jobcard::where('transfer_type',2)->whereIn('is_admin',[2,3])->where('is_dispatch',1);
        
        
        $supplierJobCount = Jobcard::where('transfer_type',1)->whereIn('is_supplier',[2])->where('is_dispatch',1);

        if($this->search){
                $query->where('jobcard_unicode', 'like', '%' . $this->search . '%');
                $send->where('jobcard_unicode', 'like', '%' . $this->search . '%');
                $return->where('jobcard_unicode', 'like', '%' . $this->search . '%');
        }
        if($this->productType){
                $query->where('product_type',$this->productType);

                $send->where('product_type',$this->productType);
                $send->where('product_type',$this->productType);
        }
        if($this->activeState AND  $this->activeState != 4){
            $query->where('transfer_type',$this->activeState);
        }
         if($this->activeState == 4){
             $query->where('transfer_type',1);
         }
        $this->sendCount = $send->count();
        $this->returnCount = $return->count();
        $this->supplierJobCount = $supplierJobCount->count();
         $productstocks = $query->orderBy('created_at', 'desc')->paginate($this->perPage);


        return view('livewire.admin.product_stock.transitjobcard',compact('productstocks'));
    }

    public function resetFilter()
    {
        $this->status = $this->transferType_id = '';
        $this->activeState = "";
        $this->productType = "";
        $this->search = '';
    }

    public function resetForm()
    {
        $this->tranjectId = '';
        $this->dateOfDispach='';
        $this->billNoDispach='';
        $this->currierName= '';
        $this->image_id= '';
        $this->resetErrorBag();
    }
    
        public function confirmDelete($id)
    {
        $this->jobcard_id = $id;
        $this->dispatch('swal:confirm', [
            'title' => 'Are you sure?',
            'text' => 'This action cannot be undone.',
            'icon' => 'warning',
            'showCancelButton' => true,
            'confirmButtonText' => 'Yes, delete it!',
            'cancelButtonText' => 'Cancel',
            'action' => "addComment"
        ]);
    }

    // public function addComment($id)
    // {   
    //     $this->jobcardProduct_id = Jobcard::where('id',$id)->first();
    //     $this->isEdit = false; 
    //     $this->showModal = true; 
    // }
    
        public function addComment()
    {   
        $this->jobcardProduct_id = Jobcard::where('id',$this->jobcard_id)->first();
        $this->isEdit = false; 
        $this->jobcard_id = '';
        $this->showModal = true; 
    }

    public function acceptRequest($id)
    { 
       // $id= 1316;
        $request = Jobcard::with('jobcardProduct.jobcardSerialNumber')->find($id);
        
        $servicecenter = $request->servicecenter_id;
        JobCardProduct::where('jobcard_id',$id)->where('jobcard_id', '!=', 0)->update(['is_dispatch' => 1]);
        if($request->transfer_type == 2){
            addNotificationLog('job_card',$id,1,1,'accept',$servicecenter,0,1,9,2,1);
        }else{
            addNotificationLog('job_card',$id,1,0,'accept',0,1,1,5,3,1);
        }

        if ($request) {
            if($request->reciever_type == 9){
                $request->status = 0;
                $request->is_admin = 0;
                 $request->is_supplier = 1;
                  $request->accept_date = date('Y-m-d H:i:s');
                $request->is_dispatch = 2;
                $request->save();
            }elseif($request->reciever_type == 10){
                $request->status = 0;
                $request->is_admin = 1;
                 $request->is_supplier = 0;
                 $request->supplier_id = 0;
                $request->accept_date = date('Y-m-d H:i:s');
                $request->is_dispatch = 2;
                $request->save();
            }else{
                $request->status = 0;
                $request->is_admin = 1;
                $request->is_servicecenter = 0;
                $request->servicecenter_id = 0;
                $request->is_erp = 0;
                $request->accept_date = date('Y-m-d H:i:s');
                $request->is_dispatch = 2;
                $request->save();
            }
            
            
            
       // echo $request->transfer_type;die;
            foreach ($request->jobcardProduct as $jobcardProduct) {

                if($request->transfer_type == 2){ 
                    if($request->reciever_type == 10){
                        JobcardSerialNumber::where('jobcard_product_id',$jobcardProduct->id)->where('is_admin',2)->where('is_supplier',3)->update(['is_admin'=>1,'is_supplier' => 0,'supplier_id'=>0]);
                     }else{
                       JobcardSerialNumber::where('jobcard_product_id',$jobcardProduct->id)->where('is_servicecenter',1)->update(['is_servicecenter' => 0,'servicecenter_id' => 0]);
               
                    }

                }else{ 
                     if($request->reciever_type == 9){ 
                          JobcardSerialNumber::where('jobcard_product_id',$jobcardProduct->id)->where('is_supplier',2)->where('is_admin',3)->update(['is_supplier'=>1,'is_admin' => 0]);
                     }else{     
                            foreach ($jobcardProduct->jobcardSerialNumber as $serialNumber) {
                                $serialNumber->status = 0;
                                $serialNumber->is_erp = 0;
                                $serialNumber->save();
                            }
                     }
                }
                
                if (!in_array($request->reciever_type, [9, 10])) {
                    foreach ($jobcardProduct->jobcardSerialNumber as $serialNumber) {
                        $serialNumber->status = 0;
                        $serialNumber->is_admin = 1;
                        $serialNumber->is_erp = 0;
                        $serialNumber->is_servicecenter = 0;
                        $serialNumber->servicecenter_id = 0;
                        $serialNumber->save();
                    }
                }
            }
        }
        $this->dispatch('swal:toast',['type' => 'success','title'=>'','message'=>'Request Accepted!']);
        return redirect(route('admin.Intransit.jobcard.history'));
    }

    public function declineRequest()
    { 

        $id = $this->jobcardProduct_id->id;
        // $this->validate([
        //     'reason' => 'required|string',
        // ]);
         $this->validate([
            'comment' => 'required|string',
        ]);

        $request = Jobcard::with('jobcardProduct.jobcardSerialNumber')->find($id);
        $jobcardProducts = JobCardProduct::where('jobcard_id',$id)->first();
        
        
        $serviceCenterId = $request->servicecenter_id;
        if ($request) {
            if($request->transfer_type == 2){
                addNotificationLog('job_card',$id,1,$serviceCenterId,'declined',$serviceCenterId,0,1,6,2,2);
                
                if($request->reciever_type == 10){
                     $request->status = 0;
                    $request->is_supplier = 1;
                    $request->is_admin = 0;
                    $request->comment = $this->comment;
                    $request->is_dispatch = 3;
                     $request->decline_date = date('Y-m-d H:i:s');
                    $request->save();
                    $sids = [];
                    foreach ($request->jobcardProduct as $jobcardProduct) {
                        foreach ($jobcardProduct->jobcardSerialNumber as $serialNumber) {
                            if($request->reciever_type == 10 AND $request->product_type == 1){
                                
                             $serialNumber->is_admin = 0;
                             $serialNumber->is_garbage = 1;  
                             $serialNumber->save();
                            
                             JobcardSerialNumber::where('replaced_id',$serialNumber->id)->where('is_damage',1)->where('is_supplier',1)->update(['is_replaced'=>0,'replaced_id' => 0]);
                                
                            }else{
                             JobcardSerialNumber::where('jobcard_product_id',$jobcardProduct->id)->where('is_admin',2)->where('is_supplier',3)->update(['is_supplier'=>1,'is_admin'=>0,'is_rejected'=>0,'status'=>0]);
                            }
                           
                            $rejectSn = JobcardSerialNumberReject::create([
                                'product_id'    => $jobcardProduct->product_id,
                                'serial_number' => $serialNumber->serial_number,
                                'jobcard_product_id' => $serialNumber->jobcard_product_id,
                                'is_supplier'      => 0,
                                'is_admin'        => 1,
                                'is_servicecenter'  => $serialNumber->is_servicecenter,
                                'servicecenter_id'  => 0,
                                'is_customer'   => $serialNumber->is_customer,
                                'customer_id' => $serialNumber->customer_id,
                                'is_fresh'  => $serialNumber->is_fresh,
                                'is_damage'  => $serialNumber->is_damage,
                                'status'  => $serialNumber->status,
                                'is_supplier'  => $serialNumber->is_supplier,
                                'supplier_id'  => $serialNumber->supplier_id,
                            ]);
                            $sids[] = $rejectSn->id;
                        }
                    }
                 }else{
                $request->status = 0;
                $request->is_servicecenter = 1;
                $request->is_admin = 0;
                $request->comment = $this->comment;
                $request->is_dispatch = 3;
                 $request->decline_date = date('Y-m-d H:i:s');
                $request->save();
                
                $sids = [];
                foreach ($request->jobcardProduct as $jobcardProduct) {
                    
                    foreach ($jobcardProduct->jobcardSerialNumber as $serialNumber) {
                       $serialNumber->status = 0;
                       $serialNumber->is_servicecenter = 1;
                       $serialNumber->is_admin = 0;
                       $serialNumber->save();
                       $rejectSn = JobcardSerialNumberReject::create([
                            'product_id'    => $jobcardProduct->product_id,
                            'serial_number' => $serialNumber->serial_number,
                            'jobcard_product_id' => $serialNumber->jobcard_product_id,
                            'is_erp'      => 0,
                            'is_admin'        => 0,
                            'is_servicecenter'       => 1,
                            'servicecenter_id'       => $serviceCenterId,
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
                 }

            }else{
                addNotificationLog('job_card',$id,1,0,'declined',0,1,1,6,3,1);
                 if($request->reciever_type == 9){
                     $request->status = 0;
                    $request->is_supplier = 0;
                    $request->is_admin = 1;
                    $request->comment = $this->comment;
                    $request->is_dispatch = 3;
                     $request->decline_date = date('Y-m-d H:i:s');
                    $request->save();
                    $sids = [];
                    foreach ($request->jobcardProduct as $jobcardProduct) {
                        foreach ($jobcardProduct->jobcardSerialNumber as $serialNumber) {
                             JobcardSerialNumber::where('jobcard_product_id',$jobcardProduct->id)->where('is_supplier',2)->where('is_admin',1)->update(['is_supplier'=>0]);
                            $rejectSn = JobcardSerialNumberReject::create([
                                'product_id'    => $jobcardProduct->product_id,
                                'serial_number' => $serialNumber->serial_number,
                                'jobcard_product_id' => $serialNumber->jobcard_product_id,
                                'is_supplier'      => 0,
                                'is_admin'        => 1,
                                'is_servicecenter'  => $serialNumber->is_servicecenter,
                                'servicecenter_id'  => 0,
                                'is_customer'   => $serialNumber->is_customer,
                                'customer_id' => $serialNumber->customer_id,
                                'is_fresh'  => $serialNumber->is_fresh,
                                'is_damage'  => $serialNumber->is_damage,
                                'status'  => $serialNumber->status,
                                'is_supplier'  => $serialNumber->is_supplier,
                                'supplier_id'  => $serialNumber->supplier_id,
                            ]);
                            $sids[] = $rejectSn->id;
                            $serialNumber->is_supplier = 0;
                            $serialNumber->is_admin = 1;
                            $serialNumber->status = 0;
                            $serialNumber->save();
                            // $serialNumber->delete();
                        }
                    }
                 }else{
                    $request->status = 0;
                    $request->is_erp = 1;
                    $request->is_admin = 0;
                    $request->comment = $this->comment;
                    $request->is_dispatch = 3;
                     $request->decline_date = date('Y-m-d H:i:s');
                    $request->save();
                    $sids = [];
                    foreach ($request->jobcardProduct as $jobcardProduct) {
                        foreach ($jobcardProduct->jobcardSerialNumber as $serialNumber) {
    
                            $rejectSn = JobcardSerialNumberReject::create([
                                'product_id'    => $jobcardProduct->product_id,
                                'serial_number' => $serialNumber->serial_number,
                                'jobcard_product_id' => $serialNumber->jobcard_product_id,
                                'is_erp'      => 0,
                                'is_admin'        => 0,
                                'is_servicecenter'  => $serialNumber->is_servicecenter,
                                'servicecenter_id'  => $serviceCenterId,
                                'is_customer'   => $serialNumber->is_customer,
                                'customer_id' => $serialNumber->customer_id,
                                'is_fresh'  => $serialNumber->is_fresh,
                                'is_damage'  => $serialNumber->is_damage,
                                'status'  => $serialNumber->status,
                            ]);
                            $sids[] = $rejectSn->id;
                            $serialNumber->is_erp = 1;
                            $serialNumber->is_admin = 0;
                            $serialNumber->status = 0;
                            $serialNumber->save();
                            // $serialNumber->delete();
                        }
                    }
                 }
            }
                $existingSerials = json_decode($jobcardProducts->jobcard_serial_numbers, true) ?? [];
                $existingSerials = []; 
                $jobcardProducts->jobcard_serial_numbers = json_encode($sids);
                $jobcardProducts->is_dispatch = 3;
                $jobcardProducts->save();
        }

        $this->dispatch('swal:toast',['type' => 'success','title'=>'','message'=>'Request Declined!']);
        return redirect(route('admin.Intransit.jobcard.history'));
   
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
     * Export jobcards to an Excel file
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
        $zipPath = $tmpDir . '/jobcard_report_' . date('Ymd_His') . '.xlsx';

        // Helpers
        $colName = function ($index) {
            return \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($index + 1);
        };

        $xmlEscape = function ($v) {
            $s = (string)($v ?? '');
            return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        };

        // 2) Write Jobcards Sheet (sheet1.xml)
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
    <col min="3" max="3" width="15"/>
    <col min="4" max="4" width="20"/>
    <col min="5" max="5" width="15"/>
    <col min="6" max="6" width="30"/>
    <col min="7" max="7" width="20"/>
    <col min="8" max="8" width="20"/>
    <col min="9" max="9" width="15"/>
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
        $writeRow(['Jobcard Report'], $rowNum, $sheetHandle, 1); // Bold title
        $rowNum += 2;
        $headers = ['S.No.', 'Jobcard Code', 'Product Count', 'Product Type', 'Transfer Type', 'Customer', 'Created Date', 'Updated Date', 'Status'];
        $writeRow($headers, $rowNum, $sheetHandle, 1); // Bold headers
        $rowNum++;
        
        

        // Stream Jobcard Data
        $query = Jobcard::with('jobcardProduct.jobcardSerialNumber')->where('is_dispatch',1);
         if($this->activeState == 4){
            $query->where('is_supplier',2);
        }else{
             $query->whereIn('is_admin',[2,3])->where('reciever_type','!=',9);
        }
        // Apply filters
        if (!empty($this->search)) {
            $query->where('jobcard_unicode', 'like', '%' . $this->search . '%');
        }
        if (!empty($this->productType)) {
            $query->where('product_type', $this->productType);
        }
        if($this->activeState AND  $this->activeState != 4){
            $query->where('transfer_type',$this->activeState);
        }
         if($this->activeState == 4){
             $query->where('transfer_type',1);
         }
         
         $query->orderBy('created_at', 'desc');

        $serial = 1;
        $writeBlockCount = 1000;
        $block = '';
        $count = 0;

        Log::info("Starting Jobcard export with filters: search={$this->search}, productType={$this->productType}, activeState={$this->activeState}");

        $jobcardsCount = $query->count();
        if ($jobcardsCount === 0) {
            Log::info("No jobcards found for export");
            $writeRow(['No data found'], $rowNum, $sheetHandle);
            fwrite($sheetHandle, '</sheetData></worksheet>' . PHP_EOL);
            fclose($sheetHandle);
            gc_collect_cycles();
        } else {
            $query->chunk(1000, function ($jobcards) use ($writeRow, &$rowNum, &$serial, &$block, &$count, $sheetHandle, $xmlEscape, $colName, $writeBlockCount) {
                Log::info("Processing chunk with " . count($jobcards) . " jobcards, writeBlockCount={$writeBlockCount}");
                foreach ($jobcards as $jobcard) {
                    $receiverDetails = getReceiverDetails($jobcard);
                    $productType = $jobcard->product_type == 1 ? 'Fresh Product' : ($jobcard->product_type == 2 ? 'Defective Product' : 'N/A');
                    $transferType = $jobcard->transfer_type == 1 ? 'Send' : ($jobcard->transfer_type == 2 ? 'Return' : 'N/A');
                    $status = $jobcard->is_dispatch == 0 ? 'Pending' : ($jobcard->is_dispatch == 1 ? 'In-transit' : ($jobcard->is_dispatch == 2 ? 'Delivered' : ($jobcard->is_dispatch == 3 ? 'Declined' : 'N/A')));
                    $customer = isset($receiverDetails['serviceCenter']) ? ucfirst($receiverDetails['serviceCenter']->name ?? 'N/A') : 'N/A';

                    $vals = [
                        $serial++,
                        $jobcard->jobcard_unicode ?? 'N/A',
                        JobCardProduct::where('jobcard_id', $jobcard->id)->count(),
                        $productType,
                        $transferType,
                        $customer,
                        formatDate($jobcard->created_at) ?? 'N/A',
                        formatDate($jobcard->updated_at) ?? 'N/A',
                        $jobcard->is_cancelled == 1 ?  "Cancelled" : $status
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
    <sheet name="Jobcards" sheetId="1" r:id="rId1"/>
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
        Log::info("Jobcard export completed: rows={$count}, time={$duration}s, memory={$memoryUsed}MB");

        // Stream download and cleanup
        $fileName = "Admin_Transit_Jobcard_Report_" . date('Y-m-d_H-i-s') . ".xlsx";
        return response()->streamDownload(function () use ($zipPath, $tmpDir) {
            readfile($zipPath);
            $this->rrmdir($tmpDir);
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Length' => filesize($zipPath),
        ]);
    }
    
   
}
