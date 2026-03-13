<?php

namespace App\Livewire\Erp;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Layout;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\Response;

class ReportsController extends Component
{
    public $startDate, $endDate;
    public $ordstartDate, $ordendDate;
    #[Layout('components.layouts.erp')]
    public function render()
    {
        return view('livewire.erp.reports');
    }

    public function customerexport()
    {
        $users = Customer::where('status', 1)->get();

        if ($users->isNotEmpty()) {
            $customerslist = $users->pluck('full_name', 'id');
            $results = $customerslist->map(function ($customerName, $partyId) {
                $user = Customer::with('cityName', 'cityZone.zone', 'cityZone.states')->find($partyId);
                $orders = Order::where('party_id', $partyId)
                    ->whereRaw('DATE(created_at) BETWEEN ? AND ?', [$this->startDate, $this->endDate])
                    ->pluck('code');
                if ($orders->isNotEmpty()) {
                    // $items = OrderItem::whereIn('order_code', $orders->toArray())
                    //     ->join('add_products', 'order_item.item_name', '=', 'add_products.id')
                    //     ->select('order_item.item_name', DB::raw('SUM(order_item.quantity) as total_price'))
                    //     ->groupBy('order_item.item_name')
                    //     ->get();

                    // $products = $items->map(function ($item) {
                    //     $product = Product::find($item->item_name);
                    //     return [
                    //         'item_name' => $product ? $product->product_name : 'NA',
                    //         'total_amount' => $item->total_price,
                    //     ];
                    // });
                    
                    $items = OrderItem::whereIn('order_code', $orders->toArray())
                            ->join('add_products', 'order_item.item_name', '=', 'add_products.id')
                            ->select('order_item.item_name', DB::raw('SUM(order_item.quantity) as total_price'))
                            ->groupBy('order_item.item_name')
                            ->get();
                    
                        $allProducts = Product::all();
                    
                        $products = $allProducts->map(function ($product) use ($items) {
                            $orderedItem = $items->firstWhere('item_name', $product->id);
                    
                            $totalAmount = $orderedItem ? $orderedItem->total_price : 0;
                    
                            return [
                                'item_name' => $product->product_name,  
                                'total_amount' => $totalAmount,       
                            ];
                        });
                        
                } else {
                    $products = collect([]);
                }
                return [
                    'customer_name' => $customerName,
                    'phone' => $user->phone ?? 'NA',
                    'city' => $user->cityName->city_name ?? 'NA',
                    'zone' => $user->cityZone->zone->title ?? 'NA',
                    'state' => $user->cityZone->states->state_title ?? 'NA',
                    'products' => $products->toArray(),
                ];
            })->toArray();
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $columns = collect($results)
                ->flatMap(function ($order) {
                    return collect($order['products'])->pluck('item_name');
                })
                ->unique()
                ->values()
                ->toArray();

            function getColumnLetter($index)
            {
                $column = '';
                while ($index >= 0) {
                    $column = chr($index % 26 + 65) . $column;
                    $index = floor($index / 26) - 1;
                }
                return $column;
            }

            $sheet->setCellValue('A1', 'Full Name');
            $sheet->setCellValue('B1', 'Phone');
            $sheet->setCellValue('C1', 'City');
            $sheet->setCellValue('D1', 'Zone');
            $sheet->setCellValue('E1', 'State');
            foreach ($columns as $index => $productName) {
                $sheet->setCellValue(getColumnLetter($index + 4) . '1', $productName);
            }

            $row = 2;
            $totals = array_fill_keys($columns, 0);
            $totalColumnLetter = getColumnLetter(count($columns) + 4);
            $sheet->setCellValue($totalColumnLetter . '1', 'Total');

            foreach ($results as $order) {
                $sheet->setCellValue('A' . $row, $order['customer_name'] ?? 'NA');
                $sheet->setCellValue('B' . $row, $order['phone'] ?? 'NA');
                $sheet->setCellValue('C' . $row, $order['city'] ?? 'NA');
                $sheet->setCellValue('D' . $row, $order['zone'] ?? 'NA');
                $sheet->setCellValue('E' . $row, $order['state'] ?? 'NA');

                $rowTotal = 0;
                foreach ($columns as $index => $productName) {
                    $columnLetter = getColumnLetter($index + 4);
                    $product = collect($order['products'])->firstWhere('item_name', $productName);
                    $amount = $product ? (float) $product['total_amount'] : 0;
                    $sheet->setCellValue($columnLetter . $row, $amount);
                    $totals[$productName] += $amount;
                    $rowTotal += $amount;
                }

                $sheet->setCellValue($totalColumnLetter . $row, $rowTotal);
                $row++;
            }

            $sheet->setCellValue('A' . $row, 'Total');
            foreach ($columns as $index => $productName) {
                $columnLetter = getColumnLetter($index + 4);
                $sheet->setCellValue($columnLetter . $row, (float) $totals[$productName]);
            }

            $writer = new Xlsx($spreadsheet);
            $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Customer Order Report Downloaded successfully!']);
            $fileName = "Customer_Order_Item_Report_{$this->startDate}_{$this->endDate}.xlsx";
            return Response::stream(function () use ($writer) {
                $writer->save('php://output');
            }, 200, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            ]);
        } else {
            $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'No Customers Found :(']);
        }
    }

    public function orderexport()
    {

        $query = Order::with([
            'city_name',
            'salesPerson',
            'distributor.regionalZons.zone',
            'distributor.regionalZons.states',
        ])
            ->whereRaw('DATE(created_at) BETWEEN ? AND ?', [$this->ordstartDate, $this->ordendDate])
            ->orderBy('created_at', 'desc');


        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $orders = $query->get();
        if (!$orders->isNotEmpty()) {
            $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'No Orders Found']);
            return;
        }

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
            $sheet->setCellValue('A' . $row, $salseman->id);
            $sheet->setCellValue('B' . $row, $salseman->party_name);
            $sheet->setCellValue('C' . $row, $salseman->city_name->city_name ?? 'NA');
            $sheet->setCellValue('D' . $row, $salseman->number ?? 'NA');

            $zonetittyle = array();
            $statetittle = '';
            if (!empty($salseman?->distributor->regionalZons) && is_iterable($salseman->distributor->regionalZons)) {
                foreach ($salseman->distributor->regionalZons as $zone) {
                    $zonetittyle[] = $zone->zone->title ?? 'NA';
                    $statetittle = $zone->states->state_title ?? 'NA';
                }
            }
            $zonetitleString = !empty($zonetittyle) ? implode(', ', $zonetittyle) : 'NA';
            $sheet->setCellValue('E' . $row, $zonetitleString ?? 'NA');
            $sheet->setCellValue('F' . $row, $statetittle ?? 'NA');
            $sheet->setCellValue('G' . $row, $salseman->amount ?? 'NA');
            $sheet->setCellValue('H' . $row, $salseman->distributor->full_name ?? 'NA');
            $sheet->setCellValue('I' . $row, $salseman->salesPerson->full_name ?? 'NA');
            $sheet->setCellValue('J' . $row, $salseman->created_at ?? 'NA');
            $status = '';
            if ($salseman->is_new == 1) {
                $status = 'Unassign';
            } else if ($salseman->is_approve == 1) {
                $status = 'Approve';
            } else if ($salseman->is_hold == 1) {
                $status = 'Pending';
            } else if ($salseman->is_cancel == 1) {
                $status = 'Cancel';
            } else if ($salseman->is_dispatch == 1) {
                $status = 'Deliver';
            }
            $sheet->setCellValue('K' . $row, $status ?? 'NA');
            $sheet->setCellValue('L' . $row, $salseman->amount ?? 'NA');


            $row++;
        }
        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Order Report Downloaded successfully!']);

        $writer = new Xlsx($spreadsheet);
        $fileName = "Order_Report_{$this->ordstartDate}_{$this->ordendDate}.xlsx";
        return Response::stream(function () use ($writer) {
            $writer->save('php://output');
        }, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ]);
    }
}
