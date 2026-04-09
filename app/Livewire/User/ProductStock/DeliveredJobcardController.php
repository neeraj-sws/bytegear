<?php

namespace App\Livewire\User\ProductStock;

use App\Models\{AdminStock,Product,ProductSerial};
use App\Models\AdminProductStock;
use App\Models\ErpProductStock;
use App\Models\Jobcard;
use App\Models\JobCardProduct;
use App\Models\JobcardSerialNumberReject;
use App\Models\NotificationLog;
use Illuminate\Support\Facades\Auth;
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

class DeliveredJobcardController extends Component
{
    protected $paginationTheme = 'bootstrap';
    use WithPagination;
    public $editId,$serailNumber =[],$showModal= false;
    public $isEdit = false, $isAdd = false;
    public $tranjectId,$dateOfDispach,$billNoDispach,$currierName,$productstock_id,$image_id,$uploadedImageId,$uniqueId;
    public $transferType_id, $status;

    public $jobcardProduct_id,$comment;
    public $activeState;
    public $activeCount;
    public $inactiveCount;
    public $search,$productType;
    public $perPage=10;

    // #[Layout('components.layouts.adminapp')]
    public function render()
    {   
        $userid = Auth::guard('web')->user()->id; 
        // $query = Jobcard::with('jobcardProduct.jobcardSerialNumber')->where('is_admin',1)->whereIn('reciever_type',[1,2])->where('is_dispatch',2);
        $query = Jobcard::with('jobcardProduct.jobcardSerialNumber')
            ->whereIn('reciever_type', [2,5,6])
            ->where('is_dispatch',2)
            ->where(function ($q) use ($userid) {
                $q->where('from', $userid)
                    ->orWhere('to', $userid);
            });
        $active = Jobcard::where('transfer_type',1)
            ->whereIn('reciever_type', [2,5,6])
            ->where('is_dispatch',2)
            ->where(function ($q) use ($userid) {
                $q->where('from', $userid)
                    ->orWhere('to', $userid);
            });
        $inactive = Jobcard::where('transfer_type',2)
            ->whereIn('reciever_type', [2,5,6])
            ->where('is_dispatch',2)
            ->where(function ($q) use ($userid) {
                $q->where('from', $userid)
                    ->orWhere('to', $userid);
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
            $query->where('transfer_type',$this->activeState);
        
        }
        $this->activeCount = $active->count();
        $this->inactiveCount = $inactive->count();
         $productstocks = $query->orderBy('created_at', 'desc')->paginate($this->perPage);

        //  echo "<pre>";print_r($productstocks);die;

        return view('livewire.user.product_stock.deliverjobcard',compact('productstocks'));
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

    public function addComment($id)
    {   
        $this->jobcardProduct_id = Jobcard::where('id',$id)->first();
        $this->isEdit = false; 
        $this->showModal = true; 
    }

    public function acceptRequest($id)
    {
        $request = Jobcard::with('jobcardProduct.jobcardSerialNumber')->find($id);
        $NotificationData = NotificationLog::with('NotificationMessages','jobcard')->where('is_admin',0)->where('receiver',3)->where('type_id',$id)->latest()->first();
        if($NotificationData){
            $NotificationData->is_erp = 1;
            $NotificationData->save();
        }

        if ($request) {
            addNotificationLog('job_card',$id,0,1,'accept',0,1,1,11,1,1);
            $request->status = 0;
            $request->is_erp = 1;
            $request->is_dispatch = 2;
            $request->save();
        
            foreach ($request->jobcardProduct as $jobcardProduct) {
                foreach ($jobcardProduct->jobcardSerialNumber as $serialNumber) {
                    $serialNumber->status = 0;
                    $serialNumber->is_erp = 1;
                    $serialNumber->save();
                }
            }
        }
        $this->dispatch('swal:toast',['type' => 'success','title'=>'','message'=>'Request Accepted!']);
    
    }

    public function declineRequest()
    {
        
        $id = $this->jobcardProduct_id->id;

        $NotificationData = NotificationLog::with('NotificationMessages','jobcard')->where('is_admin',0)->where('receiver',3)->where('type_id',$id)->latest()->first();
        // echo "<pre>";print_r($request->toArray());die;
        if($NotificationData){
            $NotificationData->is_erp = 1;
            $NotificationData->save();
        }

        $request = Jobcard::with('jobcardProduct.jobcardSerialNumber')->find($id);
        $jobcardProducts = JobCardProduct::where('jobcard_id',$id)->first();

        if ($request) {
            addNotificationLog('job_card',$id,0,1,'declined',0,1,1,12,1,1);
            $request->status = 0;
            $request->is_admin = 1;
            $request->is_erp = 0;
            $request->is_dispatch = 3;
            $request->comment = $this->comment;
            $request->save();
            $sids = [];
            foreach ($request->jobcardProduct as $jobcardProduct) {

                $adminDataStock = AdminProductStock::where('product_id',$jobcardProduct->product_id)->first();
            
                $quantity = $adminDataStock->total_quantity;
                $purchased_quantity = $adminDataStock->purchased_quantity;
                $remaining = $adminDataStock->remaining;
                        
                $erptotal = $remaining -  $jobcardProduct->quantity;
                        
                $adminDataStock->remaining = $erptotal;
                $adminDataStock->purchased_quantity = $jobcardProduct->quantity + $adminDataStock->purchased_quantity;
                $adminDataStock->save();

                $erpStock = ErpProductStock::where('product_id',$jobcardProduct->product_id)->first();

                $adminquantity = $erpStock->total_quantity;
                $remaining = $erpStock->remaining;
            
                // $erpStock->total_quantity =  $erpStock->total_quantity + $jobcardProduct->quantity;
                // $erpStock->remaining =  $erpStock->remaining + $jobcardProduct->quantity;
                // $erpStock->save();
                
                $erpStock->purchased_quantity =  $erpStock->purchased_quantity - $jobcardProduct->quantity;
                $erpStock->remaining =  $erpStock->remaining + $jobcardProduct->quantity;
                $erpStock->save();

                if($request->product_type == 1){
                    $erpStock->fresh_product = $jobcardProduct->quantity;
                    $erpStock->save();
                }elseif($request->product_type == 2){
                    $erpStock->damage_product = $jobcardProduct->quantity;
                    $erpStock->save();
                }


                foreach ($jobcardProduct->jobcardSerialNumber as $serialNumber) {
                    $serialNumber->status = 0;
                    $serialNumber->is_admin = 1;
                    $serialNumber->is_erp = 0;
                    $serialNumber->save();
                   $rejectSn = JobcardSerialNumberReject::create([
                        'product_id'    => $jobcardProduct->product_id,
                        'serial_number' => $serialNumber->serial_number,
                        'jobcard_product_id' => $serialNumber->jobcard_product_id,
                        'is_erp'      => 0,
                        'is_admin'        => 1,
                        'is_servicecenter'       => 0,
                        'servicecenter_id'       => $serialNumber->servicecenter_id,
                        'is_customer'       => $serialNumber->is_customer,
                        'customer_id'       => $serialNumber->customer_id,
                        'is_fresh'       => $serialNumber->is_fresh,
                        'is_damage'       => $serialNumber->is_damage,
                        'status'       =>  $serialNumber->status,
                    ]);
                    $sids[] = $rejectSn->id;
                    // $serialNumber->delete();
                }
            }
                $existingSerials = json_decode($jobcardProducts->jobcard_serial_numbers, true) ?? [];
                $existingSerials = []; 
                $jobcardProducts->jobcard_serial_numbers = json_encode($sids);
                $jobcardProducts->save();
             
        }
        $this->dispatch('swal:toast',['type' => 'success','title'=>'','message'=>'Request Declined!']);
        return redirect(route('erp.pending.jobcard.stock'));
    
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
                $ref = $col . $r; // Fixed: Use $r parameter from closure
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

        // Stream Jobcard Data
        $userid = Auth::guard('web')->user()->id;
        $query = Jobcard::with('jobcardProduct.jobcardSerialNumber')
            ->whereIn('reciever_type', [2,5,6])
            ->where('is_dispatch',2)
            ->where(function ($q) use ($userid) {
                $q->where('from', $userid)
                    ->orWhere('to', $userid);
            });

        // Apply filters
        if (!empty($this->search)) {
            $query->where('jobcard_unicode', 'like', '%' . $this->search . '%');
        }
        if (!empty($this->productType)) {
            $query->where('product_type', $this->productType);
        }
        if (!empty($this->activeState)) {
            $query->where('transfer_type', $this->activeState);
        }

        $serial = 1;
        $writeBlockCount = 1000;
        $block = '';
        $count = 0;

        Log::info("Starting Jobcard export with filters: search={$this->search}, productType={$this->productType}, activeState={$this->activeState}, is_admin=[1,2], is_dispatch=1, servicecenter_id={$userid}");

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
                        $ref = $col . $rowNum; // Fixed: Use $rowNum instead of $r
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
