<?php

namespace App\Livewire\Erp;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Distributor;
use Livewire\Component;
use Livewire\WithPagination;

class PrimaryOrderDetailController extends Component
{
    public $orderId, $primaryorder;

    public function mount($id)
    {
        $this->orderId = $id;
        $this->primaryorder = Order::findOrFail($this->orderId);
    }

    public function render()
    {
        $order = Order::findOrFail($this->orderId);
        return view('livewire.erp.primary_order_detail');
    }
}
