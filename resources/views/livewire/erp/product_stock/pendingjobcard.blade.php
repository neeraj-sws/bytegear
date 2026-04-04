<div>

    <div class="modal @if ($showModal) show @endif" tabindex="-1"
    style="opacity: 1; background-color: #0606068c; display: @if ($showModal) block @endif">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form wire:submit.prevent="{{ $isEdit ? 'declineRequest' : 'declineRequest' }}">
                <div class="modal-header">
                    <h4 class="modal-title">{{ $isEdit ? 'Update' : 'Add Comment' }}</h4>
                    <button type="button" class="btn-close" wire:click="$set('showModal', false)"
                        data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @csrf
                    
                    @if (session()->has('message'))
                    <div class="alert alert-success">
                        {{ session('message') }}
                    </div>
                    @endif
                    
                    <div class="row g-3">
                        <div class="mb-3 col-lg-12">
                            <label for="comment" class="form-label">Comment</label>
                            <div class="input-group">
                                <textarea  class="form-control" wire:model="comment"></textarea>
                            </div>
                            @error('comment')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"  wire:loading wire:click="$set('showModal', false)"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        {{ $isEdit ? 'Update' : 'Submit' }}
                        <i class="st_loader spinner-border spinner-border-sm" style="display:none;"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal @if ($showUploadModal) show @endif" tabindex="-1"
    style="opacity: 1; background-color: #0606068c; display: @if ($showUploadModal) block @endif">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form wire:submit.prevent="savePreAcceptanceDocument">
                <div class="modal-header">
                    <h4 class="modal-title">Upload Document</h4>
                    <button type="button" class="btn-close" wire:click="closeUploadModal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-8 mt-3">
                            <div class="form-group">
                                <label class="form-label">Choose File <sup class="text-danger">*</sup></label>
                                <input type="file"
                                    class="form-control"
                                    id="icon"
                                    wire:model="icon"
                                    accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx" />
                            </div>
                        </div>
                        <div class="col-4 mt-3">
                            @if($icon instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile)
                                @php
                                    $ext = strtolower($icon->getClientOriginalExtension());
                                @endphp
                                @if(in_array($ext, ['jpg','jpeg','png','webp']))
                                    <img class="img-fluid mt-4" src="{{ $icon->temporaryUrl() }}" width="100" height="100">
                                @else
                                    <div class="mt-4 text-center">
                                        <a href="{{ $icon->temporaryUrl() }}" download class="text-decoration-none">
                                            <div style="font-size: 40px;">&#128196;</div>
                                            <small>Download File</small>
                                        </a>
                                    </div>
                                @endif
                            @elseif(!empty($iconName))
                                @php
                                    $ext = strtolower(pathinfo($iconName, PATHINFO_EXTENSION));
                                @endphp
                                @if(in_array($ext, ['jpg','jpeg','png','webp']))
                                    <img class="img-fluid mt-4" src="{{ asset($iconName) }}" width="100" height="100">
                                @else
                                    <div class="mt-4 text-center">
                                        <a href="{{ asset($iconName) }}" download class="text-decoration-none">
                                            <div style="font-size: 40px;">&#128196;</div>
                                            <small>Download File</small>
                                        </a>
                                    </div>
                                @endif
                            @endif
                        </div>
                        @error('icon')
                            <span class="text-danger error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" wire:click="closeUploadModal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Document</button>
                </div>
            </form>
        </div>
    </div>
