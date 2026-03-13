<?php

namespace App\Livewire\Admin\Distributor;

use Livewire\WithPagination;
use App\Models\Distributor;
use Livewire\Component;

class DistributorController extends Component
{
    use WithPagination;
    public $isEdit = false;
    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        $distributors = Distributor::where('role',0)->paginate(10);
        return view('livewire.admin.distributor.distributor', compact('distributors'));
    }

    public function toggleStatus($id,$status)   
    {    
         $distributor = Distributor::find($id);

         if ($distributor) {
            
             $distributor->update(['status' => $status]);
        
             session()->flash('message', "Status updated successfully");
         } else {
             session()->flash('error', "Distributor not found.");
         }
    }

   
}
