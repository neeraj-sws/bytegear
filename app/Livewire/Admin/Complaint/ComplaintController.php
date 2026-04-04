<?php

namespace App\Livewire\Admin\Complaint;

use App\Models\Complaint;
use App\Models\Jobcard;
use App\Models\JobCardProduct;
use App\Models\JobcardSerialNumber;
use App\Models\ServiceCenter;
use App\Models\Product;
use App\Models\ProductSerial;
use App\Models\Replace;
use App\Models\SCProduct;
use App\Models\ServiceCenterProductStock;
use App\Models\ServiceCenterStock;
use App\Models\ComplaintSerialNumber;
use App\Models\Setting;
use Livewire\Attributes\Layout;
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

    protected $paginationTheme = 'bootstrap';
    public $isEdit = false;
    public $isAdd = false;
    public $editId =0,$all,$pending,$complete,$replacement,$rws,$status =1,$products,$customers,$serviceCodes,$servicecenters,$service_center,$service_center1,$productId,$customer_id,$customer_id1,$productId1,$startDate,$endDate,$startDate1,$endDate1,$complaint_no,$complaint_no1,$service_code,$service_code1,$credit_note,$ready_dispatch;

    #[Layout('components.layouts.adminapp')]
     public function mount()
    {
       $this->all = Complaint::count();
       $this->pending = Complaint::where('status',0)->where('ready_to_dispatch', 0)->count();
       $this->ready_dispatch = Complaint::where('status',0)->where('ready_to_dispatch', 1)->count();
       $this->replacement = Complaint::where('status', 1)->where('dispatch_status', 0)->count();
       $this->credit_note   = Complaint::where('status',3)->where('dispatch_status',1)->count();
       $this->rws = Complaint::where('status', 2)->where('dispatch_status',1)->count();
       $this->products = Complaint::orderBy('Updated_at','Desc')->groupBy('product_id')->get();
       $this->customers = Complaint::orderBy('Updated_at','Desc')->groupBy('searchCustomer')->get();
       $this->serviceCodes = Complaint::where('service_complaint_code','!=','')->groupBy('service_complaint_code')->get();
       
       $servicecenters_ids = Complaint::groupBy('service_center_id')->pluck('service_center_id');
       $this->servicecenters = ServiceCenter::whereIn('id',$servicecenters_ids)->get();
        if(!empty(request('status'))){
           $this->status = request('status');
       }
    }
    
     public function filter()
    {
        $this->startDate1 = $this->startDate;
        $this->endDate1 =  $this->endDate;
        $this->productId1 =  $this->productId;
        $this->customer_id1 =  $this->customer_id;
        $this->service_code1 =  $this->service_code;
        $this->service_center1 =  $this->service_center;
        $this->complaint_no1 =  $this->complaint_no;
        $this->resetPage();
    }
    
        public function clear()
    {
        $this->productId = $this->productId1 = '';
        $this->customer_id = $this->customer_id1 = '';
        $this->service_code = $this->service_code1 = '';
        $this->complaint_no = $this->complaint_no1 = '';
        $this->service_center = $this->service_center1 = '';
        $this->startDate = $this->startDate1 = '';
        $this->endDate = $this->endDate1 = '';
        $this->status = 1;
        $this->resetPage(); 
    }
    
    public function render()
    {
       $query = Complaint::orderBy('Updated_at','Desc');
       
       
       if(!empty($this->productId1)){
          $query->where('product_id', $this->productId1);
       }
       
       if(!empty($this->customer_id1)){
          $query->where('searchCustomer', $this->customer_id1);
       }
       
       if(!empty($this->service_code1)){
          $query->where('service_complaint_code', $this->service_code1);
       }
       
        if(!empty($this->service_center1)){
          $query->where('service_center_id', $this->service_center1);
       }
       
       if (!empty($this->complaint_no1)) {
            $query->where('complain_code', 'like', '%' . $this->complaint_no1 . '%');
       }

       
       if(!empty($this->startDate1) && !empty($this->endDate1)){
          $query >whereRaw('DATE(created_at) BETWEEN ? AND ?', [$this->startDate1, $this->endDate1]);
       }
       
       
       if($this->status == 2){
         $query->where('status', 0); 
       }elseif($this->status == 6){
        $query->where('status', 0)->where('ready_to_dispatch', 1);
        }elseif($this->status == 3){
           $query->where('status', 1)->where('dispatch_status', 0);
        }elseif($this->status == 4){
           $query->where('status',3)->where('dispatch_status',1);
       }elseif($this->status == 5){
           $query->where('status',2)->where('dispatch_status',1);
       }
       
        $complaints =  $query->paginate(10); 
        // $complaints =  $query->dd(); 
        return view('livewire.admin.complaint.complaint',compact('complaints'));
    }
    
     public function updateStatus($status)
    {
        $this->status = $status;
    }

    public function create()
    {
        $this->isAdd = true;
    }
    
      public function redirectToDetail($complaintId)
    {
        return redirect()->route('admin.complaint.detail', base64_encode($complaintId));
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
        $headers = ['S.No.', 'Complaint Number','Service Center','Product', 'Customer', 'Service Code', 'Date'];
        $writeRow($headers, $rowNum, $sheetHandle, 1); // Bold headers
        $rowNum++;

       
        $query = Complaint::orderBy('updated_at', 'desc');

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
            $query->where('status', 1)->where('dispatch_status', 0);
        } elseif ($this->status == 4) {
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
                        ucfirst($complaint->serviceCenter?->name),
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
        $fileName = "Admin_Complaint_Report_" . date('Y-m-d') . ".xlsx";
        return response()->streamDownload(function () use ($zipPath, $tmpDir) {
            readfile($zipPath);
            $this->rrmdir($tmpDir);
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Length' => filesize($zipPath),
        ]);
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

    
}
