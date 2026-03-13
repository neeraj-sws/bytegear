<div>
    <!-- Success Message -->
    @if (session()->has('message'))
    <div class="alert alert-success">{{ session('message') }}</div>
    @endif
     <div wire:loading class="global-loader">
        <div class="custom-loader"></div>
    </div>
    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap">
            <div class="breadcrumb-title pe-2" style="border: none;"><i class="bx bx-shopping-bag"></i> Orders</div>
            <div class="">
                 <a wire:click='customerexport' class="btn btn-primary radius-30 mobilewidth mb-2"><i
                        class="lni lni-exit-down"></i>Customer Export
                        <i class="spinner-border spinner-border-sm" wire:loading wire:target="customerexport"></i>
                        </a>
                               <a wire:click='cutomerExport' class="btn btn-primary radius-30 mobilewidth mb-2"><i
                        class="lni lni-exit-down"></i>Without Order Customer
                        <i class="spinner-border spinner-border-sm" wire:loading wire:target="cutomerExport"></i>
                        </a>
              <a wire:click='export' class="btn btn-primary radius-30 mobilewidth mb-2"><i
                        class="lni lni-exit-down"></i>Export
                        <i class="spinner-border spinner-border-sm" wire:loading wire:target="export"></i>
                        </a>
            </div>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-body">
            <div class="row">
            <div class="col-lg-3 col-sm-4 mb-2">
                <input type="text" class="form-control" placeholder="Search Party" wire:model.live="party">
            </div>
            <div class="col-lg-3 col-sm-4 mb-2">
                <select id="distributor_id" class="form-select"  wire:model.change="distributor_id" >
                    <option value="">Select Distributor</option>
                    @foreach($distributors as $dist)
                        <option value="{{ $dist->id }}">{{ $dist->full_name }}</option>
                    @endforeach
                  </select>
            </div>
           
            <div class="col-lg-3 col-sm-4 mb-2">
                <select id="sale_id" class="form-select"  wire:model.change="sale_id">
                    <option value="">Select Sales Person</option>
                    @foreach($sales as $sale)
                        <option value="{{ $sale->id }}">{{ $sale->full_name }}</option>
                    @endforeach
                  </select>
            </div>
           
           
            <div class="col-auto ms-sm-auto text-sm-end">
                <button type="button" class="mr-2 btn btn-info text-white" wire:click="resetFilter">Clear</button>
             </div>
            </div>
            
        </div>
    </div>
    <div class="card">
      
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
                    <input type="text" class="form-control w-50" placeholder="Search" wire:model.live="party">
                </div>
            </div>
        </div>
        
            @if (!empty($orders) && $orders->count())
            <div class="table-responsive table-container">
                <table class="table table-bordered data-table order-table table-custom">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Payment Terms</th>
                            <th>Dispatched Details</th>
                            <th>Sales Person</th>
                            <th>Distributor</th>
                            <th>Status</th>
                            <th>Item Count</th>
                            <th>Create Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $index => $order)
                        @php
                            $status_data = getOrderStatus($order);
                        @endphp
                        <tr 
                            class="{{ $status_data['row_class'] }} text-white" 
                            style="cursor: pointer;" 
                            wire:click="redirectToDetail({{ $order->id }})" 
                            onmouseover="this.classList.add('dt-highlight')" 
                            onmouseout="this.classList.remove('dt-highlight')"
                        >
                                                    <td>{{ $orders->firstItem() + $index }}</td>
                            <td>
                                {{$order->party_name}} <br> <i class="fa fa-phone" aria-hidden="true"></i> {{$order->number}} <br><i class="fa-solid fa-city"></i> {{$order?->city_name?->city_name}}
                            </td>
                            <td>{{ $order->payment_term }}</td>
                            <td>{{ !empty($order->dispached)?  $order->dispached : 'NA' }}</td>
                            <td>{{ !empty($order->salesPerson)?  $order->salesPerson->full_name : 'NA' }}</td>
                            <td class="text-wrap">{{ !empty($order->distributor)?  $order->distributor->full_name : 'NA' }}</td>
                            <td>
                            <span class=" "><b>{{ $status_data['status_label'] }}</b></span>
                            </td>
                            <td>{{ !empty($order->order_item)? App\Models\OrderItem::where('order_code',$order->code)->count() : 'NA' }}</td>
                            <td>{{ formatDate($order->created_at) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
            <div class="pagination-wrapper">
                {{ $orders->links() }} <!-- Correct pagination links -->
            </div>
       
        @else
        <div class="my-2">
            <div class="alert alert-info">No Orders found!</div>
        </div>
        @endif
    </div>
 </div>
</div>


<script>
    document.addEventListener('livewire:init', () => {
        // Initialize Select2
        $('#distributor_id').select2({placeholder: "Select Distributor"}).on('change', function () {
            @this.set('distributor_id', $(this).val());
        });

        $('#sale_id').select2({ placeholder: "Select Sales Person"}).on('change', function () {
            @this.set('sale_id', $(this).val());
        });

       
        // Re-initialize on DOM updates
        Livewire.hook('morphed', (message, component) => {
            $('#distributor_id').select2({placeholder: "Select Distributor"});
            $('#sale_id').select2({ placeholder: "Select Sales Person"});
        });
    });
</script>