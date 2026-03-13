<?php

namespace App\Livewire\Admin;

use App\Models\Claim;
use Livewire\Component;
use Livewire\WithPagination;

class ClaimController extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public function render()
    {
            $claims = Claim::with('distributor','scheme','user')->orderBy('created_at', 'desc')->paginate(10);
        return view('livewire.admin.claim',compact('claims'));
    }
}
