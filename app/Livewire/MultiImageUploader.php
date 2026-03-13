<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\UploadImage;
use Illuminate\Support\Str;

class MultiImageUploader extends Component
{
    use WithFileUploads;

    public $images = []; // Array to hold multiple images
    public $uploadedImageIds = []; // Array to store uploaded image IDs
    public $imagePreviews = []; // Array to store preview URLs

    public $uniqueId; 
    public $successMSG = false;
    public $edm = false;

    public function mount($uniqueId, $preview = null, $edm=false)
    {
        $this->uniqueId = $uniqueId;
                $this->edm = $edm;
        if (!empty($preview)) {
            $this->imagePreviews = is_array($preview) ? $preview : [$preview];
        }
    }

    public function updatedImages()
    {
        $this->validate([
            'images.*' => 'nullable|file|mimes:jpg,jpeg,png,gif,pdf|max:2048',
        ]);

        $this->imagePreviews = [];
        foreach ($this->images as $image) {
            $this->imagePreviews[] = $image->temporaryUrl();
        }
    }

    public function uploadImages()
    {
        if(count($this->images) == 0){
                    $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'Please Provide a Image!']);
                    return;
        }
        $this->validate([
            'images.*' => 'required|file|mimes:jpg,jpeg,png,gif,pdf|max:2048',
        ]);

        foreach ($this->images as $image) {
            $imageName = Str::random(10) . '.' . $image->getClientOriginalExtension();

            // $image->storeAs('uploads', $imageName, 'public_root');
            
            if ($this->edm) {
                    $image->storeAs('assets/uploads/edm_images', $imageName, 'public_root');
                    $filePath = 'assets/uploads/edm_images/' . $imageName;
                } else {
                    // Store in default uploads folder
                    $image->storeAs('assets/uploads/claims', $imageName, 'public_root');
                    $filePath = 'assets/uploads/claims/' . $imageName;
                }

            $uploadedImage = UploadImage::create([
                'file' => $this->edm ? $imageName : $imageName,
                'ext' => $image->getClientOriginalExtension(),
                'img_id' => 0,
                'delete_code' => "",
                'type' => "",
            ]);

            $this->uploadedImageIds[] = $uploadedImage->id;
        }

        // Dispatching the event with all uploaded image IDs
        $this->dispatch('multiimageUploaded', [
            'imageIds' => $this->uploadedImageIds,
            'uniqueId' => $this->uniqueId,
        ]);
        
        $this->successMSG = true;
    }

    public function render()
    {
        return view('livewire.multi-image-uploader');
    }
    
    public function removePreview($key)
{
    if (isset($this->imagePreviews[$key])) {
        unset($this->imagePreviews[$key]);
        $this->imagePreviews = array_values($this->imagePreviews); 

        unset($this->images[$key]);
        $this->images = array_values($this->images); 
    }
}


}

