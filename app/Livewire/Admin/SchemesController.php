<?php

namespace App\Livewire\Admin;

use App\Models\{Product, Scheme, SchemeItems};
use Livewire\Component;
use Livewire\WithPagination;

class SchemesController extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public $products, $product_id ,$quantity,$price, $productIds = [], $category, $heading, $status, $note, $cat_value, $schemeId ;
    public $isEdit = false, $showModal = false;

    protected $listeners = ['delete'];

    public function mount()
    {
       $this->products =  Product::where('status',1)->get();
    }

    public function render()
    {
         $items = Scheme::with('Items')->paginate(10);
         return view('livewire.admin.schemes', compact('items'));
    }

    protected $rules = [
        'heading' => 'required',
        'status' => 'required',
        'category' => 'required',
     ];

    public function create()
    {
        $this->resetForm();
        $this->resetErrorBag();
        $this->category = 'amount';
        $this->showModal = true;
        
    }



    public function store()
    {
        $data = $this->validate();

        if ($this->category == 'amount') {
            $cat_value = $this->price;
        } elseif ($this->category == 'quantity') {
            $cat_value = $this->quantity;
        }

        $scheme = Scheme::create([
            'heading' => $this->heading,
            'status' => $this->status,
            'note' => $this->note,
            'cat_type' => $this->category,
            'cat_value' => $cat_value,
        ]);
      
        // foreach ($this->product_id as $product) {
            SchemeItems::create([
                'schemes_id' => $scheme->id,
                'product_id' =>$this->product_id,
            ]);
        // }

        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Scheme successfully created.']);
        $this->resetForm();
    }


    public function edit($id)
    {
        $scheme = Scheme::with('items')->findOrFail($id);
        $schemeItem = SchemeItems::where('schemes_id',$scheme->id)->first();
        $this->heading = $scheme->heading;
        $this->status = $scheme->status;
        $this->note = $scheme->note;
        $this->category = $scheme->cat_type;
        $this->schemeId = $scheme->id;
        if($scheme->category == 'amount'){
            $this->price = $scheme->cat_value;
        } elseif ($scheme->category == 'quantity') {
            $this->quantity = $scheme->cat_value;
        }
        $this->product_id = $schemeItem->product_id;

        $this->isEdit = true;
        $this->showModal = true;
    }


    public function update()
    {
        $this->validate();

        $scheme = Scheme::findOrFail($this->schemeId);
        if ($this->category == 'amount') {
            $cat_value = $this->price;
        } elseif ($this->category == 'quantity') {
            $cat_value = $this->quantity;
        }
        
        $scheme->update([
            'heading' => $this->heading,
            'status' => $this->status,
            'note' => $this->note,
            'cat_type' => $this->category,
            'cat_value' => $cat_value,
        ]);

        SchemeItems::where('schemes_id', $scheme->id)->delete();
        // foreach ($this->products as $product) {
            SchemeItems::create([
                'schemes_id' => $scheme->id,
                'product_id' =>$this->product_id,
            ]);
        // }

        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Scheme successfully updated.']);
        $this->resetForm();
    }

    public function confirmDelete($id)
    {
        $this->schemeId = $id;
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
         $scheme = Scheme::find($id);
         if ($scheme) {
            
             $scheme->update(['status' => $status]);
        
             $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Status updated successfully']);
         } else {
            $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Data not found']);
         }
    }

    public function delete()
    {
        Scheme::destroy($this->schemeId);
        SchemeItems::where('schemes_id', $this->schemeId)->delete();
        session()->flash('message', 'Scheme successfully deleted.');
    }

    private function resetForm()
    {
        $this->reset(['category', 'heading', 'status', 'note', 'cat_value', 'schemeId', 'isEdit', 'showModal']);
        $this->resetErrorBag();
    }

}
