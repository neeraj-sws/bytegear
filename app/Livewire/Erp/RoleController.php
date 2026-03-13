<?php
namespace App\Livewire\Erp;

use App\Models\Role;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class RoleController extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public $name, $status, $isEdit, $roleId, $showModal;

    protected $listeners = ['delete', 'toggleStatus'];

    public $activeState = 1;
    public $activeCount;
    public $inactiveCount;

    #[Layout('components.layouts.erp')]
    public function render()
    {
        $items = Role::where('status',$this->activeState)->orderBy('created_at', 'desc')->paginate(10);
        $this->activeCount = Role::where('status',1)->count();
        $this->inactiveCount = Role::where('status',0)->count();
        return view('livewire.erp.role', compact('items'));
    }

    public function create()
    {
        $this->resetForm(); // Reset form fields
        $this->resetErrorBag();
        $this->isEdit = false; // Set to add mode
        $this->showModal = true; // Show the modal
    }

    public function store()
    {
        
        $this->validate([
            'status' => 'required',
            'name' => 'required|string|unique:roles,name',
        ]);

        Role::create([
            'status' => $this->status,
            'name' => $this->name,
        ]);

        $this->dispatch('swal:toast', ['type' => 'success', 'message' => 'Role added successfully!']);
        $this->resetForm();
        $this->showModal = false;
    }

    public function edit($id)
    {
        $this->isEdit = true;
        $role = Role::findOrFail($id);

        $this->roleId = $role->id;
        $this->name = $role->name;
        $this->status = $role->status;

        $this->showModal = true;
    }

    public function update()
    {
        $this->validate([
            'status' => 'required',
            'name' => 'required|string|unique:roles,name,' . $this->roleId,
        ]);

        $role = Role::findOrFail($this->roleId);
        $role->update([
            'status' => $this->status,
            'name' => $this->name,
        ]);

        $this->dispatch('swal:toast', ['type' => 'success', 'message' => 'Role updated successfully!']);
        $this->resetForm();
        $this->showModal = false;
    }

    public function confirmDelete($id)
    {
        $this->roleId = $id;
        $this->dispatch('swal:confirm', [
            'title' => 'Are you sure?',
            'text' => 'This action cannot be undone.',
            'icon' => 'warning',
            'showCancelButton' => true,
            'confirmButtonText' => 'Yes, delete it!',
            'cancelButtonText' => 'Cancel',
            'action' => 'delete',
        ]);
    }

    public function toggleStatus($id, $status)
    {
        $role = Role::find($id);

        if ($role) {
            $role->update(['status' => $status]);
            $this->dispatch('swal:toast', ['type' => 'success', 'message' => 'Status updated successfully']);
        } else {
            $this->dispatch('swal:toast', ['type' => 'error', 'message' => 'Role not found']);
        }
    }

    public function delete()
    {
        Role::destroy($this->roleId);
        $this->dispatch('swal:toast', ['type' => 'success', 'message' => 'Role deleted successfully!']);
    }

    private function resetForm()
    {
        $this->name = '';
        $this->status = '';
        $this->resetErrorBag();
    }
}
