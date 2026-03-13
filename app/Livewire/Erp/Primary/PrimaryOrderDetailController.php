<?php

namespace App\Livewire\Erp\Primary;

use App\Models\PrimaryOrder;
use App\Models\Distributor;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class PrimaryOrderDetailController extends Component
{
    use WithPagination;

    public $id;
    protected $paginationTheme = 'bootstrap';
    public $unassign = 0, $approved = 0, $pending = 0, $deliver = 0, $cancel = 0, $total = 0;
    public  $status, $distributors = [], $sales = [];
    public $distributor_id, $sale_id, $po;
    public $distributer_name, $order;

    public $totalBasicAmount = 0, $totalGST = 0, $roundOffAmount = 0, $totalAmount = 0;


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

        $this->distributer_name = PrimaryOrder::where('id', $this->id)->with('distributor')
            ->first()->distributor;

        $this->order = PrimaryOrder::where('id', $this->id)
            ->with('items','activity.msg')->first();

        $this->recalculateTotals();    
        // echo '<pre>';
        // print_r($this->order->toArray());
        // die;

        $this->unassign = PrimaryOrder::where('status', 0)->count();
        $this->approved = PrimaryOrder::where('status', 1)->count();
        $this->pending = PrimaryOrder::where('status', 2)->count();
        $this->deliver = PrimaryOrder::where('status', 5)->count();
        $this->cancel = PrimaryOrder::where('status', 3)->count();
        $this->total = PrimaryOrder::count();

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

        $primaryorders = $query->orderBy('created_at', 'desc')->paginate(10);
        
       

        return view('livewire.erp.primary_order.detail', compact('primaryorders'));
    }

    public function updateStatus($status)
    {
        $this->status = $status;
    }

    public function resetFilter()
    {
        $this->status = $this->distributor_id = $this->po = '';
    }

    public function recalculateTotals()
    {
        $this->totalBasicAmount = 0;
        $this->totalGST = 0;
        foreach ($this->order->items as $product) {
            $quantity = isset($product->quantity) ? $product->quantity : 0;
            $this->totalBasicAmount += $product->total_price;
            $this->totalGST += ($product->total_price * $product->product->tex / 100);  // Assuming tax is percentage
        }

        $this->totalAmount = $this->totalBasicAmount + $this->totalGST;

        $roundedTotal = round($this->totalAmount);
        $this->roundOffAmount = number_format($roundedTotal - $this->totalAmount,2);

        $this->totalAmount = $roundedTotal;
    }
    
    public function print($id)
{
    $order = PrimaryOrder::where('id', $id)
            ->with('items','activity.msg')->first();
            $distributer_name = PrimaryOrder::where('id', $id)->with('distributor')
            ->first()->distributor;
            // dd($order);
    return view('livewire.prinit', compact('order','distributer_name'));
}

}
