<?php

namespace App\Livewire\User;

use App\Models\ServiceCenter;
use App\Models\City;
use App\Models\State;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Component;

class SettingController extends Component
{
  
    public $showOld = false;
    public $showNew = false;
    public $showConfirm = false,$states,$cities,$state_id,$city_id;
    
    public function mount(){
        $service = Auth::guard('web')->user();
         
        $this->states = State::where('status', 1)->get();
        $this->cities = City::get();
        $this->state_id = $service->state;
        $this->city_id = $service->city;
    }
    
    public function render()
    {
        return view('livewire.user.setting');
    }
    public function store()
    {
      
        $this->validate([
            'state_id' => 'required|exists:all_states,id',
            'city_id'  => 'required|exists:all_cities,id',
        ]);
    
       
        $service = Auth::guard('web')->user();
       $user = ServiceCenter::find($service->id);
    
        // Update state & city
        $user->update([
            'state' => $this->state_id,
            'city'  => $this->city_id,
        ]);
    
       
        $this->dispatch('swal:toast', [
            'type'    => 'success',
            'title'   => 'Updated!',
            'message' => 'Address updated successfully!',
        ]);
    }


}   
