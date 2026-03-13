<?php

namespace App\Livewire\Erp\Primary;
use App\Models\PrimaryActivity;
use App\Models\PrimaryOrder;
use Livewire\Attributes\Layout;
use Livewire\Component;

class StatusController extends Component
{
    public $id;
    public $status;
    public $order;
    public $msg;
    public $color;
    #[Layout('components.layouts.guest')]
    public function render()
    {
        $this->order = PrimaryOrder::where('id', $this->id)->first();

        if ($this->order->checked_status == 0) {
            PrimaryOrder::where('id', $this->id)->update([
                'status' => ($this->status == 'reject') ? 3 : (($this->status == 'accept') ? 1 : 0),
                'checked_status' => 1,
            ]);
            if ($this->status == 'reject') {
                $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'Order Rejected Successfully']);
            } else {
                $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Order Approve Successfully']);
            }
            PrimaryActivity::create([
                'message' => $this->status == 'accept' ? 13 : 14,
                'date' => date('d-m-y H:i:s'),
                'order_id' => $this->order->id,
                'distributor_id' => $this->order->party_name,
            ]);
            $this->msg = ($this->status == 'accept') ? 'Your Order Have Successfully Approve' : (($this->status == 'reject') ? 'Your Order Have Successfully Rejected' : '');
            $this->color = ($this->status == 'accept') ? '#7cad00' : (($this->status == 'reject') ? '#d43132' : '');
        } else {
            $this->msg = 'Order Already Updated';
            $this->color = '#c6baff';
            $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'Order Already Updated']);
        }

        return view('livewire.erp.primary_order.email_templeate.status');
    }
}
