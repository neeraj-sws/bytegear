<div>
    
  <div wire:loading class="global-loader">
        <div class="custom-loader"></div>
    </div>
      <div class="modal @if ($showModal) show @endif" tabindex="-1"
        style="opacity:1; background-color:#0606068c; display:@if($showModal == 'show')block @endif">
        {{-- <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form wire:submit.prevent="store">
                    <div class="modal-header">
                        <h4 class="modal-title">Send Mail</h4>
                        <button type="button" class="btn-close" wire:click="$set('showModal', false)"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body ">
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Holiday Tittle<sup class="text-danger">*</sup></label>
                                    <input type="text" wire:model="tittle" class="form-control"
                                        placeholder="Enter Name ..." value="">
                                    @error('tittle')
                                    <span class="text-danger error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Date<sup class="text-danger">*</sup></label>
                                    <input type="date" name="holiday_date" class="form-control"
                                        wire:model="holiday_date" value="">
                                    @error('holiday_date')
                                    <span class="text-danger error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Status<sup class="text-danger">*</sup></label>
                                    <select class="form-select" wire:model="status">
                                        <option value=""> Select Status </option>
                                        <option value="1"> Active</option>
                                        <option value="0"> Inactive </option>
                                    </select>
                                    @error('status')
                                    <span class="text-danger error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                    </div>


                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="$set('showModal', false)"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create <i
                                class="st_loader spinner-border spinner-border-sm" style="display:none;"></i></button>
                    </div>
                </form>
            </div>
        </div> --}}
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-light text-white">
                    <h5 class="modal-title text-black" id="sendMailModalLabel">Send Mail</h5>
                    <button type="button" class="btn-close" wire:click="$set('showModal', false)"
                        data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3 border-bottom d-flex ">
                        <label for="emailTo" class="form-label">From:</label>
                        <h1 class="ms-4 badge rounded-pill bg-light text-dark">{{env('MAIL_FROM_ADDRESS')}}</h1>
                    </div>
                    <div class="mb-3 d-flex">
                        <label for="emailTo" class="form-label">To:</label>
                        <input type="email" wire:model='email' class="ms-3 form-control" id="emailTo"
                            placeholder="Enter recipient's email">
                    </div>

                    <div class="mb-3 border-bottom d-flex ">
                        <label for="emailTo" class="form-label">Subject:</label>
                        <p class="ms-3"><strong>{{'Bytegear Order: ' . $order?->po_number}}</strong></p>
                    </div>

                    <div class="email-preview" style="cursor:not-allowed;">
                        {!! $emailContent !!}
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="$set('showModal', false)"
                            data-bs-dismiss="modal">Cancel</button>
                        <a wire:click='sentMail' class="btn btn-primary">Send Mail <i
                                class="spinner-border spinner-border-sm" wire:loading wire:target="sentMail"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap">
            <div class="breadcrumb-title pe-2" style="border: none;"><i class="bx bx-package"></i> Primary Orders</div>
            <div class="pe-3">
                <a wire:click='export' class="btn btn-primary radius-30  mt-2"><i
                    class="lni lni-exit-down"></i>Export
                    <i class="spinner-border spinner-border-sm" wire:loading wire:target="export"></i>
                    </a>
                    @if(getRoleAccessRoute(['route' => 'erp.primary_order.create']))
                <a href="{{ route('erp.primary_order_add')}}" class="btn btn-primary radius-30  mt-2"><i
                    class="bx bxs-plus-square"></i>Add </a>
                    @endif
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-body">
            <div class="row">
            <div class="col-lg-3 col-sm-4 mb-2">
                <input type="text" class="form-control" placeholder="Search PO" wire:model.live="po">
            </div>
            <div class="col-lg-3 col-sm-4 mb-2">
                <select id="distributor_id" class="form-select"  wire:model.change="distributor_id" >
                    <option value="">Select Distributor</option>
                    @foreach($distributors as $dist)
                        <option value="{{ $dist->id }}">{{ $dist->full_name }}</option>
                    @endforeach
                  </select>
            </div>
           
            <div class="col-auto ms-sm-auto text-sm-end">
                <button type="button" class="mr-2 btn btn-info text-white" wire:click="resetFilter">Clear</button>
             </div>
            </div>
            
        </div>
    </div>

    <div class="card mt-4">
       
        <div class="card-body orderPage">
        <ul class="nav nav-pills nav-pills-success mb-3 text-white navpillbagdes" role="tablist">
                <li class="nav-item newOrder me-2 mb-2 mobilewidth"  role="presentation">
                    <a href="javascript:;" class="text-white nav-link statusFilter @if($status == 1) active @endif" wire:click="updateStatus(1)">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                           <div class="tab-title">Unassign
                            </div>
                                <span class="badge bg-dark">{{ $unassign }}</span>
                        </div>
                    </a>
                </li>

                <li class="nav-item dispatchOrder me-2 mb-2 mobilewidth" role="presentation">
                    <a href="javascript:;" class="text-white nav-link statusFilter @if($status == 2) active @endif" wire:click="updateStatus(2)">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="tab-title">Approved
                            </div>
                                <span class="badge bg-dark">{{ $approved }}</span>
                        </div>
                    </a>
                </li>

                <li class="nav-item holdOrder me-2 mb-2 mobilewidth" role="presentation">
                    <a href="javascript:;" class="text-white nav-link @if($status == 3) active @endif" wire:click="updateStatus(3)">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="tab-title">Pending
                            </div>
                                <span class="badge bg-dark">{{ $pending }}</span>
                        </div>
                    </a>
                </li>

                <li class="nav-item deliverOrder me-2 mb-2 mobilewidth" role="presentation">
                    <a href="javascript:;" class="text-white nav-link @if($status == 5) active @endif" wire:click="updateStatus(5)">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="tab-title">Delivered
                            </div>
                                <span class="badge bg-dark">{{ $deliver }}</span>
                        </div>
                    </a>
                </li>

                <li class="nav-item cancelOrder me-2 mb-2 mobilewidth" role="presentation">
                    <a href="javascript:;" class="text-white nav-link @if($status == 4) active @endif" wire:click="updateStatus(4)">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                             <div class="tab-title">Cancel
                            </div>
                                <span class="badge bg-dark">{{ $cancel }}</span>
                        </div>
                    </a>
                </li>
            </ul>
            
            
            
            
                <div class="row justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div class="col-auto">
                <div class="dataTables_length text-left" id="datatable_length">
                    <label class="d-flex align-items-center">
                        Show&nbsp; 
                        <select wire:model.live="perPage" aria-controls="datatable" class="custom-select custom-select-sm form-select form-control-sm">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100000">All</option>
                        </select>
                        &nbsp;entries
                    </label>
                </div>                
            </div>
            <!--<div class="col-5"></div>-->
            <div class="col-md-4 col-sm-5 col-10">
                <div class="d-flex justify-content-sm-end align-items-center">Search&nbsp;
                    <input type="text" class="form-control w-50" placeholder="Search" wire:model.live="po">
                </div>
            </div>
        </div>
        
            
        
            @if (!empty($primaryorders) && $primaryorders->count())
            <div class="table-responsive table-container">
                <table class="table table-bordered data-table order-table table-custom">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Po.No.</th>
                            <th>Distributor Name</th>
                            <th>Status</th>
                            <th>Create Date</th>
                            <th>Amount</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($primaryorders as $index => $primaryorder)
                        @php
                            $status_data = getPrimaryOrderStatus($primaryorder);
                        @endphp
                        <tr 
                            class="{{ $status_data['row_class'] }} text-white" 
                            style="cursor: pointer;"  
                            onmouseover="this.classList.add('dt-highlight')" 
                            onmouseout="this.classList.remove('dt-highlight')"
                        >
                            <td wire:click="redirectToDetail({{ $primaryorder->id }})">{{ $primaryorders->firstItem() + $index }}</td>
                            <td wire:click="redirectToDetail({{ $primaryorder->id }})">
                                {{$primaryorder->po_number}}
                            </td>
                            <td wire:click="redirectToDetail({{ $primaryorder->id }})">{{ $primaryorder->distributor->full_name ?? 'NA' }} <br> <i class="fa fa-phone" aria-hidden="true"></i>{{$primaryorder->distributor->phone?? 'NA'}}<br></td>
                            <td wire:click="redirectToDetail({{ $primaryorder->id }})">
                            <span class=" "><b>{{ $status_data['status_label'] }}</b></span>
                            </td>
                           <td wire:click="redirectToDetail({{ $primaryorder->id }})">{{ formatDate($primaryorder->created_at) }}</td>
                            <td wire:click="redirectToDetail({{ $primaryorder->id }})">{{ !empty($primaryorder->amount)? '₹'. number_format($primaryorder->amount,2) : 'NA' }}</td>
                        
                            <td class='text-center postition-relative'>
                         <a wire:click='shareEmail({{$primaryorder->id}})' class='btn btn-primary'>
                              <i class="bx bxs-share mx-auto"></i>
                              <i class="spinner-border spinner-border-sm" wire:loading wire:target="shareEmail({{$primaryorder->id}})"></i>
                            </a>

                            </td>
                        
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
            <div class="pagination-wrapper">
                {{ $primaryorders->links() }} <!-- Correct pagination links -->
            </div>
        </div>
        @else
        <div class="my-2">
            <div class="alert alert-info">No Orders found!</div>
        </div>
        @endif
    </div>


</div>



<script>
    document.addEventListener('livewire:init', () => {
        // Initialize Select2
        $('#distributor_id').select2({placeholder: "Select Distributor"}).on('change', function () {
            @this.set('distributor_id', $(this).val());
        });
 
        // Re-initialize on DOM updates
        Livewire.hook('morphed', (message, component) => {
            $('#distributor_id').select2({placeholder: "Select Distributor"});
        });
    });
</script>