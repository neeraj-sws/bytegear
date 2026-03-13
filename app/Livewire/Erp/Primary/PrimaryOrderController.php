<?php

namespace App\Livewire\Erp\Primary;

use App\Models\PrimaryOrder;
use App\Models\Distributor;
use App\Models\PrimaryActivity;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Mail;

class PrimaryOrderController extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public $unassign = 0, $approved = 0, $pending = 0, $deliver = 0, $cancel = 0, $total = 0;
    public  $status, $distributors = [], $sales = [];
    public $distributor_id, $sale_id, $po;
    public $distributer_name, $order;
    public $loadingOrderId;
    public $showModal;
    public $emailContent, $email;
    public $perPage=10;
    
    public function mount()
    {
        $this->distributors = Distributor::where('distributor.role', 0)
            ->where('distributor.status', 1)
            ->join('distrbutor_orders', 'distributor.id', '=', 'distrbutor_orders.party_name')
            ->select('distributor.id', 'distributor.full_name')
            ->groupBy('distributor.id', 'distributor.full_name')
            ->get();
    }

    #[Layout('components.layouts.erp')]
    public function render()
    {


        $this->unassign = PrimaryOrder::where('status', 0)
            ->when($this->distributor_id, function ($query) {
                if ($this->distributor_id) {
                    $query->where('party_name', $this->distributor_id);
                }
            })
            ->count();
        $this->approved = PrimaryOrder::where('status', 1)
            ->when($this->distributor_id, function ($query) {
                if ($this->distributor_id) {
                    $query->where('party_name', $this->distributor_id);
                }
            })
            ->count();
        $this->pending = PrimaryOrder::where('status', 2)
            ->when($this->distributor_id, function ($query) {
                if ($this->distributor_id) {
                    $query->where('party_name', $this->distributor_id);
                }
            })
            ->count();
        $this->deliver = PrimaryOrder::where('status', 5)
            ->when($this->distributor_id, function ($query) {
                if ($this->distributor_id) {
                    $query->where('party_name', $this->distributor_id);
                }
            })
            ->count();
        $this->cancel = PrimaryOrder::where('status', 3)
            ->when($this->distributor_id, function ($query) {
                if ($this->distributor_id) {
                    $query->where('party_name', $this->distributor_id);
                }
            })
            ->count();
        $this->total = PrimaryOrder::when($this->distributor_id, function ($query) {
            if ($this->distributor_id) {
                $query->where('party_name', $this->distributor_id);
            }
        })->count();

        $query = PrimaryOrder::with('distributor');

        if ($this->status && $this->status != '') {
            $status = $this->status;
            switch ($status) {
                case '1': // Unassign
                    $query->where('status', 0);
                    break;
                case '2': // Approved
                    $query->where('status', 1);
                    break;
                case '3': // Pending
                    $query->where('status', 2);
                    break;
                case '4': // Canceled
                    $query->where('status', 3);
                    break;
                case '5': // Deliver
                    $query->where('status', 5);
                    break;
                default:
                    break;
            }
        }

        if ($this->distributor_id && $this->distributor_id != '') {
            $query->where('party_name', $this->distributor_id);
        }

        if ($this->po && $this->po != '') {
            $query->where('po_number', 'LIKE', '%' . $this->po . '%');
        }

        $primaryorders = $query->orderBy('created_at', 'desc')->paginate($this->perPage);

        return view('livewire.erp.primary_order.list', compact('primaryorders'));
    }

    public function updateStatus($status)
    {
        $this->status = $status;
        $this->resetPagination();
    }

    public function resetFilter()
    {
        $this->status = $this->distributor_id = $this->po = '';
    }

    public function redirectToDetail($orderId)
    {
        return redirect()->route('erp.primary_order.detail', ['id' => $orderId]);
    }

    public function export()
    {
        $primaryOrder = PrimaryOrder::with('distributor');

        if ($this->status && $this->status != '') {
            $status = $this->status;
            switch ($status) {
                case '1':
                    $primaryOrder->where('status', 0);
                    break;
                case '2':
                    $primaryOrder->where('status', 1);
                    break;
                case '3':
                    $primaryOrder->where('status', 2);
                    break;
                case '4':
                    $primaryOrder->where('status', 3);
                    break;
                case '5':
                    $primaryOrder->where('status', 5);
                    break;
                default:
                    break;
            }
        }

        if ($this->distributor_id && $this->distributor_id != '') {
            $primaryOrder->where('party_name', $this->distributor_id);
        }

        if ($this->po && $this->po != '') {
            $primaryOrder->where('po_number', 'LIKE', '%' . $this->po . '%');
        }

        $primaryorders = $primaryOrder->orderBy('created_at', 'desc')->get();

        // echo '<pre>';
        // print_r($primaryorders->toArray());
        // die;

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'Distributer Name');
        $sheet->setCellValue('B1', 'Credit Days');
        $sheet->setCellValue('C1', 'Contact Person');
        $sheet->setCellValue('D1', 'Amount');
        $sheet->setCellValue('E1', 'GST Number');
        $sheet->setCellValue('F1', 'PO Number');
        $sheet->setCellValue('G1', 'Address');
        $sheet->setCellValue('H1', 'Date');

        $row = 2;
        foreach ($primaryorders as $order) {
            $sheet->setCellValue('A' . $row, $order->distributor->full_name ?? 'NA');
            $sheet->setCellValue('B' . $row, $order->credit_days ?? 'NA');
            $sheet->setCellValue('C' . $row, $order->distributor->phone ?? 'NA');
            $sheet->setCellValue('D' . $row, '₹' . $order->amount ?? 'NA');
            $sheet->setCellValue('E' . $row, $order->distributor->distributorDetail->gst_num ?? 'NA');
            $sheet->setCellValue('F' . $row, $order->po_number ?? 'NA');
            $sheet->setCellValue('G' . $row, $order->distributor->address ?? 'NA');
            $sheet->setCellValue('H' . $row, $order->created_at ?? 'NA');
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        return Response::stream(function () use ($writer) {
            $writer->save('php://output');
        }, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="primaryorder.xlsx"',
        ]);
    }



    // public function shareEmail($id)
    // {
    //     $this->loadingOrderId = $id;
    //     $this->distributer_name = PrimaryOrder::where('id', $id)->with('distributor')->first()->distributor;
    //     $this->order = PrimaryOrder::where('id', $id)->with('items')->first();

    //     $mydata = ['order' => $this->order, 'distributer_name' => $this->distributer_name];

    //     try {
    //         // echo $this->distributer_name->email;die;
    //         Mail::send(
    //             'livewire.erp.primary_order.email_templeate.primaruordertemp',
    //             $mydata,
    //             function ($message) {
    //                 $message->to($this->distributer_name->email)
    //                     ->subject('Bytegear Order: ' . $this->order->po_number)
    //                     ->from('customercare.bytegear@gmail.com', 'Primary Order');
    //             }
    //         );
    //         $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Primary Order Email Sent Successfully']);
    //     } catch (\Exception $e) {
    //         $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'Something Went Wrong']);
    //     }
    //     $this->loadingOrderId = null;
    // }
   public function shareEmail($id)
    {
        $this->loadingOrderId = $id;
        $this->showModal = true;

        $this->distributer_name = PrimaryOrder::where('id', $id)->with('distributor')->first()->distributor;
        $this->order = PrimaryOrder::where('id', $id)->with('items')->first();
        $this->email = $this->distributer_name->email;
        $mydata = ['order' => $this->order, 'distributer_name' => $this->distributer_name,'show'=>true];
        $this->emailContent = view('livewire.erp.primary_order.email_templeate.primaruordertemp', $mydata)->render();
    }

    public function resetPagination()
    {
        $this->resetPage();
    }

    public function sentMail()
    {
        $email = $this->email;
        $this->distributer_name = PrimaryOrder::where('id', $this->loadingOrderId)->with('distributor')->first()->distributor;
        $this->order = PrimaryOrder::where('id', $this->loadingOrderId)->with('items')->first();
        $this->email = $this->distributer_name->email;
        $mydata = ['order' => $this->order, 'distributer_name' => $this->distributer_name,'show'=>false];
        $this->emailContent = view('livewire.erp.primary_order.email_templeate.primaruordertemp', $mydata)->render();

        try {
             
            Mail::send(
                'livewire.erp.primary_order.email_templeate.primaruordertemp',
                $mydata,
                function ($message) use ($email) {
                    $message->to($email)
                        ->subject('Bytegear Order: ' . $this->order->po_number)
                        // ->from('customercare.bytegear@gmail.com', 'Primary Order');
                         ->from(env('MAIL_FROM_ADDRESS'),'Primary Order'); 
                }
            );

            PrimaryActivity::create([
                'message' => 18,
                'date' => date('d-m-y H:i:s'),
                'order_id' => $this->loadingOrderId,
                'distributor_id' => $this->distributor_id,
            ]);
            $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Primary Order Email Sent Successfully']);
        } catch (\Exception $e) {
            $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'Something Went Wrong']);
        }

        $this->loadingOrderId = null;
        $this->showModal = false;
    }
}
