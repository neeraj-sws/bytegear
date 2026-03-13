<?php

namespace App\Livewire\Admin\Stock;

use App\Models\AdminStock;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class StockHistoryController extends Component
{
    protected $paginationTheme = 'bootstrap';
    use WithPagination;
    
    #[Layout('components.layouts.adminapp')]
    public function render()
    {
        $adminstocks =  AdminStock::with('product')->orderBy('created_at', 'desc')->paginate(10);
        return view('livewire.admin.stock.stockhistory',compact('adminstocks'));
    }
}
