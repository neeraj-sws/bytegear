<div>
    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif
    
    <!-- Add/Edit Modal -->
    <div class="modal @if ($showModal) show @endif" tabindex="-1"
        style="opacity:1; background-color:#0606068c; display:@if ($showModal) block @endif">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ $isEdit ? 'Edit ' : 'Create ' }}</h4>
                        <button type="button" class="btn-close" wire:click="$set('showModal', false)"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-3">
                        <div class="card-body">
                            <div class="row">
                                  <!-- Heading -->
                                  <div class="col-md-12">
                                    <div class="form-group mt-2">
                                        <label class="form-label">EDM Category<sup class="text-danger">*</sup></label>
                                        <select class="form-select" wire:model="edm_category_id">
                                            <option value="">Select EDM Category</option>
                                            @foreach($edmCategories as $edmCategory)
                                            <option value="{{$edmCategory->id}}">{{$edmCategory->title}}</option>
                                            @endforeach
                                        </select>
                                        @error('edm_category_id') <span class="error text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <!-- Image -->
                                <div class="col-md-12">
                                    <div class="form-group mt-2">
                                        <label class="form-label">Image<sup class="text-danger">*</sup></label>
       <livewire:multi-image-uploader :unique-id="'edm_id'" :preview="$edmImg ? $edmImg : []" :edm=true wire:listen="multiimageUploaded" />

                                        @error('edm_id') <span class="error text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="$set('showModal', false)"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            {{ $isEdit ? 'Update' : 'Create' }}
                            <i class="spinner-border spinner-border-sm" wire:loading></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Show Edm Modal -->
    <div class="modal @if ($showImageModal) show @endif" tabindex="-1"
        style="opacity:1; background-color:#0606068c; display:@if ($showImageModal) block @endif">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">{{$edm_tittle}}</h4>
                        <button type="button" class="btn-close" wire:click="$set('showImageModal', false)"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                   <div >
    @if (!empty($edmImages))
        {{-- @foreach ($edmImages->edm as $image)
           <div style="position: relative; display: inline-block; width: 30%;">
        <img style="width: 100%;" src="{{ asset($image->uploadImage->file) }}" alt="EDM Image" />
        <button 
            style="position: absolute; top: 5px; right: 5px; background: red; color: white; border: none; border-radius: 50%; width: 20px; height: 20px; cursor: pointer;"
            wire:click="confirmDelete({{ $image->id }})">
            ×
        </button>
    </div>
        @endforeach --}}
        <div >
               @foreach ($edmImages as $image)
           <div style="position: relative; display: inline-block; width: 30%;">
               <img style="width: 100%;" src="{{ asset('assets/uploads/edm_images/'.$image->uploadImage->file) }}" alt="EDM Image" />
        <button 
            style="position: absolute; top: 5px; right: 5px; background: red; color: white; border: none; border-radius: 50%; width: 20px; height: 20px; cursor: pointer;"
            wire:click="confirmDelete({{ $image->id }})">
            ×
        </button>
    </div>
        @endforeach
        </div>
    @else
        <p>No images available for this category.</p>
    @endif
</div>
                </div>


                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        wire:click="$set('showImageModal', false)">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title pe-2 border-0"><i class="bx bx-folder"></i> EDM List</div>
            <div class="">
                @if(getRoleAccessRoute(['route' => 'erp.edm.create']))
                <a href="javascript:;" wire:click="create" class="btn btn-primary radius-30"><i
                        class="bx bxs-plus-square"></i>Add</a>
                @endif        
            </div>
        </div>
    </div>

    <div class="card mt-4">
        @if (!empty($edm) && $edm->count())
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>S.No.</th>
                                <th>Name</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($edm as $index => $edmCategory)
                                <tr>
                                    <td>{{ $index+1 }}</td>
                                    <td>{{ $edmCategory->title }}</td>
                                    <td>
                                    {{$edmCategory->created_at ? $edmCategory->created_at->format('d-m-Y h:i  A') : 'NA' }}
                                    </td>
                                    <td>
                                        @if(getRoleAccessRoute(['route' => 'erp.edm.edit']))
                                     <a wire:click='showimage({{$edmCategory->id}})' class="btn btn-primary btn-sm"><i class="bx bx-image"></i> View Image</a>
                                     @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="my-2">
                <div class="alert alert-info">No EDM found!</div>
            </div>
        @endif
    </div>
</div>
