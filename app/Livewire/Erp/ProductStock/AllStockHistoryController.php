<?php

namespace App\Livewire\Erp\ProductStock;

use App\Models\Admin;
use App\Models\Erp;
use App\Models\Jobcard;
use App\Models\Product;
use App\Models\ServiceCenter;
use App\Models\ServiceCenterStock;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class AllStockHistoryController extends Component
{
    public $search,$productType;
    public $activeState;
    public $activeCount;
    public $inactiveCount;
    public $servicenter_id;
    public $admin_id;
    public $erp_id;
    public $servicecenter;
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    #[Layout('components.layouts.erp')]
    public function render()
    { 
        // echo "<pre>";print_R($this->erp_id);die;
        $admins = Admin::get();
        $erps = Erp::get();
        $serviceCenters = ServiceCenter::get();
     
        $productstocks = Product::with('jobcardProductSerialNumber')
        ->withCount(['jobcardProductSerialNumber as fresh_count' => function ($query) {
            $query->where('is_fresh', 1);
        }])
        ->withCount(['jobcardProductSerialNumber as damage_count' => function ($query) {
            $query->where('is_damage', 1);
        }])
        ->when(!empty($this->search), function ($query) {
            $query->where('product_name', 'like', '%' . $this->search . '%');
        })
        ->when(!empty($this->servicecenter), function ($query) {
            $query->whereHas('jobcardProductSerialNumber', function ($query) {
            $query->where('servicecenter_id', $this->servicecenter);
            $query->where('is_servicecenter', 1);
        });
        })
        ->when(!empty($this->erp_id), function ($query) {
            $query->whereHas('jobcardProductSerialNumber', function ($query) {
            $query->where('is_erp', 1);
        });
        })
        ->whereHas('jobcardProductSerialNumber', function ($query) {
            $query->groupBy('product_id');
        })
        ->when(!empty($this->admin_id), function ($query) {
            $query->whereHas('jobcardProductSerialNumber', function ($query) {
            $query->where('is_admin', 1)->where('is_servicecenter',0)->where('is_erp',0)->where('is_customer',0);
        });
        })
        ->when(!empty($this->activeState), function ($query) {
            $query->whereHas('jobcardProductSerialNumber', function ($query) {
                // $query->where('is_erp', 1);
                if ($this->activeState == 1) {
                    $query->where('is_fresh', 1);
                } elseif ($this->activeState == 2) {
                    $query->where('is_damage', 1);
                }
            });
        })
        ->orderBy('created_at', 'desc')
        ->paginate(10);
    
        $freshProductCount = Product::when(!empty($this->search), function ($query) {
            $query->where('product_name', 'like', '%' . $this->search . '%');
        })->whereHas('jobcardProductSerialNumber', function ($query) {
            $query->where('is_fresh', 1);
            // $query->where('is_erp', 1);

            if($this->servicecenter){
                $query->where('servicecenter_id', $this->servicecenter);
                $query->where('is_servicecenter', 1);
            }

            if($this->erp_id){
                $query->where('is_erp', 1);
            }
            if($this->admin_id){
                // $query->where('is_admin', 1);
                $query->where('is_admin', 1)->where('is_servicecenter',0)->where('is_erp',0)->where('is_customer',0);
            }

        })->count();
        $DamagedProductCount = Product:: when(!empty($this->search), function ($query) {
            $query->where('product_name', 'like', '%' . $this->search . '%');
        })->whereHas('jobcardProductSerialNumber', function ($query) {
            $query->where('is_damage', 1);
            // $query->where('is_erp', 1);
            if($this->servicecenter){
                $query->where('servicecenter_id', $this->servicecenter);
                $query->where('is_servicecenter', 1);
            }

            if($this->erp_id){
                $query->where('is_erp', 1);
            }
            if($this->admin_id){
                $query->where('is_admin', 1)->where('is_servicecenter',0)->where('is_erp',0)->where('is_customer',0);
            }

        })->count();

        $this->activeCount = $freshProductCount;
        $this->inactiveCount = $DamagedProductCount;
       
        return view('livewire.erp.product_stock.allproductstock',compact('productstocks','admins','erps','serviceCenters'));
    }
    
    public function resetFilter()
    {
        $this->search = '';
        $this->activeState = '';
        $this->admin_id = '';
        $this->erp_id = '';
        $this->servicecenter = '';
    }
}
