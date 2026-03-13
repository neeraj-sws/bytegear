<?php

namespace App\Livewire\Erp;

use App\Models\{City, State};
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class CityController extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public $city_id, $city_name, $state_id;
    public $isEdit = false, $showModal = false, $confirmingDelete = false;
    protected $listeners = ['delete'];
    public $states = [];
    public $search = '';

    public function mount()
    {
        $this->states = State::where('status', 1)->pluck('id', 'state_title');
    }
    #[Layout('components.layouts.erp')]
    public function render()
    {
        $query = City::with('state');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('city_name', 'like', '%' . $this->search . '%')
                    ->orWhereHas('state', function ($subQ) {
                        $subQ->where('state_title', 'like', '%' . $this->search . '%');
                    });
            });
        }

        $items = $query->orderBy('id', 'DESC')->paginate(10);
        return view('livewire.erp.city', compact('items'));
    }

    protected $rules = [
        'city_name' => 'required',
        'state_id' => 'required',
    ];

    public function create()
    {
        $this->resetForm();
        $this->resetErrorBag();
        $this->showModal = true;
    }


    public function store()
    {
        $data = $this->validate();
        City::create($data);

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'City successfully created.']);
        $this->resetForm();
        $this->showModal = false;
    }


    public function edit($id)
    {
        $this->resetForm();
        $city = City::findOrFail($id);
        $this->fill($city->toArray());
        $this->city_id = $city->id;

        $this->isEdit = true;
        $this->showModal = true;
    }


    public function update()
    {
        $data = $this->validate();
        $city = City::findOrFail($this->city_id);
        $city->update($data);

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'City successfully updated.']);
        $this->resetForm();
        $this->showModal = false;
    }
    public function confirmDelete($id)
    {
        $this->city_id = $id;
        $this->dispatch('swal:confirm', [
            'title' => 'Are you sure?',
            'text' => 'This action cannot be undone.',
            'icon' => 'warning',
            'showCancelButton' => true,
            'confirmButtonText' => 'Yes, delete it!',
            'cancelButtonText' => 'Cancel',
            'action' => 'delete'
        ]);
    }
    public function delete()
    {
        City::destroy($this->city_id);
        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'City deleted successfully!']);
        $this->confirmingDelete = false;
    }

    private function resetForm()
    {
        $this->reset(['city_id', 'city_name', 'state_id']);
        $this->resetErrorBag();
    }

    public function resetSearch()
    {
        $this->reset(['search']);
        $this->resetPage();
    }

    public function resetPagination()
    {
        $this->resetPage();
    }

    public function updating()
    {
        $this->resetPage();
    }
}
