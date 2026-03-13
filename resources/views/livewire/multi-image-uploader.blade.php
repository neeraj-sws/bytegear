<div>
    <div>
        <div>
            <input type="file" wire:model="images" class="form-control" multiple>
            <div>
                @error('images.*')
                <span class="text-danger">{{ $message }}</span>
                @enderror
                @if ($successMSG)
                    <span class="text-success">Images Uploaded Successfully!</span>
                @endif
            </div>
        </div>
        
         <div class="d-flex flex-wrap justify-content-start">
            @foreach ($imagePreviews as $key => $imagePreview)
                <div class="position-relative m-2 shadow-sm border rounded" style="width: 150px; height: 150px; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                    @php
                        $extension = strtolower(pathinfo(parse_url($imagePreview, PHP_URL_PATH), PATHINFO_EXTENSION));
                    @endphp
                    
                    @if ($extension === 'pdf')
                        <i class="fas fa-file-pdf" style="font-size: 50px; color: red;"></i>
                    @else
                        <a href="{{ $imagePreview }}" download>
                            <img src="{{ $imagePreview }}" alt="Preview" style="width: 100%; height: 100%; object-fit: cover;">
                        </a>
                    @endif
                    
                    <!-- Cross remove icon -->
                    <button type="button" 
                        style="position: absolute; top: 5px; right: 5px; background: red; color: white; border: none; border-radius: 50%; width: 25px; height: 25px; cursor: pointer;"
                        wire:click="removePreview({{ $key }})"
                    >
                        ×
                    </button>
                </div>
            @endforeach
        </div>
        

        <div>
            <button type="button" wire:click="uploadImages" class="btn btn-primary btn-sm mt-3">
                Upload Images
                <i class="spinner-border spinner-border-sm" wire:loading wire:target="images"></i>
            </button>
        </div>
    </div>
</div>
