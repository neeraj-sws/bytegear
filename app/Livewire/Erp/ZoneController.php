<?php

namespace App\Livewire\Erp;

use App\Models\State;
use App\Models\Zone;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class ZoneController extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public $title,$status,$state,$states,$zone_id;
    public $isEdit = false, $showModal = false, $confirmingDelete = false;

    protected $listeners = ['delete'];
    public $activeState = 1;
    public $activeCount;
    public $inactiveCount;
    #[Layout('components.layouts.erp')]
    public function render()
    {
        $this->states = State::where('is_home',1)->get();
        $items = Zone::where('status',$this->activeState)
        ->with('stateName')->paginate(10);
        $this->activeCount = Zone::where('status',1)->count();
        $this->inactiveCount = Zone::where('status',0)->count();
        return view('livewire.erp.zone', compact('items'));
    }

    protected $rules = [
        'title' => 'required',
        'state' => 'required',
        'status' => 'required',
    ];

    public function create()
    {
        $this->states = State::where('is_home',1)->get();
        $this->resetForm();
        $this->resetErrorBag();
        $this->showModal = true;
    }


    public function store()
    {
        $data = $this->validate();

        Zone::create([
            'title' => $this->title,
            'status' => $this->status,
            'state' => $this->state,
        ]);
      
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Zone successfully created.']);  
        $this->resetForm();
        $this->showModal = false;
    }


    public function edit($id)
    {
        $zone = Zone::findOrFail($id);
        $this->fill($zone->toArray());
        $this->zone_id =$zone->id;

        $this->isEdit = true;
        $this->showModal = true;
    }


    public function update()
    {
        $this->validate();

        $zone = Zone::findOrFail($this->zone_id);
  
        $zone->update([
            'title' => $this->title,
            'status' => $this->status,
            'state' => $this->state,
        ]);
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Zone successfully updated.']);
        $this->resetForm();
        $this->showModal = false;
    }


    public function confirmDelete($id)
    {
        $this->zone_id = $id;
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
        Zone::destroy($this->zone_id);
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Zone deleted successfully!']);
    }
    public function toggleStatus($id,$status)   
    {    $state = Zone::find($id);

         if ($state) {            
            $state->update(['status' => $status]);            
             $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Zone updated successfully']);
         } else {
            $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Zone not found.']); 
         }
    }

    private function resetForm()
    {
        $this->reset(['title','status','state','zone_id']);
        $this->resetErrorBag();
    }


}
