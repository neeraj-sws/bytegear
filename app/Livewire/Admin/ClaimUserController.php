<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class ClaimUserController extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        $userclaims = User::orderBy('created_at', 'desc')->where(['is_profile' => 1, 'is_claim_user' => 1])->paginate(10);
        return view('livewire.admin.claim_user', compact('userclaims'));
    }
}
