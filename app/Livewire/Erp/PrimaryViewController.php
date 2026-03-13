<?php

namespace App\Livewire\Erp;

use App\Models\Order;
use Livewire\Attributes\Layout;
use Livewire\Component;
use App\Models\Distributor;
use App\Models\PrimaryOrder;

class PrimaryViewController extends Component
{
    public $id;
    public $order;
    public $logo;
    public $distributer_name;

    #[Layout('components.layouts.guest')]
    public function render()
    {
        $this->distributer_name = PrimaryOrder::where('id', base64_decode($this->id))->with('distributor')->first()->distributor;
        $this->order = PrimaryOrder::where('id', base64_decode($this->id))->with('items')->first();
        
        $this->logo =  asset('uploads/6UnYCMiN66.png');
       
        return view('livewire.erp.primaryview');
    }
}
