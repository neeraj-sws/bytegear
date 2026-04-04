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
                                <div class="mt-2" wire:loading wire:target="icon">
                                    <span class="spinner-border spinner-border-sm text-primary me-2"></span>
                                    <span class="text-primary small">Document uploading...</span>
                                </div>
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
                    <button type="button" class="btn btn-secondary" wire:click="closeUploadModal" wire:loading.attr="disabled" wire:target="icon,savePreAcceptanceDocument">Cancel</button>
                    <button type="submit" class="btn btn-primary" @disabled(empty($icon_id)) wire:loading.attr="disabled" wire:target="icon,savePreAcceptanceDocument">
                        <span wire:loading.remove wire:target="icon,savePreAcceptanceDocument">Save Document</span>
                        <span wire:loading wire:target="savePreAcceptanceDocument">
                            <span class="spinner-border spinner-border-sm me-2"></span>Saving...
                        </span>
                        <span wire:loading wire:target="icon">
                            <span class="spinner-border spinner-border-sm me-2"></span>Uploading...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif


    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap">
            <div class="breadcrumb-title" style="border: none;">In-Transit</div>
            {{-- <a href="{{route('erp.pending.jobcard.stock')}}"  class="btn btn-primary btn-sm"><i class="bx bx-arrow-back"></i> Back</a> --}}
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body ">
            <div class="row">
                <div class="col-sm-4 mb-2">
                    <select id="productType" class="form-select"  wire:model.live="productType" >
                        <option value="">Select Type</option>
                        <option value="1">Fresh Product</option>
                        <option value="2">Defective Product</option>
                      </select>
                </div>
               <div class="col-sm-4 mb-2">
                   <input type="text" class="form-control " placeholder="Search" wire:model.live="search">
               </div>
                
                <div class="col-auto ms-sm-auto text-sm-end">
                    <button type="button" class="mr-2 btn btn-info text-white" wire:click="resetFilter">Clear</button>
                 </div>
              </div>
        </div>
    </div>

    <div class="card">
            <div class="card-body">
  <div class="row">
  <div class="col-md-8">
                <div class='nav nav-pills nav-pills-success mb-3 text-white navpillbagdes justify-content-start'>
                    <div class='nav-item deliverOrder me-2 mb-2 mobilewidth @if($activeState == 1) border border-dark @endif' >
                        <a href='#' wire:click.prevent="$set('activeState', 1)" class="text-white nav-link statusFilter"> 
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <div class="tab-title">Send
                                </div>
                                    <span class="badge bg-dark">{{$sendCount}}</span>
                            </div>
                        </a>
                    </div>
                    <div class='nav-item cancelOrder me-2 mb-2 mobilewidth  @if($activeState == 2) border border-dark @endif' >
                        <a href='#' wire:click.prevent="$set('activeState', 2)" class="text-white nav-link statusFilter"> 
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <div class="tab-title">Return
                                </div>
                                    <span class="badge bg-dark">{{$returnCount}}</span>
                            </div>
                        </a>
                    </div>
                </div>
                </div>
  <div class="col-md-4 text-end">
     <a href="#" wire:click="exportData" class="btn btn-success px-2 rounded-2 fs-14"><i class="fa-solid fa-file-excel"></i> Export Excel
                  <i class="spinner-border spinner-border-sm" wire:loading="" wire:target="exportData"></i>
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
                                 <th>Customer</th>
                            <th>Created Date</th>
                            <th>Updated Date</th>
                                <th>Status</th>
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
                                    @php
                                               
                                               $receiverDetails = getReceiverDetails($productstock,);
                                                 $Admin = $receiverDetails['Admin'];
                                                 $serviceCenter = $receiverDetails['serviceCenter']; 
                                                @endphp 
                                     {{ ucfirst($receiverDetails['serviceCenter']->name) ?? 'N/A' }}</td>
                                 <td>{{ formatDate($productstock->created_at) }}</td>
                                 <td>{{ formatDate($productstock->updated_at) }}</td>
                                    <td>
                                        @if ($productstock->is_dispatch == 0)
                                        Pending
                                        @elseif ($productstock->is_dispatch == 1)
                                        In-transit
                                        @elseif($productstock->is_dispatch == 2)
                                        Delivered
                                        @elseif($productstock->is_dispatch == 3)
                                        Declined
                                        @endif
                                    </td>   
                                 
                                    <td>
                                        <a href="{{ route('erp.details.job_card', [$productstock->id]) }}" class="btn-outline-primary btn btn-sm ">
                                            <i class="lni lni-eye"></i> <span class="small">Detail</span>
                                        </a>

                                        @if ($productstock->jobcardPdf->isNotEmpty())
                                            @foreach ($productstock->jobcardPdf as $jobcard)
                                                <a href="{{ asset($jobcard->file) }}" download class="btn-outline-success btn btn-sm ">
                                                    <i class="lni lni-download"></i> <span class="small">Invoice</span>
                                                </a>
                                            @endforeach
                                        @endif

                                        @if(!empty($productstock->preAcceptanceFile?->file))
                                            <a href="{{ asset($productstock->preAcceptanceFile->file) }}" download class="btn btn-sm btn-outline-info">
                                                Document
                                            </a>
                                        @endif

                                        @if($productstock->transfer_type == 2 && empty($productstock->pre_acceptance_file_id))
                                            <button type="button" wire:click="openUploadModal({{ $productstock->id }})" class="btn btn-sm btn-outline-warning">
                                                Add Document
                                            </button>
                                        @elseif($productstock->reciever_type !== 1 && $productstock->status == 0)
                                            <button wire:click="acceptRequest({{ $productstock->id }})"
                                                class="btn btn-sm {{ $productstock->status == 1 ? 'btn-outline-success' : 'btn-outline-primary' }}"
                                                {{ $productstock->status == 1 ? 'disabled' : '' }}>
                                                {{ $productstock->status == 1 ? 'Accepted' : 'Accept' }}
                                            </button>
                                            <a wire:click="confirmDelete({{ $productstock->id }})" class="btn-outline-danger btn btn-sm">Decline <i class="spinner-border spinner-border-sm" wire:loading wire:target="addComment"></i></a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            @else
                            <tr>
                             <td class="text-center" colspan="7"> No Stock Reports found!</td>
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
