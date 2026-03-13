<?php

namespace App\Livewire\Erp\Order;

use App\Models\Order;
use Livewire\Attributes\Layout;
use Livewire\Component;

class OrderStatusController extends Component
{
    public $id;
    public $status;
    public $order;
    public $msg;
    public $color;
    #[Layout('components.layouts.guest')]
    public function render()
    {
        $this->order = Order::where('id', base64_decode($this->id))->first();
        
        if ($this->order->checked_status == 0) {
            Order::where('id', base64_decode($this->id))->update([
                'is_cancel' => ($this->status == 'reject') ? 1 : 0,
                'is_approve' => ($this->status == 'accept') ? 1 : 0,
                'is_customer_approve_notify' => ($this->status == 'accept') ? 1 : 2,
                'is_assign' => ($this->status == 'accept') ? 1 : 0,
                'is_new' => 0,
                'checked_status' => 1,
                'is_reminder' => ($this->status == 'accept') ? 1 : 0,
            ]);
            if ($this->status == 'reject') {
                activity($this->order->id, $this->order->party_id, '14', $this->order->sales_person_id);
                $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'Order Rejected Successfully']);
            } else {
                 activity($this->order->id, $this->order->party_id, '13', $this->order->sales_person_id);
                $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Order Approve Successfully']);
            }
            $this->msg = ($this->status == 'accept') ? 'Your Order Have Successfully Approve' : (($this->status == 'reject') ? 'Your Order Have Successfully Rejected' : '');
            $this->color = ($this->status == 'accept') ? '#7cad00' : (($this->status == 'reject') ? '#d43132' : '');
        } else {
            $this->msg = 'Order Already Updated';
            $this->color = '#c6baff';
            $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'Order Already Updated']);
        }

        return view('livewire.erp.order.email_templeate.statusoerder');
    }
}
