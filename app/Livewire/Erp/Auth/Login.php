<?php

namespace App\Livewire\Erp\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Login extends Component
{
    public $email;
    public $password;
    public $remember = false;

    protected $rules = [
        'email' => 'required|email',
        'password' => 'required|min:6',
    ];

    public function login()
    {
       
        $this->validate();
      
        if (Auth::guard('erp')->attempt(['email' =>  $this->email, 'password' => $this->password])) {
            $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Login successful!']);
            // return redirect()->intended('user.dashboard');
            return redirect()->route('erp.dashboard');
        }else{
           $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Invalid credentials.']);
        }
    }

    public function logout(){
        Auth::guard('erp')->logout();
        return redirect()->route('erp.login');
    }

    #[Layout('components.layouts.guest')]
    public function render()
    {
        return view('livewire.erp.auth.login');
    }
}
