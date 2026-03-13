<?php

namespace App\Livewire\Erp;

use App\Models\Order;
use Livewire\Attributes\Layout;
use Livewire\Component;

class OrderViewController extends Component
{
    public $id;
    public $order;
    public $logo;

    #[Layout('components.layouts.guest')]
    public function render()
    {
        $this->logo =  asset('uploads/6UnYCMiN66.png');
        $this->order = Order::with(
            'city_name',
            'salesPerson',
            'distributor',
            'items'
        )->find(base64_decode($this->id));
        return view('livewire.erp.orderdetail');
    }
}
