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
                                    <input type="date" class="form-control" id="dateOfDispach" placeholder="Date Of Dispatch"  min="{{ now()->toDateString() }}" wire:model.defer="dateOfDispach">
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
                                <label for="currierName" class="form-label">Courier Name<sup class="text-danger">*</sup></label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="currierName" placeholder="Courier Name" wire:model.defer="currierName">
                                </div>
                                @error('currierName') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
            
                        {{-- <div class="col-sm-12">
                            <div class="form-group mt-2 mb-0">
                                <label class="form-label">Image</label>
                                <livewire:image-uploader :unique-id="'image_id'" wire:listen="imageUploaded" />
                            </div>
                        </div> --}}
                          <div class="row">
                            <div class="col-8 mt-3">
                                <div class="form-group">    
                                <label class="form-label">Choose File</label>             
                                <input type="file"  class="form-control" id="icon"  wire:model="icon"   accept="image/*"  /> 
                                </div>
                            </div>
                            <div class="col-4 mt-3"> 
                                @if(!empty($iconName))
                                    <img class="img-fluid mt-4" src="{{ asset($iconName) }}" width="100px" height="100px">
                                @endif
                            </div>
                                @error('icon') <span class="text-danger error">{{ $message }}</span> @enderror
                            </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="resetForm"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Update' : 'Create' }} <i
                                class="st_loader spinner-border spinner-border-sm" style="display:none;"   wire:loading wire:target="store"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title" style="border: none;">Job Card</div>
            <div class="">
                <a href="{{ route('admin.add.jobcard.productstock') }}" class="btn btn-primary radius-30"><i
                        class="bx bxs-plus-square mx-auto"></i>Add Job</a>&nbsp;&nbsp;
                        
                  <a href="{{ route('admin.add.supplier.jobcard.productstock') }}" class="btn btn-primary radius-30"><i
                        class="bx bxs-plus-square mx-auto"></i>Add Supplier Job</a>        
            </div>
        </div>
    </div>

  
    <div class="card">
        <div class="card-body ">
            <div class="row">
                <div class="col-sm-3">
                    <select id="productType" class="form-select"  wire:model.live="productType">
                        <option value="">Select Type</option>
                        <option value="1" selected>Fresh Product</option>
                        <option value="2">Defective Product</option>
                      </select>
                </div>
                
               <div class="col-sm-4">
                   <input type="text" class="form-control " placeholder="Search" wire:model.live="search">
               </div>
                
                <div class="col-auto ms-sm-auto text-sm-end">
                    <button type="button" class="mr-2 btn btn-info text-white" wire:click="resetFilter">Clear</button>
                 </div>
              </div>
        </div>
    </div>

    <div class="card mt-4">
            <div class="card-body">
 <div class="row">
 <div class="col-md-8">
                <div class='nav nav-pills nav-pills-success mb-3 text-white navpillbagdes justify-content-start'>
                    <div class='nav-item me-2 mb-2 mobilewidth deliverOrder @if($activeState == 1) border border-dark @endif' >
                        <a href='#' wire:click.prevent="$set('activeState', 1)" class="text-white nav-link statusFilter"> 
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <div class="tab-title">Send
                                    <span class="badge bg-dark d-inline-block">{{$sendCount}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class='nav-item holdOrder me-2 mb-2 mobilewidth  @if($activeState == 2) border border-dark @endif' >
                        <a href='#' wire:click.prevent="$set('activeState', 2)" class="text-white nav-link statusFilter"> 
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <div class="tab-title">Return
                                    <span class="badge bg-dark d-inline-block">{{$returnCount}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                      <div class='nav-item dispatchOrder  me-2 mb-2 mobilewidth @if($activeState == 4) border border-dark @endif' >
                    <a href='#' wire:click.prevent="$set('activeState', 4)" class="text-white nav-link statusFilter"> 
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="tab-title">Supplier 
                            </div>
                                <span class="badge bg-dark">{{$supplierJobCount}}</span>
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
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Jobcard Code</th>
                                <th>Product </th>
                                <th>Product Type</th>
                                <th>Transfer Type</th>
                                @if($activeState == 4)
                                  <th>Supplier</th>
                                @else
                                  <th>Customer</th>
                                @endif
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
                                            @if ($productstock->send_type == 1)
                                                <br><span class="badge bg-primary fw-500">Service Center</span>
                                            @elseif ($productstock->send_type == 2)
                                                <br><span class="badge bg-primary fw-500">Supplier</span>
                                            @endif
                                            
                                        @elseif($productstock->transfer_type == 2)
                                          Return
                                        @endif
                                        
                                    </td>
 <td> @php
                                               
                                               $receiverDetails = getReceiverDetails($productstock,);
                                                 $Admin = $receiverDetails['Admin'];
                                                 $serviceCenter = $receiverDetails['serviceCenter']; 
                                                @endphp 
                                     {{ Auth::guard('admin')->check() ? (isset($serviceCenter->id) && $serviceCenter instanceof App\Models\Admin && Auth::guard('admin')->user()->id === $serviceCenter->id ? ucwords($Admin->name) : (isset($serviceCenter->name) ? ucwords($serviceCenter->name) : 'N/A')) : 'N/A' }}</td>
                                 <td>{{ formatDate($productstock->created_at) }}</td>
                                 <td>{{ formatDate($productstock->updated_at) }}</td>
                                     <td>
                                         @if ($productstock->is_cancelled === 1)
                                        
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
                                       <a href="{{ route('admin.details.jobcard.productstock', [$productstock->id]) }}" class="btn-outline-primary btn btn-sm">
                                            <i class="bx bx-show"></i> <span class="small">Detail</span>
                                         </a>
                                   @if($productstock->is_dispatch == 0 && in_array($productstock->reciever_type, [2, 4,9,10]) && $productstock->is_cancelled == 0)
                                        <a wire:click="create({{ $productstock->id }})"
                                           class="btn-outline-danger btn btn-sm">
                                            Add Transaction
                                            <i class="spinner-border spinner-border-sm"
                                               wire:loading
                                               wire:target="create({{ $productstock->id }})"></i>
                                        </a>
                                        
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
