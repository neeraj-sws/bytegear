<?php

namespace App\Livewire\Admin\Auth;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Session;

class Login extends Component
{
    public $email;
    public $password;
    public $remember = false;

    protected $rules = [
        'email' => 'required|email',
        'password' => 'required|min:6',
    ];

    public function mount(){
      
    }
    public function login()
    {
        try {
            $this->validate();
    
            if (Auth::guard('admin')->attempt(['email' =>  $this->email, 'password' => $this->password])) {
                $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Login successful!']);
                return redirect()->route('admin.dashboard');
            } else {
                $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Invalid credentials.']);
            }
    
        } catch (\Throwable $e) {
            $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'Validation or other error: ' . $e->getMessage(),]);

           
        }
    }

    public function logout(){
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }

    #[Layout('components.layouts.guest')]
    public function render()
    {
        return view('livewire.admin.auth.login');
    }

    
}
