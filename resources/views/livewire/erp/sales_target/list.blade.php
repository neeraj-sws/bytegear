<div>
    <div wire:loading class="global-loader">
        <div class="custom-loader"></div>
    </div>
    <!-- Scheme List -->
    <div class="card">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title pe-2" style="border: none;"><i class="bx bx-chart"></i> Sales Targets</div>
            <div class="">
                @if(getRoleAccessRoute(['route' => 'erp.sales_target.create']))
                <a href="{{route('erp.sales_target.create')}}" wire:click="create" class="btn btn-primary radius-30"><i
                        class="bx bxs-plus-square"></i>Add</a>
                        @endif
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-body">
         <div class="row justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div class="col-auto">
                <div class="dataTables_length text-left" id="datatable_length">
                    <label class="d-flex align-items-center">
                        Show&nbsp; 
                        <select wire:model="perPage" aria-controls="datatable" class="custom-select custom-select-sm form-select form-control-sm">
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
                    <input type="text" class="form-control w-50" placeholder="Search" wire:model.live="search">
                </div>
            </div>
        </div>

            <div class='nav nav-pills nav-pills-success mb-3 text-white navpillbagdes justify-content-start'>
<div class='nav-item me-2 mb-2 mobilewidth deliverOrder @if($activeState == 1) border border-dark @endif' >
                  <a href='#' wire:click.prevent="$set('activeState', 1)" class="text-white nav-link statusFilter"> 
                  <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="tab-title">Active
                            </div>
                                <span class="badge bg-dark">{{$activeCount}}</span>
                        </div>
                  </a>
              </div>
              <div class='nav-item cancelOrder me-2 mb-2 mobilewidth @if($activeState == 0) border border-dark @endif' >
                  <a href='#' wire:click.prevent="$set('activeState', 0)" class="text-white nav-link statusFilter"> 
                  <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="tab-title">In Active
                            </div>
                                <span class="badge bg-dark ">{{$inactiveCount}}</span>
                        </div>
                  </a>
              </div>
            </div>
        @if (!empty($items) && $items->count())
        <div class="table-responsive">
            <table class="table table-bordered data-table order-table">
                <thead>
                    <tr style="background-color: #f7f7ff">
                        <th>S.No.</th>
                        <th>Title</th>
                        <th>Target Amount</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Sales Man</th>
                        <th>Status</th>
                        <th>Create Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $index => $item)
                   <tr class=" text-dark">
                        <td>{{ $items->firstItem() + $index }}</td>
                        <td>
                        {{$item->title}}                               
                        </td>
                        <td> ₹{{number_format($item->total_amount,2)}}</td>
                        <td> {{$item->start_date}}</td>
                        <td> {{$item->end_date}} </td>
                        <td>
                        {{ !empty($item->salesPerson)?  $item->salesPerson->full_name : 'NA' }}                                
                        </td>
                       
                        <td>
                                <div class="form-check form-switch">
                                            <input  class="form-check-input" id='checkbox-{{$item->id}}'  type="checkbox"  wire:change="toggleStatus({{ $item->id }}, {{ $item->status == 1 ? 0 : 1 }})"   {{ $item->status == 1 ? 'checked' : '' }}>
                                        </div>
                                </td>                           
                        </td>
                        <td>
                        {{$item->created_at ? $item->created_at->format('d-m-Y h:i  A') : 'NA' }}
                        </td>
                        <td>
                                @if(getRoleAccessRoute(['route' => 'erp.sales_target.edit']))
                            <a href="{{ route('erp.sales_target.edit', ['id' => $item->id]) }}"  class="btn btn-sm p-0"><i
                                    class="bx bxs-edit"></i> <span class="small"></span></a>
                                    @endif
                                @if(getRoleAccessRoute(['route' => 'erp.sales_target.delete']))
                            <a wire:click="confirmDelete({{ $item->id }})" class="btn btn-sm p-0"><i
                                    class="fadeIn animated bx bx-trash"></i> <span class="small"></span></a>
                                @endif    
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="pagination-wrapper">
            {{ $items->links() }} <!-- Correct pagination links -->
        </div>
    </div>
    </div>
    @else
    <div class="my-2">
        <div class="alert alert-info">No Sales Target found!</div>
    </div>
    @endif

</div>
