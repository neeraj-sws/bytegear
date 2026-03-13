<?php

namespace App\Livewire\Auth;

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
    
        if (Auth::guard('web')->attempt(['email' =>  $this->email, 'password' => $this->password])) {
    
            $user = Auth::guard('web')->user();
    
            if($user->status != 2){
                $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Your account is not approved.']);
                Auth::guard('web')->logout();
                return;
            }
    
            if($user->login_on != 1){
                $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Login is disabled for your account.']);
                Auth::guard('web')->logout();
                return;
            }
    
            $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Login successful!']);
            return redirect()->route('user.dashboard');
    
        } else {
            $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Invalid credentials.']);
        }
    }

    public function logout(){
        Auth::guard('web')->logout();
        return redirect()->route('login');
    }

    #[Layout('components.layouts.guest')]
    public function render()
    {
        return view('livewire.auth.login');
    }
}
