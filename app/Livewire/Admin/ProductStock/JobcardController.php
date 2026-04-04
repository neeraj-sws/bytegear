<?php

namespace App\Livewire\Admin\ProductStock;

use App\Models\{AdminStock,Product,ProductSerial};
use App\Models\AdminProductStock;
use App\Models\ErpProductStock;
use App\Models\Jobcard;
use App\Models\JobCardProduct;
use App\Models\JobcardSerialNumber;
use App\Models\TransactionDetail;
use App\Models\UploadImage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Mpdf\Mpdf;
use Illuminate\Support\Facades\View;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class JobcardController extends Component
{
    protected $paginationTheme = 'bootstrap';
    use WithPagination;
    use WithFileUploads;
    public $editId,$serailNumber =[],$showModal= false;
    public $isEdit = false, $isAdd = false;
    public $tranjectId,$dateOfDispach,$billNoDispach,$currierName,$productstock_id,$image_id,$uploadedImageId,$uniqueId;
    public $transferType_id, $status;

    public $iconName, $icon_id;
    public $activeState=1;
    public $sendCount;
    public $declineCount;
    public $returnCount;
    public $supplierJobCount;
    public $search,$productType=1;
    public $perPage=10;

    public $icon,$iconImage=[],$deliver,$intransit;

    #[Layout('components.layouts.adminapp')]

    public function mount(){
        $this->iconName = '';
        $this->iconImage = '';
        
    }
    
   
    public function render()
    {   
     
        $query = Jobcard::with('jobcardProduct.jobcardSerialNumber')->where('status',0);
        if($this->activeState == 4){
            $query->where('is_supplier',3);
        }elseif($this->activeState == 3){
            $query->where('is_admin',1);
        }else{
             $query->whereIn('is_admin',[1,3]);
        }   
        $send = Jobcard::where('transfer_type',1)->where('status',0)->where('is_admin',3)->where('is_dispatch',0)->where('is_cancelled',0);
        $return = Jobcard::where('transfer_type',2)->where('status',0)->where('is_admin',3)->where('is_dispatch',0)->where('is_cancelled',0);
        $supplierJobCount = Jobcard::where('transfer_type',2)->where('status',0)->where('is_supplier',3)->where('is_dispatch',0)->where('is_cancelled',0);
        $decline = Jobcard::where('status',0)->where('is_admin',1)
                ->where(function($q) {
                    $q->where('is_dispatch', 3)
                      ->orWhere('is_cancelled', 1);
                });
        
        
        if($this->search){
            $query->where('jobcard_unicode', 'like', '%' . $this->search . '%');
          //  $active->where('jobcard_unicode', 'like', '%' . $this->search . '%');
         //   $inactive->where('jobcard_unicode', 'like', '%' . $this->search . '%');
        }
        if($this->productType){
            
        }
       if($this->activeState){
             if($this->activeState == 3){
                 $query ->where(function($q) {
                    $q->where('is_dispatch', 3)
                      ->orWhere('is_cancelled', 1);
                });
             }elseif($this->activeState == 4){    
                 $query->where('transfer_type',2)->where('is_dispatch',0)->where('is_cancelled',0);
             }else{
                $query->where('transfer_type',$this->activeState)->where('is_dispatch',0)->where('is_cancelled',0);
             }
        }else{
            $query->where('is_dispatch',0)->where('is_cancelled',0);
        }
      
        $this->sendCount = $send->count();
        $this->returnCount = $return->count();
         $this->declineCount = $decline->count();
         $this->supplierJobCount = $supplierJobCount->count();
         $productstocks = $query->orderBy('created_at','DESC')->paginate($this->perPage);


        return view('livewire.admin.product_stock.productstock',compact('productstocks'));
    }
    
   

    public function resetFilter()
    {
        $this->status = $this->transferType_id = '';
        $this->activeState = "";
        $this->productType = "";
        $this->search = '';
    }

    public function create($id)
    {
       $this->productstock_id = $id;
        $this->resetErrorBag();
        $this->isEdit = false; 
        $this->showModal = true; 
    }

      public function store()
    {
        $this->validate([
            // 'tranjectId' => 'required',
            'billNoDispach' => 'required',
            'currierName' => 'required',
            'dateOfDispach' => 'required',
        ], [
            // 'tranjectId.required' => 'The docket detail is required.',
        ]);

        $emp = Jobcard::with('jobcardProduct')->find($this->productstock_id);

        $sn = TransactionDetail::create([
            'tranjectId' => $this->tranjectId,
            'dateOfDispach' => $this->dateOfDispach,
            'billNoDispach' => $this->billNoDispach,
            'currierName' => $this->currierName,
            'file_id' => $this->icon->id ?? 0,
            'jobcard_id' => $emp->id,
            'status' => 1,
        ]);

        if($emp->transfer_type == 1){  
            
            invoiceAdminToServiceCenter($emp->id);
            addNotificationLog('job_card',$this->productstock_id,1,$emp->servicecenter_id,'create',$emp->servicecenter_id,0,0,2,2,1);
        }else{
            invoiceAdminToErp($emp->id);
            addNotificationLog('job_card',$this->productstock_id,1,0,'return',0,1,1,4,3,2);
        }

        $emp->update([
            'dispatch_id' => $sn->id,
            'is_dispatch' => 1,
             'transaction_date' => date('Y-m-d H:i:s'),
        ]);
         $this->acceptSupplier($this->productstock_id);
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Receipt added successfully!']);
        $this->resetForm();
        $this->showModal = false; 

    }
    
    public function acceptSupplier($id)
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
            }
            
            
       // echo $request->transfer_type;die;
            foreach ($request->jobcardProduct as $jobcardProduct) {

                if($request->transfer_type == 2){ 
                    if($request->reciever_type == 10){
                        JobcardSerialNumber::where('jobcard_product_id',$jobcardProduct->id)->where('is_admin',2)->where('is_supplier',3)->update(['is_admin'=>1,'is_supplier' => 0,'supplier_id'=>0]);
                     }

                }else{ 
                     if($request->reciever_type == 9){ 
                          JobcardSerialNumber::where('jobcard_product_id',$jobcardProduct->id)->where('is_supplier',2)->where('is_admin',3)->update(['is_supplier'=>1,'is_admin' => 0]);
                     }
                }
                
              
            }
        }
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

    public function resetForm()
    {
        $this->reset(['tranjectId', 'dateOfDispach', 'billNoDispach','currierName', 'image_id','showModal']);
        $this->resetErrorBag(); 
    }

    public function acceptRequest($id)
    {
        $request = Jobcard::with('jobcardProduct.jobcardSerialNumber')->find($id);

        if ($request) {
            $request->status = 1;
            $request->is_dispatch = 2;
            $request->save();
        
            foreach ($request->jobcardProduct as $jobcardProduct){
                $erpStock = ErpProductStock::where('id',$jobcardProduct->product_id)->first();
               $quantity = $erpStock->quantity;
               $purchased_quantity = $erpStock->purchased_quantity;
               $remaining = $erpStock->remaining;

               $erptotal = $quantity -  $jobcardProduct->quantity;

               $erpStock->purchased_quantity = $jobcardProduct->quantity;
               $erpStock->remaining = $erptotal;

               $AdminStock = ErpProductStock::where('product_id',$jobcardProduct->product_id)->first();

               if($AdminStock){
                $AdminStock->quantity = $AdminStock->quantity + $jobcardProduct->quantity;
                $AdminStock->remaining = $AdminStock->remaining + $jobcardProduct->quantity;
                $AdminStock->save();

                }else{
                         AdminProductStock::create([
                        'product_id' => $jobcardProduct->product_id, 
                        'total_quantity' => $jobcardProduct->quantity,
                        'remaining'  => $jobcardProduct->quantity,
                        ]);
                 }

                foreach ($jobcardProduct->jobcardSerialNumber as $serialNumber) {
                    $serialNumber->status = 1;
                    $serialNumber->is_admin = 1;
                    $serialNumber->save();
                }
            }
        }
        $this->dispatch('swal:toast',['type' => 'success','title'=>'','message'=>'Request Accepted!']);
    
    }

    public function declineRequest($id)
    {
        $request = Jobcard::with('jobcardProduct.jobcardSerialNumber')->find($id);

        if ($request) {
            $request->status = 2;
            $request->save();
        
            foreach ($request->jobcardProduct as $jobcardProduct) {
                foreach ($jobcardProduct->jobcardSerialNumber as $serialNumber) {
                    $serialNumber->status = 2;
                    $serialNumber->save();
                }
            }
        }
        $this->dispatch('swal:toast',['type' => 'success','title'=>'','message'=>'Request Declined!']);
    
    }
    
    
     public function Cancelled($id)
    {
        
        $jobcard = Jobcard::find($id);
      
        
        $jobcardproducts = JobCardProduct::where('jobcard_id',$jobcard->id)->get();
        foreach ($jobcardproducts as $jobcardproduct){
                $ids = json_decode($jobcardproduct->jobcard_serial_numbers, true);
                
                if (!empty($ids)) {
                 $jobcardsno = JobcardSerialNumber::whereIn('id', $ids)->get();
                    foreach ($jobcardsno as $sno) {
                    
                      if($jobcard->reciever_type != 10){    
                        if($jobcard->reciever_type == 9){
                             $sno->is_supplier = 0;
                             $sno->supplier_id = 0;
                        }
                      
                        $sno->is_erp = 0;
                        $sno->servicecenter_id = 0;
                        $sno->is_servicecenter = 0;
                            
                        $sno->in_progress = 0;
                        $sno->is_admin = 1;
                        $sno->save();
                      }else{
                          if($jobcard->product_type == 2){
                                $sno->is_admin = 0;
                                $sno->is_supplier = 1;
                               $sno->save();
                          }else{
                          
                            $sno->is_admin = 0;
                            $sno->is_garbage = 1;  
                            $sno->save();
                            
                            JobcardSerialNumber::where('replaced_id',$sno->id)->where('is_damage',1)->where('is_admin',0)->where('is_supplier',1)->update(['is_replaced'=>0,'replaced_id' => 0]);
                          }
                            
                      }
                    }
                }
        }
        $jobcard->cancelled_date = date('Y-m-d H:i:s');
        $jobcard->is_cancelled = 1;
        $jobcard->is_erp = 0;
        $jobcard->is_servicecenter = 0;
        $jobcard->servicecenter_id = 0;
        $jobcard->is_supplier = 0;
        $jobcard->supplier_id = 0;
        $jobcard->is_admin = 1;
        $jobcard->save();
        
        
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Cancelled successfully!']);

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
        $query = Jobcard::with('jobcardProduct.jobcardSerialNumber')->where('status',0);
        if($this->activeState == 4){
            $query->where('is_supplier',3);
        }elseif($this->activeState == 3){
            $query->where('is_admin',1);
        }else{
             $query->whereIn('is_admin',[1,3]);
        }

        // Apply filters
        if($this->activeState){
            if($this->activeState == 3){
                 $query ->where(function($q) {
                    $q->where('is_dispatch', 3)
                      ->orWhere('is_cancelled', 1);
                });
            }elseif($this->activeState == 4){
                 $query->where('transfer_type',2)->where('is_dispatch',0)->where('is_cancelled',0);
             }else{
                $query->where('transfer_type',$this->activeState)->where('is_dispatch',0)->where('is_cancelled',0);
             }
        }else{
            $query->where('is_dispatch',0)->where('is_cancelled',0);
        }

        $query->orderBy('created_at','DESC');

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
        $fileName = "Admin_Jobcard_Report_" . date('Y-m-d_H-i-s') . ".xlsx";
        return response()->streamDownload(function () use ($zipPath, $tmpDir) {
            readfile($zipPath);
            $this->rrmdir($tmpDir);
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Length' => filesize($zipPath),
        ]);
    }
    
}
