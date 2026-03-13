<?php

namespace App\Livewire\Erp\Claim;

use App\Models\Customer;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class ClaimUserDetail extends Component
{

    public $id, $claim;
    #[Layout('components.layouts.erp')]
    public function render()
    {
        $this->claim = Customer::with('cityName','stateName','shopImage','chaqueImage')->where('id',$this->id)->first();
        // echo '<pre>';print_r($this->claim->toArray());die;
        return view('livewire.erp.claimuserdetail');
    }
    
    public function store(){
        $customer = Customer::find($this->id);
        if ($customer) {
            $customer->is_verify = !$customer->is_verify;
            $customer->save(); 
        }

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Verify Status Updated successfully!']);
    }
}
