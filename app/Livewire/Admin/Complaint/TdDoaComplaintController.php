<?php

namespace App\Livewire\Admin\Complaint;

use App\Models\Complaint;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class TdDoaComplaintController extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    #[Layout('components.layouts.adminapp')]
    public function render()
    {
        $complaints =Complaint::where('condition','td')->orWhere('condition', 'doa')->paginate(10);
        return view('livewire.admin.complaint.tddoacomplaintcontroller',compact('complaints'));
    }
}
