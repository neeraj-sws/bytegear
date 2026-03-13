<?php

namespace App\Livewire\Erp;

use App\Models\Customer;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class ClaimUserController extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    #[Layout('components.layouts.erp')]
    public function render()
    {
        $userclaims = Customer::with('cityName','stateName')->orderBy('created_at', 'desc')->where(['is_profile' => 1, 'is_claim_user' => 1])->paginate(10);
        return view('livewire.erp.claim_user', compact('userclaims'));
    }
}