</div> 

    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif


    <div class="card">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div class="breadcrumb-title pe-2" style="border: none;">Job Card</div>
            {{-- <a href="{{route('erp.pending.jobcard.stock')}}"  class="btn btn-primary btn-sm"><i class="bx bx-arrow-back"></i> Back</a> --}}
        </div>
    </div>

    <div class="card">
        <div class="card-body ">
            <div class="row">
                <div class="col-3">
                    <select id="productType" class="form-select"  wire:model.live="productType" >
                        <option value="">Select Type</option>
                        <option value="1">Fresh Product</option>
                        <option value="2">Defective Product</option>
                      </select>
                </div>
               <div class="col-3">
                   <input type="text" class="form-control " placeholder="Search" wire:model.live="search">
               </div>
                
                <div class="col-xl-6  col-sm-6 text-right">
                    <button type="button" class="mr-2 btn btn-info text-white rounded-0  float-end" wire:click="resetFilter">Clear</button>
                 </div>
              </div>
        </div>
    </div>

    <div class="card mt-4">
            <div class="card-body ">

                <div class='d-flex my-4'>
                    <div class='deliverOrder mx-3 @if($activeState == 1) border border-dark @endif' >
                        <a href='#' wire:click.prevent="$set('activeState', 1)" class="text-white nav-link statusFilter mx-3"> 
                            <div class="d-flex align-items-center">
                                <div class="tab-title">Send
                                    <span class="badge bg-dark">{{$activeCount}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class='cancelOrder @if($activeState == 2) border border-dark @endif' >
                        <a href='#' wire:click.prevent="$set('activeState', 2)" class="text-white nav-link statusFilter mx-3"> 
                            <div class="d-flex align-items-center">
                                <div class="tab-title">Return
                                    <span class="badge bg-dark">{{$inactiveCount}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Jobcard Code</th>
                                <th>Product </th>
                                <th>Product Type</th>
                                <th>Transfer Type</th>
                                <th>Action</th>

                            </tr>
                        </thead>
                    <tbody>
                        @if (!empty($productstocks) && $productstocks->count())
                            @foreach ($productstocks as $index => $productstock)
                                <tr>
                                    <td>{{ $productstocks->firstItem() + $index }}</td>
                                    <td>
                                        {{ $productstock->jobcard_unicode ?? '' }}
                                    </td>
                                    <td>{{ App\Models\JobCardProduct::where('jobcard_id', $productstock->id)->count() }}
                                    </td>
                              
                                 <td>
                                        @if($productstock->product_type == 1)
                                                Fresh Product
                                        @elseif ($productstock->product_type == 2)
                                                Defective Product
                                        @endif
                                    </td>
                                    <td>
                                        @if ($productstock->transfer_type == 1)
                                            Send
                                        @elseif ($productstock->transfer_type == 2)
                                          Return
                                        @endif
                                    </td>
                                 
                                    <td>
                                        <a href="{{ route('erp.details.job_card', [$productstock->id]) }}" class="btn btn-sm p-0">
                                            <i class="lni lni-eye"></i>
                                        </a>

                                        @if(!empty($productstock->preAcceptanceFile?->file))
                                            <a href="{{ asset($productstock->preAcceptanceFile->file) }}" download class="btn btn-sm btn-outline-info">
                                                Document
                                            </a>
                                        @endif

                                        @if($productstock->transfer_type == 2 && empty($productstock->pre_acceptance_file_id))
                                            <button type="button" wire:click="openUploadModal({{ $productstock->id }})" class="btn btn-sm btn-outline-warning">
                                                Add Document
                                            </button>
                                        @elseif($productstock->status == 0)
                                            <button wire:click="acceptRequest({{ $productstock->id }})"
                                                class="btn btn-sm {{ $productstock->status == 1 ? 'btn-outline-success' : 'btn-outline-primary' }}"
                                                {{ $productstock->status == 1 ? 'disabled' : '' }}>
                                                {{ $productstock->status == 1 ? 'Accepted' : 'Accept' }}
                                            </button>
                                            <a wire:click="addComment({{ $productstock->id }})" class="btn-outline-danger btn btn-sm">Decline <i class="spinner-border spinner-border-sm" wire:loading wire:target="addComment"></i></a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            @else
                            <tr>
                             <td class="text-center" colspan="6"> No Stock Reports found!</td>
                            </tr>
                        @endif
                        </tbody>
                    </table>

                </div>
                <div class="pagination-wrapper">
                    {{ $productstocks->links() }} <!-- Correct pagination links -->
                </div>
            </div>
    </div>
</div>

<script>
 document.addEventListener('livewire:init', () => {
        $('#productType').select2({placeholder: "Select Type"}).on('change', function () {
            @this.set('productType', $(this).val());
        });
 
        Livewire.hook('morphed', (message, component) => {
            $('#productType').select2({placeholder: "Select Type"});
        });
    });
</script>
