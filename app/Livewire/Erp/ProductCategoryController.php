<?php

namespace App\Livewire\Erp;

use App\Models\ProductCategory;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class ProductCategoryController extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public  $title, $status, $isEdit ,$ProductCategory_id,$showModal;

    protected $listeners = ['delete','toggleStatus'];

    public $activeState = 1;
    public $activeCount;
    public $inactiveCount;

    #[Layout('components.layouts.erp')]
    public function render()
    {
       $items = ProductCategory::where('status',$this->activeState)->orderBy('created_at', 'desc')->paginate(10);
       $this->activeCount = ProductCategory::where('status',1)->count();
        $this->inactiveCount = ProductCategory::where('status',0)->count();
       return view('livewire.erp.productCategory', compact('items'));
    }

    public function create()
    {
        $this->resetForm(); // Reset form fields
        $this->resetErrorBag();
        $this->isEdit = false; // Set it to add mode
        $this->showModal = true; // Show the modal
    }

    public function store()
    {
        
        $this->validate([
            'status' => 'required',
            'title' => 'required|string',
        ]);

        // Create a new receipt
        ProductCategory::create([
            'status' => $this->status,
            'title' => $this->title,
        ]);

        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Product Category added successfully!']);
        $this->resetForm();
        $this->productcategories = ProductCategory::all();
        $this->showModal = false; 
    }

    public function edit($id)
    {
        $this->isEdit = true; 
        $productCategory = ProductCategory::findOrFail($id);

        $this->ProductCategory_id = $productCategory->id;
        $this->title = $productCategory->title;
        $this->status = $productCategory->status;

        $this->showModal = true;
    }

    public function update()
    {
        $this->validate([
            'status' => 'required',
            'title' => 'required|string',
        ]);

        $receipt = ProductCategory::findOrFail($this->ProductCategory_id);
        $receipt->update([
            'status' => $this->status,
            'title' => $this->title,
        ]);

        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Product Category updated successfully!']);
        $this->productcategories = ProductCategory::all();
        $this->resetForm();
        $this->showModal = false; 
    }

    public function confirmDelete($id)
    {
        $this->ProductCategory_id = $id;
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
         $receipt = ProductCategory::find($id);

         if ($receipt) {
            
             $receipt->update(['status' => $status]);
             $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Status updated successfully']);
         } else {
             $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'data not found']);
         }
    }

    public function delete()
    {
        ProductCategory::destroy($this->ProductCategory_id);
        $this->productcategories = ProductCategory::all();
       
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Product Category deleted successfully!']);
             
    }

    private function resetForm()
    {
        // Reset form fields
        $this->title = '';
        $this->status = '';
        $this->resetErrorBag();
    }

}
