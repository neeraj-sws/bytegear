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


    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif


    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title" style="border: none;"> Deliver</div>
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
<div class="col-md-8 text-end">
                <div class='nav nav-pills nav-pills-success mb-3 text-white navpillbagdes justify-content-start'>
                    <div class='nav-item me-2 mb-2 mobilewidth deliverOrder @if($activeState == 1) border border-dark @endif'>
                        <a href='#' wire:click.prevent="$set('activeState', 1)" class="text-white nav-link statusFilter"> 
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <div class="tab-title">Send
                                </div>
                                    <span class="badge bg-dark">{{$activeCount}}</span>
                            </div>
                        </a>
                    </div>
                    <div class='nav-item cancelOrder me-2 mb-2 mobilewidth @if($activeState == 2) border border-dark @endif'>
                        <a href='#' wire:click.prevent="$set('activeState', 2)" class="text-white nav-link statusFilter"> 
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <div class="tab-title">Return
                                </div>
                                    <span class="badge bg-dark">{{$inactiveCount}}</span>
                            </div>
                        </a>
                    </div>
                    
                    <div class='nav-item dispatchOrder me-2 mb-2 mobilewidth @if($activeState == 4) border border-dark @endif'>
                        <a href='#' wire:click.prevent="$set('activeState', 4)" class="text-white nav-link statusFilter"> 
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <div class="tab-title">Supplier
                                </div>
                                    <span class="badge bg-dark">{{$supplierJobCount}}</span>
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
                               
                                <th>Status</th>
                                 @if($activeState == 4)
                                 <th>Supplier</th>
                                @else
                                 <th>Customer</th>
                                @endif
                                <th>Created Date</th>
                                 <th>Updated Date</th>
                               
                                <th>Action</th>

                            </tr>
                        </thead>
                    <tbody>
                        @if (!empty($productstocks) && $productstocks->count())
                            @foreach ($productstocks as $index => $productstock)
                            @php
                                               
                                               $receiverDetails = getReceiverDetails($productstock,);
                                                 $Admin = $receiverDetails['Admin'];
                                                 $serviceCenter = $receiverDetails['serviceCenter']; 
                                                @endphp 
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
                                        @elseif ($productstock->transfer_type == 2)
                                          Return
                                        @endif
                                    </td>
                                    <td>
                                        @if ($productstock->is_dispatch == 0)
                                        Pending
                                        @elseif ($productstock->is_dispatch == 1)
                                        In-transit
                                        @elseif($productstock->is_dispatch == 2)
                                        
                                         @if ($productstock->transfer_type == 1 AND $productstock->send_type == 2)
                                         <span class="badge bg-success p-2 font-11 fw-normal"><i class="fas fa-check-circle me-1"></i>Received</span>
                                         @else
                                        
                                     {!! Auth::guard('admin')->check() ? (isset($serviceCenter->id) && $serviceCenter instanceof App\Models\Admin && Auth::guard('admin')->user()->id === $serviceCenter->id ? '<span class="badge bg-success p-2 font-11 fw-normal"><i class="fas fa-check-circle me-1"></i>Received</span>' : '<span class="badge bg-primary p-2 font-11 fw-normal"><i class="fas fa-truck me-1"></i>Delivered</span>') : '<span class="badge bg-secondary p-2 font-11 fw-normal">N/A</span>' !!}
                                     
                                        @endif
                                        @elseif($productstock->is_dispatch == 3)
                                        Declined
                                        @endif
                                        
                                        
                                        
                                        
                                        
                                    </td>  
                                    <td> 
                                      {{ Auth::guard('admin')->check() ? (isset($serviceCenter->id) && $serviceCenter instanceof App\Models\Admin && Auth::guard('admin')->user()->id === $serviceCenter->id ? ucwords($Admin->name) : (isset($serviceCenter->name) ? ucwords($serviceCenter->name) : 'N/A')) : 'N/A' }}</td>
                                 <td>{{ formatDate($productstock->created_at) }}</td>
                                 <td>{{ formatDate($productstock->updated_at) }}</td>
                                    <td>
                                       <a href="{{ route('admin.details.jobcard.productstock', [$productstock->id]) }}" class="btn-outline-primary btn btn-sm">
                                       <i class="bx bx-show"></i> <span class="small">Detail</span>
                                    </a>
                                        @if ($productstock->jobcardPdf->isNotEmpty()) 
                                        @foreach ($productstock->jobcardPdf as $jobcard)
                                        <a href="{{ asset($jobcard->file) }}" download class="btn-outline-success btn btn-sm ">
                                            <i class="lni lni-download"></i> <span class="small">Invoice</span>
                                        </a>
                                          @endforeach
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
