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
use Livewire\WithPagination;
use Carbon\Carbon;
use Livewire\Attributes\Layout;

class SalesPersonEditController extends Component
{
    use WithPagination;

    public $name, $email, $id, $phone_number,$alphone, $status, $state_id, $zone_id = [], $city_id = [], $category_id, $is_admin, $arrival_time;
    public  $states = [], $zones = [], $zoneData = [], $zonecities = [], $categories = [];
    public $confirmingDelete = false;
    public $selectedState = null;


    protected $paginationTheme = 'bootstrap';

    protected $listeners = ['delete'];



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

        return $rules;
    }


    public function mount($id)
    {
        $this->id = $id;
        $this->states = State::where(['status' => 1])->get();
        $this->edit($this->id);
    }

    #[Layout('components.layouts.erp')]
    public function render()
    {
        return view('livewire.erp.sales.edit');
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
                'is_admin' => $salesPerson->is_admin,
                'arrival_time' => $salesPerson->arrival_time,
            ]);
            $this->alphone = $salesPerson->other_number;
            foreach ($salesPerson->regionalzones as $salesperson) {
                $state_id =  $salesperson->state_id;
                $zone_ids[] = $salesperson->zone_id;
                $city_ids[] = $salesperson->city_id;
            }




            $this->zones = Zone::where('state', $state_id)->get();
            $this->zonecities = ZoneCity::with('cityData')->whereIn('zone_id', array_unique($zone_ids))->get();
            $this->state_id = $state_id;
            $this->zone_id = array_values(array_unique($zone_ids));
            $this->city_id = array_values(array_unique($city_ids));

            //echo '<pre>';print_R($this->city_id );die;

        } else {
            $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'Sales Person not found.']);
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
                'is_admin' => $this->is_admin,
                'arrival_time' => $this->arrival_time,
                'other_number' => $this->alphone,
            ]);

            $zoneCities =   ZoneCity::whereIn('city_id', $this->city_id)->get();
            RegionalZone::Where('distributor_id', $this->id)->delete();
            foreach ($zoneCities as $zoneCitiy) {
                RegionalZone::create([
                    'zone_id' => $zoneCitiy->zone_id,
                    'state_id' => $this->state_id,
                    'city_id' => $zoneCitiy->city_id,
                    'distributor_id' => $this->id
                ]);
            }

            $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Sales Person updated successfully.']);
            return redirect()->route('erp.sales_person');
        } else {
            $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'Sales Person not found.']);
        }
    }

    public function updatedStateId($value)
    {
        if ($this->state_id) {
            $this->zones = Zone::where('state', $this->state_id)->get();
        } else {
            $this->zones = [];
        }
        $this->zonecities = [];
    }

    public function updatedZoneId($value)
    {

        if ($this->zone_id) {
            $this->zonecities = ZoneCity::with('cityData')->whereIn('zone_id', $this->zone_id)->get();
        } else {
            $this->zonecities = [];
        }
    }
}
