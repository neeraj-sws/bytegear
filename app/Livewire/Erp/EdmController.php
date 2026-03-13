<?php

namespace App\Livewire\Erp;

use App\Models\Edm;
use App\Models\EdmCategory;
use App\Models\UploadImage;
use Livewire\WithFileUploads;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;
use Livewire\Attributes\Layout;

class EdmController extends Component
{
    use WithFileUploads;
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public $edm_category_id, $status, $file, $edmCategories, $edm;
    public $isEdit = false, $showModal = false, $showImageModal = false, $confirmingDelete = false;
    public $uploadedImageId, $uniqueId;
    public $edm_id, $edmImg, $edmImages;
    public $delet_id;
    public $edm_tittle;
    protected $listeners = [
        'delete' => 'delete',
    ];

 #[Layout('components.layouts.erp')]
    public function render()
    {
        $this->edmCategories = EdmCategory::where('status', 1)->get();
        $this->edm = EdmCategory::with('edm')->get()
            ->filter(fn($category) => $category->edm->count() > 0);
        return view('livewire.erp.edm');
    }

    protected $rules = [
        'edm_category_id' => 'required',
        'edm_id' => 'required',
    ];

    public function create()
    {
        $this->resetForm();
        $this->showModal = true;
    }


    public function store()
    {
        $this->validate();
        foreach ($this->edm_id as $id) {
            Edm::create([
                'edm_category_id' => $this->edm_category_id,
                'file_id' => $id ?? 0,
            ]);
        }
        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Edm Created successfully!']);
        $this->resetForm();
        $this->showModal = false;
    }

    public function delete()
    {
        Edm::destroy($this->delet_id);
        $this->showimage($this->edmImages->first()->edm_category_id ?? null);
        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Image Removed successfully!']);
    }

    private function resetForm()
    {
        $this->reset(['edm_category_id', 'status', 'edm_id']);
    }
    #[On('multiimageUploaded')]
    public function handleImageUploaded($payload)
    {
        $this->uploadedImageId = $payload['imageIds'];
        $this->uniqueId = $payload['uniqueId'];

        $uniq = $payload['uniqueId'];

        $this->$uniq = $this->uploadedImageId;

        if ($this->isEdit) {
            $this->editImage();
        }
    }
    public function showimage($id)
    {
        $this->showImageModal = true;
        $this->edmImages = Edm::with('edmcat','uploadImage')->where('edm_category_id', $id)->get();
        foreach($this->edmImages as $data){
            $this->edm_tittle = $data->edmcat->title;
        }
    }
    public function confirmDelete($id)
    {
        $this->delet_id = $id;

        $this->dispatch('swal:confirm', [
            'title' => 'Are you sure?',
            'text' => 'This action cannot be undone.',
            'icon' => 'warning',
            'showCancelButton' => true,
            'confirmButtonText' => 'Yes, delete it!',
            'cancelButtonText' => 'Cancel',
            'action' => 'delete',
        ]);
    }
}