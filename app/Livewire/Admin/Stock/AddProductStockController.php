<?php

namespace App\Livewire\Admin\Stock;

use App\Models\{Product, ProductStock, ProductStockChallan, ProductStockChallanSerial, ServiceCenter};
use Livewire\Attributes\Layout;
use Livewire\Component;

class AddProductStockController extends Component
{
    public $stoa_date,$vertical_mobile,$remark,$date, $serviceCenter,$product_id,$materialCode,$stockWithSerailNumber,$stockWithOutSerailNumber,$unknownSerialQty,$productStock_id,$plant="Indore Hub",$productStockChallan_id,$time;
    public $selectedProducts = [], $selectedSerialNumbers = [], $allocatedQty = [] ,$productStockChallans=[],$services = [],$serailNumber =[],$productSerialNumber=[],$products = [];
    public $showModal=false,$isEdit=false;
    
    protected $listeners = ['productstockdelete'];

    protected $rules = [
        'remark' => 'required|string',
        'date' => 'required|date',
         'serviceCenter' => 'required',
    ];

    public function mount($type,$editId = null)
    {
        $this->dispatch('livewire:init');
       $this->time = time();
       
    }

    #[Layout('components.layouts.adminapp')]
    public function render()
    {
        $this->productStockChallans = ProductStockChallan::with('Product','serialNumber.serial')->where('time',$this->productStock_id)->get();
        // echo "<pre>"; print_r($this->productStockChallans->toArray()); die;
        $this->services = ServiceCenter::get();
        $this->date = date('Y-m-d');
        //  echo "<pre>"; print_r($this->productStockChallans); die;
        return view('livewire.admin.stock.addproductstock');
    }

    public function addProduct()
    {
        $this->products = Product::with(['serialNumber' => function ($query) {
            $query->where('user_id', 0);
            $query->where('user_type', 0);
        }])->get();
        // echo "<pre>"; print_r($this->products->toArray()); die;
        $this->isEdit = false; 
        $this->showModal = true;
    }

    // public function removeProduct($index)
    // {
    //     if($index != 0){
    //         unset($this->productstocks[$index]);  
    //         $this->productstocks = array_values($this->productstocks); 
    //     }else{
    //         $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Row one can not be deleted.']); 
    //     }
    // }

    public function selectData($id)
    {
        $product= Product::with(['serialNumber' => function ($query) { 
            $query->where('user_id', 0);
            $query->where('user_type', 0);
        }])->find($id);
        $this->materialCode = $product->hsn_number;
        $this->stockWithSerailNumber = $product->getCountOfSerialNumbers() ?? 0;
        $this->stockWithOutSerailNumber = $product->unknown_serial_stock ?? 0;
        $this->productSerialNumber = $product->serialNumber;
    }

    public function storeStockChallan()
    {
        $this->validate([
            'product_id' => 'required',
            'serailNumber' => 'nullable|array',
            'serailNumber.*' => 'integer',
            'unknownSerialQty' => 'nullable|numeric',
        ]);

        if (empty($this->serailNumber) && empty($this->unknownSerialQty)) {
            return   $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => "You can't leave both 'Unknown Serial Qty' and 'Serial Number' empty!"]);
        }
        
        $serialcount = isset($this->serailNumber) ? count($this->serailNumber) : 0;
        $withoutSerialcount =$this->unknownSerialQty ?? 0;
        // echo "<pre>"; print_r($this->unknownSerialQty ?? 0); die;

        $product =  Product::find($this->product_id);
        $totalQty = $serialcount+$withoutSerialcount;
        $calculationTax =  CalculateGstAmount($totalQty,$product->price,$product->tex);
        $productStockChallan = ProductStockChallan::create([
            'product_id' => $this->product_id,
            'quantity' => $serialcount,
            'unknown_serial_qty' => $withoutSerialcount,
            // 'product_stock_id' => $id,
            'model_num' => $product->model_num,
            'tax' => $product->tex,
            'price' => $product->price,
            'hsn_number' => $product->hsn_number,
            'sub_total'=>$calculationTax['subTotal'],
            'total'=>$calculationTax['totalPrice'],
            'time'=>$this->time,
        ]);

        foreach($this->serailNumber as $stockSerial){
            ProductStockChallanSerial::create([
                'product_stock_challan_id' => $productStockChallan->id,
                'product_serial_id' => $stockSerial,
            ]);
        }
        $this->dispatch('swal:toast',['type' => 'success','title'=>'','message'=>'Item Add Successfully!']);
        $this->productStock_id = $this->time;
        $this->resetModelForm();
        $this->showModal = false; 
    }

    public function confirmDelete($id)
    {
        $this->productStockChallan_id = $id;

        $this->dispatch('swal:confirm', [
            'title' => 'Are you sure?',
            'text' => 'This action cannot be undone.',
            'icon' => 'warning',
            'showCancelButton' => true,
            'confirmButtonText' => 'Yes, delete it!',
            'cancelButtonText' => 'Cancel',
            'action'=>'productstockdelete'
        ]);
        
    }

    public function productstockdelete()
    {
        ProductStockChallan::destroy($this->productStockChallan_id);
        ProductStockChallanSerial::where('product_stock_challan_id', $this->productStockChallan_id)->delete();
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Receipt deleted successfully!']);
    }

    private function resetModelForm()
    {
        // Reset form fields
        $this->product_id = '';
        $this->materialCode = '';
        $this->stockWithSerailNumber = '';
        $this->stockWithOutSerailNumber = '';
        $this->serailNumber = [];
        $this->unknownSerialQty = 0;

        $this->resetErrorBag();
    }

    
    public function store()
    {
          $this->validate();

        $productStockChallans = ProductStockChallan::where('time', $this->time)->get();

        $sumOfSubTotal = $productStockChallans->sum('sub_total');
        $sumOfTotal = $productStockChallans->sum('total');

        $productStock =  ProductStock::create([
            'remark' => $this->remark,
            'plant' => $this->plant,
            'serviceCenter' => $this->serviceCenter,
            'date' => $this->date,
            'status' => 0,
            'sub_total' => $sumOfSubTotal,
            'total' => round($sumOfTotal),
        ]);

        foreach ($productStockChallans as $challan) {
            $challan->update([
                'product_stock_id' => $productStock->id,
            ]);
        }

        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Stock Added Successfully.']);
        $this->resetForm();
        return redirect(route('admin.productstock'));
    }
    private function resetForm()
    {
        $this->stoa_date = "";
        $this->vertical_mobile = "";
        $this->remark = "";
        $this->plant = "";
        $this->serviceCenter = "";
        $this->date = "";
        $this->resetErrorBag();
    }
}
