<?php

namespace App\Livewire\User\Stock;

use App\Models\{GoodProduct, GoodProductChallan, GoodProductChallanSerial, Product, ProductStock, ProductStockChallan, ProductStockChallanSerial, SCProduct, ServiceCenter};
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

class AddGoodProductStockController extends Component
{
    public $showModal = false;
    public  $isEdit,$products=[],$productSerialNumber = [],$productStockChallans=[],$services=[];
    public $plant="Indore Hub";
    public $materialCode,$stockWithSerailNumber,$stockWithOutSerailNumber,$serailNumber,$productStock_id,$product_id,$unknownSerialQty,$productStockChallan_id,$stoa_date,$vertical_mobile,$remark,$date,$serviceCenter,$time;

    protected $listeners = ['productstockdelete'];

    protected $rules = [
        'remark' => 'required|string',
        'plant' => 'required',
        'date' => 'required|date',
         'serviceCenter' => 'required',
        // 'selectedProducts' => 'required|array|min:1',
    ];

    public function mount($type,$editId = null)
    {
        // $this->dispatch('livewire:init');
       $this->time = time();
       $this->date = date('Y-m-d');
       
    }
 
    public function render()
    {
        $this->productStockChallans = GoodProductChallan::with('Product','serialNumber.serial')->where('time',$this->productStock_id)->get();
        // echo "<pre>"; print_r($this->productStockChallans->toArray()); die;
        $this->services = ServiceCenter::find(Auth::guard('web')->user()->id);
        return view('livewire.user.stock.addgoodproductstock');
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

        $serialcount = is_array($this->serailNumber) ? count($this->serailNumber) : 0;
        $withoutSerialcount = (int) ($this->unknownSerialQty ?? 0);
        $serviceCenterProduct = SCProduct::where('product_id',$this->product_id)->first();
                if(!empty($this->serailNumber) && $serviceCenterProduct->quantity <= 0){
                    return   $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => "You Don't have sufficient stock!"]);
                }else if(!empty($this->unknownSerialQty) && $serviceCenterProduct->without_serial_quantity <= 0){
                    return $this->dispatch('swal:toast', [
                        'type' => 'error',
                        'title' => '',
                        'message' => "Your Without Serial Number Stock is {$serviceCenterProduct->without_serial_quantity} !"
                    ]);
                    
                }
               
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
            // 'good_product_id' => $id,
            'time' => $this->time,
        ]);

        foreach($this->serailNumber as $stockSerial){
            GoodProductChallanSerial::create([
                'good_product_challan_id' => $productStockChallan->id,
                'product_serial_id' => $stockSerial,
            ]);
        }
        $this->productStock_id = $this->time;
        $this->resetModelForm();
        $this->showModal = false; 
    }

    
    private function resetModelForm()
    {
        // Reset form fields
        $this->product_id = '';
        $this->materialCode = '';
        $this->stockWithSerailNumber = [];
        $this->stockWithOutSerailNumber = 0;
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

        $productStock =  GoodProduct::create([
            'remark' => $this->remark,
            'plant' => $this->plant,
            'serviceCenter' => $this->serviceCenter,
            'date' => $this->date,
            'status' => 0,
            'sub_total' => $sumOfSubTotal,
            'total' => round($sumOfTotal),
        ]);
      
        foreach ($goodProductStockChallans as $challan) {
            $challan->update([
                'good_product_id' => $productStock->id,
            ]);
        }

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
