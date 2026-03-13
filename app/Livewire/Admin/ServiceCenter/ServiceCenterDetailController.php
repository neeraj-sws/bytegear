<?php

namespace App\Livewire\Admin\Servicecenter;

use App\Models\{City, RegistrationProfile, ServiceCenter, State};
use App\Models\Jobcard;
use App\Models\Product;
use App\Models\JobcardSerialNumber;
use App\Models\ServiceCenterStock;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Component;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class ServiceCenterDetailController extends Component
{
    public $serviceCenters_id,$showModal,$totalSerailNumbers,$search,$serviceCenterdata;
    
    public function mount($id)
    {
        $this->serviceCenters_id = base64_decode($id);
    }

    #[Layout('components.layouts.adminapp')]
    public function render()
    {
         $productstocks = JobcardSerialNumber::with('product')
        ->where(function ($query) {
            $query->where('servicecenter_id',$this->serviceCenters_id)
                  ->where(function ($q) {
                      $q->where('is_servicecenter',1)
                        ->orWhere('is_admin',2)
                        ->orWhere('is_customer', 2);
                  });
         })
        
        ->when(!empty($this->search), function ($query) {
            $query->whereHas('product', function ($q) {
                $q->where('product_name', 'like', '%' . $this->search . '%');
            });
        })
        ->get()
        ->groupBy('product_id')
        ->map(function ($items, $productId) {
            $productName = optional($items->first()->product)->product_name;
            $unknown_serial_number = optional($items->first()->product)->unknown_serial_number;

            $admin = $items->where('is_servicecenter', 1);
            $intransacte = $items->where('is_admin', 2)->where('is_servicecenter',3);
            $intransactes = $items->where('is_customer',2)->where('is_servicecenter',3);


            return [
                'product_id'         => $productId,
                'product_name'       => $productName,
                'unknown_serial_number'       => $unknown_serial_number,
                'admin_fresh'        => $admin->where('is_fresh', 1)->where('is_unknown_serailnumber',$unknown_serial_number)->count(),
                'admin_damage'       => $admin->where('is_damage', 1)->where('is_unknown_serailnumber',$unknown_serial_number)->count(),
                'intransacte_fresh'  => $intransacte->where('is_fresh', 1)->count() + $intransactes->where('is_fresh', 1)->count(),
                'intransacte_damage' => $intransacte->where('is_damage', 1)->count() + $intransactes->where('is_damage', 1)->count(),
            ];
        })
        ->values();
        

        $productstocksCount = JobcardSerialNumber::with('product')
        ->where(function ($query) {
            $query->where('is_servicecenter', 1)
                ->orWhere('is_admin', 2);
        })
        ->when(!empty($this->search), function ($query) {
            $query->whereHas('product', function ($q) {
                $q->where('product_name', 'like', '%' . $this->search . '%');
            });
        })
        ->get();
            
        $serviceCenter = $this->serviceCenterdata = ServiceCenter::find($this->serviceCenters_id);
        $registrationProfile = RegistrationProfile::where('user_id',$serviceCenter->id)->first();
        return view('livewire.admin.servicecenter.detail',compact('serviceCenter','registrationProfile','productstocks'));
    }
    
    public function showSerialNumber($product_id){
        
        $this->showModal = true;
        $this->totalSerailNumbers = JobcardSerialNumber::with('product')
        ->where('product_id', $product_id)->where('is_servicecenter', 1)->where('servicecenter_id',$this->serviceCenters_id)
        ->where('is_unknown_serailnumber', 0)
        ->where(function ($query) {
            $query->where('is_servicecenter', 1)
                ->Where('is_erp', 0)
                ->orWhere('is_admin', 2)
                ->orWhere('is_customer', 2);
        })
        ->Where('is_erp', 0)
        ->when(!empty($this->search), function ($query) {
            $query->whereHas('product', function ($q) {
                $q->where('product_name', 'like', '%' . $this->search . '%');
            });
        })
        ->get()
        ->groupBy('product_id')
        ->map(function ($items, $productId) {
            $productName = optional($items->first()->product)->product_name;
    
            $admin = $items->where('is_servicecenter', 1)->where('is_admin', 0)->where('is_customer', 0);
            $intransacte = $items->where('is_admin', 2)->where('is_servicecenter', 1)->where('is_customer', 0);
            $intransactes = $items->where('is_customer', 2)->where('is_servicecenter', 1)->where('is_admin', 0);
    
            return [
                'product_id'   => $productId,
                'product_name' => $productName,
                'fresh_serials' => $admin->where('is_fresh', 1)->pluck('serial_number')->values(),
                'damage_serials' => $admin->where('is_damage', 1)->pluck('serial_number')->values(),
                'intransacte_fresh_serials' => $intransacte->where('is_fresh', 1)->pluck('serial_number')
                    ->merge($intransactes->where('is_fresh', 1)->pluck('serial_number'))->values(),
                'intransacte_damage_serials' => $intransacte->where('is_damage', 1)->pluck('serial_number')
                    ->merge($intransactes->where('is_damage', 1)->pluck('serial_number'))->values(),
            ];
        })
        ->first() ?? []; 
    
    }
  public function changeStatus($id,$status)
    {
        $serviceCenter =  ServiceCenter::find($id);
        $serviceCenter->update([
            'status' => $status,
        ]);
        $email = $serviceCenter->email;

        $details = [
            'userName' => $serviceCenter->name,
            'status' => $status,
            'serviceCenter' => $serviceCenter, 
        ];
        
        sendEmail('livewire.admin.auth.serviceSernterStatus', $details, $email,'Your Account Status Confirmation','Your Account Status Confirmation');
       
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Status change successfully!']);
    }
    
    
    
    
     public function exportData($product_id = null)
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

    $sheetFile1 = $worksheetsDir . '/sheet1.xml'; // Product Stocks
    $sheetFile2 = $worksheetsDir . '/sheet2.xml'; // Serial Numbers
    $workbookFile = $xlDir . '/workbook.xml';
    $stylesFile = $xlDir . '/styles.xml';
    $contentTypesFile = $tmpDir . '/[Content_Types].xml';
    $relsRootFile = $relsDir . '/.rels';
    $workbookRelsFile = $xlRelsDir . '/workbook.xml.rels';
    $zipPath = $tmpDir . '/report_' . date('Ymd_His') . '.xlsx';

    // Helpers
    $colName = function ($index) {
        return \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($index + 1);
    };

    $xmlEscape = function ($v) {
        $s = (string)($v ?? '');
        return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    };

    // 2) Write Product Stocks Sheet (sheet1.xml)
    $sheetHandle1 = fopen($sheetFile1, 'w');
    if ($sheetHandle1 === false) {
        $this->rrmdir($tmpDir);
        throw new \Exception("Cannot open sheet file for writing: {$sheetFile1}");
    }

    $sheetHeader = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"
           xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
  <cols>
    <col min="1" max="1" width="10"/>
    <col min="2" max="2" width="30"/>
    <col min="3" max="3" width="15"/>
    <col min="4" max="5" width="15"/>
    <col min="6" max="7" width="15"/>
    <col min="8" max="8" width="20"/>
  </cols>
  <sheetData>
XML;
    fwrite($sheetHandle1, $sheetHeader . PHP_EOL);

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

    // Write title and headers for Product Stocks
    $writeRow(['Product Stock Report'], $rowNum, $sheetHandle1, 1); // Bold title
    $rowNum += 2;
    $headers = [
        ['S.No.', 'Product', 'Total Quantity', 'Current Stock', '', 'In Transit', '', 'Serial Number Status'],
        ['', '', '', 'Fresh', 'Damage', 'Fresh', 'Damage', '']
    ];
    $writeRow($headers[0], $rowNum, $sheetHandle1, 1); // Bold headers
    $rowNum++;
    $writeRow($headers[1], $rowNum, $sheetHandle1, 1);
    $rowNum++;

    // Stream Product Stocks Data
    $productStocks = $this->fetchProductStocks();
    $serial = 1;
    $writeBlockCount = 1000;
    $block = '';
    $count = 0;

    Log::info("Starting Product Stocks export for product_id={$product_id}, search={$this->search}");

    foreach ($productStocks as $item) {
        $totalQuantity = $item['admin_fresh'] + $item['admin_damage'] + $item['intransacte_fresh'] + $item['intransacte_damage'];
        $vals = [
            $serial++,
           ($item['product_name'] ?? 'NA'),
            $totalQuantity,
            $item['admin_fresh'],
            $item['admin_damage'],
            $item['intransacte_fresh'],
            $item['intransacte_damage'],
            $item['unknown_serial_number'] == 0 ? 'No Serial Number' : ($item['unknown_serial_number'] ?? 'NA'),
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

        if ($count % $writeBlockCount === 0) {
            fwrite($sheetHandle1, $block);
            $block = '';
            gc_collect_cycles();
        }
    }
    if ($block !== '') {
        fwrite($sheetHandle1, $block);
        $block = '';
    }

    $sheetFooter = '</sheetData></worksheet>';
    fwrite($sheetHandle1, $sheetFooter . PHP_EOL);
    fclose($sheetHandle1);
    gc_collect_cycles();

    // 3) Write Serial Numbers Sheet (sheet2.xml)
    $sheetHandle2 = fopen($sheetFile2, 'w');
    if ($sheetHandle2 === false) {
        $this->rrmdir($tmpDir);
        throw new \Exception("Cannot open sheet file for writing: {$sheetFile2}");
    }

    fwrite($sheetHandle2, $sheetHeader . PHP_EOL);
    $rowNum = 1;

    // Fetch product name for title
    $productName = $product_id ? DB::table('add_products')->where('id', $product_id)->value('product_name') : 'All';
    $writeRow(['Serial Numbers for Product ' . ($product_id ? "$product_id - $productName" : 'All')], $rowNum, $sheetHandle2, 1);
    $rowNum += 2;
    $writeRow(['S.No.', 'Product Name', 'Fresh Product Serial No', 'Damage Product Serial No', 'In-transit Fresh Serial No', 'In-transit Damage Serial No'], $rowNum, $sheetHandle2, 1);
    $rowNum++;

    // Fetch serial numbers with chunking
    $serialData = $this->fetchSerialNumbers($product_id);
    if (empty($serialData)) {
        $writeRow(['No data found'], $rowNum, $sheetHandle2);
    } else {
        // Group serial numbers by product name
        $groupedSerials = [];
        foreach ($serialData as $productId => $serials) {
            $productName = $serials['product_name'] ?? 'Unknown';
            $groupedSerials[$productName]['fresh_serials'] = $serials['fresh_serials'];
            $groupedSerials[$productName]['damage_serials'] = $serials['damage_serials'];
            $groupedSerials[$productName]['intransacte_fresh_serials'] = $serials['intransacte_fresh_serials'];
            $groupedSerials[$productName]['intransacte_damage_serials'] = $serials['intransacte_damage_serials'];
        }

        $serial = 1;
        foreach ($groupedSerials as $productName => $serials) {
            // Write product name once
            $writeRow([$serial++, $productName, '', '', '', ''], $rowNum, $sheetHandle2, 1);
            $rowNum++;

            $rows = max(
                count($serials['fresh_serials']),
                count($serials['damage_serials']),
                count($serials['intransacte_fresh_serials']),
                count($serials['intransacte_damage_serials'])
            );

            for ($i = 0; $i < $rows; $i++) {
                $vals = [
                    '',
                    '',
                    $serials['fresh_serials'][$i] ?? '',
                    $serials['damage_serials'][$i] ?? '',
                    $serials['intransacte_fresh_serials'][$i] ?? '',
                    $serials['intransacte_damage_serials'][$i] ?? '',
                ];
                $writeRow($vals, $rowNum, $sheetHandle2);
                $rowNum++;
            }
        }
    }

    fwrite($sheetHandle2, $sheetFooter . PHP_EOL);
    fclose($sheetHandle2);
    gc_collect_cycles();

    // 5) Write other XML files
    $contentTypesXml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  <Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>
  <Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
  <Override PartName="/xl/worksheets/sheet2.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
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
    <sheet name="ProductStocks" sheetId="1" r:id="rId1"/>
    <sheet name="SerialNumbers" sheetId="2" r:id="rId2"/>
  </sheets>
</workbook>
XML;
    file_put_contents($workbookFile, $workbookXml);

    $workbookRelsXml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>
  <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet2.xml"/>
  <Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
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

    // 6) Create zip (.xlsx)
    $zip = new \ZipArchive();
    if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
        $this->rrmdir($tmpDir);
        throw new \Exception("Could not create zip archive at {$zipPath}");
    }
    $zip->addFile($contentTypesFile, '[Content_Types].xml');
    $zip->addFile($relsRootFile, '_rels/.rels');
    $zip->addFile($workbookFile, 'xl/workbook.xml');
    $zip->addFile($workbookRelsFile, 'xl/_rels/workbook.xml.rels');
    $zip->addFile($sheetFile1, 'xl/worksheets/sheet1.xml');
    $zip->addFile($sheetFile2, 'xl/worksheets/sheet2.xml');
    $zip->addFile($stylesFile, 'xl/styles.xml');
    $zip->close();

    $duration = microtime(true) - $start;
    $memoryUsed = (memory_get_usage() - $memoryStart) / 1024 / 1024; // MB
    Log::info("Excel export completed: rows={$count}, time={$duration}s, memory={$memoryUsed}MB");

    // Stream download and cleanup
    $fileName = ucwords($this->serviceCenterdata->name)."_Stock_Report_" . date('Y-m-d') . ".xlsx";
    return response()->streamDownload(function () use ($zipPath, $tmpDir) {
        readfile($zipPath);
        $this->rrmdir($tmpDir);
    }, $fileName, [
        'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'Content-Length' => filesize($zipPath),
    ]);
}

