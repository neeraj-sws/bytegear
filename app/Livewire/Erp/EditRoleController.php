<?php
namespace App\Livewire\Erp;

use App\Models\Role;
use App\Models\Permissions;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use DB;
class EditRoleController extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public $name, $status, $isEdit, $roleId, $showModal;
    protected $listeners = ['delete', 'toggleStatus','updateRolePermissions'];
    public $rolePermissions = [];
    public $selectAllStates = [];
    public $menus = [];
    public $role = [];

    #[Layout('components.layouts.erp')]
    
    public function updateRolePermissions($selectedValues)
    {
        $this->rolePermissions = array_fill_keys($selectedValues, true);
    }
    
    public function mount($id)
    {
        $this->roleId = $id;
         $this->role = Role::findOrFail($this->roleId);
         $this->name = $this->role->name;
        $this->status = $this->role->status;
        $this->menus = Permissions::orderBy('name', 'asc')->get();
         $permissions = DB::table("role_has_permissions")
            ->where('role_id', $this->role->id)
            ->pluck('subpermission_id')
            ->toArray();
        
        foreach ($permissions as $id) {
            $this->rolePermissions[$id] = true;
        }
       
    }
    
  
    
    public function render()
    {
        return view('livewire.erp.editrole');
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
            'role_permissions' =>json_encode($this->rolePermissions),
        ]);
        
         $currentPermissions = DB::table('role_has_permissions')
            ->where('role_id', $role->id)
            ->pluck('subpermission_id')
            ->toArray();

        $newPermissions = array_keys(array_filter($this->rolePermissions));

        DB::table('role_has_permissions')
            ->where('role_id', $role->id)
            ->whereNotIn('subpermission_id', $newPermissions)
            ->delete();
            
    //   echo '<pre>'; print_r(array_filter($this->rolePermissions));die;
     foreach (array_filter($this->rolePermissions) as $menuId => $permissions) {
            $submodule = DB::table("sub_permissions")->where('id',$menuId)->first();
            $has_permission = DB::table("role_has_permissions")->where('role_id',$role->id)->where('permission_id',$submodule->menu_id)->where('subpermission_id',$submodule->id)->first();
        // Ensure that value is valid (e.g., checkbox is checked)
        if(!empty($permissions)){
        if (!$has_permission) {
                DB::table("role_has_permissions")->insert([
                    'role_id' => $role->id,
                    'permission_id' => $submodule->menu_id, // Assuming menu ID is the permission category
                    'subpermission_id' => $submodule->id, // Sub-permission ID
                ]);
    }
        }
}

        $this->dispatch('swal:toast', ['type' => 'success', 'message' => 'Role updated successfully!']);
          return redirect()->route('erp.role.edit', ['id' => $role->id]);

    }
   
   
}
