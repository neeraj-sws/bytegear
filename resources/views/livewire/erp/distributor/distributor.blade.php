<div>
     <div wire:loading class="global-loader">
        <div class="custom-loader"></div>
    </div>
    @if ($isAdd || $isEdit)
        <livewire:erp.distributor.step-controller :type="$isEdit ? 1 : 0" :edit-id="$editId" />
    @else
        <!-- Success Message -->
        @if (session()->has('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif

     

        <!-- Scheme List -->
        <div class="card mb-3">
            <div class="card-body d-flex justify-content-between align-items-center flex-wrap">
                <div class="breadcrumb-title pe-2 border-0"><i class="bx bx-user"></i> Distributors</div>

                <div class="">
                     @if(getRoleAccessRoute(['route' => 'erp.distributor.create']))
                    <a href="{{ route('erp.distributoraddsteps',0) }}" class="btn btn-primary radius-30"><i
                            class="bx bxs-plus-square"></i>Add</a>
                     @endif
                    {{-- <a wire:click="add()" class="btn btn-primary radius-30 mb-2"><i
                            class="bx bxs-plus-square"></i>Add</a> --}}
                    <button wire:click="export" class="btn btn-primary align-items-center rounded-pill"
                        style="font-size:15px;">
                        <i class="spinner-border spinner-border-sm" wire:loading wire:target="export"></i>
                        Exports<a class="text-white h6 ms-1"><i class="bx bx-download"></i> <span
                                class="small"></span></a>
                    </button>

                </div>

            </div>
        </div>
        {{-- <div class="card">
            <div class="card-body d-flex align-items-center g-3">
                <div class="breadcrumb-title pe-2 me-2">Filter</div>
                <div class="form-group mx-2">
                    <select class="form-select" wire:model="state_id" wire:change="zonesData($event.target.value)">
                        <option value="">-- Select State --</option>
                        @foreach ($states as $state)
                            <option value="{{ $state->id }}">{{ $state->state_title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group mx-2">
                    <select class="form-select" wire:model="zone_id"
                        data-property="zone_id">
                        <option value="">-- Select Zone --</option>
                        @foreach ($zones as $zone)
                            <option value="{{ $zone->id }}">{{ $zone->title }} </option>
                        @endforeach
                    </select>
                </div>
                <button type="button" class="btn btn-primary" wire:click="applyFilter">Apply</button>
            </div>
        </div> --}}
        @php
            // echo '<pre>';
            // print_r($statelist);
            // die();
        @endphp
       <div class='card'>
       <div class='card-body'>
           <div class="row g-3">
            <div class="col-md-3 col-sm-6  pt-2">
                <label class="form-label">Search</label>
                <input type="text" class="form-control" placeholder="Search by Name,Email,Phone"
                    wire:model.live="search">
            </div>
            <div class="col-md-3 col-sm-6 ">
                <div class="form-group mt-2">
                    <label class="form-label">Filter By State</label>
                    <select wire:model.live="stateFilterId" class="form-select" id='state_id'>
                        <option value="">Select State</option>
                        @foreach ($statelist as $state)
                            <option value="{{ $state->id }}">{{ $state->state_title }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 ">

                <div class="form-group mt-2">
                    <label class="form-label">Filter By Zone</label>
                    <select wire:model.change="zoneFilterId" id='zone_id' class="form-select">
                        <option value="">Select Zone</option>
                        @foreach ($zoneslist as $state)
                            <option value="{{ $state->id }}">{{ $state->title }}</option>
                        @endforeach
                    </select>
                </div>
            </div>


            <div class="col-md-3 col-sm-6 ">
                <div class="form-group mt-2">
                    <label class="form-label">Type</label>
                    <select id='type' class="form-select" wire:model.change="typesearch">
                        <option value="">Select Type</option>
                        <option value="t1">T1</option>
                        <option value="t2">T2</option>
                    </select>
                </div>
            </div>
        </div>
                <div class="text-sm-end">
                <button type="button" class="mt-3 ms-4 btn btn-info text-white " wire:click="resetFilter">Clear</button>
        </div>
        </div>
       </div>

        <div class="card mb-3">
            <div class="card-body">
                
          <div class='nav nav-pills nav-pills-success mb-3 text-white navpillbagdes justify-content-start'>
<div class='nav-item deliverOrder me-2 mb-2 mobilewidth @if($activeState == 1) border border-dark @endif' >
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
                                <span class="badge bg-dark">{{$inactiveCount}}</span>
                        </div>
                  </a>
              </div>
            </div>
            
            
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
                    <input type="text" class="form-control w-50" placeholder="Search" wire:model.live="search">
                </div>
            </div>
        </div>
        
            @if (!empty($distributors) && $distributors->count())
                
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>Name</th>
                                    <th>Location</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($distributors as $index => $distributor)
                                    {{-- @php echo '<pre>';print_r($distributor->regionalZons[0]->toArray());die; @endphp   --}}
                                    <tr>
                                        <td>{{ $distributors->firstItem() + $index }}</td>
                                        <td>
                                            <small>
                                            {{ $distributor->code }} ||
                                                {{ $distributor->full_name }}</br>
                                                {{ $distributor->email }}</br>
                                                {{ $distributor->phone }}
                                            </small>
                                        </td>

                                        <td>
                                            @php
                                               $stateZones = $distributor->regionalZons->groupBy(function ($zone) {
                                                    return $zone->states->state_title; 
                                                });
                                            @endphp
                                            @foreach ($stateZones as $stateTitle => $zones)
                                            <small>
                                                <strong>State :</strong> {{$stateTitle}} </br> 
                                                <strong>Zone :</strong>  {{ $zones->pluck('zone.title')->implode(', ') }} 
                                            </small><br>
                                        @endforeach
                                        </td>
                                        <td>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" id='checkbox-{{$distributor->id}}' type="checkbox"
                                                    wire:change="toggleStatus({{ $distributor->id }}, {{ $distributor->status == 1 ? 0 : 1 }})"
                                                    {{ $distributor->status == 1 ? 'checked' : '' }}>
                                            </div>
                                        </td>
                                        <td>
                                            {{-- <a href="{{ route('erp.add.distributor', [1, 'id' => base64_encode($distributor->id)]) }}"
                                            class="btn btn-primary btn-sm mt-2 mt-lg-0">Edit</a> --}}
                                            {{-- <a  wire:click="edit({{ $distributor->id }})" class="btn btn-sm p-0">
                                                <i class="bx bxs-edit"></i>
                                                <span class="small"></span>
                                            </a> --}}
                                              @if(getRoleAccessRoute(['route' => 'erp.distributor.edit']))
                                            <a href="{{ route('erp.distributoraddsteps',[$distributor->id, 1]) }}" class="btn btn-sm p-0">
                                                <i class="bx bxs-edit"></i>
                                                <span class="small"></span>
                                            </a>
                                            @endif
                                               @if(getRoleAccessRoute(['route' => 'erp.distributor.delete']))
                                            <a wire:click="confirmDelete({{ $distributor->id }})"
                                                class="btn btn-sm p-0">
                                                <i class="fadeIn animated bx bx-trash"></i>
                                                <span class="small"></span>
                                            </a>
                                            @endif
                                            {{-- <a wire:click="view({{ $distributor->id }})" class="btn btn-sm p-0"><i
                                                    class="bx bx-show"></i> <span class="small"></span></a> --}}
                                                    @if(getRoleAccessRoute(['route' => 'erp.distributor.view']))
                                                    <a href="{{ route('erp.distributordetail', $distributor->id) }}"  class="btn btn-sm p-0"><i
                                                        class="bx bx-show"></i> <span class="small"></span></a>
                                                    @endif    
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="pagination-wrapper">
                            {{ $distributors->links() }}
                        </div>
                    </div>
                
            @else
                <div class="my-2">
                    <div class="alert alert-info">No Distributor found!</div>
                </div>
            @endif
        </div>
        </div>
    @endif
</div>
@section('footerscript')
<script>
    document.addEventListener('livewire:init', () => {
        // Initialize Select2
        $('#state_id').select2({placeholder: "Select State"}).on('change', function () {
            @this.set('stateFilterId', $(this).val());
        });

        $('#zone_id').select2({ placeholder: "Select Zones"}).on('change', function () {
            @this.set('zoneFilterId', $(this).val());
        });
        $('#type').select2({ placeholder: "Select Type"}).on('change', function () {
            @this.set('typesearch', $(this).val());
        });

        // Re-initialize on DOM updates
        Livewire.hook('morphed', (message, component) => {
            $('#state_id').select2({placeholder: "Select State"});
            $('#zone_id').select2({placeholder: "Select Zone"});
            $('#type').select2({ placeholder: "Select Type"});
        });
    });
</script>
@endsection