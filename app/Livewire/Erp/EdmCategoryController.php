<?php

namespace App\Livewire\Erp;

use App\Models\EdmCategory;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class EdmCategoryController extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public $title,$status,$state_id,$states,$edmCategory_id;
    public $isEdit = false, $showModal = false, $confirmingDelete = false;
    public $activeState = 1;
    public $activeCount;
    public $inactiveCount;
    #[Layout('components.layouts.erp')]
    public function render()
    {
            $edmCategories = EdmCategory::where('status',$this->activeState)
            ->paginate(10);

            $this->activeCount = EdmCategory::where('status',1)->count();
        $this->inactiveCount = EdmCategory::where('status',0)->count();
        return view('livewire.erp.edmcategory',compact('edmCategories'));
    }

    protected $rules = [
        'title' => 'required',
        'status' => 'required',
    ];

    public function create()
    {
        $this->resetForm();
        $this->showModal = true;
    }


    public function store()
    {
        $data = $this->validate();

        EdmCategory::create([
            'title' => $this->title,
            'status' => $this->status,
        ]);
      
        session()->flash('message', 'Zone successfully created.');
        $this->resetForm();
        $this->showModal = false;
    }


    public function edit($id)
    {
        $EdmCategory = EdmCategory::findOrFail($id);
        $this->fill($EdmCategory->toArray());
        $this->edmCategory_id =$EdmCategory->id;

        $this->isEdit = true;
        $this->showModal = true;
    }


    public function update()
    {
        $this->validate();

        $zone = EdmCategory::findOrFail($this->edmCategory_id);
  
        $zone->update([
            'title' => $this->title,
            'status' => $this->status,
        ]);

        session()->flash('message', 'EDM Category successfully updated.');
        $this->resetForm();
        $this->showModal = false;
    }

    public function confirmDelete($id)
    {
        $this->edmCategory_id = $id;
        $this->confirmingDelete = true;
    }

    public function toggleStatus($id,$status)   
    {    
        //  $receipt = ProductCategory::find($id);

        //  if ($receipt) {
            
        //      $receipt->update(['status' => $status]);
        
        //      session()->flash('message', "Status updated successfully");
        //  } else {
        //      session()->flash('error', "Receipt not found.");
        //  }
    }

    public function delete()
    {
        EdmCategory::destroy($this->edmCategory_id);
      
        session()->flash('message', 'EDM Category successfully deleted.');
        $this->confirmingDelete = false;
    }

    private function resetForm()
    {
        $this->reset(['title','status']);
    }

}
