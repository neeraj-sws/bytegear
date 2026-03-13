<?php

namespace App\Livewire\Erp;

use App\Models\Courier;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class CourierController extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public  $name, $status, $isEdit, $Courier_id, $showModal;

    protected $listeners = ['delete', 'toggleStatus'];
    public $activeState = 1;
    public $activeCount;
    public $inactiveCount;

    #[Layout('components.layouts.erp')]
    public function render()
    {
        $items = Courier::where('status',$this->activeState)
        ->orderBy('created_at', 'desc')->paginate(10);
        $this->activeCount = Courier::where('status',1)->count();
        $this->inactiveCount = Courier::where('status',0)->count();
        return view('livewire.erp.courier', compact('items'));
    }

    public function create()
    {
        $this->resetForm(); // Reset form fields
        $this->resetErrorBag();
        $this->isEdit = false; // Set it to add mode
        $this->showModal = true; // Show the modal
    }

    public function store()
    {

        $this->validate([
            'status' => 'required',
            'name' => 'required|string',
        ]);

        // Create a new receipt
        Courier::create([
            'status' => $this->status,
            'name' => $this->name,
        ]);

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Courier added successfully!']);
        $this->resetForm();
        $this->couriers = Courier::all();
        $this->showModal = false;
    }

    public function edit($id)
    {
        $this->resetForm();
        $this->isEdit = true;
        $courier = Courier::findOrFail($id);

        $this->Courier_id = $courier->id;
        $this->name = $courier->name;
        $this->status = $courier->status;

        $this->showModal = true;
    }

    public function update()
    {
        $this->validate([
            'status' => 'required',
            'name' => 'required|string',
        ]);

        $courier = Courier::findOrFail($this->Courier_id);
        $courier->update([
            'status' => $this->status,
            'name' => $this->name,
        ]);

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Courier updated successfully!']);
        $this->couriers = Courier::all();
        $this->resetForm();
        $this->showModal = false;
    }

    public function confirmDelete($id)
    {
        $this->Courier_id = $id;
        $this->dispatch('swal:confirm', [
            'name' => 'Are you sure?',
            'text' => 'This action cannot be undone.',
            'icon' => 'warning',
            'showCancelButton' => true,
            'confirmButtonText' => 'Yes, delete it!',
            'cancelButtonText' => 'Cancel',
            'action' => 'delete'
        ]);
    }

    public function toggleStatus($id, $status)
    {
        $courier = Courier::find($id);

        if ($courier) {

            $courier->update(['status' => $status]);
            $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Status updated successfully']);
        } else {
            $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'data not found']);
        }
    }

    public function delete()
    {
        Courier::destroy($this->Courier_id);
        $this->couriers = Courier::all();

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Courier deleted successfully!']);
    }

    private function resetForm()
    {
        // Reset form fields
        $this->name = '';
        $this->status = '';
        $this->resetErrorBag();
    }
}
