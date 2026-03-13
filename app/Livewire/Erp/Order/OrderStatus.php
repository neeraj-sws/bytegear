<?php

namespace App\Livewire\Erp\Order;

use App\Models\Order;
use Illuminate\Http\Request;
use Livewire\Attributes\Layout;
use Livewire\Component;

class OrderStatus extends Component
{
    public $id;
    public $status;
    public $order;
    public $msg;
    public $color;
    #[Layout('components.layouts.guest')]
    
    
    public function mount($data, $id)
    {
        $this->data = $data;
        $this->orderId = $id;
          
    }
    
    
    public function render()
    {
        $this->order = Order::where('id', $this->id)->first();
        

        if ($this->order->status == 0) {
            
            if($this->data == 'accept'){
            Order::where('id', $this->orderId)->update([
                'status' => 1,
                'is_assign' =>1,
                'is_approve' =>1,
            ]);
            }else{
                 Order::where('id', $this->orderId)->update([
                'status' =>3,
                'is_cancel' =>1,
                'is_assign' =>0,
                'is_approve' =>0,
                'is_cancel_by_customer'=>1,
            ]);
            }

            $this->status =$this->data;
            if ($this->status == 'reject') {
                $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'Order Rejected Successfully']);
            } else {
                $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Order Approve Successfully']);
            }
            $this->msg = ($this->status == 'accept') ? 'Your Order Have Successfully Approve' : (($this->status == 'reject') ? 'Your Order Have Successfully Rejected' : '');
            $this->color = ($this->status == 'accept') ? '#7cad00' : (($this->status == 'reject') ? '#d43132' : '');
        } else {
            $this->status='alredy-updated';
            $this->msg = 'Order Already Updated';
            $this->color = '#c6baff';
            $this->dispatch('swal:toast', ['type' => 'info', 'title' => '', 'message' => 'Order Already Updated']);
        }

        return view('livewire.erp.orderStatus');
    }
}
