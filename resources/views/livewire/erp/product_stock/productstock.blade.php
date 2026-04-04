<div>

    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <!-- Create / Edit Form (Modal) -->
    <div class="modal @if ($showModal) show @endif" tabindex="-1"
        style="opacity:1; background-color:#0606068c; display:@if ($showModal == 'show') block @endif">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ $isEdit ? 'Edit Receipt' : 'Create Receipt' }}</h4>
                        <button type="button" class="btn-close" wire:click="resetForm"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Tranject Id -->
                            <div class="mb-3 col-lg-6 d-none">
                                <label for="tranjectDetails" class="form-label">Docket Detail<sup class="text-danger">*</sup></label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="tranjectDetails" placeholder="Docket Detail" wire:model.defer="tranjectId">
                                </div>
                                @error('tranjectId') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
            
                            <!-- Date Of Dispatch -->
                            <div class="mb-3 col-lg-12">
                                <label for="dateOfDispach" class="form-label">Date Of Dispatch<sup class="text-danger">*</sup></label>
                                <div class="input-group">
                                    <input type="date" class="form-control" id="dateOfDispach" placeholder="Date Of Dispatch" wire:model.defer="dateOfDispach" min="{{ now()->toDateString() }}">
                                </div>
                                @error('dateOfDispach') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
            
                            <!-- Bill No. Of Dispatch -->
                            <div class="mb-3 col-lg-6">
                                <label for="billNoDispach" class="form-label">Docket Number<sup class="text-danger">*</sup></label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="billNoDispach" placeholder="Docket Number" wire:model.defer="billNoDispach">
                                </div>
                                @error('billNoDispach') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
            
                            <!-- Courier Name -->
                            <div class="mb-3 col-lg-6">
                                <label for="currierName" class="form-label">Courier Name <sup class="text-danger">*</sup></label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="currierName" placeholder="Courier Name" wire:model.defer="currierName">
                                </div>
                                @error('currierName') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
            
                        <div class="row">
                            <div class="col-8 mt-3">
                                <div class="form-group">    
                                    <label class="form-label">Choose File <sup class="text-danger">*</sup></label>             
                                    <input type="file" 
                                        class="form-control" 
                                        id="icon" 
                                        wire:model="icon" 
                                        accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx"  />
                                </div>
                            </div>

                            <div class="col-4 mt-3"> 

                                {{-- NEW UPLOAD --}}
                                @if($icon instanceof \Livewire\TemporaryUploadedFile)

                                    @php
                                        $ext = strtolower($icon->getClientOriginalExtension());
                                    @endphp

                                    {{-- IMAGE --}}
                                    @if(in_array($ext, ['jpg','jpeg','png','webp']))
                                        <img class="img-fluid mt-4" src="{{ $icon->temporaryUrl() }}" width="100" height="100">

                                    {{-- DOCUMENT --}}
                                    @else
                                        <div class="mt-4 text-center">
                                            <a href="{{ $icon->temporaryUrl() }}" download class="text-decoration-none">
                                                <div style="font-size: 40px;">📄</div>
                                                <small>Download File</small>
                                            </a>
                                        </div>
                                    @endif

                                {{-- EXISTING FILE --}}
                                @elseif(!empty($iconName))

                                    @php
                                        $ext = strtolower(pathinfo($iconName, PATHINFO_EXTENSION));
                                    @endphp

                                    {{-- IMAGE --}}
                                    @if(in_array($ext, ['jpg','jpeg','png','webp']))
                                        <img class="img-fluid mt-4" src="{{ asset($iconName) }}" width="100" height="100">

                                    {{-- DOCUMENT --}}
                                    @else
                                        <div class="mt-4 text-center">
                                            <a href="{{ asset($iconName) }}" download class="text-decoration-none">
                                                <div style="font-size: 40px;">📄</div>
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
                        <button type="button" class="btn btn-secondary" wire:click="resetForm"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Update' : 'Create' }} <i
                                class="st_loader spinner-border spinner-border-sm" style="display:none;" wire:loading wire:target="store"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div class="breadcrumb-title pe-2" style="border: none;">Job Card</div>
            <div class="pe-3">
                <a href="{{ route('erp.add.job_card') }}" class="btn btn-primary radius-30 mt-2 mt-lg-0"><i
                        class="bx bxs-plus-square"></i>Add</a>
            </div>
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
                <div class='nav-item me-2 mb-2 mobilewidth deliverOrder @if($activeState == 1) border border-dark @endif' >
                    <a href='#' wire:click.prevent="$set('activeState', 1)" class="text-white nav-link statusFilter"> 
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="tab-title">Send
                            </div>
                                <span class="badge bg-dark">{{$activeCount}}</span>
                        </div>
                    </a>
                </div>
                <div class='nav-item cancelOrder me-2 mb-2 mobilewidth @if($activeState == 3) border border-dark @endif' >
                    <a href='#' wire:click.prevent="$set('activeState', 3)" class="text-white nav-link statusFilter"> 
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="tab-title">Decline 
                            </div>
                                <span class="badge bg-dark">{{$declineCount}}</span>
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
                                    @if ($productstock->is_cancelled == 1)
                                        
                                        Cancelled
                                    @else
                                        @if ($productstock->is_dispatch == 0)
                                            Pending
                                        @elseif ($productstock->is_dispatch == 1)
                                            In-transit
                                        @elseif ($productstock->is_dispatch == 2)
                                            Delivered
                                        @elseif ($productstock->is_dispatch == 3)
                                            Declined
                                        @endif
                                    @endif

                                </td>   
                                <td>
                                    <a href="{{ route('erp.details.job_card', [$productstock->id]) }}"  class="btn-outline-primary btn btn-sm">
                                       <i class="bx bx-show"></i> <span class="small">Detail</span>
                                    </a>
                                      @if($productstock->is_dispatch == 0 && $productstock->reciever_type == 1 && $productstock->is_cancelled == 0)
                                          <a wire:click="create({{ $productstock->id }})"
                                              class="btn-outline-danger btn btn-sm" > Add Transaction <i class="spinner-border spinner-border-sm" wire:loading wire:target="create({{ $productstock->id }})"></i></a>
                                              
                                              <a href="javascript:void(0)"
   onclick="if(confirm('Are you sure you want to cancel this jobcard?')) { @this.call('Cancelled', {{ $productstock->id }}) }"
   class="btn btn-sm btn-danger">
   Cancel
   <i class="spinner-border spinner-border-sm" wire:loading wire:target="Cancelled({{ $productstock->id }})"></i>
</a>

                                      @endif        
                                      </td>
                                </tr>
                            @endforeach
                            @else
                            <tr>
                             <td class="text-center" colspan="10"> No Stock Reports found!</td>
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
