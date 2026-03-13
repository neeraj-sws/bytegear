<?php

namespace App\Livewire\Erp;

use App\Models\{City, Zone, ZoneCity};
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class ZoneCityController extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public $city_id,$status,$zones,$allCities,$zonecity_id;
    public $zone_id = [];
    public $isEdit = false, $showModal = false, $confirmingDelete = false;
    protected $listeners = ['delete'];
    public $activeState = 1;
    public $activeCount;
    public $inactiveCount, $zoneSearch = '';
    
     public function mount()
    {
        $this->zones = Zone::where('status', 1)->get();
        // dd($this->zones);
        $this->allCities = City::all();
    }
    
    #[Layout('components.layouts.erp')]
    public function render()
    {
        $query = ZoneCity::where('status', $this->activeState)
            ->with('zoneData', 'cityData')
            ->whereHas('zoneData', function ($query) {
                $query->where('status', 1);
            });

        if (!empty($this->zoneSearch)) {
            $query->where('zone_id', $this->zoneSearch);
        }

        $items = $query->orderBy('id', 'DESC')->paginate(10);
            // echo "<pre>"; print_R($zoneCities->toArray()); die;
            $this->activeCount = ZoneCity::where('status',1)->count();
            $this->inactiveCount = ZoneCity::where('status',0)->count();
        return view('livewire.erp.zonecity', compact('items'));
    }
    
    public function updatingZoneSearch()
    {

        $this->resetPage();
    }

    public function resetSerach()
    {
        $this->reset(['zoneSearch']);
        $this->resetPage();
    }

    protected $rules = [
        'city_id' => 'required',
        'zone_id' => 'required',
        'status' => 'required',
    ];

    public function create()
    {
        $this->resetForm();
        $this->resetErrorBag();
        $this->showModal = true;
    }


    public function store()
    {
        $data = $this->validate();
        $cid = City::create([
            'city_name' => $this->city_id
        ]);
         
        foreach ($this->zone_id as $zone) {
            ZoneCity::create([
                'city_id' => $cid->id,
                'status' => $this->status,
                'zone_id' => $zone,
            ]);
        }      
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Zonecity successfully created.']); 
        $this->resetForm();
        $this->showModal = false;
    }


    public function edit($id)
    {
        $this->resetForm();
        $zonecity = ZoneCity::findOrFail($id);
        $this->fill($zonecity->toArray());
        $this->city_id =$zonecity?->cityData?->city_name;
        $this->zonecity_id =$zonecity->id;

        $this->isEdit = true;
        $this->showModal = true;
    }


    public function update()
    {
        $this->validate();
        $zone = ZoneCity::findOrFail($this->zonecity_id);
        $city = City::findOrFail($zone->city_id);       
        $city->update([
            'city_name' => $this->city_id
        ]);   
       
            $zone->update([
                'status' => $this->status,
                'zone_id' => $this->zone_id,
            ]);

        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Zonecity successfully updated.']);
        $this->resetForm();
        $this->showModal = false;
    }


    public function toggleStatus($id,$status)   
    {    
        $state = ZoneCity::find($id);

         if ($state) {            
            $state->update(['status' => $status]);            
             $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Zonecity updated successfully']);
         } else {
            $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Zonecity not found.']); 
         }
    }
    public function confirmDelete($id)
    {
        $this->zonecity_id = $id;
        $this->dispatch('swal:confirm', [
            'title' => 'Are you sure?',
            'text' => 'This action cannot be undone.',
            'icon' => 'warning',
            'showCancelButton' => true,
            'confirmButtonText' => 'Yes, delete it!',
            'cancelButtonText' => 'Cancel',
            'action'=>'delete'
        ]);
    }
    public function delete()
    {
        ZoneCity::destroy($this->zonecity_id);      
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Zonecity deleted successfully!']);
        $this->confirmingDelete = false;
    }

    private function resetForm()
    {
        $this->reset(['city_id','status','zone_id']);
        $this->resetErrorBag();
    }

public function resetPagination()
    {
        $this->resetPage();
    }

}
