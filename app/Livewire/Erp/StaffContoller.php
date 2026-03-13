<?php

namespace App\Livewire\Erp;

use App\Models\{Erp,Role};
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Pest\ArchPresets\Custom;

class StaffContoller extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $isEdit, $showModal,$name,$email,$phone,$status,$role,$item_id  = false;
    public $password,$password_confirmation,$roles;

    protected $listeners = ['delete'];
    public $activeState = 1;
    public $activeCount;
    public $inactiveCount;
    protected function rules()
    {
        $rules = [
            'name' => 'required|string',
            'email' => 'required|email|unique:erps,email,' . ($this->isEdit ? $this->item_id : 'null') . ',id',
            'phone' => 'required|numeric|digits:10|unique:erps,phone,' . ($this->isEdit ? $this->item_id : 'null') . ',id',
            'status' => 'required',
            'role' => 'required|exists:roles,id',
        ];

        if (!$this->isEdit) {
            $rules['password'] = 'required|min:8|same:password_confirmation';
            $rules['password_confirmation'] = 'required';
        }

        return $rules;
    }


    public function mount(){
        $this->roles = Role::where('id','>',1)->where('status',1)->get();
    }
   
    #[Layout('components.layouts.erp')]
    public function render()
    {
        $items = Erp::where('role','>',1)
        ->where('status',$this->activeState)
        ->orderBy('created_at', 'desc')->paginate(10); 
        // dd($items);
        $this->activeCount = Erp::where('status',1)
        ->where('role','>',1)
        ->count();
        $this->inactiveCount = Erp::where('status',0)
        ->where('role','>',1)
        ->count();
        return view('livewire.erp.staff', compact('items'));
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

        Erp::create([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'status' => $this->status,
            'password' => bcrypt($this->password),
            'role' => $this->role,
        ]);

        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Staff added successfully!']);
        $this->resetForm();
        $this->showModal = ""; 
    }

    public function edit($id)
    {
        $this->isEdit = true; 

        $staff = Erp::findOrFail($id);
    
        $this->item_id = $staff->id;
        $this->name = $staff->name;
        $this->email = $staff->email;
        $this->phone = $staff->phone;
        $this->role = $staff->role;
        $this->status = $staff->status;
        $this->showModal = true;
    }

    public function update()
    {
        $this->validate();

        $staff = Erp::findOrFail($this->item_id);
        $staff->update([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'status' => $this->status,
            'role' => $this->role,
        ]);

        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Staff updated successfully!']);    
        $this->resetForm();
        $this->showModal = false; 
    }

    public function confirmDelete($id)
    {
        $this->item_id = $id;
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
        Erp::destroy($this->item_id);
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Staff deleted successfully!']); 
    }

    public function toggleStatus($id,$status)   
    {    
       
         $staff = Erp::find($id);

         if ($staff) {
            
             $staff->update(['status' => $status]);
             $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Status updated successfully']);
         } else {
            $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Staff not found.']); 
         }
    }

    private function resetForm()
    {
        // Reset form fields
        $this->name = '';
        $this->email = '';
        $this->phone = '';
        $this->status = '';
        $this->password = ''; // Reset only for create
        $this->password_confirmation = ''; // Reset only for create
        $this->role = '';
        $this->resetErrorBag();
    }


}
