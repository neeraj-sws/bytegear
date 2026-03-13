<div>
    <div wire:loading class="global-loader">
        <div class="custom-loader"></div>
    </div>
    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <ul class="nav nav-pills mb-sm-3 flex-sm-column flex-nowrap overflow-auto" role="tablist">
                       
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active text-nowrap" data-bs-toggle="pill" href="#resetpassword" role="tab"
                                aria-selected="true">
                                <div class="d-flex align-items-center">
                                    <div class="tab-icon"><i class="bx bx-devices me-2"></i>
                                    </div>
                                    <div class="tab-title">Reset Password</div>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link text-nowrap" data-bs-toggle="pill" href="#sitesetting" role="tab"
                                aria-selected="false" tabindex="-1">
                                <div class="d-flex align-items-center">
                                    <div class="tab-icon"><i class="bx bx-user-pin font-18 me-1"></i>
                                    </div>
                                    <div class="tab-title">Site Settings</div>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link text-nowrap" data-bs-toggle="pill" href="#meta" role="tab"
                                aria-selected="false" tabindex="-1">
                                <div class="d-flex align-items-center">
                                    <div class="tab-icon"><i class="bx bx-microphone font-18 me-1"></i>
                                    </div>
                                    <div class="tab-title">Meta</div>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link text-nowrap" data-bs-toggle="pill" href="#address" role="tab"
                                aria-selected="false" tabindex="-1">
                                <div class="d-flex align-items-center">
                                    <div class="tab-icon"><i class="bx bx-map-alt font-18 me-1"></i>
                                    </div>
                                    <div class="tab-title">Address</div>
                                </div>
                            </a>
                        </li>
                          <li class="nav-item" role="presentation">
                            <a class="nav-link text-nowrap" data-bs-toggle="pill" href="#footercontent" role="tab"
                                aria-selected="false" tabindex="-1">
                                <div class="d-flex align-items-center">
                                    <div class="tab-icon"><i class="bx bx-receipt font-18 me-1"></i>
                                    </div>
                                    <div class="tab-title">Invoice Footer Content</div>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <div class="tab-content py-3">
                        <div class="tab-pane fade show active" id="resetpassword" role="tabpanel">
                            <form wire:submit.prevent="{{'resetpassword'}}">
                                @csrf
                                <h6 class="mb-0 text-uppercase">Reset Password</h6>
                                <hr>
                                <div class="row">
                                    {{-- <div class="col-md-10">
                                        <div class="form-group mt-2">
                                            <label class="form-label">Old Password<sup class="text-danger">*</sup></label>
                                            <input type="password" name="name" class="form-control" wire:model="old_password"
                                                placeholder="Enter password ..." value="">
                                            @error('old_password')
                                            <span class="error">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div> --}}
                                    <div class="col-md-10">
                                        <div class="form-group mt-2">
                                            <label class="form-label">Old Password<sup
                                                    class="text-danger">*</sup></label>
                                            <div class="input-group">
                                                <input type="password" name="old_password" class="form-control"
                                                    wire:model="old_password" placeholder="Enter password ...">
                                                <span class="input-group-text">
                                                    <i class="lni lni-eye"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-10">
                                        <div class="form-group mt-2">
                                            <label class="form-label">New Passwored <sup
                                                    class="text-danger">*</sup></label>
                                            <div class="input-group">
                                                <input type="password" wire:model="password" class="form-control"
                                                    placeholder="Enter password ..." value="">
                                                <span class="input-group-text">
                                                    <i class="lni lni-eye"></i>
                                                </span>
                                            </div>
                                             @error('password')
                                                    <span class="error text-danger">{{ $message }}</span>
                                                @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-10">
                                        <div class="form-group mt-2">
                                            <div class="form-group mt-2">
                                                <label class="form-label">Confirm Passwored <sup
                                                        class="text-danger">*</sup></label>
                                                <div class="input-group">
                                                    <input type="password" wire:model="confirmed" class="form-control"
                                                        placeholder="Enter password ..." value="">
                                                    <span class="input-group-text">
                                                        <i class="lni lni-eye"></i>
                                                    </span>
                                                </div>
                                                 @error('confirmed')
                                                        <span class="error text-danger">{{ $message }}</span>
                                                    @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer mt-3">
                                    <button type="submit" class="btn btn-primary">Save <i
                                            class="st_loader spinner-border spinner-border-sm"
                                            style="display:none;"></i></button>
                                </div>
                            </form>
                        </div>
                        <div class="tab-pane fade" id="sitesetting" role="tabpanel">
                            <form wire:submit.prevent="{{ 'storeSiteSetting' }}">
                                <h6 class="mb-0 text-uppercase">Site Setting</h6>
                                <hr>
                                <div class="row">
                                    <div class="col-md-10">
                                        <div class="form-group mt-2">
                                            <label class="form-label">Title</label>
                                            <input type="text" wire:model="title" class="form-control" value="">
                                        </div>
                                        @error('title') <span class="error text-red">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-md-10">
                                        <div class="form-group mt-2">
                                            <label class="form-label">System Mail</label>
                                            <input type="email" class="form-control"  wire:model="system_email">
                                            </div>
                                            @error('system_email') <span class="error">{{ $message }}</span>  @enderror
                                    </div>
                                    <div class="col-md-10">
                                        <div class="form-group mt-2">
                                            <label class="form-label">Sending Mail</label>
                                            <div class="d-flex align-items-center">
                                                <div class="form-check pe-4">
                                                    <input class="form-check-input" type="radio" wire:model="send_email"
                                                        id="mailsendyes" value="1">
                                                    <label class="form-check-label" for="mailsendyes">Yes</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" wire:model="send_email"
                                                        id="mailsendno" value="0">
                                                    <label class="form-check-label" for="mailsendno">No</label>
                                                </div>
                                            </div>
                                            @error('send_email') <span class="error">{{ $message }}</span>  @enderror
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group mt-2 mb-0">
                                            <label class="form-label">Logo (200*150) 3MB maximum size</label>
                                            <livewire:image-uploader :unique-id="'logo'" wire:listen="imageUploaded" :preview="asset($logoImage)"/>
                                        </div>
                                    </div>
                                    <div class="col-md-10 mb-3">
                                        <div class="form-group">
                                            <label class="form-label">Favicon (32*32) 3MB maximum size</label>
                                            <livewire:image-uploader :unique-id="'favicon_image'" wire:listen="imageUploaded" :preview="asset($faviconImage)" />
                                        </div>
                                    </div>
                                    <div class="col-md-10 mb-3">
                                        <div class="form-group">
                                            <label class="form-label">Preloader Image (300*300)3MB maximum size</label>
                                            <livewire:image-uploader :unique-id="'preloader_image'" wire:listen="imageUploaded" :preview="asset($preloaderImage)" />
                                        </div>
                                    </div>
                                      <div class="form-check form-switch ms-3">
                                        <input  class="form-check-input" id='checkbox'  type="checkbox"  
                                        wire:change="toggleStatus({{ $is_sunday == 1 ? 0 : 1 }})"   {{ $is_sunday == 1 ? 'checked' : '' }}>
                                        <label class="form-label">Disabled Sunday's</label>
                                    </div>
                                    <div class="col-md-10">
                                        <label class="form-label">About Us footer</label>
                                        <textarea class="form-control" wire:model="about_us_footer"></textarea>

                                    </div>
                                </div>
                                <div class="modal-footer mt-3">
                                    <button type="submit" class="btn btn-primary">Update<i
                                            class="st_loader fa-btn-loader fa fa-refresh fa-spin fa-1x fa-fw"
                                            style="display:none;"></i></button>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane fade" id="meta" role="tabpanel">
                            <form wire:submit.prevent="{{ 'storeMetaSetting' }}">
                                <h6 class="mb-0 text-uppercase">Meta:</h6>
                                <hr>
                                <div class="row">
                                    <div class="col-md-10 mb-3">
                                        <label class="form-label">Meta Authore</label>
                                        <input type="text" wire:model="meta_author" class="form-control"
                                            value="">
                                            @error('meta_author') <span class="error">{{ $message }}</span>  @enderror
                                    </div>
                                    <div class="col-md-10 mb-3">
                                        <label class="form-label">Meta Keyword</label>
                                        <input type="text" wire:model="meta_keyword" class="form-control"
                                            value="">
                                            @error('meta_keyword') <span class="error">{{ $message }}</span>  @enderror
                                    </div>
                                    <div class="col-md-10 mb-3">
                                        <label class="form-label">Meta Discription</label>
                                        <textarea class="form-control" wire:model="meta_description"></textarea>
                                        @error('meta_description') <span class="error">{{ $message }}</span>  @enderror
                                    </div>

                                </div>
                                <div class="modal-footer mt-3">
                                    <button type="submit" class="btn btn-primary">Update<i
                                            class="st_loader fa-btn-loader fa fa-refresh fa-spin fa-1x fa-fw"
                                            style="display:none;"></i></button>
                                </div>
                            </form>
                        </div>
                        <div class="tab-pane fade" id="address" role="tabpanel">
                          <form wire:submit.prevent="addressstore">
            @csrf
            <div class="row">
               <div class="col-12">
                   <div class="form-group">
                       <label>Address</label>
                       <textarea rows="3" wire:model="address" class="form-control"></textarea>
                       @error('address') <span class="error text-red">{{ $message }}</span> @enderror
                   </div>
               </div>
               <div class="col-md-12 text-end mt-3">
                  <button type="submit" class="btn btn-primary">Save <i
                     class="st_loader spinner-border spinner-border-sm" style="display:none;"></i></button>
               </div>
            </div>
         </form>
                        </div>
                        <div class="tab-pane fade" id="footercontent" role="tabpanel">
                         <form wire:submit.prevent="contentstore">
            @csrf
            <div class="row">
               <div class="col-12">
                   <div class="form-group">
                       <label>Content</label>
                       <textarea rows="3" id="footer_content_editor" wire:model="footer_content" class="form-control">{!! $footer_content !!}</textarea>
                       @error('footer_content') <span class="error text-red">{{ $message }}</span> @enderror
                   </div>
               </div>
               <div class="col-md-12 text-end mt-3">
                  <button type="submit" class="btn btn-primary" id="saveBtn">Save <i
                     class="st_loader spinner-border spinner-border-sm" style="display:none;"></i></button>
               </div>
            </div>
         </form>
                        </div>
                        

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- <div>
    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif
    <div class="card">
        <div class="card-body">
            <form wire:submit.prevent="{{ 'resetpassword' }}">
                @csrf
                <div class="row">
                    <div class="col-md-10">
                        <div class="form-group mt-2">
                            <label class="form-label">Old Password<sup class="text-danger">*</sup></label>
                            <input type="password" name="name" class="form-control" wire:model="old_password"
                                placeholder="Enter password ..." value="">
                            @error('old_password')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-10">
                        <div class="form-group mt-2">
                            <label class="form-label">New Passwored <sup class="text-danger">*</sup></label>
                            <input type="text" wire:model="password" class="form-control" placeholder="Enter password ..."
                                value="">
                            @error('password')
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-10">
                        <div class="form-group mt-2">
                            <div class="form-group mt-2">
                                <label class="form-label">Confirm Passwored <sup class="text-danger">*</sup></label>
                                <input type="text" wire:model="confirmed" class="form-control" placeholder="Enter password ..."
                                    value="">
                                @error('confirmed')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save <i
                            class="st_loader spinner-border spinner-border-sm" style="display:none;"></i></button>
                </div>
            </form>
        </div>
    </div>
</div> --}}


<script src="https://cdn.ckeditor.com/ckeditor5/41.0.0/classic/ckeditor.js"></script>
<script>
    let editorInstance;

function initEditor() {
    const textarea = document.querySelector('#footer_content_editor');
    if (!textarea) return;

    // destroy old instance if exists
    if (editorInstance) {
        editorInstance.destroy()
            .then(() => createEditor(textarea))
            .catch(() => createEditor(textarea));
    } else {
        createEditor(textarea);
    }
}

function createEditor(el) {
    ClassicEditor
        .create(el)
        .then(editor => {
            editorInstance = editor;
        })
        .catch(error => console.error(error));
}

// Initialize on page load
document.addEventListener('livewire:init', () => {
    initEditor();

    // Save button listener
    const saveBtn = document.getElementById('saveBtn');
    if (saveBtn) {
        saveBtn.addEventListener('click', () => {
            if (editorInstance) {
                @this.set('footer_content', editorInstance.getData());
            }
        });
    }
    Livewire.hook('morph.updated', ({ el }) => {
    initEditor();
});
});

// Re-initialize after Livewire DOM update
Livewire.hook('morph.updated', ({ el }) => {
    initEditor();
});
</script>

