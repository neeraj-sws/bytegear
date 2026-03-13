<?php

namespace App\Livewire\Admin\Stock;

use App\Models\DefectiveProduct;
use App\Models\ServiceCenter;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use DB;

class ViewDefectiveProductStockController extends Component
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
        $this->goodProducts = DefectiveProduct::with('ProductChallan','ProductChallan.Product')->where('id',$this->goodProduct_id)->first();
        $this->date =$this->goodProducts->date;
        $this->serviceCenter =$this->goodProducts->serviceCenter;
        $this->remark =$this->goodProducts->remark;
        // echo "<pre>"; print_r($this->goodProducts->toArray()); die;
        $this->services = ServiceCenter::find(Auth::guard('web')->user()->id);
        // echo "<pre>"; print_r($this->goodProducts->toArray()); die;
        return view('livewire.admin.stock.viewdefectiveproductstock');
    }

}