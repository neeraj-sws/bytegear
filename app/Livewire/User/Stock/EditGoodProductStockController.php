<?php

namespace App\Livewire\User\Stock;

use App\Models\{GoodProduct, GoodProductChallan, GoodProductChallanSerial, Product, ProductStock, ProductStockChallan, ProductStockChallanSerial, ServiceCenter};
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

class EditGoodProductStockController extends Component
{
    public $stoa_date,$vertical_mobile,$remark,$date, $serviceCenter,$product_id,$materialCode,$stockWithSerailNumber,$stockWithOutSerailNumber,$unknownSerialQty,$productStock_id,$plant="Indore Hub",$productStockChallan_id,$time,$goodProducts;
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
        $this->productStock_id = base64_decode($id);
        if(base64_decode($view) == 1){
            $this->viewData = true;
        }
    }

    public function render()
    {
        $this->goodProducts = GoodProduct::with('ProductChallan.Product')->where('id',$this->productStock_id)->first();
        $this->date =$this->goodProducts->date;
        $this->serviceCenter =$this->goodProducts->serviceCenter;
        $this->remark =$this->goodProducts->remark;
        // echo "<pre>"; print_r($this->goodProducts->toArray()); die;
        $this->services = ServiceCenter::find(Auth::guard('web')->user()->id);
        return view('livewire.user.stock.editdefectiveproductstock');
    }

    public function addProduct()
    {

        $this->products = Product::with([
            'serialNumber' => function ($query) {
                $query->where('user_id', Auth::guard('web')->user()->id);
                $query->where('user_type', 1);
                $query->where('is_defective', 0);
            },
            'scProduct'
        ])
            ->whereHas('scProduct', function ($query) {
                $query->where('user_id', Auth::guard('web')->user()->id);
            })->get();

            // echo "<pre>"; print_r($this->products->toArray()); die;
        $this->isEdit = false; 
        $this->showModal = true;
    }

    public function selectData($id)
    {
        $goodProductChallan = GoodProductChallan::where('time',$this->time)->where('product_id',$id)->first();
        $productSerialIds = $goodProductChallan ?  array_column($goodProductChallan->serialNumber->toArray(), 'product_serial_id') : [];
     
        $product = Product::with([
            'serialNumber' => function ($query) use($productSerialIds){
                $query->where('user_id', Auth::guard('web')->user()->id);
                $query->where('user_type', 1);
                $query->where('is_defective', 0);
                $query->whereNotIn('id',$productSerialIds);
            },
            'scProduct' => function($query){
                $query->where('user_id', Auth::guard('web')->user()->id);
            }
        ])->find($id);
        // echo "<pre>"; print_r($productSerialIds); die;
        $this->materialCode = $product?->hsn_number;
        $this->stockWithSerailNumber = $product?->serialNumber->count() ?? 0;
        $this->stockWithOutSerailNumber = $product?->serialNumber ?? 0;
        $this->productSerialNumber = $product?->serialNumber;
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
        // if(empty($this->productStock_id)){
        //     $emp = GoodProduct::create([
        //         'status' => 0,
        //     ]);
        //     $id =  $emp->id;
        // }else{
        //     $id = $this->productStock_id;
        // }
        $product =  Product::find($this->product_id);
        $totalQty = $serialcount+$withoutSerialcount;
        $calculationTax =  CalculateGstAmount($totalQty,$product->price,$product->tex);
        $productStockChallan = GoodProductChallan::create([
            'product_id' => $this->product_id,
            'quantity' => $serialcount,
            'unknown_serial_qty' => $withoutSerialcount,
            'model_num' => $product->model_num,
            'tax' => $product->tex,
            'price' => $product->price,
            'hsn_number' => $product->hsn_number,
            'sub_total'=>$calculationTax['subTotal'],
            'total'=>$calculationTax['totalPrice'],
            'good_product_id' => $this->productStock_id,
        ]);

        foreach($this->serailNumber as $stockSerial){
            GoodProductChallanSerial::create([
                'good_product_challan_id' => $productStockChallan->id,
                'product_serial_id' => $stockSerial,
            ]);
        }
        $this->resetModelForm();
        $this->showModal = false; 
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
        GoodProductChallan::destroy($this->productStockChallan_id);
        GoodProductChallanSerial::where('good_product_challan_id', $this->productStockChallan_id)->delete();
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Receipt deleted successfully!']);
    }

    public function store()
    {
          $this->validate();
        
          $goodProductStockChallans = GoodProductChallan::where('time', $this->time)->get();
        // echo "<pre>"; print_r($goodProductStockChallans->toArray()); die;
          $sumOfSubTotal = $goodProductStockChallans->sum('sub_total');
          $sumOfTotal = $goodProductStockChallans->sum('total');

        $productStock =  GoodProduct::find($this->productStock_id);
        $productStock->update([
            'remark' => $this->remark,
            'plant' => $this->plant,
            'serviceCenter' => $this->serviceCenter,
            'date' => $this->date,
            'status' => 0,
            'sub_total' => $sumOfSubTotal,
            'total' => round($sumOfTotal),
        ]);

        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Good Product Stock Added Successfully.']);
        $this->resetForm();
        return redirect(route('goodproductstock'));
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