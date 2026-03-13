<?php

namespace App\Livewire\Erp;

use App\Models\Claim;
use App\Models\Distributor;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class ClaimController extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public $distributer;
    public $user;
    public $user_id;
    public $distributor_id;

    #[Layout('components.layouts.erp')]
    public function render()
    {
        $query = Claim::with('distributor', 'scheme', 'user')
            ->orderBy('created_at', 'desc');

        if ($this->user && $this->user_id != '' ) {
            $query->where('generated_by', $this->user_id);
        }
        if ($this->distributor_id && $this->distributor_id != '') {
            $query->where('distributor_id', $this->distributor_id);
        }

        $this->distributer = Distributor::with('claim')
            ->orderBy('created_at', 'desc')
            ->get()
            ->pluck('full_name','id')
            ->filter();

        $this->user = Claim::with('user')
            ->orderBy('created_at', 'desc')
            ->get()
            ->pluck('user.full_name','user.id')->filter();

        $claims = $query->paginate(10);
        return view('livewire.erp.claim', compact('claims'));
    }

    public function clear(){
        $this->user_id='';
        $this->distributor_id='';
    }
    
    public function detail($id)
    {
        return redirect()->route('erp.claim_add', ['id' => $id]);
    }
}
