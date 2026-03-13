<?php

namespace App\Livewire\Admin\Stock;

use App\Models\AdminStock;
use App\Models\DefectiveProduct;
use App\Models\DefectiveProductChallan;
use App\Models\GoodProduct;
use App\Models\Product;
use App\Models\ProductStockChallan;
use App\Models\SCProduct;
use App\Models\ServiceCenterStock;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class DefectiveProductStockController extends Component
{
    protected $paginationTheme = 'bootstrap';
    use WithPagination;

    #[Layout('components.layouts.adminapp')]
    public function render()
    {
        $defectiveproducts = DefectiveProduct::where('status', '!=', 0)->orderBy('created_at', 'desc')->paginate(10);
        // echo "<pre>"; print_r($defectiveproducts->toArray()); die;
        return view('livewire.admin.stock.defectiveproductstock', compact('defectiveproducts'));
    }


    public function status($status, $id)
    {

        if ($status == 2) {
            $ServiceCenterproducts =   DefectiveProductChallan::where('good_products_id', $id)->get();
            foreach ($ServiceCenterproducts as $ServiceCenterproduct) {

                AdminStock::create([
                    'product_id' => $ServiceCenterproduct->product_id,
                    'stock' => $ServiceCenterproduct->quantity,
                    'status' => 'In',
                ]);

                $product =  Product::find($ServiceCenterproduct->product_id);
                $product->update([
                    'stock' => $product->stock + $ServiceCenterproduct->quantity,
                ]);
            }
        }


        if ($status == 3) {

            $ServiceCenterproducts =   ProductStockChallan::where('product_stock_id', $id)->get();
            foreach ($ServiceCenterproducts as $ServiceCenterproduct) {

                ServiceCenterStock::create([
                    'product_id' => $ServiceCenterproduct->product_id,
                    'stock' => $ServiceCenterproduct->quantity,
                    'status' => 'Defective',
                    'store_status' => 'IN',
                ]);

                $sc_product = SCProduct::updateOrCreate(
                    ['product_id' => $ServiceCenterproduct->product_id],
                    [
                        'defective_qty' => \DB::raw('COALESCE(defective_qty, 0) + (' . ($ServiceCenterproduct->quantity + $ServiceCenterproduct->unknown_serial_qty) . ')'),
                    ]
                );
                
            }
        }

        DefectiveProduct::find($id)->update([
            'status' => $status,
        ]);

        return response()->json(['success' => 1, 'message' => 'Product Stock status change successfully.']);
    }
}
