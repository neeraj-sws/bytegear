<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use App\Models\Distributor;
use App\Models\RegionalZone;
use App\Models\SalesPerson;
use App\Models\State;
use App\Models\Zone;
use App\Models\ZoneCity;
use Livewire\Component;
use Livewire\WithPagination;
use Carbon\Carbon;
use Livewire\Attributes\Layout;

class SalesPersonController extends Component
{
    use WithPagination;

    public $name, $email,$id,$phone_number, $status,$state_id,$zone_id,$city_id,$password,$category_id,$admin_id,$arrival_time;
    public $states = [], $zones = [],$zoneData=[],$zonecities=[],$categories=[];
    public $showModal = false, $isEdit = false,$confirmingDelete = false;
    public $selectedState = null;

    protected $paginationTheme = 'bootstrap';

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone_number' => 'required|numeric|digits:10',
        'status' => 'required',
        'state_id' => 'required',
        'zone_id' => 'required',
        'city_id' => 'required',
        'category_id' => 'required',
        'admin_id' => 'required',
        'arrival_time' => 'required',
    ];

    public function mount()
    {
        $this->states = State::where(['is_home'=>1,'status' => 1])->get();
        $this->categories = Category::all();
    }

    #[Layout('components.layouts.adminApp')] 
    public function render()
    {
        // $salesPersons = SalesPerson::with('cat','orders')->where('role', 1)->orderBy('created_at', 'desc')->paginate(10);
        $firstDayOfMonth = Carbon::now()->startOfMonth();
        $lastDayOfMonth = Carbon::now()->endOfMonth();
        $currentDate = Carbon::now()->toDateString(); 
        $salesPersons = SalesPerson::with(['cat', 'orders' => function ($query) use ($firstDayOfMonth, $lastDayOfMonth) {
            $query->whereBetween('created_at', [$firstDayOfMonth, $lastDayOfMonth])
                  ->where('is_cancel', 0);
        }, 'orders.items'])
        ->where('role', 1)
        ->orderBy('created_at', 'desc')
        ->paginate(10);
        
        foreach ($salesPersons as $salesPerson) {
            $salesPerson->current_month_sales = $salesPerson->orders->sum(function ($order) {
                return $order->items->sum(function ($item) {
                    return $item->price * $item->quantity;
                });
            });
        
            $salesPerson->daily_sales = $salesPerson->orders->filter(function ($order) use ($currentDate) {
                return Carbon::parse($order->created_at)->toDateString() === $currentDate;
            })->sum(function ($order) {
                return $order->items->sum(function ($item) {
                    return $item->price * $item->quantity;
                });
            });
        }
        return view('livewire.admin.sales_person', compact('salesPersons'));
    }

    public function toggleStatus($id, $status)
    {
        $salesPerson = SalesPerson::find($id);

        if ($salesPerson) {
            $salesPerson->update(['status' => $status]);
            session()->flash('message', "Status updated successfully.");
        } else {
            session()->flash('error', "Sales Person not found.");
        }
    }

    public function toggleTourPlan($id, $status)
    {
        $salesPerson = SalesPerson::find($id);

        if ($salesPerson) {
            $salesPerson->update(['is_tour_enable' => $status]);
            session()->flash('message', "Tour plan updated successfully.");
        } else {
            session()->flash('error', "Sales Person not found.");
        }
    }
    public function toggleAdmin($id, $status)
    {
        $salesPerson = SalesPerson::find($id);

        if ($salesPerson) {
            $salesPerson->update(['is_admin' => $status]);
            session()->flash('message', "admin status updated successfully.");
        } else {
            session()->flash('error', "Sales Person not found.");
        }
    }

    public function create()
    {
        $this->resetForm();
        $this->showModal = true;
        $this->isEdit = false;
    }
    
    public function store()
    {
        $this->validate();

       $salesperson =  SalesPerson::create([
            'full_name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone_number,
            'status' => $this->status,
            'password'=>$this->password,
            'role' => 1, 
           'category'=> $this->category_id,
           'is_admin'=> $this->admin_id,
           'arrival_time'=> $this->arrival_time,
           'selected_admin' => 0,   
        ]);

        $zoneCities =   ZoneCity::where('city_id',$this->city_id)->get();

        foreach($zoneCities as $zoneCitiy){
            RegionalZone::create([
                'zone_id'=>$zoneCitiy->zone_id,
                'state_id'=>$this->state_id,
                'city_id'=>$zoneCitiy->city_id,
                'distributor_id'=>$salesperson->id
            ]);

        }
        session()->flash('message', "Sales Person created successfully.");
        $this->resetForm();
        $this->showModal = false;
    }

    
    public function zonesData($stateId)
    {
        if ($stateId) {
            $this->zones = Zone::where('state', $stateId)->get();
        } else {
            $this->zones = [];
        }
    }

    public function citiesData($zoneId)
    {
        if(!empty($zoneId)){
            $this->zonecities = ZoneCity::with('cityData')->where('zone_id',$zoneId)->get();
            // echo "<pre>"; print_r($this->zonecities->toArray()); die;
        }else{
            $this->zonecities = [];
        }
    }
   
    public function edit($id)
    {
        $salesPerson = SalesPerson::with('regionalzones')->find($id);
       
        if ($salesPerson) {
            $this->fill([
                'name' => $salesPerson->full_name,
                'email' => $salesPerson->email,
                'phone_number' => $salesPerson->phone,
                'status' => $salesPerson->status,
                'admin_id' => $salesPerson->is_admin,
                'arrival_time' => $salesPerson->arrival_time,
                'category_id' => $salesPerson->category,
            ]);
            foreach($salesPerson->regionalzones as $salesperson){
                $state_id =  $salesperson->state_id;
                $zone_id = $salesperson->zone_id;
                $city_id = $salesperson->city_id;
            }
   
            $this->zones = Zone::where('state', $state_id)->get();
            $this->state_id = $state_id;
            $this->zonecities = ZoneCity::with('cityData')->where('zone_id',$zone_id)->get();
            $this->zone_id = $zone_id;
            $this->city_id = $city_id;
            $this->id = $salesPerson->id;
            $this->isEdit = true;
            $this->showModal = true;
        } else {
            session()->flash('error', "Sales Person not found.");
        }
    }

    public function update()
    {
        $this->validate();

        $salesPerson = SalesPerson::find($this->id);

        if ($salesPerson) {
            $salesPerson->update([
                'full_name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone_number,
                'status' => $this->status,
                'role' => 1, 
               'category'=> $this->category_id,
               'is_admin'=> $this->admin_id,
               'arrival_time'=> $this->arrival_time,
               'selected_admin' => 0,   
                
            ]);

            $zoneCities =   ZoneCity::where('city_id',$this->city_id)->get();
            RegionalZone::Where('distributor_id',$salesPerson->id)->delete();
            foreach($zoneCities as $zoneCitiy){
                RegionalZone::create([
                    'zone_id'=>$zoneCitiy->zone_id,
                    'state_id'=>$this->state_id,
                    'city_id'=>$zoneCitiy->city_id,
                    'distributor_id'=>$salesPerson->id
                ]);
    
            }

            session()->flash('message', "Sales Person updated successfully.");
            $this->resetForm();
            $this->showModal = false;
        } else {
            session()->flash('error', "Sales Person not found.");
        }
    }

    public function confirmDelete($id)
    {
        $this->id = $id;
        $this->confirmingDelete = true;
    }

    public function delete()
    {
        SalesPerson::destroy($this->id);
        session()->flash('message', 'Product  deleted successfully!');
        $this->confirmingDelete = false; 
    }

    public function getZonesProperty()
    {
        return $this->selectedState
            ? \App\Models\Zone::where('state', $this->selectedState)->get()
            : collect();
    }

    private function resetForm()
    {
        $this->reset(['name', 'email', 'phone_number', 'status', 'selectedState']);
    }
}
