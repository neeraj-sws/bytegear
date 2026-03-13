<?php

namespace App\Livewire\Admin;

use App\Models\Admin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Component;

class SettingController extends Component
{
    public $old_password,$password,$password_confirmation,$address;
    public $showOld = false;
    public $showNew = false;
    public $showConfirm = false;

    #[Layout('components.layouts.adminapp')] 
    public function mount()
    {
        $admin =  Auth::guard('admin')->user();
        $this->address = $admin->address;
    }
    
    public function render()
    {
        return view('livewire.admin.setting');
    }

     public function store(){

       $this->validate([
            'address' => 'required',
        ]);
        
        $admin =  Auth::guard('admin')->user();
        $user = Admin::find($admin->id);
        $user->address = $this->address;
        $user->save();
              
         $this->dispatch('swal:toast', [
            'type' => 'success',
            'title' => '',
            'message' => 'address updated successfully!'
        ]);
            
    }
}   
