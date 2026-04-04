<div>
    <style>
        .readyDispatch {
            background-color: #0fb5ae !important;
        }

        .readyDispatch .nav-link,
        .readyDispatch.nav-link {
            background-color: #0fb5ae !important;
            color: #fff !important;
        }
    </style>
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <!-- Add/Edit Modal -->
<div wire:loading class="global-loader" wire:target="updateStatus,filter">
        <div class="custom-loader"></div>
    </div>
    <div class="modal @if ($showModal) show @endif" tabindex="-1"
        style="opacity:1; background-color:#0606068c; display:@if ($showModal) block @endif">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form wire:submit.prevent="@if($showReplacement) store @elseif($RWR) storeRWR @endif">
                    <div class="modal-header">
                        <h4 class="modal-title">@if($showReplacement) Replacement @elseif($RWR) RWR @endif</h4>
                        <button type="button" class="btn-close" wire:click="$set('showModal', false)"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-3">
                        @csrf
                        <div class="row g-3">
                            @if ($showReplacement)
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Complaint Number</label>
                                    <input type="text" wire:model="complaintNumber" class="form-control" readonly>
                                </div>
                                @error('defectiveproduct') <span class="text-danger error">{{ $message }}</span>   @enderror
                            </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Product Name<sup class="text-danger">*</sup></label>
                                        <input type="text" wire:model="defectiveproduct" class="form-control" readonly>
                                    </div>
                                    @error('defectiveproduct') <span class="text-danger error">{{ $message }}</span>   @enderror
                                </div>
                                @if ($isSerialNumber)
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="form-label">Org Serial Number</label>
                                            <textarea class="form-control" wire:model="defectiveSerialNumber" id=""  readonly rows="3">{{$defectiveSerialNumber}}</textarea>
                                        </div>
                                        @error('defectiveproduct') <span class="text-danger error">{{ $message }}</span>   @enderror
                                    </div>
                                @else
                                    <input type="text" class="form-control" wire:model="defectiveSerialNumber" readonly>
                                @endif
                                @if ($isSerialNumber)
                                    <div class="col-md-12">
                                        <div class="form-group mb-3">
                                            <label for="file" class="form-label">Excel file</label>
                                            <input type="file" id="file" wire:model="serialNoFile" class="form-control">
                                            @error('serialNoFile') <span class="error text-danger">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                @else
                                    <input type="text" class="form-control" wire:model="unknownSerialQty" placeholder="Enter Unknown Serial Number Qty" >
                                    @error('unknownSerialQty') <span class="error text-danger">{{ $message }}</span> @enderror
                                @endif

                                {{-- <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Product Serial Number</label>
                                        <select class="form-select" wire:model="replacementSerialNumber">
                                            <option value="">Select Serial Number </option>
                                            @foreach($product?->jobcardProductSerialNumber as $productSerialNumber)
                                            <option value="{{ $productSerialNumber->id }}">{{ $productSerialNumber->serial_number }}</option>
                                           @endforeach
                                        </select>
                                    </div>
                                    @error('product_name')
                                        <span class="text-danger error">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-6 py-2">                        
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="1" id="flexCheckDefault" name="without_serial_number" wire:model="without_serial_number">
                                        <label class="form-check-label" for="flexCheckDefault">
                                            Without Serial Number
                                        </label>
                                      </div>
                                </div> --}}

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        wire:click="$set('showModal', false)" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">
                                            {{ $isEdit ? 'Update' : 'Create' }}
                                            <i class="spinner-border spinner-border-sm" wire:loading></i>
                                        </button>
                                </div>
                                @elseif($RWR)
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label">Remark<sup class="text-danger">*</sup></label>
                                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" wire:model="RwrRemark"></textarea>
                                    </div>
                                    @error('RwrRemark') <span class="text-danger error">{{ $message }}</span>   @enderror
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        wire:click="$set('showModal', false)" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">
                                            {{ $isEdit ? 'Update' : 'Create' }}
                                            <i class="spinner-border spinner-border-sm" wire:loading></i>
                                        </button>
                                </div>
                                @endif
                        
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title" style="border: none;">Complaint List</div>
            <div class="">
                
                <a href="{{ route('create.complaint') }}" class="btn btn-primary radius-30"><i
                        class="bx bxs-plus-square mx-auto"></i>Add</a>
                        
            </div>
        </div>
    </div>
     <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-4">
                    <input type="text" class="form-control form-control-sm" placeholder="Search Complaint Number..." wire:model="complaint_no">
                </div>
                <div class="col-4">
                    <select class="form-select form-select-sm" wire:model="productId" id="product_id">
                        <option value="">Select Product</option>
                        @foreach($products as $product)
                            <option value="{{ $product->ProductDetails->id }}">{{ $product->ProductDetails->product_name .' - '. $product->ProductDetails->model_num }}</option>
                        @endforeach
                    </select>
                </div>
                 <div class="col-4">
                    <select class="form-select form-select-sm" wire:model="customer_id" id="customer_id">
                        <option value="">Select Customer</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->Customer->id }}">{{ $customer->Customer->full_name .' - '. $customer->Customer->phone }}</option>
                        @endforeach
                    </select>
                </div>
                 <div class="col-4 mt-2">
                    <select class="form-select form-select-sm" wire:model="service_code" id="service_code">
                        <option value="">Select Service Code</option>
                        @foreach($serviceCodes as $serviceCode)
                            <option value="{{ $serviceCode->service_complaint_code }}">{{ $serviceCode->service_complaint_code }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-4 mt-2">
                
    <input class="form-control" placeholder="Pick Dates" id="kt_daterangepicker_1"/>
    </div>
     <div class="col-4 text-end mt-3">
         <a href="javascript:void(0);" class="btn btn-success btn-sm" wire:click="filter()">Apply</a>
         <a href="javascript:void(0);" class="btn btn-danger btn-sm" wire:click="clear()">Clear</a>
            </div>
            </div>
        </div>
    </div>
    <div class="card">
            <div class="card-body orderPage">
                <div class="row">
                <div class="col-8">
                <ul class="nav nav-pills nav-pills-success mb-3 text-white navpillbagdes" role="tablist">
                <li class="nav-item newOrder me-2 mb-2 mobilewidth"  role="presentation">
                    <a href="javascript:;" class="text-white nav-link statusFilter @if($status == 1) active @endif" wire:click="updateStatus(1)">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                           <div class="tab-title">All
                            </div>
                                <span class="badge bg-dark">{{ $all }}</span>
                        </div>
                    </a>
                </li>

                <li class="nav-item holdOrder  me-2 mb-2 mobilewidth" role="presentation">
                    <a href="javascript:;" class="text-white nav-link statusFilter @if($status == 2) active @endif" wire:click="updateStatus(2)">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="tab-title">Pending Dispatch
                            </div>
                                <span class="badge bg-dark">{{ $pending }}</span>
                        </div>
                    </a>
                </li>
                <li class="nav-item readyDispatch me-2 mb-2 mobilewidth" role="presentation">
                    <a href="javascript:;" class="text-white nav-link @if($status == 6) active @endif" wire:click="updateStatus(6)">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="tab-title">Ready to Dispatch
                            </div>
                                <span class="badge bg-dark">{{ $ready_dispatch }}</span>
                        </div>
                    </a>
                </li>
                <li class="nav-item   deliverOrder me-2 mb-2 mobilewidth" role="presentation">
                    <a href="javascript:;" class="text-white nav-link @if($status == 3) active @endif" wire:click="updateStatus(3)">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="tab-title">Replacement
                            </div>
                                <span class="badge bg-dark">{{ $replacement }}</span>
                        </div>
                    </a>
                </li>
                <li class="nav-item  dispatchOrder   me-2 mb-2 mobilewidth" role="presentation">
                    <a href="javascript:;" class="text-white nav-link @if($status == 4) active @endif" wire:click="updateStatus(4)">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="tab-title">Credit Note
                            </div>
                                <span class="badge bg-dark">{{ $credit_note }}</span>
                        </div>
                    </a>
                </li>
                <li class="nav-item cancelOrder me-2 mb-2 mobilewidth" role="presentation">
                    <a href="javascript:;" class="text-white nav-link @if($status == 5) active @endif" wire:click="updateStatus(5)">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                             <div class="tab-title">RWR
                            </div>
                                <span class="badge bg-dark">{{ $rws }}</span>
                        </div>
                    </a>
                </li>
            </ul>
            </div>
            <div class="col-4 text-end">
                <a href="#" wire:click="exportData" class="btn btn-success px-2 rounded-2 fs-14"><i class="fa-solid fa-file-excel"></i> Export Excel
                  <i class="spinner-border spinner-border-sm" wire:loading="" wire:target="exportData"></i>
                  </a>
            </div>
            </div>
        @if (!empty($complaints) && $complaints->count())
                <div class="table-responsive">
                    <table class="table table-bordered data-table order-table table-custom">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Complaint Number</th>
                                <th>Product</th>
                                <th>Customer</th>
                                <th>Service Code </th>
                                <th>Date</th>
                               
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($complaints as $index => $complaint)
                              @php
                            $status_data = getComplaintStatus($complaint);
                        @endphp
                                <tr  class="{{ $status_data['row_class'] }} text-white" 
                            style="cursor: pointer;" 
                            wire:click="redirectToDetail({{ $complaint->id }})" 
                            onmouseover="this.classList.add('dt-highlight')" 
                            onmouseout="this.classList.remove('dt-highlight')">
                                    <td>{{ $complaints->firstItem() + $index }}</td>
                                    <td>
                                        {{ $complaint->complain_code }}
                                        @if((int) ($complaint->has_blocked_serial ?? 0) === 1)
                                            <span class="badge bg-danger ms-1" style="font-size: 10px;">Blocked</span>
                                        @endif
                                    </td>
                                     <td>{{ $complaint->ProductDetails->product_name .' - '. $complaint->ProductDetails->model_num }}</td>
                                    <td><i class="fadeIn animated bx bx-user"></i> {{ ucwords($complaint->Customer->full_name) }} {!! $complaint->Customer->phone ? '<br><i class="lni lni-phone"></i> ' . $complaint->Customer->phone : '' !!}</td>
                                     <td>{{ $complaint->service_complaint_code }}</td>
                                    <td>{{ \Carbon\Carbon::parse($complaint->created_at)->format('d/m/Y h:i A') }}</td>
                                   
                                   
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
                <div class="pagination-wrapper">
                    {{ $complaints->links() }} <!-- Correct pagination links -->
                </div>
        @else
            <div class="my-2">
                <div class="alert alert-info">No Complain found!</div>
            </div>
        @endif
            </div>
    </div>
</div>
@section('footerscript')
<script>
     document.addEventListener('livewire:init', () => {
            $('#product_id').select2({placeholder: "Select Product"}).on('change', function () {
                @this.set('productId', $(this).val());
            });
            
            $('#customer_id').select2({placeholder: "Select Customer"}).on('change', function () {
                @this.set('customer_id', $(this).val());
            });
            
            $('#service_code').select2({placeholder: "Select Service Code"}).on('change', function () {
                @this.set('service_code', $(this).val());
            });
            
             Livewire.hook('morphed', (message, component) => {
                $('#product_id').select2({ placeholder: "Select Product"});
                $('#customer_id').select2({ placeholder: "Select Customer"});
                $('#service_code').select2({ placeholder: "Select Service Code"});
            });
            
            
            $("#kt_daterangepicker_1").daterangepicker({
                locale: {
                    cancelLabel: 'Clear',
                },
                ranges: {
                    'Today': [moment(), moment()],
                    'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                    'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                    'This Month': [moment().startOf('month'), moment().endOf('month')],
                    'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
                },
            });
            
             $('#kt_daterangepicker_1').on('apply.daterangepicker', function(ev, picker) {
                let startDate = picker.startDate.format('YYYY-MM-DD');
                let endDate = picker.endDate.format('YYYY-MM-DD');
                
                @this.set('startDate', startDate);
                @this.set('endDate', endDate);
            });
              $('#kt_daterangepicker_1').on('cancel.daterangepicker', function(ev, picker) {
                    @this.set('startDate', null);
                    @this.set('endDate', null);
                });
        });
</script>
@endsection