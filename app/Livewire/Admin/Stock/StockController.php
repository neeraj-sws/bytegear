<?php

namespace App\Livewire\Admin\Stock;

use App\Models\SCProduct;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class StockController extends Component
{
    protected $paginationTheme = 'bootstrap';
    use WithPagination;

    #[Layout('components.layouts.adminapp')]
    public function render()
    {
        $scproducts = SCProduct::with('user','product')->orderBy('created_at', 'desc')->paginate(10);
        return view('livewire.admin.stock.stock-controller',compact('scproducts'));
    }
}
