<?php

namespace App\Livewire\Erp;

use App\Models\ImportLog;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class ImportLogController extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    #[Layout('components.layouts.erp')]
    public function render()
    {
        $items = ImportLog::orderBy('created_at', 'desc')->paginate(10);
        return view('livewire.erp.importlog', compact('items'));
    }
}
