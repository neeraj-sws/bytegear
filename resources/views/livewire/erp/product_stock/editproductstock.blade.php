<div>
    <!-- Create / Edit Form (Modal) -->
    <div class="modal @if ($showModal) show @endif" tabindex="-1"
    style="opacity: 1; background-color: #0606068c; display: @if ($showModal) block @endif">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form wire:submit.prevent="{{ $isEdit ? 'declineRequest' : 'declineRequest' }}">
                <div class="modal-header">
                    <h4 class="modal-title">{{ $isEdit ? 'Update' : 'Add Reason' }}</h4>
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
                            <label for="reason" class="form-label">Reason</label>
                            <div class="input-group">
                                <textarea  class="form-control" wire:model="reason"></textarea>
                            </div>
                            @error('reason')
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

  
        <div class="form-body" style="max-height: 80vh; overflow-y: auto;">
            <div class="container-fluid">
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <h5>#{{$productstock->jobcard_unicode}}
                                </h5>
                            <a href="{{route('erp.job_card')}}" onclick="if (document.referrer) { history.back(); return false; }" class="btn btn-primary btn-sm"><i class="bx bx-arrow-back"></i> Back</a>
                        </div>
                    </div>
                    </div>
                     <div class="card shadow-none border radius-7">
                     <div class="card-body">
                         @php
                                       $receiverDetails = getReceiverDetails($productstock);
                                         $Admin = $receiverDetails['Admin'];
                                         $serviceCenter = $receiverDetails['serviceCenter']; 
                                        //  $receivedType = $receiverDetails['receivedType'];
                                       
                                        @endphp 
                        <div class="d-flex align-items-top justify-content-between flex-wrap">
                           <div class="d-flex align-items-center mb-2">
                              <div class="avatar avatar-xxl avatar-rounded border bg-light-primary text-primary border-primary me-3 flex-shrink-0">
                                 <h6 class="mb-0 text-primary">{{ substr(strtoupper($receiverDetails['serviceCenter']->name ?? 'N/A'), 0, 2) }}</h6>
                              </div>
                              <div>
                                 <h5 class="mb-1">{{ strtoupper($receiverDetails['serviceCenter']->name) }}</h5>	
                                 <!--<p class="mb-1"><i class="lni lni-phone me-1"></i>{{ $receiverDetails['serviceCenter']->phone ?? 'N/A' }}</p>-->
                                 <p class="mb-0"><i class="fadeIn animated bx bx-message-dots me-1"></i>{{ $receiverDetails['serviceCenter']->email ?? 'N/A' }} </p>
                                 <p class="mb-0"><i class="bx bx-map-alt me-1"></i>{{ $receiverDetails['address'] ?? 'N/A' }} </p>
                              </div>
                           </div>
                             <div class="d-flex align-items-end  justify-content-between  flex-column">
                                             <div class="text-end">
                                                  @if ($productstock->is_cancelled == 1)
                                                  {!! '<span class="badge bg-danger p-2  font-11 fw-normal"><i class="fas fa-times-circle me-1"></i>Cancelled</span>' !!}
                                                  @else
                                     @if ($productstock->is_dispatch == 0)
                                        {!! '<span class="badge bg-warning p-2 font-11 fw-normal"><i class="fas fa-clock me-1"></i>Pending</span>' !!}
                                    @elseif ($productstock->is_dispatch == 1)
                                        {!! '<span class="badge bg-info p-2 font-11 fw-normal"><i class="fas fa-shipping-fast me-1"></i>In-transit</span>' !!}
                                    @elseif ($productstock->is_dispatch == 2)
                                         @if($productstock->reciever_type !== 1 && $productstock->status == 0)
                                        <span class="badge bg-success p-2 font-11 fw-normal"><i class="fas fa-check-circle me-1"></i>Received</span>
                                        @else
                                        <span class="badge bg-primary p-2 font-11 fw-normal"><i class="fas fa-truck me-1"></i>Delivered</span>
                                        @endif
                                    @elseif ($productstock->is_dispatch == 3)
                                        {!! '<span class="badge bg-danger p-2  font-11 fw-normal"><i class="fas fa-times-circle me-1"></i>Declined</span>' !!}
                                    @endif
                                    @endif
    </div>
                                 @if($productstock->is_erp == 2)
                                   <div class="d-flex align-items-center justify-content-between gap-2 my-2">
                                      @if($productstock->status == 0)
                                        <button wire:click="acceptRequest({{ $productstock->id }})"
                                            class="btn btn-sm {{ $productstock->status == 1 ? 'btn-outline-success' : 'btn-outline-primary' }}"
                                            {{ $productstock->status == 1 ? 'disabled' : '' }}>
                                            {{ $productstock->status == 1 ? 'Accepted' : 'Accept' }}
                                        </button>
                                        <a wire:click="addComment({{ $productstock->id }})"
                                            class="btn-outline-danger btn btn-sm" > Decline  <i class="spinner-border spinner-border-sm" wire:loading wire:target="addComment"></i></a>
                                     
                                     @endif
                                     
                                   </div>
                                   @endif
                                   
                                   <div class="mb-2">
                                      @if ($productstock->jobcardPdf && $productstock->jobcardPdf->isNotEmpty()) 
                                        @foreach ($productstock->jobcardPdf as $jobcard)
                                        <div class="text-end">
                                            <a href="{{ asset($jobcard->file) }}" download class="btn-outline-success btn btn-sm">
                                                <i class="lni lni-download fs-6"></i> <span class="small">Invoice</span>
                                            </a>
                                        </div>
                                        @endforeach
                                    @endif
                                 </div>
                                
                                  
                                 </div>
                        </div>
                     </div>
                  </div>
                    
                    <div class="row">
                    <div class="col-md-4">
                          <div class="card">
                            <div class="card-body">
                                <h6 class="mb-3 fw-semibold d-flex align-items-center justify-content-between">JobCard Details</h6>
                                <div class="border-bottom mb-3 pb-2">
                                 <div class="d-flex align-items-center justify-content-between mb-2">
                                    <p class="mb-0 text-secondary">Date</p>
                                    <p class="mb-0 text-dark"> 
                                       {{ \Carbon\Carbon::parse($productstock->created_at)->format('d M Y h:i:s a') ?? 'NA' }}
                                    </p>
                                 </div>
                                 @if($productstock->cancelled_date)
                                  <div class="d-flex align-items-center justify-content-between mb-2">
                                    <p class="mb-0 text-secondary">Cancellation Date</p>
                                    <p class="mb-0 text-dark"> 
                                       {{ $productstock->cancelled_date ? \Carbon\Carbon::parse($productstock->cancelled_date)->format('d M Y h:i:s a') : 'NA' }}
                                    </p>
                                 </div>
                                 @endif
                                  @if($productstock->accept_date)
                                  <div class="d-flex align-items-center justify-content-between mb-2">
                                    <p class="mb-0 text-secondary">Accept Date</p>
                                    <p class="mb-0 text-dark"> 
                                       {{ $productstock->accept_date ? \Carbon\Carbon::parse($productstock->accept_date)->format('d M Y h:i:s a') : 'NA' }}
                                    </p>
                                 </div>
                                 @endif
                                 @if($productstock->transaction_date)
                                  <div class="d-flex align-items-center justify-content-between mb-2">
                                    <p class="mb-0 text-secondary">Transit Date</p>
                                    <p class="mb-0 text-dark"> 
                                       {{ $productstock->transaction_date ? \Carbon\Carbon::parse($productstock->transaction_date)->format('d M Y h:i:s a') : 'NA' }}
                                    </p>
                                 </div>
                                 @endif
                                 <div class="d-flex align-items-center justify-content-between mb-2">
                                    <p class="mb-0 text-secondary">Transfer Type</p>
                                    <p class="mb-0 text-dark"> 
                                       @if($productstock->transfer_type == 1)
                                          Send
                                         @elseif($productstock->transfer_type == 2)
                                         Return
                                         @endif 
                                    </p>
                                 </div>
                                  @if($productstock->product_type)
                                 <div class="d-flex align-items-center justify-content-between mb-2">
                                    <p class="mb-0 text-secondary">Product Type</p>
                                    <p class="mb-0 text-dark"> 
                                        @if($productstock->product_type == 1)
                                               <span class="badge bg-primary fw-normal"> Fresh Product</span>
                                        @elseif ($productstock->product_type == 2)
                                              <span class="badge bg-danger fw-normal">  Defective Product</span>
                                        @endif 
                                    </p>
                                 </div>
                                 @endif
                                  <div class="d-none align-items-center justify-content-between mb-2">
                                       @php
                                         $receiverDetails = getReceiverDetails($productstock,);
                                         $Admin = $receiverDetails['Admin'];
                                         $serviceCenter = $receiverDetails['serviceCenter']; 
                                       @endphp 
                                    <p class="mb-0 text-secondary">From</p>
                                    <p class="mb-0 text-dark"> 
                                       {{ ucfirst($receiverDetails['Admin']->name) ?? 'N/A' }}
                                    </p>
                                 </div>
                                 <div class="d-none align-items-center justify-content-between mb-2">
                                    <p class="mb-0 text-secondary">To</p>
                                    <p class="mb-0 text-dark"> 
                                       {{ $receiverDetails['serviceCenter']->name ?? 'N/A' }}
                                    </p>
                                 </div>
                                 <div class="d-flex align-items-center justify-content-between mb-2">
                                    <p class="mb-0 text-secondary">Remark</p>
                                    <p class="mb-0 text-dark"> 
                                       {{ ucfirst($productstock->remark) ?? 'N/A' }}
                                    </p>
                                 </div>
                               
                              </div>
                             @if(!empty($transaction))
                               <h6 class="mb-3 fw-semibold d-flex align-items-center justify-content-between">Dispacth Details</h6>
                                <div class="border-bottom mb-3 pb-2">
                                 <div class="d-flex align-items-center justify-content-between mb-2">
                                    <p class="mb-0 text-secondary">Dispatch Date</p>
                                    <p class="mb-0 text-dark"> 
                                       {{ \Carbon\Carbon::parse($transaction->dateOfDispach)->format('d M Y h:i:s a') ?? 'NA'}}
                                    </p>
                                 </div>
                                 <div class="d-flex align-items-center justify-content-between mb-2">
                                    <p class="mb-0 text-secondary">Currier Name</p>
                                    <p class="mb-0 text-dark"> 
                                       {{ $transaction->currierName ?? 'NA'}}
                                    </p>
                                 </div>
                                 <div class="d-flex align-items-center justify-content-between mb-2">
                                    <p class="mb-0 text-secondary">Docket Number</p>
                                    <p class="mb-0 text-dark"> 
                                       {{ $transaction->billNoDispach ?? 'NA'}}
                                    </p>
                                 </div>
                                                                 @if(!empty($transaction->dispatchImg->file))
                                <div class="d-flex align-items-center justify-content-between mb-2">

                                    {{-- Label --}}
                                    <p class="mb-0 text-secondary">Attachment</p>

                                    {{-- File Preview --}}
                                    <div class="text-end">

                                        @php
                                            $file = $transaction->dispatchImg->file ?? '';
                                            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                        @endphp

                                        {{-- IMAGE --}}
                                        @if(in_array($ext, ['jpg','jpeg','png','webp']))
                                            <a href="{{ asset($file) }}" target="_blank">
                                                <img src="{{ asset($file) }}" 
                                                    class="img-thumbnail" 
                                                    style="width:80px; height:80px; object-fit:cover;">
                                            </a>

                                        {{-- DOCUMENT --}}
                                        @elseif(!empty($file))
                                            <a href="{{ asset($file) }}" 
                                            download 
                                            class="d-flex flex-column align-items-center text-decoration-none">

                                                <i class="fa fa-file-pdf text-danger" style="font-size:20px;"></i>
                                                <small class="text-muted mt-1">Download</small>
                                            </a>
                                        @endif

                                    </div>

                                </div>
                                @endif
                                 </div>
                            @endif
                              @if($productstock->is_dispatch == 3)
                              <h6 class="mb-3 fw-semibold d-flex align-items-center justify-content-between">Decline Details</h6>
                                <div class="border-bottom mb-3 pb-2">
                                    @if($productstock->decline_date)
                                     <div class="d-flex align-items-center justify-content-between mb-2">
                                    <p class="mb-0 text-secondary">Date</p>
                                    <p class="mb-0 text-dark"> 
                                       {{ $productstock->decline_date ? \Carbon\Carbon::parse($productstock->decline_date)->format('d M Y h:i:s a') : 'NA' }}
                                    </p>
                                    </div>
                                    @endif
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                    <p class="mb-0 text-secondary">Comment</p>
                                    <p class="mb-0 text-dark"> 
                                       {{ $productstock->comment ?? 'NA'}}
                                    </p>
                                    </div>
                                </div>
                                @endif
                            </div>
                         </div>
                    </div>
                     <div class="col-md-8">
                         <div class="card">
                            <div class="card-body h-100">
                                  <h6 class="mb-3 fw-semibold d-flex align-items-center justify-content-between">Product Info</h6>
                                 <div class="col-md-12 table-responsive pb-1 border-bottom">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>Material Name</th>
                                                        <th>Material Code</th>
                                                        <th>Serial Number</th>
                                                        <th>Model Number</th>
                                                        <th>Quantity</th>
                                                        <th>Price</th>
                                                     </tr>
                                                </thead>
                                                <tbody>
                                                    @if(!empty($productstock))
                                                  
                                                    @foreach($productstock->jobcardProduct as $productStockChallan)
                                                    <tr>
                                                          <td>{{$productStockChallan->Product->product_name}}</td>
                                                          <td>{{$productStockChallan->Product->hsn_number}}</td>
                                                         <td>
                                                            
                                                            <span class="text-wrap" style="width:200px; display: block;">
                                                            @php
                                                            $seriaNumber = $productStockChallan->jobcard_serial_numbers;
                                                            $product_id = $productStockChallan->product_id;
                                                            $formateSerialNumbers = ''; 
                                                             $formateSerialNumbers = convertSerialNumber($seriaNumber,$productstock);
                                                        @endphp
                                                        {{ $formateSerialNumbers }}
                                                         </span>
                                                        
                                                           </td>
                                                          <td>{{$productStockChallan->Product->model_num ?? 0}}</td>
                                                          <td>{{$productStockChallan->quantity}}</td>
                                                          <td>{{$productStockChallan->price ?? 0}}</td>
                                                        </tr>
                                                        @endforeach
                                                    @endif
                                                </tbody>
                                            </table>
                                        </div>
                                          
                            </div>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </div>
</div>
@section('footerscript')
    <script>
        document.addEventListener('livewire:init', () => {
            // Initialize Select2
            $('#serailnumber').select2({ placeholder: "Select Serail Number"
            }).on('change', function() { 
                @this.set('serailNumber', $(this).val());
            });
            $('#product_id').select2({ placeholder: "Select State"
            }).on('change', function() { @this.set('product_id', $(this).val());
            });
            Livewire.hook('morphed', (message, component) => {
                $('#serailnumber').select2({
                    placeholder: "Select Serail Number"
                });
                $('#product_id').select2({
                    placeholder: "Select State"
                });
            });
        });
    </script>
@endsection

