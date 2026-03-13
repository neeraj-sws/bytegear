<?php

namespace App\Livewire\Admin;

use App\Models\Admin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Component;

class ResetPasswordController extends Component
{
    public $old_password,$password,$password_confirmation;
    public $showOld = false;
    public $showNew = false;
    public $showConfirm = false;

    #[Layout('components.layouts.adminapp')] 
    public function render()
    {
        return view('livewire.admin.reset_password');
    }

    public function resetpassword(){

       $this->validate([
            'old_password' => 'required',
            'password' => 'required|confirmed',
        ]);
        $admin =  Auth::guard('admin')->user();
            $user = Admin::find($admin->id);
           
                if (!Hash::check($this->old_password, $user->password)) {
                     $this->dispatch('swal:toast', [
                        'type' => 'error',
                        'title' => '',
                        'message' => "Old password doesn't match"
                    ]);
                    return;
                }
                $user->password = Hash::make($this->password);
                $user->save();
                $this->resetForm();
                 $this->dispatch('swal:toast', [
                    'type' => 'success',
                    'title' => '',
                    'message' => 'Password updated successfully!'
                ]);
                
  
               
            
            
    }

    private function resetForm()
    {
        // Reset form fields
        $this->password = '';
        $this->old_password = '';
        $this->password_confirmation = '';

    }
}   
