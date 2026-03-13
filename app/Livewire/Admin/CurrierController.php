<?php

namespace App\Livewire\Admin;

use App\Models\Currier;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class CurrierController extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $listeners = ['delete'];
    
    public $showModal,$isEdit,$name,$status,$currier_id,$confirmingDelete;

    protected $rules = [
        'name' => 'required',
        'status' => 'required',
    ];

    #[Layout('components.layouts.adminapp')]
    public function render()
    {
        $curriers = Currier::orderBy('created_at', 'desc')->paginate(10); 
        return view('livewire.admin.curriercontroller',compact('curriers'));
    }

    public function create()
    {
        $this->resetForm(); 
        $this->resetErrorBag();
        $this->isEdit = false; 
        $this->showModal = true; 
    }

    public function store()
    {
        
        $this->validate();

        Currier::create([
            'name' => $this->name,
            'status' =>$this->status,
        ]);

        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Courier added successfully!']);
        $this->resetForm();
        $this->showModal = ""; 
    }

    public function edit($id)
    {
        $this->isEdit = true; 

        $currier = Currier::findOrFail($id);
        $this->currier_id = $currier->id;
        $this->status = $currier->status;
        $this->name = $currier->name;

        $this->showModal = true;
    }

    public function update()
    {
        $this->validate();
      
        $receipt = Currier::findOrFail($this->currier_id);
        $receipt->update([
            'name' => $this->name,
            'status' =>$this->status,
        ]);

        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Courier updated successfully!']);
        $this->resetForm();
        $this->showModal = false; 
    }

    public function confirmDelete($id)
    {
        $this->currier_id = $id;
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
        Currier::destroy($this->currier_id);
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Courier deleted successfully!']);
        $this->confirmingDelete = false; 
    }


    private function resetForm()
    {
        $this->name = "";
        $this->status ="";
        $this->resetErrorBag();
    }

}
