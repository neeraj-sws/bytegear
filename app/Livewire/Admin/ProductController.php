<?php

namespace App\Livewire\Admin;

use App\Models\AdminStock;
use App\Models\Product;
use App\Models\ProductCategory;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class ProductController extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public $productCategories, $product_name, $price,$modal_number,$product_category_id,$master_carton,$tax,$hsn_number,$commission,$status, $isEdit ,$ProductCategory_id, $confirmingDelete ,$showModal , $product_id= false,$showStockModal=false,$remainingStock,$addStock,$quantity;
    public $isOpen ="";

    protected $listeners = ['delete'];

    protected $rules = [
        'product_name' => 'required',
        'price' => 'required',
        'modal_number' => 'required',
        'product_category_id' => 'required',
        'master_carton' => 'required',
        'tax' => 'required',
        'hsn_number' => 'required',
        'commission' => 'required',
        'status' => 'required',
        'quantity' => 'required',
    ];

    public function mount()
    {
        $this->productCategories = ProductCategory::where('status', 1)->get();
    }

    #[Layout('components.layouts.adminapp')] 
    public function render()
    {
        $items = Product::with('productCategory')->orderBy('created_at', 'desc')->paginate(10); 
        return view('livewire.admin.product',compact('items'));
    }

    public function create()
    {
        $this->resetForm(); 
        $this->resetErrorBag();
        $this->productCategories = ProductCategory::where('status', 1)->get();
        $this->isEdit = false; 
        $this->showModal = "show";
    }

    public function store()
    {
        
        $this->validate();

        Product::create([
            'product_name' => $this->product_name,
            'price' => $this->price,
            'model_num' => $this->modal_number,
            'product_category_id' => $this->product_category_id,
            'master_cartoon' => $this->master_carton,
            'tex' => $this->tax,
            'hsn_number' => $this->hsn_number,
            'commission' => $this->commission,
            'status' => $this->status,
            'stock' => $this->quantity,
        ]);

        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Product added successfully!']);
        $this->resetForm();
        $this->showModal = ""; 
    }

    public function edit($id)
    {
        $this->isEdit = true; 
        $this->productCategories = ProductCategory::where('status', 1)->get();

        $product = Product::findOrFail($id);

        $this->product_id = $product->id;
        $this->product_name = $product->product_name;
        $this->price = $product->price;
        $this->modal_number = $product->model_num;
        $this->product_category_id = $product->product_category_id;
        $this->master_carton = $product->master_cartoon;
        $this->tax = $product->tex;
        $this->hsn_number = $product->hsn_number;
        $this->commission = $product->commission;
        $this->status = $product->status;
       $this->quantity = $product->stock;

        $this->showModal = true;
    }

    public function update()
    {
        $this->validate();

        $receipt = Product::findOrFail($this->product_id);
        $receipt->update([
            'product_name' => $this->product_name,
            'price' => $this->price,
            'modal_number' => $this->modal_number,
            'product_category_id' => $this->product_category_id,
            'master_carton' => $this->master_carton,
            'tex' => $this->tax,
            'hsn_number' => $this->hsn_number,
            'commission' => $this->commission,
            'status' => $this->status,
           'stock' => $this->quantity,
        ]);

        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Product updated successfully!']);
        $this->resetForm();
        $this->showModal = false; 
    }

    public function confirmDelete($id)
    {
        $this->product_id = $id;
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
         $product = Product::find($id);

         if ($product) {
            
             $product->update(['status' => $status]);
            $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Status updated successfully']);
         } else {
            $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Data not found']);
         }
    }

    public function delete()
    {
        Product::destroy($this->product_id);
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Product  deleted successfully!']);
        $this->confirmingDelete = false; 
    }

    public function addStocks($id)
    {
        $product = Product::find($id);
        $this->product_id = $id;
        $this->remainingStock = $product->unknown_serial_stock;
        $this->showStockModal = true; 
    }

    public function storeStock()
    {
        $this->validate([
            'addStock' => 'required'
        ]);
        
        $product =  Product::find($this->product_id);
        $product->update(['unknown_serial_stock' =>$product->unknown_serial_stock + $this->addStock]);
        AdminStock::create([
            'product_id' => $product->id,
            'stock' => 0,
            'without_serial_stock' => $this->addStock,
            'status' => 'In',
        ]);
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Stock add successfully!']);
        $this->resetForm();
        $this->showStockModal = false; 
    }

    private function resetForm()
    {
        // Reset form fields
        $this->product_name = '';
        $this->price = '';
        $this->modal_number = '';
        $this->product_category_id = '';
        $this->master_carton = '';
        $this->tax  = '';
        $this->hsn_number  = '';
        $this->commission  = '';
        $this->status  = '';
        $this->product_id  = '';
        $this->addStock  = '';
        $this->resetErrorBag();
    }

}
