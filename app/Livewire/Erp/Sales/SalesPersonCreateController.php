<?php

namespace App\Livewire\Erp\Sales;

use App\Models\Category;
use App\Models\Distributor;
use App\Models\RegionalZone;
use App\Models\SalesPerson;
use App\Models\State;
use App\Models\Zone;
use App\Models\ZoneCity;
use Livewire\Component;
use Carbon\Carbon;
use Livewire\Attributes\Layout;

class SalesPersonCreateController extends Component
{
    
    public $name, $email,$id,$phone_number,$alphone, $status,$state_id,$zone_id=[],$city_id=[],$password,$password_confirmation,$category_id,$is_admin,$arrival_time;
    public  $states = [],$zones = [],$zoneData=[],$zonecities=[],$categories=[];
    public $selectedState = null;
    
    protected function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:distributor,email,' . $this->id . ',id,role,1',
            'phone_number' => 'required|numeric|digits:10|unique:distributor,phone,' . $this->id . ',id,role,1',
            'status' => 'required',
            'state_id' => 'required',
            'zone_id' => 'required',
            'city_id' => 'required',
            'is_admin' => 'required',
            'arrival_time' => 'required',
        ];

        $rules['password'] = 'required|min:8|same:password_confirmation';
        $rules['password_confirmation'] = 'required';

        return $rules;
    }


    public function mount()
    {
       
        $this->categories = Category::all();
        $this->category_id = 3;
        $this->is_admin =0;
        $this->status =1;
        $this->states = State::where(['status' => 1])->get();
    }

    #[Layout('components.layouts.erp')]
    public function render()
    {
        return view('livewire.erp.sales.create');
    }

   
    
    public function store()
    {
        $this->validate();

       $salesperson =  SalesPerson::create([
            'full_name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone_number,
            'status' => $this->status,
            'password'=>bcrypt($this->password),
            'role' => 1, 
           'category'=> $this->category_id,
           'is_admin'=> $this->is_admin,
           'arrival_time'=> $this->arrival_time,
           'selected_admin' => 0,   
           'other_number' => $this->alphone,
        ]);

       
       $zoneCities =   ZoneCity::whereIn('city_id', $this->city_id)->get();

        foreach($zoneCities as $zoneCitiy){
            RegionalZone::create([
                'zone_id'=>$zoneCitiy->zone_id,
                'state_id'=>$this->state_id,
                'city_id'=>$zoneCitiy->city_id,
                'distributor_id'=>$salesperson->id
            ]);

        }

        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Sales Person created successfully.']);
        return redirect()->route('erp.sales_person');
    }

    

    public function updatedStateId($value)
    {
        if ($this->state_id) {
            $this->zones = Zone::where('state',$this->state_id)->get();
        } else {
            $this->zones = [];
           
        }
        $this->zonecities = [];
    }

    public function updatedZoneId($value)
    {
     
        if ($this->zone_id) {
            $this->zonecities = ZoneCity::with('cityData')->whereIn('zone_id', $this->zone_id)->get();
        }else{
            $this->zonecities = [];
        }
    }

    

}