private function rrmdir($dir)
{
    if (!is_dir($dir)) {
        return;
    }
    $items = scandir($dir);
    if ($items === false) {
        return;
    }
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        $path = $dir . DIRECTORY_SEPARATOR . $item;
        if (is_dir($path)) {
            $this->rrmdir($path);
        } else {
            unlink($path);
        }
    }
    rmdir($dir);
}

public function fetchProductStocks()
{
    $productStocks = JobcardSerialNumber::with('product')
        ->where(function ($query) {
            $query->where('is_servicecenter', 1)->where('servicecenter_id', $this->serviceCenters_id)
                  ->where(function ($q) {
                      $q->where('is_admin', 2)
                        ->orWhere('is_customer', 2)
                        ->orWhere(function ($subQ) {
                            $subQ->where('is_admin', 0)
                                 ->where('is_customer', 0);
                        });
                  });
        })
        ->where('is_erp', 0)
        ->when(!empty($this->search), function ($query) {
            $query->whereHas('product', function ($q) {
                $q->where('product_name', 'like', '%' . $this->search . '%');
            });
        })
        ->get()
        ->groupBy('product_id')
        ->map(function ($items, $productId) {
            $productName = optional($items->first()->product)->product_name;
            $unknown_serial_number = optional($items->first()->product)->unknown_serial_number ?? optional($items->first())->is_unknown_serailnumber;

            $admin = $items->where('is_servicecenter', 1)->where('is_admin', 0)->where('is_customer', 0);
            $intransacte = $items->where('is_admin', 2)->where('is_servicecenter', 1)->where('is_customer', 0);
            $intransactes = $items->where('is_customer', 2)->where('is_servicecenter', 1)->where('is_admin', 0);

            return [
                'product_id'         => $productId,
                'product_name'       => $productName,
                'unknown_serial_number' => $unknown_serial_number,
                'admin_fresh'        => $admin->where('is_fresh', 1)->where('is_unknown_serailnumber', $unknown_serial_number)->count(),
                'admin_damage'       => $admin->where('is_damage', 1)->where('is_unknown_serailnumber', $unknown_serial_number)->count(),
                'intransacte_fresh'  => $intransacte->where('is_fresh', 1)->count() + $intransactes->where('is_fresh', 1)->count(),
                'intransacte_damage' => $intransacte->where('is_damage', 1)->count() + $intransactes->where('is_damage', 1)->count(),
            ];
        })
        ->values();

    return $productStocks;
}

