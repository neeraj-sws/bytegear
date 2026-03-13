<?php

namespace App\Livewire\Erp;

use App\Models\Complaint;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class ComplaintController extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    #[Layout('components.layouts.erp')]
    public function render()
    {
        $items = Complaint::orderBy('created_at', 'desc')->paginate(10);
        return view('livewire.erp.complaint', compact('items'));
    }
}
