<?php

namespace App\Livewire\Erp;

use Livewire\Component;
use App\Models\Order;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;

class Dashboard extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public $unassign =0, $appproved =0, $pending =0, $deliver =0, $cancel =0, $total = 0;

    public $latestId;
    
    public $status;
    public function mount(){
        $this->latestId = Order::latest()->first()->id ?? null;
        
        $this->unassign =Order::where('is_new',1)->count();
        $this->appproved =Order::where('is_approve',1)->where('is_dispatch',0)->where('is_cancel',0)->where('is_new',0)->where('is_hold',0)->count();
        $this->pending =Order::where('is_hold',1)->count();
        $this->deliver =Order::where('is_dispatch',1)->count();
        $this->cancel =Order::where('is_cancel',1)->count();
        $this->total = Order::count();
    }

    public function checkForNewOrders()
    {

        $secondLastOrder = Order::latest()->skip(1)->first();
        $LatestOrder = Order::latest()->first();
        if ($secondLastOrder && $secondLastOrder->id !== $this->latestId) {
            $this->latestId = $secondLastOrder->id;
            $this->dispatch('new-order-received',['order' => $LatestOrder]);
        }
    }
    
    #[Layout('components.layouts.erp')]
    public function render()
    {
        $query = Order::with('city_name','salesPerson','distributor','order_item')->orderBy('created_at', 'desc');
       
        if ($this->status == '' || $this->status == null) {
                 $query->where('orders.is_new', 1);
         }
    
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
        
        $orders = $query->paginate(10);
       
        return view('livewire.erp.dashboard',compact('orders'));
    }

    public function redirectToDetail($orderId)
    {
        return redirect()->route('erp.order.detail', ['id' => $orderId]);
    }
}
