<?php

namespace App\Livewire\Erp;

use App\Models\{Product, Scheme, SchemeItems};
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class SchemesController extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public $products, $product_id=[],$quantity,$price, $productIds = [], $category = [], $heading, $status, $note, $cat_value, $schemeId ;
    public $isEdit = false, $showModal = false;

    protected $listeners = ['delete'];
    public $activeState = 1;
    public $activeCount;
    public $inactiveCount;


    public function mount()
    {
       $this->products =  Product::where('status',1)->get();
       $this->category = [];
    }

    #[Layout('components.layouts.erp')]
    public function render()
    {
         $items = Scheme::where('status',$this->activeState)
         ->with('Items')->paginate(10);
         $this->activeCount = Scheme::where('status',1)->count();
        $this->inactiveCount = Scheme::where('status',0)->count();
         return view('livewire.erp.schemes', compact('items'));
    }

    // protected $rules = [
    //     'heading' => 'required',
    //     'status' => 'required',
    //     'category' => 'required',

    //  ];
     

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
      
          // Check if product_id is an array, then loop through it
    if (is_array($this->product_id)) {
        foreach ($this->product_id as $product) {
            SchemeItems::create([
                'schemes_id' => $scheme->id,
                'product_id' => $product,
            ]);
        }
    } else {
        // If it's not an array, insert a single product
        SchemeItems::create([
            'schemes_id' => $scheme->id,
            'product_id' => $this->product_id,
        ]);
    }

        // foreach ($this->product_id as $product) {
        //     SchemeItems::create([
        //         'schemes_id' => $scheme->id,
        //         'product_id' =>$this->product_id,
        //     ]);
        // }

        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Scheme successfully created.']);
        $this->resetForm();
    }


    public function edit($id)
{
    // Fetch the scheme and its associated items
    $scheme = Scheme::with('items')->findOrFail($id);
    $schemeItem = SchemeItems::where('schemes_id', $scheme->id)->get();

    // Set properties from the scheme
    $this->heading = $scheme->heading;
    $this->status = $scheme->status;
    $this->note = $scheme->note;
    $this->category = $scheme->cat_type; // Use 'cat_type' here, not 'category'
    $this->schemeId = $scheme->id;

    // Set category-specific value (price or quantity)
    if ($scheme->cat_type == 'amount') {  // Also use 'cat_type' here, not 'category'
        $this->price = $scheme->cat_value;
    } elseif ($scheme->cat_type == 'quantity') {  // 'cat_type' here again
        $this->quantity = $scheme->cat_value;
    }

    // Set associated product_id
    $this->product_id = $schemeItem->pluck('product_id')->toArray();

    // Set editing mode and show modal
    $this->isEdit = true;
    $this->showModal = true;
}

public function update()
{
    $this->validate();

    $scheme = Scheme::findOrFail($this->schemeId);
    
    // Set the category value (either price or quantity)
    if ($this->category == 'amount') {
        $cat_value = $this->price;
    } elseif ($this->category == 'quantity') {
        $cat_value = $this->quantity;
    }

    // Update the scheme
    $scheme->update([
        'heading' => $this->heading,
        'status' => $this->status,
        'note' => $this->note,
        'cat_type' => $this->category,
        'cat_value' => $cat_value,
    ]);

    // Update associated products
    SchemeItems::where('schemes_id', $scheme->id)->delete();
    
    // Check if product_id is an array or a single product
    if (is_array($this->product_id)) {
        foreach ($this->product_id as $product) {
            SchemeItems::create([
                'schemes_id' => $scheme->id,
                'product_id' => $product,
            ]);
        }
    } else {
        SchemeItems::create([
            'schemes_id' => $scheme->id,
            'product_id' => $this->product_id,
        ]);
    }

    // Success message and reset form
    $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Scheme successfully updated.']);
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

    // private function resetForm()
    // {
    //     $this->reset(['category', 'heading', 'status', 'note', 'cat_value', 'schemeId', 'isEdit', 'showModal']);
    //     $this->resetErrorBag();
    // }


    private function resetForm()
{
    // Reset specific form fields
    $this->reset([
        'category', 
        'heading', 
        'status', 
        'note', 
        'price', // Ensure this resets
        'quantity', // Ensure this resets
        'product_id', // Ensure this resets
        'isEdit', 
        'showModal',
    ]);

    // Reset any error bags
    $this->resetErrorBag();

    // Optionally, reset validation and dynamic inputs explicitly if required
    $this->category = 'amount'; // Set default category if needed
    $this->product_id = []; // Ensure product_id is reset to empty array
}



protected function rules()
{
    $rules = [
        'heading' => 'required',
        'status' => 'required',
        'category' => 'required',
        'product_id' => 'required',
    ];

    // Add dynamic rules based on the category
    if ($this->category == 'amount') {
        $rules['price'] = 'required|numeric';
    } elseif ($this->category == 'quantity') {
        $rules['quantity'] = 'required|numeric';
    }

    return $rules;
}


    // Custom messages for dynamic validation
    protected function messages()
    {
        $messages = [
            'heading.required' => 'Heading is required.',
            'status.required' => 'Status is required.',
            'category.required' => 'Category is required.',
            'product_id.required' => 'You must select at least one product.',
            'note.max' => 'Note should not exceed 1000 characters.',
            'price.required' => 'Price is required.',
            'price.numeric' => 'Price must be a valid number.',
            'price.min' => 'Price cannot be negative.',
            'quantity.required' => 'Quantity is required.',
            'quantity.numeric' => 'Quantity must be a valid number.',
            'quantity.min' => 'Quantity must be greater than zero.',
        ];

        return $messages;
    }

    // Method to trigger the validation process when category changes
    public function updatedCategory()
    {
        // Manually trigger validation when the category changes
        $this->validate();
    }
    


    
    
}
