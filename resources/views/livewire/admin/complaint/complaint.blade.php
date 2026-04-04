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
    @if ($isAdd || $isEdit)
        <livewire:admin.complaint.creat-complaint-controller :type="$isEdit ? 1 : 0" :edit-id="$editId" />
    @else
        <!-- Success Message -->
        @if (session()->has('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif
<div wire:loading class="global-loader" wire:target="updateStatus,filter">
        <div class="custom-loader"></div>
    </div>
        <div class="card">
            <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="breadcrumb-title" style="border: none;">Complaint List</div>
                <div class="">
                    {{-- <a href="javascript:;" wire:click="create" class="btn btn-primary radius-30"><i
                            class="bx bxs-plus-square"></i>Add</a> --}}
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
                    <select class="form-select form-select-sm" wire:model="service_center" id="service_center">
                        <option value="">Select Service Center</option>
                        @foreach($servicecenters as $servicecenter)
                            <option value="{{ $servicecenter->id }}">{{ ucwords($servicecenter->name) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-4 mt-2">
                
    <input class="form-control" placeholder="Pick Dates" id="kt_daterangepicker_1"/>
    </div>
     <div class="col-12 text-end mt-3">
         <a href="javascript:void(0);" class="btn btn-success btn-sm" wire:click="filter()">Apply</a>
         <a href="javascript:void(0);" class="btn btn-danger btn-sm" wire:click="clear()">Clear</a>
            </div>
            </div>
        </div>
    </div>
        <div class="card mt-4">
            <div class="card-body orderPage">
                 <div class="row">
                      <div class="col-md-8 text-end">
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
            <div class="col-md-4 text-end">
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
                                        <th>Complaint Code</th>
                                        <th>Service Center</th>
                                         <th>Product</th>
                                        <th>In Warranty</th>
                                        <th> Date</th>
                                        <th>Customer Info</th>
                                       
                                        <th>Service Code </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($complaints as $index => $complaint)
                                     @php
                            $status_data = getComplaintStatus($complaint);
                        @endphp
                                        <tr class="{{ $status_data['row_class'] }} text-white" 
                            style="cursor: pointer;" 
                            wire:click="redirectToDetail({{ $complaint->id }})" 
                            onmouseover="this.classList.add('dt-highlight')" 
                            onmouseout="this.classList.remove('dt-highlight')">
                                            <td>{{ $complaints->firstItem() + $index }}</td>
                                            <td>
                                                {{ $complaint->complain_code }}
                                            </td>
                                            <td>{{ ucfirst($complaint->serviceCenter?->name) }}</td>
                                             <td>{{ $complaint->ProductDetails->product_name .' - '. $complaint->ProductDetails->model_num }}</td>
                                            <td> {{ ucfirst($complaint->inWarranty) }} </td>
                                            <td>{{ \Carbon\Carbon::parse($complaint->created_at)->format('d/m/Y h:i A') }}</td>
                                            <td><i class="fadeIn animated bx bx-user"></i> {{ ucwords($complaint->Customer->full_name) }} {!! $complaint->Customer->phone ? '<br><i class="lni lni-phone"></i> ' . $complaint->Customer->phone : '' !!}</td>
                                           
                                             <td>{{ $complaint->service_complaint_code }}</td>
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
    @endif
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
            
            $('#service_center').select2({placeholder: "Select Service Center"}).on('change', function () {
                @this.set('service_center', $(this).val());
            });
            
             Livewire.hook('morphed', (message, component) => {
                $('#product_id').select2({ placeholder: "Select Product"});
                $('#customer_id').select2({ placeholder: "Select Customer"});
                $('#service_code').select2({ placeholder: "Select Service Code"});
                $('#service_center').select2({ placeholder: "Select Service Center"});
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
