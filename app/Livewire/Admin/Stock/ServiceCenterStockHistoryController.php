<?php

namespace App\Livewire\Admin\Stock;

use App\Models\ServiceCenterStock;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class ServiceCenterStockHistoryController extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    #[Layout('components.layouts.adminapp')]
    public function render()
    {
        $serviceCenterStocks = ServiceCenterStock::with(['product','serviceCenter'])->orderBy('created_at', 'desc')->paginate(10);
        // echo "<pre>"; print_R($serviceCenterStocks->toArray()); die;
        return view('livewire.admin.stock.servicecenterstockhistory',compact('serviceCenterStocks'));
    }
}
