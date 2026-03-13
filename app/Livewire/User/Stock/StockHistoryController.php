<?php

namespace App\Livewire\User\Stock;

use App\Models\ServiceCenterStock;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class StockHistoryController extends Component
{
    protected $paginationTheme = 'bootstrap';
    use WithPagination;

 
    public function render()
    {
        $sericeCenterStocks = ServiceCenterStock::with(['product','serviceCenter'])->where('service_senter_id',Auth::guard('web')->user()->id)->paginate(10);
        return view('livewire.user.stock.stockhistory',compact('sericeCenterStocks'));
    }
}
