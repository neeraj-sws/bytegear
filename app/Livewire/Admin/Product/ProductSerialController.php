<?php

namespace App\Livewire\Admin\Product;

use App\Models\{Distributor, Product, ProductCategory, ProductSerial};
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class ProductSerialController extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $listeners = ['delete','toggleStatus'];
    
    public $showModal,$isEdit,$distributor_id,$status,$expireMonth,$serialNumber,$dateOfInvoice,$product_id,$productserial_id,$confirmingDelete,$oldserialNumber;
    public $productCategories=[],$products=[],$distributors=[];


    protected $rules = [
        'status' => 'required',
        'serialNumber' => 'required',  
        'product_id' => 'required',
    ];

    #[Layout('components.layouts.adminapp')]
    public function render()
    {
        $this->products =  Product::where('status',1)->orderBy('created_at', 'desc')->get();
        $this->distributors = Distributor::where('role',0)->orderBy('created_at', 'desc')->get();
        $productserials = ProductSerial::with('Product')->orderBy('created_at', 'desc')->paginate(10); 
        return view('livewire.admin.product.productserialcontroller',compact('productserials'));
    }

    public function create()
    {
        $this->resetForm(); 
        $this->resetErrorBag();
        $this->isEdit = false; 
        $this->showModal = true; 
    }

    public function store()
    {
        
        $this->validate();

        $product = Product::find($this->product_id);
        $productSerailNumber =  ProductSerial::where('main_product_id',$product->id)->where('serial_no',$this->serialNumber)->first();
        if(empty($productSerailNumber)){
            ProductSerial::create([
               'product_name' => $product->product_name,
               'serial_no' => $this->serialNumber,
               'status' => $this->status,  
               'main_product_id' => $product->id,  
               'product_type' => 'fresh', 
           ]);

           $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Product Serial added successfully!']);
           $this->resetForm();
           $this->showModal = ""; 
        }else{
            $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Duplicate entry check the serial number!']);
        }
    }

    public function edit($id)
    {
        $this->isEdit = true; 

        $productserial = ProductSerial::findOrFail($id);
        $this->distributor_id = $productserial->distibuter;
        $this->status = $productserial->status;
        $this->expireMonth = $productserial->expire_month;
        $this->serialNumber = $productserial->serial_no;
        $this->oldserialNumber = $productserial->serial_no;
        $this->dateOfInvoice = $productserial->date_of_invoice;
        $this->product_id =  $productserial->main_product_id;
        $this->productserial_id = $productserial->id;

        $this->showModal = true;
    }

    public function update()
    {
        $this->validate();
        $product = Product::find($this->product_id);
        $receipt = ProductSerial::findOrFail($this->productserial_id);
        
        $receipt->update([
           'product_name' => $product->product_name,
            'serial_no' => $this->serialNumber,
            'status' => $this->status,  
            'main_product_id' => $product->id,
        ]);

        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Product Serial updated successfully!']);
        $this->resetForm();
        $this->showModal = false; 
    }

    public function confirmDelete($id)
    {
        $this->productserial_id = $id;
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
        ProductSerial::destroy($this->productserial_id);
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Product Serial deleted successfully!']);
        $this->confirmingDelete = false; 
    }


    private function resetForm()
    {
        $this->distributor_id = "";
        $this->status = "";
        $this->expireMonth = "";
        $this->serialNumber = "";
        $this->dateOfInvoice ="";
        $this->product_id = "";
        $this->resetErrorBag();
    }

    

   

}
