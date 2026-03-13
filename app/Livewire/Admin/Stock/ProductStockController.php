<?php

namespace App\Livewire\Admin\Stock;

use App\Models\{AdminStock,Product,ProductSerial,ProductStock};
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class ProductStockController extends Component
{
    protected $paginationTheme = 'bootstrap';
    use WithPagination;
    public $editId,$serailNumber =[],$showModal= false;
    public $isEdit = false, $isAdd = false;
    public $tranjectId,$dateOfDispach,$billNoDispach,$currierName,$productstock_id,$image_id,$uploadedImageId,$uniqueId;

    #[Layout('components.layouts.adminapp')]
    public function render()
    {
        $productstocks = ProductStock::with('ProductChallan')->orderBy('created_at', 'desc')->paginate(10);
        return view('livewire.admin.stock.productstock',compact('productstocks'));
    }

    public function create($id)
    {
       $this->productstock_id = $id;
        $this->resetErrorBag();
        $this->isEdit = false; 
        $this->showModal = true; 
    }

    public function store()
    {

        $emp = ProductStock::find($this->productstock_id);
        $emp->update([
            'tranjectId' => $this->tranjectId,
            'dateOfDispach' => $this->dateOfDispach,
            'billNoDispach' => $this->billNoDispach,
            'currierName' => $this->currierName,
            'file_id' => $this->image_id,
            'status' => 1,
        ]);

        $serial_numbers = [];
        foreach ($emp->ProductChallan as $key => $product) {
            $ProductStockQty = Product::find($product->product_id);
            $serialcount = isset($product->serialNumber) ? count($product->serialNumber) : 0;
            $withoutSerialcount = $product->unknown_serial_qty ?? 0;

            if (count($product->serialNumber) > 0) {
                $serial_numbers[] = $product->serialNumber->pluck('product_serial_id')->toArray();
            }

            $ProductStockQty->update([
                'stock' => $ProductStockQty->stock - $serialcount,
                'unknown_serial_stock' => $ProductStockQty->unknown_serial_stock - $withoutSerialcount,
            ]);
            
            AdminStock::create([
                'product_id' => $product->product_id,
                'stock' => $serialcount,
                'without_serial_stock' => $withoutSerialcount,
                'status' => 'Out',
                'product_stock_id' => $emp->id,
            ]);
        }

        if (count($serial_numbers) > 0) {
            $serialNumber = call_user_func_array('array_merge', $serial_numbers);
            ProductSerial::whereIn('id', $serialNumber)->update([
                'user_id' => $emp->serviceCenter,
                'user_type' => 1,
            ]);
        }


        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Receipt added successfully!']);
        $this->resetForm();
        $this->showModal = false; 

    }

    #[On('imageUploaded')]
    public function handleImageUploaded($payload)
    {
        $this->uploadedImageId = $payload['imageId'];
        $this->uniqueId = $payload['uniqueId'];
        $uniq = $payload['uniqueId'];

        $this->$uniq = $this->uploadedImageId;
    }

    public function resetForm()
    {
        $this->tranjectId = '';
        $this->dateOfDispach='';
        $this->billNoDispach='';
        $this->currierName= '';
        $this->image_id= '';
        $this->resetErrorBag();
    }
}
