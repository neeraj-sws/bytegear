<?php

namespace App\Livewire\User\Stock;

use App\Models\{DefectiveProduct, DefectiveProductChallan, DefectiveProductChallanSerial, GoodProduct, Product, SCProduct, ServiceCenter, ServiceCenterStock};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;

class AddDefectiveProductStockController extends Component
{
    public $showModal = false,$isEdit=false;
    public $products =[],$productSerialNumber=[];
    public $plant="Indore Hub";
    public $materialCode,$stockWithSerailNumber,$stockWithOutSerailNumber,$serailNumber,$product_id,$productStock_id,$unknownSerialQty,$stoa_date,$vertical_mobile,$remark,$serviceCenter,$date,$services,$time,$productStockChallan_id;

    protected $listeners = ['productstockdelete'];

    public function mount($type,$editId = null)
    {
       $this->time = time();
       $this->date = date('Y-m-d');
       
    }

    protected $rules = [
         'remark' => 'required|string',
        'plant' => 'required',
        'date' => 'required|date',
         'serviceCenter' => 'required',
    ];

    public function render()
    {
        $productStockChallans = DefectiveProductChallan::with('Product','serialNumber.serial')->where('time',$this->productStock_id)->orderby('id', 'DESC')->get();
        // echo "<pre>"; print_r($productStockChallans->toArray()); die;
        $this->services = ServiceCenter::find(Auth::guard('web')->user()->id);
        return view('livewire.user.stock.adddefectiveproductstock',compact('productStockChallans'));
    }

    public function addProduct()
    {
        $this->products = Product::with([
            'serialNumber' => function ($query) {
                $query->where('user_id', Auth::guard('web')->user()->id);
                $query->where('user_type', 1);
                $query->where('is_defective', 1);
            },
            'scProduct'
        ])
            ->whereHas('scProduct', function ($query) {
                $query->where('user_id', Auth::guard('web')->user()->id);
            })->get();

        $this->isEdit = false; 
        $this->showModal = true;
    }

    public function selectData($id)
    {

        $goodProductChallan = DefectiveProductChallan::where('time',$this->time)->where('product_id',$id)->first();
        $productSerialIds = $goodProductChallan ?  array_column($goodProductChallan->serialNumber->toArray(), 'product_serial_id') : [];
     

        $product = Product::with([
            'serialNumber' => function ($query) use ($productSerialIds) {
                $query->where('user_id', Auth::guard('web')->user()->id)
                      ->where('user_type', 1)
                      ->where('is_defective', 1)
                      ->whereNotIn('id', $productSerialIds);
            },
            'scProduct'
        ])
        ->whereHas('scProduct', function ($query) use ($goodProductChallan) {
            $query->where('user_id', Auth::guard('web')->user()->id);
        })->first();
        
        
            // echo "<pre>"; print_R($product->toArray()); die;
        $this->materialCode = $product->hsn_number;
        $this->stockWithSerailNumber = $product->serialNumber->count() ?? 0;
        $this->stockWithOutSerailNumber = 
        isset($goodProductChallan->unknown_serial_qty) && isset($product->scProduct->defective_qty) 
        ? max($product->scProduct->defective_qty - $goodProductChallan->unknown_serial_qty, 0) 
        : ($product->scProduct->defective_qty ?? 0);
    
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
        $serviceCenterProduct = SCProduct::where('product_id',$this->product_id)->first();

        $goodProductChallan = DefectiveProductChallan::where('time',$this->time)->where('product_id',$this->product_id)->first();
        $stockOfUnknownSerialNumber =  isset($goodProductChallan->unknown_serial_qty) && isset($serviceCenterProduct->defective_qty) ? max($serviceCenterProduct->defective_qty - $goodProductChallan->unknown_serial_qty, 0) : ($serviceCenterProduct->defective_qty ?? 0);
        $serialcount = is_array($this->serailNumber) ? count($this->serailNumber) : 0;
        $withoutSerialcount = (int)  ($this->unknownSerialQty ?? 0);

      
        if(!empty($this->serailNumber) && $serviceCenterProduct->quantity <= 0){
            return   $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => "You Don't have sufficient stock!"]);
        }else if(!empty($this->unknownSerialQty) && $this->unknownSerialQty > $stockOfUnknownSerialNumber ){
            return $this->dispatch('swal:toast', [
                'type' => 'error',
                'title' => '',
                'message' => "Your Without Serial Number Stock is {$stockOfUnknownSerialNumber} !"
            ]);
            
        }

        $product =  Product::find($this->product_id);
        $totalQty = $serialcount+$withoutSerialcount;
        $calculationTax =  CalculateGstAmount($totalQty,$product->price,$product->tex);
        
        $productStockChallan = DefectiveProductChallan::create([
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
        if (is_array($this->serailNumber)) {
            foreach ($this->serailNumber as $stockSerial) {
                DefectiveProductChallanSerial::create([
                    'defective_product_challan_id' => $productStockChallan->id,
                    'product_serial_id' => $stockSerial,
                ]);
            }
        }
        
    
        // $sc_product = SCProduct::updateOrCreate(
        //     ['product_id' => $this->product_id],
        //     [
        //         'defective_qty' => DB::raw('COALESCE(defective_qty, 0) - ' . $withoutSerialcount+$serialcount),
        //         'user_id' => Auth::guard('web')->user()->id,
        //     ]
        // );

        ServiceCenterStock::create([
            'product_id' => $this->product_id,
            'stock' => $withoutSerialcount+$serialcount,
            'status' => 'Frash',
            'store_status' => 'OUT',
        ]);


        $this->productStock_id = $this->time;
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

    public function store()
    {
          $this->validate();
        

          $goodProductStockChallans = DefectiveProductChallan::where('time', $this->time)->get();
          $sumOfSubTotal = $goodProductStockChallans->sum('sub_total');
          $sumOfTotal = $goodProductStockChallans->sum('total');
        
          $productStock =  DefectiveProduct::create([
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
                'good_products_id' => $productStock->id,
            ]);
        }

        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Defective Product Stock Added Successfully.']);
        $this->resetForm();
         return redirect(route('defective-product')); 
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
        DefectiveProductChallan::destroy($this->productStockChallan_id);
        DefectiveProductChallanSerial::where('defective_product_challan_id', $this->productStockChallan_id)->delete();
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Receipt deleted successfully!']);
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
