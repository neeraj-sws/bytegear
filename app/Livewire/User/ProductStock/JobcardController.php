<?php

namespace App\Livewire\User\ProductStock;

use App\Models\{AdminStock,Product,ProductSerial};
use App\Models\Jobcard;
use App\Models\JobCardProduct;
use App\Models\ServiceCenter;
use App\Models\ServiceCenterProductStock;
use App\Models\JobcardSerialNumber;
use App\Models\TransactionDetail;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\UploadImage;
use Illuminate\Support\Facades\Auth;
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

    public $activeState =2;
    public $activeCount;
    public $declineCount;
    
    public $iconName, $icon_id;
    public $inactiveCount;
    public $search,$productType;
    public $perPage=10;

    public $icon,$iconImage=[];

   

    public function render()
    {   
        $userid = Auth::guard('web')->user()->id;

        // $JobcardData = Jobcard::where('servicecenter_id',$userid)->get();
        // echo "<pre>";print_r($JobcardData->toArray());die;
       
        $query = Jobcard::with('customer')->where('servicecenter_id',$userid)->whereIn('reciever_type', [2 ,5])->whereNot('is_servicecenter', 2);
   


        $active = Jobcard::where('transfer_type',1)->where('servicecenter_id',$userid)->whereIn('reciever_type', [2 ,5])->whereNot('is_servicecenter', 2)->where('is_dispatch',0)->where('is_cancelled',0);
        $inactive = Jobcard::where('transfer_type',2)->where('servicecenter_id',$userid)->whereIn('reciever_type', [2, 5 ])->whereNot('is_servicecenter', 2)->where('is_dispatch',0)->where('is_cancelled',0);
            $decline = Jobcard::where('servicecenter_id',$userid)->whereIn('reciever_type', [2 ,5])->whereNot('is_servicecenter', 2)->where(function($q) {
                    $q->where('is_dispatch', 3)
                      ->orWhere('is_cancelled', 1);
                });

        if($this->search){
                $query->where('jobcard_unicode', 'like', '%' . $this->search . '%');
                $active->where('jobcard_unicode', 'like', '%' . $this->search . '%');
                $inactive->where('jobcard_unicode', 'like', '%' . $this->search . '%');
        }
        if($this->productType){
                $query->where('product_type',$this->productType);

                $active->where('product_type',$this->productType);
                $inactive->where('product_type',$this->productType);
        }
        if($this->activeState){
             if($this->activeState == 3){
                 $query ->where(function($q) {
                    $q->where('is_dispatch', 3)
                      ->orWhere('is_cancelled', 1);
                });
             }else{
            $query->where('transfer_type',$this->activeState)->where('is_dispatch',0)->where('is_cancelled',0);
             }
        }else{
            $query->where('is_dispatch',0)->where('is_cancelled',0);
        }
        $this->activeCount = $active->count();
        $this->inactiveCount = $inactive->count();
         $this->declineCount = $decline->count();
         $productstocks = $query->orderBy('created_at', 'desc')->paginate($this->perPage);
        //  dd($productstocks);
        
        return view('livewire.user.product_stock.productstock',compact('productstocks'));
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
            'tranjectId' => $this->tranjectId ?? '',
            'dateOfDispach' => $this->dateOfDispach,
            'billNoDispach' => $this->billNoDispach,
            'currierName' => $this->currierName,
            'file_id' => $this->icon->id ?? 0,
            'jobcard_id' => $emp->id,
            'status' => 1,
        ]);
        invoiceServiceCenterToAdmin($emp->id);
        addNotificationLog('job_card',$this->productstock_id,$emp->servicecenter_id,1,'return',$emp->servicecenter_id,0,1,3,1,2);

        $emp->update([
            'dispatch_id' => $sn->id,
            'transaction_date' => date('Y-m-d H:i:s'),
            'is_dispatch' => 1,
        ]);

        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Receipt added successfully!']);
        $this->resetForm();
        $this->showModal = false; 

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
    
        $this->dispatch('swal:toast', ['type' => 'success', 'title' => 'Transaction details image uploaded',]); 
    }

    public function resetForm()
    {
       
        $this->reset(['tranjectId', 'dateOfDispach', 'billNoDispach', 'currierName', 'image_id','showModal']);
        $this->resetErrorBag();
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
                        $sno->is_admin = 0;
                        $sno->is_servicecenter =1;
                        $sno->save();
                }
                }
          }
          
        $jobcard->cancelled_date = date('Y-m-d H:i:s');
        $jobcard->is_cancelled = 1;
        $jobcard->is_admin = 0;
        $jobcard->is_servicecenter = 1;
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

    
    public function exportData()
    {
        set_time_limit(0);
        ini_set('memory_limit', '2048M');

        $start = microtime(true);
        $memoryStart = memory_get_usage();

        // 1) Prepare temp dirs/files
        $tmpDir = sys_get_temp_dir() . '/xlsx_stream_' . uniqid();
        Log::info("Creating temporary directory: {$tmpDir}");
        if (!mkdir($tmpDir, 0777, true) && !is_dir($tmpDir)) {
            Log::error("Failed to create tmp dir: {$tmpDir}");
            throw new \RuntimeException("Failed to create tmp dir: {$tmpDir}");
        }
        $xlDir = $tmpDir . '/xl';
        $worksheetsDir = $xlDir . '/worksheets';
        $relsDir = $tmpDir . '/_rels';
        $xlRelsDir = $xlDir . '/_rels';
        foreach ([$xlDir, $worksheetsDir, $relsDir, $xlRelsDir] as $dir) {
            if (!mkdir($dir, 0777, true) && !is_dir($dir)) {
                Log::error("Failed to create directory: {$dir}");
                $this->rrmdir($tmpDir);
                throw new \RuntimeException("Failed to create directory: {$dir}");
            }
        }

        $sheetFile = $worksheetsDir . '/sheet1.xml';
        $workbookFile = $xlDir . '/workbook.xml';
        $stylesFile = $xlDir . '/styles.xml';
        $contentTypesFile = $tmpDir . '/[Content_Types].xml';
        $relsRootFile = $relsDir . '/.rels';
        $workbookRelsFile = $xlRelsDir . '/workbook.xml.rels';
        $zipPath = $tmpDir . '/jobcard_report_' . date('Ymd_His') . '.xlsx';

        // Verify write permissions
        if (!is_writable($worksheetsDir)) {
            Log::error("Directory is not writable: {$worksheetsDir}");
            $this->rrmdir($tmpDir);
            throw new \RuntimeException("Directory is not writable: {$worksheetsDir}");
        }

        // Helpers
        $colName = function ($index) {
            return \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($index + 1);
        };

        $xmlEscape = function ($v) {
            $s = (string)($v ?? '');
            return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        };

        // 2) Write Jobcards Sheet (sheet1.xml)
        Log::info("Opening sheet file for writing: {$sheetFile}");
        $sheetHandle = fopen($sheetFile, 'w');
        if ($sheetHandle === false) {
            Log::error("Cannot open sheet file for writing: {$sheetFile}");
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
        if (!is_resource($sheetHandle)) {
            Log::error("Sheet handle is not a valid resource before writing header");
            $this->rrmdir($tmpDir);
            throw new \Exception("Invalid sheet handle for {$sheetFile}");
        }
        if (fwrite($sheetHandle, $sheetHeader . PHP_EOL) === false) {
            Log::error("Failed to write sheet header to {$sheetFile}");
            fclose($sheetHandle);
            $this->rrmdir($tmpDir);
            throw new \Exception("Failed to write sheet header to {$sheetFile}");
        }

        $rowNum = 1;
        $writeRow = function (array $cells, int $r, $sheetHandle, $styleId = 0) use ($colName, $xmlEscape) {
            if (!is_resource($sheetHandle)) {
                Log::error("Sheet handle is not a valid resource during writeRow");
                throw new \Exception("Invalid sheet handle during writeRow");
            }
            $rowXml = '<row r="' . $r . '">';
            foreach ($cells as $i => $cellValue) {
                $col = $colName($i);
                $ref = $col . $r;
                $escaped = $xmlEscape($cellValue);
                $rowXml .= '<c r="' . $ref . '" s="' . $styleId . '" t="inlineStr"><is><t>' . $escaped . '</t></is></c>';
            }
            $rowXml .= '</row>' . PHP_EOL;
            if (fwrite($sheetHandle, $rowXml) === false) {
                Log::error("Failed to write row to sheet at row {$r}");
                throw new \Exception("Failed to write row to sheet at row {$r}");
            }
        };

        // Write title and headers
        $writeRow(['Jobcard Report'], $rowNum, $sheetHandle, 1); // Bold title
        $rowNum += 2;
        $headers = ['S.No.', 'Jobcard Code', 'Product Count', 'Product Type', 'Transfer Type', 'Customer', 'Created Date', 'Updated Date', 'Status'];
        $writeRow($headers, $rowNum, $sheetHandle, 1); // Bold headers
        $rowNum++;

        $userid = Auth::guard('web')->user()->id;
        $query = Jobcard::with('jobcardProduct.jobcardSerialNumber')->where('servicecenter_id',$userid)->whereIn('reciever_type', [2 ,5])->whereNot('is_servicecenter', 2);

        // Apply filters
        if (!empty($this->search)) {
            $query->where('jobcard_unicode', 'like', '%' . $this->search . '%');
        }
        if (!empty($this->productType)) {
            $query->where('product_type', $this->productType);
        }
        if($this->activeState){
             if($this->activeState == 3){
                 $query ->where(function($q) {
                    $q->where('is_dispatch', 3)
                      ->orWhere('is_cancelled', 1);
                });
             }else{
                $query->where('transfer_type',$this->activeState)->where('is_dispatch',0)->where('is_cancelled',0);
             }
        }else{
            $query->where('is_dispatch',0)->where('is_cancelled',0);
        }
        
        $query->orderBy('created_at', 'desc');

        $serial = 1;
        $writeBlockCount = 1000;
        $block = '';
        $count = 0;

        Log::info("Starting Jobcard export with filters: search={$this->search}, productType={$this->productType}, activeState={$this->activeState}, reciever_type=[1,4], is_erp!=2, is_dispatch=[0,3]");

        $jobcardsCount = $query->count();
        Log::info("Total jobcards found: {$jobcardsCount}");
        if ($jobcardsCount === 0) {
            Log::info("No jobcards found for export, writing 'No data found' to sheet");
            $writeRow(['No data found'], $rowNum, $sheetHandle, 0);
            $sheetFooter = '</sheetData></worksheet>';
            if (!is_resource($sheetHandle)) {
                Log::error("Sheet handle is not a valid resource before writing footer (empty data case)");
                $this->rrmdir($tmpDir);
                throw new \Exception("Invalid sheet handle before writing footer (empty data case)");
            }
            if (fwrite($sheetHandle, $sheetFooter . PHP_EOL) === false) {
                Log::error("Failed to write sheet footer (empty data case)");
                fclose($sheetHandle);
                $this->rrmdir($tmpDir);
                throw new \Exception("Failed to write sheet footer (empty data case)");
            }
            fclose($sheetHandle);
            gc_collect_cycles();
        } else {
            $query->chunk(1000, function ($jobcards) use ($writeRow, &$rowNum, &$serial, &$block, &$count, $sheetHandle, $xmlEscape, $colName, $writeBlockCount) {
                Log::info("Processing chunk with " . count($jobcards) . " jobcards, writeBlockCount={$writeBlockCount}");
                foreach ($jobcards as $jobcard) {
                    if (!is_resource($sheetHandle)) {
                        Log::error("Sheet handle is not a valid resource during chunk processing");
                        throw new \Exception("Invalid sheet handle during chunk processing");
                    }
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
                        $status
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
                        if (!is_resource($sheetHandle)) {
                            Log::error("Sheet handle is not a valid resource before writing block");
                            throw new \Exception("Invalid sheet handle before writing block");
                        }
                        if (fwrite($sheetHandle, $block) === false) {
                            Log::error("Failed to write block to sheet at count {$count}");
                            throw new \Exception("Failed to write block to sheet at count {$count}");
                        }
                        $block = '';
                        gc_collect_cycles();
                    }
                }
            });

            if ($block !== '') {
                if (!is_resource($sheetHandle)) {
                    Log::error("Sheet handle is not a valid resource before writing final block");
                    throw new \Exception("Invalid sheet handle before writing final block");
                }
                if (fwrite($sheetHandle, $block) === false) {
                    Log::error("Failed to write final block to sheet");
                    throw new \Exception("Failed to write final block to sheet");
                }
                $block = '';
            }

            $sheetFooter = '</sheetData></worksheet>';
            if (!is_resource($sheetHandle)) {
                Log::error("Sheet handle is not a valid resource before writing footer");
                $this->rrmdir($tmpDir);
                throw new \Exception("Invalid sheet handle before writing footer");
            }
            if (fwrite($sheetHandle, $sheetFooter . PHP_EOL) === false) {
                Log::error("Failed to write sheet footer");
                $this->rrmdir($tmpDir);
                throw new \Exception("Failed to write sheet footer");
            }
            fclose($sheetHandle);
            gc_collect_cycles();
        }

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
        if (!file_put_contents($contentTypesFile, $contentTypesXml)) {
            Log::error("Failed to write content types file: {$contentTypesFile}");
            $this->rrmdir($tmpDir);
            throw new \Exception("Failed to write content types file: {$contentTypesFile}");
        }

        $relsRootXml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>
</Relationships>
XML;
        if (!file_put_contents($relsRootFile, $relsRootXml)) {
            Log::error("Failed to write rels root file: {$relsRootFile}");
            $this->rrmdir($tmpDir);
            throw new \Exception("Failed to write rels root file: {$relsRootFile}");
        }

        $workbookXml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"
          xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
  <sheets>
    <sheet name="Jobcards" sheetId="1" r:id="rId1"/>
  </sheets>
</workbook>
XML;
        if (!file_put_contents($workbookFile, $workbookXml)) {
            Log::error("Failed to write workbook file: {$workbookFile}");
            $this->rrmdir($tmpDir);
            throw new \Exception("Failed to write workbook file: {$workbookFile}");
        }

        $workbookRelsXml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>
  <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
</Relationships>
XML;
        if (!file_put_contents($workbookRelsFile, $workbookRelsXml)) {
            Log::error("Failed to write workbook rels file: {$workbookRelsFile}");
            $this->rrmdir($tmpDir);
            throw new \Exception("Failed to write workbook rels file: {$workbookRelsFile}");
        }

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
        if (!file_put_contents($stylesFile, $stylesXml)) {
            Log::error("Failed to write styles file: {$stylesFile}");
            $this->rrmdir($tmpDir);
            throw new \Exception("Failed to write styles file: {$stylesFile}");
        }

        // 4) Create zip (.xlsx)
        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            Log::error("Could not create zip archive at {$zipPath}");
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
        $fileName = "Jobcard_Report_" . date('Y-m-d_H-i-s') . ".xlsx";
        return response()->streamDownload(function () use ($zipPath, $tmpDir) {
            readfile($zipPath);
            $this->rrmdir($tmpDir);
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Length' => filesize($zipPath),
        ]);
    }
    
}