public function fetchProductStocksCount()
{
    $productStocksCount = JobcardSerialNumber::with('product')
        ->where(function ($query) {
            $query->where('is_servicecenter', 1)
                ->orWhere('is_admin', 2);
        })
        ->when(!empty($this->search), function ($query) {
            $query->whereHas('product', function ($q) {
                $q->where('product_name', 'like', '%' . $this->search . '%');
            });
        })
        ->get();

    return $productStocksCount;
}

public function fetchSerialNumbers($product_id = null)
{
    $serialData = JobcardSerialNumber::with('product')
        ->where('is_servicecenter', 1)
        ->where('servicecenter_id', $this->serviceCenters_id)
        ->where('is_unknown_serailnumber', 0)
        ->where('is_erp', 0)
        ->where(function ($query) {
            $query->where('is_servicecenter', 1)
                  ->orWhere('is_admin', 2)
                  ->orWhere('is_customer', 2);
        })
        ->when(!empty($this->search), function ($query) {
            $query->whereHas('product', function ($q) {
                $q->where('product_name', 'like', '%' . $this->search . '%');
            });
        })
        ->when($product_id, function ($query) use ($product_id) {
            $query->where('product_id', $product_id);
        })
        ->get()
        ->groupBy('product_id')
        ->map(function ($items, $productId) {
            $productName = optional($items->first()->product)->product_name;

            $admin = $items->where('is_servicecenter', 1)->where('is_admin', 0)->where('is_customer', 0);
            $intransacte = $items->where('is_admin', 2)->where('is_servicecenter', 1)->where('is_customer', 0);
            $intransactes = $items->where('is_customer', 2)->where('is_servicecenter', 1)->where('is_admin', 0);

            return [
                'product_id' => $productId,
                'product_name' => $productName,
                'fresh_serials' => $admin->where('is_fresh', 1)->pluck('serial_number')->values(),
                'damage_serials' => $admin->where('is_damage', 1)->pluck('serial_number')->values(),
                'intransacte_fresh_serials' => $intransacte->where('is_fresh', 1)->pluck('serial_number')
                    ->merge($intransactes->where('is_fresh', 1)->pluck('serial_number'))->values(),
                'intransacte_damage_serials' => $intransacte->where('is_damage', 1)->pluck('serial_number')
                    ->merge($intransactes->where('is_damage', 1)->pluck('serial_number'))->values(),
            ];
        })
        ->values();

    return $serialData;
}
  
}
