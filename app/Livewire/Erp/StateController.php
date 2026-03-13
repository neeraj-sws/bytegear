<?php

namespace App\Livewire\Erp;

use App\Models\State;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class StateController extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public $state_name,$status,$state_id;
    public $isEdit = false, $showModal = false, $confirmingDelete = false;
    protected $listeners = ['delete'];
    public $activeState = 1;
    public $activeCount;
    public $inactiveCount;
   
   public function mount(){
       
       
   }
   #[Layout('components.layouts.erp')]
    public function render()
    {  
        $items = State::where('status',$this->activeState)
        ->paginate(10);
        $this->activeCount = State::where('status',1)->count();
        $this->inactiveCount = State::where('status',0)->count();
        return view('livewire.erp.state', compact('items'));
    }

    protected $rules = [
        'state_name' => 'required|unique:all_states,state_title',
        'status' => 'required',
    ];

    public function create()
    {
        $this->resetForm();
        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function store()
    {
        $data = $this->validate();

        State::create([
            'state_title' => $this->state_name,
            'status' => $this->status,
        ]);
      
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'State successfully.']);       
        $this->resetForm();
        $this->showModal = false;
    }


    public function edit($id)
    {
        $state = State::findOrFail($id);
        $this->fill($state->toArray());
        $this->state_id =$state->id;
        $this->state_name =$state->state_title;
        $this->isEdit = true;
        $this->showModal = true;
    }


    public function update()
    {
        $this->validate(array_merge($this->rules, [
            'state_name' => 'required|unique:all_states,state_title,' . $this->state_id,
       ]));

        $state = State::findOrFail($this->state_id);
  
        $state->update([
            'state_title' => $this->state_name,
            'status' => $this->status,
        ]);
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'State successfully updated.']);      
        $this->resetForm();
        $this->showModal = false;
    }

    public function confirmDelete($id)
    {
        $this->state_id = $id;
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
        State::destroy($this->state_id);
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'State deleted successfully!']);
    }
    
    private function resetForm()
    {        
        $this->reset(['state_name','status','state_id']);
        $this->resetErrorBag();
    }
    public function toggleStatus($id,$status)   
    {    $state = State::find($id);

         if ($state) {            
            $state->update(['status' => $status]);            
             $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Status updated successfully']);
         } else {
            $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Status not found.']); 
         }
    }
    public function resetPagination()
    {
        $this->resetPage();
    }

}
