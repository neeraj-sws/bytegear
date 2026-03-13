<?php

namespace App\Livewire\User\Stock;

use App\Models\Product;
use App\Models\ProductStock;
use App\Models\ProductStockChallan;
use App\Models\SCProduct;
use App\Models\ServiceCenterStock;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class ProductStockController extends Component
{
    protected $paginationTheme = 'bootstrap';
    use WithPagination;
    public $showModal= false, $isEdit = false, $isAdd = false;
    public $productstock_id,$tranjectId,$dateOfDispach,$billNoDispach,$currierName,$file_id,$imageExtension;
 
    public function render()
    {
        $productstocks = ProductStock::where('serviceCenter', Auth::guard('web')->user()->id)->where('status', '!=', 0)->orderBy('id', 'desc')->paginate(10);
        return view('livewire.user.stock.productstock',compact('productstocks'));
    }

    public function status($status,$id)
    {
        if ($status == 2) {    
            
            $ServiceCenterproducts = ProductStockChallan::where('product_stock_id', $id)->get();
            // echo "<pre>"; print_r($ServiceCenterproducts->toArray()); die;
            // echo "<pre>";
            // print_r($ServiceCenterproducts->toArray());
            // die;
            foreach ($ServiceCenterproducts as $ServiceCenterproduct) {

                ServiceCenterStock::create([
                    'product_id' => $ServiceCenterproduct->product_id,
                    'stock' => $ServiceCenterproduct->quantity,
                    'without_serial_stock' => $ServiceCenterproduct->unknown_serial_qty,
                    'product_stock_id' => $ServiceCenterproduct->id,
                    'status' => 'Fresh',
                    'service_senter_id' => Auth::guard('web')->user()->id,
                ]);

                $sc_product = SCProduct::updateOrCreate(
                    ['product_id' => $ServiceCenterproduct->product_id],
                    [
                        'quantity' => DB::raw('COALESCE(quantity, 0) + ' . $ServiceCenterproduct->quantity),
                        'without_serial_quantity' => DB::raw('COALESCE(without_serial_quantity, 0) + ' . $ServiceCenterproduct->unknown_serial_qty),
                        'user_id' => Auth::guard('web')->user()->id,
                    ]
                );
            }
        }

        ProductStock::find($id)->update([
            'status' => $status,
        ]);

        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Product stock accept successfully!']);
    }

    public function create($id)
    {
        $this->productstock_id = $id;
        $prodcutstock = ProductStock::with('Image')->find($this->productstock_id);
        // echo "<pre>"; print_r($prodcutstock->toArray()); die;
        $this->tranjectId = $prodcutstock->tranjectId;
        $this->dateOfDispach = $prodcutstock->dateOfDispach;
        $this->billNoDispach = $prodcutstock->billNoDispach;
        $this->currierName = $prodcutstock->currierName;
        $this->file_id = $prodcutstock->image->file;
        $this->imageExtension = $prodcutstock->image->ext;
        $this->resetErrorBag();
        $this->isEdit = false; 
        $this->showModal = true; 
    }
}
