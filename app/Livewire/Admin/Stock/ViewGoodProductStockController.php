<?php

namespace App\Livewire\Admin\Stock;

use App\Models\AdminStock;
use App\Models\GoodProduct;
use App\Models\GoodProductChallan;
use App\Models\Product;
use App\Models\ProductStockChallan;
use App\Models\SCProduct;
use App\Models\ServiceCenter;
use App\Models\ServiceCenterStock;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use DB;

class ViewGoodProductStockController extends Component
{
    protected $paginationTheme = 'bootstrap';
    use WithPagination;

    public $goodProduct_id,$goodProducts,$date,$serviceCenter,$remark,$services;
    public $products = [];
    public $plant="Indore Hub";
    public $showModal=false,$isEdit=false,$viewData= false;

    public function mount($id)
    {
       
        $this->goodProduct_id = base64_decode($id);
    }


    #[Layout('components.layouts.adminapp')]
    public function render()
    {
        $this->goodProducts = GoodProduct::with('ProductChallan.Product')->where('id',$this->goodProduct_id)->first();
        $this->date =$this->goodProducts->date;
        $this->serviceCenter =$this->goodProducts->serviceCenter;
        $this->remark =$this->goodProducts->remark;
        $this->services = ServiceCenter::find($this->goodProducts->serviceCenter);
        // echo "<pre>"; print_r($this->goodProducts->toArray()); die;
        return view('livewire.admin.stock.viewgoodproductstock');
    }

}