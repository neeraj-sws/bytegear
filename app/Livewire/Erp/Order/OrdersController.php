<?php

namespace App\Livewire\Erp\Order;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Distributor;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\Response;
use PhpOffice\PhpSpreadsheet\Settings;
use PhpOffice\PhpSpreadsheet\CachedObjectStorageFactory;

class OrdersController extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public $unassign = 0, $approved = 0, $pending = 0, $deliver = 0, $cancel = 0, $total = 0;
    public  $status, $distributors = [], $sales = [];
    public $distributor_id, $sale_id, $party;
    public $perPage=10;

    public function mount()
    {
         if (request()->type) {
            $this->status =  request()->type;
        }
        $this->distributors = Distributor::where('distributor.role', 0)
            ->where('distributor.status', 1)
            ->join('orders', 'distributor.id', '=', 'orders.sales_person_id')
            ->select('distributor.id', 'distributor.full_name')
            ->groupBy('distributor.id', 'distributor.full_name')
            ->get();

        $this->sales = Distributor::where('distributor.role', 1)
            ->where('distributor.status', 1)
            ->join('orders', 'distributor.id', '=', 'orders.user_id')
            ->select('distributor.id', 'distributor.full_name')
            ->groupBy('distributor.id', 'distributor.full_name')
            ->get();
    }

    #[Layout('components.layouts.erp')]
    public function render()
    {




        $query = Order::with('city_name', 'salesPerson', 'distributor', 'items')->where('orders.user_id','>',0)->orderBy('created_at', 'desc');

        if ($this->status && $this->status != '') {
            $status = $this->status;
            switch ($status) {
                case '1': // Unassign
                    $query->where('is_new', 1);
                    break;
                case '2': // Approved
                    $query->where('is_approve', 1)
                        ->where('is_dispatch', 0)
                        ->where('is_cancel', 0)
                        ->where('is_new', 0)
                        ->where('is_hold', 0);
                    break;
                case '3': // Pending
                    $query->where('is_hold', 1);
                    break;
                case '4': // Canceled
                    $query->where('is_cancel', 1);
                    break;
                case '5': // Deliver
                    $query->where('is_dispatch', 1);
                    break;
                default:
                    break;
            }
        }

        if ($this->distributor_id && $this->distributor_id != '') {
            $query->where('sales_person_id', $this->distributor_id);
        }

        if ($this->sale_id && $this->sale_id != '') {
            $query->where('user_id', $this->sale_id);
        }

        if ($this->party && $this->party != '') {
            $query->where(function ($subQuery) {
                $subQuery->where('party_name', 'LIKE', '%' . $this->party . '%')
                    ->orWhere('number', 'LIKE', '%' . $this->party . '%');
            });
        }

        $this->unassign = Order::where('is_new', 1)
            ->when($this->distributor_id || $this->sale_id, function ($query) {
                if ($this->distributor_id) {
                    $query->where('sales_person_id', $this->distributor_id);
                }
                if ($this->sale_id) {
                    $query->where('user_id', $this->sale_id);
                }
            })
            ->count();

        $this->approved = Order::where('is_approve', 1)
            ->when($this->distributor_id || $this->sale_id, function ($query) {
                if ($this->distributor_id) {
                    $query->where('sales_person_id', $this->distributor_id);
                }
                if ($this->sale_id) {
                    $query->where('user_id', $this->sale_id);
                }
            })
            ->where('is_dispatch', 0)
            ->where('is_cancel', 0)
            ->where('is_new', 0)
            ->where('is_hold', 0)
            ->count();

        $this->pending = Order::where('is_hold', 1)
            ->when($this->distributor_id || $this->sale_id, function ($query) {
                if ($this->distributor_id) {
                    $query->where('sales_person_id', $this->distributor_id);
                }
                if ($this->sale_id) {
                    $query->where('user_id', $this->sale_id);
                }
            })
            ->count();

        $this->deliver = Order::where('is_dispatch', 1)
            ->when($this->distributor_id || $this->sale_id, function ($query) {
                if ($this->distributor_id) {
                    $query->where('sales_person_id', $this->distributor_id);
                }
                if ($this->sale_id) {
                    $query->where('user_id', $this->sale_id);
                }
            })
            ->count();

        $this->cancel = Order::where('is_cancel', 1)
            ->when($this->distributor_id || $this->sale_id, function ($query) {
                if ($this->distributor_id) {
                    $query->where('sales_person_id', $this->distributor_id);
                }
                if ($this->sale_id) {
                    $query->where('user_id', $this->sale_id);
                }
            })
            ->count();

        $this->total = Order::when($this->distributor_id || $this->sale_id, function ($query) {
            if ($this->distributor_id) {
                $query->where('sales_person_id', $this->distributor_id);
            }
            if ($this->sale_id) {
                $query->where('user_id', $this->sale_id);
            }
        })
            ->count();


        $orders = $query->paginate($this->perPage);

        return view('livewire.erp.order.list', compact('orders'));
    }

    public function updateStatus($status)
    {
        $this->status = $status;
    }


    public function resetFilter()
    {
        $this->status = $this->distributor_id = $this->sale_id = $this->party = '';
    }

    public function redirectToDetail($orderId)
    {
        return redirect()->route('erp.order.detail', ['id' => $orderId]);
    }

    public function export()
    {
        ini_set('memory_limit', '512M');
        set_time_limit(0);

        $query = Order::with([
            'city_name',
            'salesPerson',
            'distributor.regionalZons.zone',
            'distributor.regionalZons.states',
        ])
            ->orderBy('created_at', 'desc');


        if ($this->status && $this->status != '') {
            $status = $this->status;
            switch ($status) {
                case '1': // Unassign
                    $query->where('is_new', 1);
                    break;
                case '2': // Approved
                    $query->where('is_approve', 1)
                        ->where('is_dispatch', 0)
                        ->where('is_cancel', 0)
                        ->where('is_new', 0);
                    break;
                case '3': // Pending
                    $query->where('status', 0)
                        ->where('is_hold', 1);
                    break;
                case '4': // Canceled
                    $query->where('status', 0)
                        ->where('is_cancel', 1);
                    break;
                case '5': // Deliver
                    $query->where('is_dispatch', 1);
                    break;
                default:
                    break;
            }
        }

        if ($this->distributor_id && $this->distributor_id != '') {
            $query->where('sales_person_id', $this->distributor_id);
        }

        if ($this->sale_id && $this->sale_id != '') {
            $query->where('user_id', $this->sale_id);
        }

        if ($this->party && $this->party != '') {
            $query->where(function ($subQuery) {
                $subQuery->where('party_name', 'LIKE', '%' . $this->party . '%')
                    ->orWhere('number', 'LIKE', '%' . $this->party . '%');
            });
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $orders = $query->get();

        $sheet->setCellValue('A1', 'Order Number');
        $sheet->setCellValue('B1', 'Part Name');
        $sheet->setCellValue('C1', 'City');
        $sheet->setCellValue('D1', 'Mobile');
        $sheet->setCellValue('E1', 'Zone');
        $sheet->setCellValue('F1', 'State');
        $sheet->setCellValue('G1', 'Amount');
        $sheet->setCellValue('H1', 'Distributor');
        $sheet->setCellValue('I1', 'Salse Person');
        $sheet->setCellValue('J1', 'Created Date');
        $sheet->setCellValue('K1', 'Status');
        $sheet->setCellValue('L1', 'Amount');


        $row = 2;
        foreach ($orders as $salseman) {
            $sheet->setCellValue('A' . $row, $salseman?->id);
            $sheet->setCellValue('B' . $row, $salseman?->party_name);
            $sheet->setCellValue('C' . $row, $salseman?->city_name?->city_name ?? 'NA');
            $sheet->setCellValue('D' . $row, $salseman?->number ?? 'NA');

            $zonetittyle = array();
            $statetittle = '';
            if (!empty($salseman?->distributor?->regionalZons) && is_iterable($salseman?->distributor?->regionalZons)) {
                foreach ($salseman->distributor?->regionalZons as $zone) {
                    $zonetittyle[] = $zone->zone?->title ?? 'NA';
                    $statetittle = $zone->states?->state_title ?? 'NA';
                }
            }
            $zonetitleString = !empty($zonetittyle) ? implode(', ', $zonetittyle) : 'NA';
            $sheet->setCellValue('E' . $row, $zonetitleString ?? 'NA');
            $sheet->setCellValue('F' . $row, $statetittle ?? 'NA');
            $sheet->setCellValue('G' . $row, $salseman?->amount ?? 'NA');
            $sheet->setCellValue('H' . $row, $salseman?->distributor?->full_name ?? 'NA');
            $sheet->setCellValue('I' . $row, $salseman?->salesPerson?->full_name ?? 'NA');
            $sheet->setCellValue('J' . $row, $salseman?->created_at ?? 'NA');
            $status = '';
            if ($salseman->is_new == 1) {
                $status = 'Unassign';
            } else if (
                $salseman?->is_approve == 1 &&
                $salseman?->is_dispatch == 0 && $salseman?->is_cancel == 0 && $salseman?->is_new == 0 && $salseman?->is_hold == 0
            ) {
                $status = 'Approve';
            } else if ($salseman?->is_hold == 1) {
                $status = 'Pending';
            } else if ($salseman?->is_cancel == 1) {
                $status = 'Cancel';
            } else if ($salseman?->is_dispatch == 1) {
                $status = 'Deliver';
            }
            $sheet->setCellValue('K' . $row, $status ?? 'NA');
            $sheet->setCellValue('L' . $row, $salseman->amount ?? 'NA');


            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        return Response::stream(function () use ($writer) {
            $writer->save('php://output');
        }, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="orders.xlsx"',
        ]);
    }
   
    public function customerexport()
{
    try {
        ini_set('memory_limit', '512M');
        set_time_limit(0);

        $orders = Order::with('user')->get();
        
        $groupedOrders = $orders->groupBy('party_id');
    
        $results = [];
        $allProducts = [];
        
        foreach ($groupedOrders as $partyId => $orders) {
            $user = $orders->first()->user;
            $customerName = $user->full_name ?? 'NA';
            
            $orderCodes = $orders->pluck('code');
            
            $items = OrderItem::whereIn('order_code', $orderCodes)
                ->join('add_products', 'order_item.item_name', '=', 'add_products.id')
                ->select(
                    'add_products.product_name',
                    DB::raw('SUM(add_products.price) as total_price')
                )
                ->groupBy('add_products.product_name')
                ->get();
            
            $products = [];
            foreach ($items as $item) {
                $productName = $item->product_name ?? 'NA';
                $products[$productName] = $item->total_price;
                if (!in_array($productName, $allProducts)) {
                    $allProducts[] = $productName;
                }
            }
            
            $results[] = [
                'customer_name' => $customerName,
                'products' => $products
            ];
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'Customer Name');
        
        foreach ($allProducts as $index => $product) {
            $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($index + 1);
            $sheet->setCellValue($columnLetter . '1', $product);
        }
        
        $lastColumn = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(count($allProducts) + 1);
        $sheet->setCellValue($lastColumn . '1', 'Total');

        $row = 2;
        foreach ($results as $result) {
            $sheet->setCellValue('A' . $row, $result['customer_name']);
            
            $rowTotal = 0;
            foreach ($allProducts as $index => $product) {
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($index + 1);
                $amount = $result['products'][$product] ?? 0;
                $sheet->setCellValue($columnLetter . $row, $amount);
                $rowTotal += $amount;
            }
            
            $sheet->setCellValue($lastColumn . $row, $rowTotal);
            $row++;
        }

        foreach (range(0, count($allProducts) + 1) as $col) {
            $sheet->getColumnDimension(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col))
                ->setAutoSize(true);
        }
        $writer = new Xlsx($spreadsheet);
        return response()->stream(
            function () use ($writer) {
                $writer->save('php://output');
            },
            200,
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => 'attachment; filename="customer_orders_' . date('Y-m-d') . '.xlsx"',
            ]
        );

    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Export failed. Please try again or contact support.'
        ], 500);
    }
}


    public function cutomerExport()
    {
        $customers = Order::with('user')->get();
        $customerslist = $customers->pluck('user.id')->filter();
        $users = Customer::whereNotIn('id', $customerslist)->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'Customer Name');
        $sheet->setCellValue('B1', 'Phone');
        $sheet->setCellValue('C1', 'Email');

        $row = 2;
        foreach ($users as $user) {
            $sheet->setCellValue('A' . $row, $user->full_name);
            $sheet->setCellValue('B' . $row, $user->phone ?? 'NA');
            $sheet->setCellValue('C' . $row, $user->email ?? 'NA');

            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'checkcustomer.xlsx';
        return Response::stream(function () use ($writer) {
            $writer->save('php://output');
        }, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="checkcustomer.xlsx"',
        ]);
    }
}
