<?php

namespace App\Livewire\Admin\Stock;

use App\Models\AdminStock;
use App\Models\GoodProduct;
use App\Models\GoodProductChallan;
use App\Models\Product;
use App\Models\ProductStockChallan;
use App\Models\SCProduct;
use App\Models\ServiceCenterStock;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use DB;

class GoodProductStockController extends Component
{
    protected $paginationTheme = 'bootstrap';
    use WithPagination;

    #[Layout('components.layouts.adminapp')]
    public function render()
    {
        $goodProducts = GoodProduct::where('status','!=',0)->orderBy('created_at', 'desc')->paginate(10);
        return view('livewire.admin.stock.goodproductstock',compact('goodProducts'));
    }

    public function status($status,$id) 
        {

            if($status == 2){
                $ServiceCenterproducts =   GoodProductChallan::where('good_product_id',$id)->get();
                foreach($ServiceCenterproducts as $ServiceCenterproduct){

                    AdminStock::create([
                        'product_id' => $ServiceCenterproduct->product_id,
                        'stock' => ($ServiceCenterproduct->quantity+$ServiceCenterproduct->unknown_serial_qty),
                        'status' => 'In',
                    ]);

                    $product =  Product::find($ServiceCenterproduct->product_id);
                    $product->update([
                        'stock' => $product->stock + $ServiceCenterproduct->quantity,
                        'unknown_serial_stock' => $product->unknown_serial_stock + $ServiceCenterproduct->quantity,
                    ]);
                }
            }

        
            if($status == 3){

                  $ServiceCenterproducts =   GoodProductChallan::where('product_stock_id',$id)->get();
                  foreach($ServiceCenterproducts as $ServiceCenterproduct){

                        ServiceCenterStock::create([
                            'product_id' => $ServiceCenterproduct->product_id,
                            'stock' => $ServiceCenterproduct->quantity,
                            'status' => 'Frash',
                            'store_status' => 'IN',
                        ]);

                        $sc_product = SCProduct::updateOrCreate(
                            ['product_id' => $ServiceCenterproduct->product_id],
                            [
                                'quantity' => \DB::raw('COALESCE(quantity, 0) + ' . $ServiceCenterproduct->quantity), 
                                'unknown_serial_qty' => \DB::raw('COALESCE(unknown_serial_qty, 0) + ' . $ServiceCenterproduct->unknown_serial_qty   ), 
                            ]
                        );

                      
                  }


            }
           
            GoodProduct::find($id)->update([
                'status' => $status,
            ]);
        
            return response()->json(['success'=>1,'message'=>'Product Stock status change successfully.']);
        }
}
