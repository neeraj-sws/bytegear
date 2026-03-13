<?php

namespace App\Livewire\Erp;

use App\Models\Holiday;
use Livewire\Attributes\Layout;
use Livewire\Component;

class HolidayController extends Component
{
    public $holiday_date, $tittle, $status, $holiday_id, $isEdit = false;
    public $showModal = false;
    public $activeState = 1;
    public $activeCount;
    public $inactiveCount;

    protected $rules = [
        'holiday_date' => 'required',
        'status' => 'required',
        'tittle' => 'required|string',
    ];

    protected $listeners = ['delete'];
    
    #[Layout('components.layouts.erp')]
    public function render()
    {
        $items = Holiday::where('status',$this->activeState)->paginate(10);
        $this->activeCount = Holiday::where('status',1)->count();
        $this->inactiveCount = Holiday::where('status',0)->count();
        return view('livewire.erp.holiday-controller', compact('items'));
    }


    public function store()
    {
        $this->validate();

        Holiday::create([
            'tittle' => $this->tittle,
            'status' => $this->status,
            'holiday_date' => $this->holiday_date,
        ]);
        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Holiday Created successfully!']);
        $this->resetForm();
        $this->showModal = false;
    }

    public function edit($id)
    {
        $this->isEdit = true;
        $holiday = Holiday::findOrFail($id);
        $this->holiday_id = $holiday->id;
        $this->holiday_date = $holiday->holiday_date;
        $this->tittle = $holiday->tittle;
        $this->status = $holiday->status;
        $this->showModal = true;
    }

    public function update()
    {
        $this->validate(array_merge($this->rules, [
            'holiday_date' => 'required',
            'status' => 'required',
            'tittle' => 'required|string',
        ]));


        $receipt = Holiday::findOrFail($this->holiday_id);
        $receipt->update([
            'holiday_date' => $this->holiday_date,
            'status' => $this->status,
            'tittle' => $this->tittle,
        ]);


        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Holiday updated successfully!']);
        $this->resetForm();
        $this->showModal = false;
    }

    public function confirmDelete($id)
    {
        $this->holiday_id = $id;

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

    public function toggleStatus($id,$status)   
    {    
       
         $holiday = Holiday::find($id);

         if ($holiday) {
             $holiday->update(['status' => $status]);
             $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Status updated successfully']);
         } else {
            $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Holiday not found.']); 
         }
    }

    public function delete()
    { 
        Holiday::destroy($this->holiday_id);
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Holiday deleted successfully!']);
    }

    private function resetForm()
    {
        $this->tittle = '';
        $this->holiday_date = '';
        $this->status = '';
        $this->resetErrorBag();
    }

    public function create()
    {
        $this->resetForm();
        $this->resetErrorBag();
        $this->isEdit = false;
        $this->showModal = true;
    }
}
