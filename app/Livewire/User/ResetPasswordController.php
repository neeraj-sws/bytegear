<?php

namespace App\Livewire\User;

use App\Models\ServiceCenter;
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
    
    public function render()
    {
        return view('livewire.user.reset_password');
    }

       public function resetpassword()
    {
        $this->validate([
            'old_password' => 'required',
            'password' => 'required|confirmed',
        ]);
    
        $service = Auth::guard('web')->user();
        $user = ServiceCenter::find($service->id);
       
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
