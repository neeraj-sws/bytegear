<?php

namespace App\Livewire\Erp\SalesTarget;

use App\Models\SalesTarget;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class SalesTargetController extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public $id,$title, $start_date, $end_date, $sales_man_id, $total_amount, $status, $created_at,$search;  
    public $perPage=10;

    public $activeState = 1;
    public $activeCount;
    public $inactiveCount;

    protected $listeners = ['delete'];

    #[Layout('components.layouts.erp')]
    public function render()
    {
        $query = SalesTarget::where('status',$this->activeState)->with('salesPerson');
    
        // Apply filter if title is set
        if ($this->search) {
            $query->where('title', 'like', '%' . $this->search . '%');
        }
    
        $items = $query->orderBy('created_at', 'desc')->paginate($this->perPage);
    
        $this->activeCount = SalesTarget::where('status',1)->count();
        $this->inactiveCount = SalesTarget::where('status',0)->count();
        return view('livewire.erp.sales_target.list', compact('items'));
    }


    
    public function toggleStatus($id,$status)   
    {    
       
         $item = SalesTarget::find($id);

         if ($item) {
            
             $item->update(['status' => $status]);
             $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Status updated successfully']);
         } else {
            $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Sales target not found.']); 
         }
    }
   
    public function confirmDelete($id)
    {
        $this->id = $id;

        $this->dispatch('swal:confirm', [
            'title' => 'Are you sure?',
            'text' => 'This action cannot be undone.',
            'icon' => 'warning',
            'showCancelButton' => true,
            'confirmButtonText' => 'Yes, delete it!',
            'cancelButtonText' => 'Cancel',
            'action'=>'delete'
        ]);
        
    }

    public function delete()
    { 
        SalesTarget::destroy($this->id);
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Sales target deleted successfully!']);
    }

}
