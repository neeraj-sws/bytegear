<?php

namespace App\Livewire\Admin\ProductStock;

use App\Models\Jobcard;
use App\Models\Product;
use App\Models\ServiceCenterStock;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class JobcardStockHistoryController extends Component
{
    public $search,$productType;

    public $activeState;
    public $activeCount;
    public $inactiveCount;

    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    #[Layout('components.layouts.adminapp')]
    public function render()
    {
      
            $productstocks = Product::with('adminJobcardProductStocks')
            ->withCount(['adminJobcardProductStocks as fresh_count' => function ($query) {
                // $query->where('is_fresh', 1);
            }])
            ->withCount(['adminJobcardProductStocks as damage_count' => function ($query) {
                // $query->where('is_damage', 1);
            }])
            ->when(!empty($this->search), function ($query) {
                $query->where('product_name', 'like', '%' . $this->search . '%');
            })
            ->whereHas('adminJobcardProductStocks', function ($query) {
                // $query->where('is_admin',1)->groupBy('product_id');
            })
            ->when(!empty($this->activeState), function ($query) {
                // $query->whereHas('adminJobcardProductStocks', function ($query) {
                //     if ($this->activeState == 1) {
                //         $query->where('is_fresh', 1);
                //     } elseif ($this->activeState == 2) {
                //         $query->where('is_damage', 1);
                //     }
                // });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

            $freshProductCount = Product::when(!empty($this->search), function ($query) {
                $query->where('product_name', 'like', '%' . $this->search . '%');
            })->whereHas('adminJobcardProductStocks', function ($query) {
                $query->whereNot('fresh_product', 0);
            })->count();
            $DamagedProductCount = Product:: when(!empty($this->search), function ($query) {
                $query->where('product_name', 'like', '%' . $this->search . '%');
            })->whereHas('adminJobcardProductStocks', function ($query) {
                $query->whereNot('damage_product', 0);
                // $query->where('is_admin', 1);
            })->count();


    $this->activeCount = $freshProductCount;
    
    $this->inactiveCount = $DamagedProductCount;

    return view('livewire.admin.product_stock.jobcardstockhistory',compact('productstocks'));
    }

    public function resetFilter()
    {
        $this->search = '';
        $this->productType = '';
        $this->activeState = '';
    }

}
