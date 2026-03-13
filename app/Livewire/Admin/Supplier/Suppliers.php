<?php

namespace App\Livewire\Admin\Supplier;

use App\Models\{Supplier, State, City};
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.adminapp')]
class Suppliers extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $listeners = ['delete'];

    public $supplier_id;
    public $name, $contact_person, $email, $mobile_number, $gst_number;
    public $address, $state_id, $city_id, $pin_code, $status = 1;

    public $states = [], $cities = [];
    public $showModal = false, $isEdit = false;

    public $activeCount = 0, $inactiveCount = 0,$conditionStatus = 1;

    protected $rules = [
        'name' => 'required|string|max:255',
        'contact_person' => 'required|string|max:255',
        'email' => 'required|email|unique:suppliers,email',
        'mobile_number' => 'required|digits:10',
        'gst_number' => 'nullable|string|max:20',
        'state_id' => 'required|integer',
        'city_id' => 'required|integer',
        'pin_code' => 'required|digits:6',
        'status' => 'required|boolean',
    ];

    public function mount()
    {
        $this->states = State::where('status', 1)->get();
    }

    public function render()
    {
        $this->activeCount = Supplier::where('status', 1)->count();
        $this->inactiveCount = Supplier::where('status', 0)->count();
        $items = Supplier::with(['state', 'city'])->where('status',$this->conditionStatus)->latest()->paginate(10);
        return view('livewire.admin.supplier.suppliers', compact('items'));
    }

    public function updatedStateId()
    {
        $this->cities = City::where('state_id', $this->state_id)->get();
        $this->city_id = null;
    }

    public function create()
    {
        $this->resetForm();
        $this->showModal = true;
        $this->isEdit = false;
    }

    public function store()
    {
        $this->validate();

        Supplier::create($this->getSupplierData());

        $this->dispatch('swal:toast', ['type' => 'success', 'message' => 'Supplier created successfully']);
        $this->resetForm();
    }

    public function edit($id)
    {
        $supplier = Supplier::findOrFail($id);

        $this->supplier_id = $supplier->id;
        $this->name = $supplier->name;
        $this->contact_person = $supplier->contact_person;
        $this->email = $supplier->email;
        $this->mobile_number = $supplier->mobile_number;
        $this->gst_number = $supplier->gst_number;
        $this->address = $supplier->address;
        $this->state_id = $supplier->state_id;
        $this->city_id = $supplier->city_id;
        $this->pin_code = $supplier->pin_code;
        $this->status = $supplier->status;

        $this->cities = City::where('state_id', $this->state_id)->get();

        $this->isEdit = true;
        $this->showModal = true;

        $this->dispatch('refreshSelect2');
    }


    public function update()
    {
        $this->validate([
            'email' => 'required|email|unique:suppliers,email,' . $this->supplier_id,
        ]);

        Supplier::findOrFail($this->supplier_id)->update($this->getSupplierData());

        $this->dispatch('swal:toast', ['type' => 'success', 'message' => 'Supplier updated successfully']);
        $this->resetForm();
    }

    public function delete(): void
    {
        Supplier::destroy($this->supplier_id);
        $this->dispatch('swal:toast', ['type' => 'success', 'message' => 'Supplier deleted']);
        $this->supplier_id = "";
    }

    private function getSupplierData(): array
    {
        return [
            'name' => ucfirst($this->name),
            'contact_person' => ucfirst($this->contact_person),
            'email' => $this->email,
            'mobile_number' => $this->mobile_number,
            'gst_number' => $this->gst_number,
            'address' => $this->address,
            'state_id' => $this->state_id,
            'city_id' => $this->city_id,
            'pin_code' => $this->pin_code,
            'status' => $this->status,
        ];
    }
    public function toggleStatus($id): void
    {
        $supplier = Supplier::find($id);

        if (!$supplier) {
            $this->dispatch('swal:toast', [
                'type' => 'error',
                'message' => 'Supplier not found'
            ]);
            return;
        }

        $supplier->update([
            'status' => !$supplier->status
        ]);

        $this->dispatch('swal:toast', [
            'type' => 'success',
            'message' => 'Status updated successfully'
        ]);
    }

    public function confirmDelete($id): void
    {
        $this->supplier_id = $id;
        $this->dispatch('swal:confirm', [
            'title' => 'Are you sure?',
            'text' => 'This action cannot be undone.',
            'icon' => 'warning',
            'showCancelButton' => true,
            'confirmButtonText' => 'Yes, delete it!',
            'cancelButtonText' => 'Cancel',
            'action' => 'delete'
        ]);
    }


    private function resetForm(): void
    {
        $this->reset(['name', 'contact_person', 'email', 'mobile_number', 'state_id', 'city_id', 'address', 'gst_number', 'pin_code']);
        $this->resetErrorBag();
        $this->showModal = false;
    }

    public function updateStatus($status)
    {
        $this->conditionStatus = $status;
        $this->status = $status;
    }
}
