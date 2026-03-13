<?php

namespace App\Livewire\Admin\Stock;

use App\Models\{Product, ProductStock, ProductStockChallan, ProductStockChallanSerial, ServiceCenter};
use Livewire\Attributes\Layout;
use Livewire\Component;

class EditProductStockController extends Component
{
    public $stoa_date,$vertical_mobile,$remark,$date, $serviceCenter,$product_id,$materialCode,$stockWithSerailNumber,$stockWithOutSerailNumber,$unknownSerialQty,$productStock_id,$plant="Indore Hub",$productStockChallan_id,$time;
    public $selectedProducts = [], $selectedSerialNumbers = [], $allocatedQty = [] ,$productStockChallans=[],$services = [],$serailNumber =[],$productSerialNumber=[],$products = [],$productstock;
    public $showModal=false,$isEdit=false,$viewData= false;
    
    protected $listeners = ['productstockdelete'];

    protected $rules = [
        'remark' => 'required|string',
        'plant' => 'required',
        'date' => 'required|date',
        // 'serviceCenter' => 'required',
        // 'selectedProducts' => 'required|array|min:1',
    ];

    public function mount($id,$view = null)
    {
        $this->dispatch('livewire:init');
        $this->productStock_id = $id;
        if($view == 1){
            $this->viewData = true;
        }
       
       
    }

    #[Layout('components.layouts.adminapp')]
    public function render()
    {
        $this->productstock =  ProductStock::with('ProductChallan')->find($this->productStock_id);
        // echo "<pre>"; print_r($this->productstock->toArray()); die;
        $this->stoa_date = $this->productstock->stoa_date;
        $this->vertical_mobile = $this->productstock->vertical_mobile;
        $this->remark = $this->productstock->remark;
        $this->plant = $this->productstock->plant;
        $this->date = $this->productstock->date;
        $this->serviceCenter = $this->productstock->serviceCenter;
        if ($this->productstock->ProductChallan) {
            $this->time = optional($this->productstock->ProductChallan->first())->time;
        } else {
            $this->time = optional($this->productstock->ProductChallan)->time;
        }
        $this->services = ServiceCenter::get();
        // echo "<pre>"; print_r($this->productstock->toArray()); die;
        return view('livewire.admin.stock.editproductstock');
    }

    public function addProduct()
    {
        $this->products = Product::with(['serialNumber' => function ($query) {
            $query->where('user_id', 0);
            $query->where('user_type', 0);
        }])->get();
        $this->isEdit = false; 
        $this->showModal = true;
    }

    public function removeProduct($index)
    {
        if($index != 0){
            unset($this->productstocks[$index]);  
            $this->productstocks = array_values($this->productstocks); 
        }else{
            $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Row one can not be deleted.']); 
        }
    }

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
        if(empty($this->productStock_id)){
            $emp = ProductStock::create([
                'status' => 0,
            ]);
            $id =  $emp->id;
        }else{
            $id = $this->productStock_id;
        }
        
        $product =  Product::find($this->product_id);
        $totalQty = $serialcount+$withoutSerialcount;
        $calculationTax =  CalculateGstAmount($totalQty,$product->price,$product->tex);

        $productStockChallan = ProductStockChallan::create([
            'product_id' => $this->product_id,
            'quantity' => $serialcount,
            'unknown_serial_qty' => $withoutSerialcount,
            'product_stock_id' => $id,
            'model_num' => $product->model_num,
            'tax' => $product->tex,
            'price' => $product->price,
            'hsn_number' => $product->hsn_number,
            'sub_total'=>$calculationTax['subTotal'],
            'total'=>$calculationTax['totalPrice'],
            'time' => $this->time,
        ]);

        foreach($this->serailNumber as $stockSerial){
            ProductStockChallanSerial::create([
                'product_stock_challan_id' => $productStockChallan->id,
                'product_serial_id' => $stockSerial,
            ]);
        }
        $this->productStock_id = $id;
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
        $this->serailNumber = '';
        $this->unknownSerialQty = 0;

        $this->resetErrorBag();
    }

    
    public function store()
    {
          $this->validate();
          $productstock =  ProductStock::findOrFail($this->productStock_id);
          $productStockChallans = ProductStockChallan::where('product_stock_id', $this->productStock_id)->get();
          $sumOfSubTotal = $productStockChallans->sum('sub_total');
        $sumOfTotal = $productStockChallans->sum('total');
        
        $productstock->update([
            'stoa_date' => $this->stoa_date,
            'vertical_mobile' => $this->vertical_mobile,
            'remark' => $this->remark,
            'plant' => $this->plant,
            'serviceCenter' => $this->serviceCenter,
            'date' => $this->date,
            'sub_total' => $sumOfSubTotal,
            'total' => round($sumOfTotal),
        ]);
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Stock Updated Successfully.']);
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
