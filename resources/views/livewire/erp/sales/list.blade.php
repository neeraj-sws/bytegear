<div>
    <div wire:loading class="global-loader">
        <div class="custom-loader"></div>
    </div>
    <div class="card ">
        <div class="card-body">
           <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
              <div class="">
                <div class="breadcrumb-title pe-2" style="border: none;"><i class="bx bx-category"></i> Sales Persons</div>

              </div>
              <div class="text-sm-end">
                  <a wire:click='export' class="btn btn-primary">
                    <i class="lni lni-exit-down"></i>Export
                    <i class="spinner-border spinner-border-sm" wire:loading wire:target="export"></i>
                    </a>
                  <a href="javascript:;" class="btn btn-primary  mt-2 mt-lg-0 d-none"> <i class="lni lni-exit-up" ></i>Import</a>
                    @if(getRoleAccessRoute(['route' => 'erp.sales_person.create']))
                          <a href="{{route('erp.sales_person_create')}}"  class="btn btn-primary"><i class="bx bxs-plus-square"></i> Add</a>
                  @endif
              </div>
           </div>
        </div>
    </div>



    <div class="card mt-4">
        <div class="card-body">
            <div class="row">
            <div class="col-md-3 col-sm-6  mb-2">
            <input type="text" class="form-control" placeholder="Search Sales person" wire:model.live="search">
            </div>
            <div class="col-md-3 col-sm-6  mb-2">
                            <div class="form-group">
                            
                                <select id="state_id" wire:model="state_id" 
                                    class="form-select select2" data-property="state_id">
                                    <option value="">Select State</option>
                                    @foreach ($states as $state)
                                        <option value="{{ $state->id }}">{{ $state->state_title }}</option>
                                    @endforeach
                                </select>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6  mb-2">
                            <div class="form-group">
                            
                                <select id="zone_id" wire:model="zone_id"  class="form-select select2"  data-property="zone_id">
                                    <option value="">Select Zone</option>
                                    @foreach ($zones as $zone)
                                        <option value="{{ $zone->id }}">{{ $zone->title }}
                                        </option>
                                    @endforeach
                                </select>
                                </div>
                           </div>

                            <div class="col-md-3 col-sm-6  mb-2">
                            <div class="form-group">
                           
                                <select id="city_id" wire:model="city_id"  class="form-select select2" data-property="city_id">
                                    <option value="">Select City</option>
                                    @foreach ($zonecities as $zonecity)
                                        @if ($zonecity->cityData)
                                            <option
                                                value="{{ $zonecity->cityData->id }}" >
                                                {{ $zonecity->cityData->city_name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                                </div>
                          </div>
           
           
            
            </div>
               <div class="text-sm-end">
                <button type="button" class="mr-2 btn btn-info text-white" wire:click="resetFilter">Clear</button>
             </div>
        </div>
     
    </div>

    <!-- Table -->
    <div class="card mt-4">
        <div class="card-body">
          <div class='nav nav-pills nav-pills-success mb-3 text-white navpillbagdes justify-content-start'>
<div class='nav-item deliverOrder me-2 mb-2 mobilewidth @if($activeState == 1) border border-dark @endif' >
                  <a href='#' wire:click.prevent="$set('activeState', 1)" class="text-white nav-link statusFilter"> 
                  <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="tab-title">Active
                                <span class="badge bg-dark">{{$activeCount}}</span>
                            </div>
                        </div>
                  </a>
              </div>
              <div class='nav-item cancelOrder me-2 mb-2 mobilewidth @if($activeState == 0) border border-dark @endif' >
                  <a href='#' wire:click.prevent="$set('activeState', 0)" class="text-white nav-link statusFilter"> 
                  <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="tab-title">In Active
                                <span class="badge bg-dark">{{$inactiveCount}}</span>
                            </div>
                        </div>
                  </a>
              </div>
            </div>
            @if ($salesPersons->count())
                <div class="table-responsive">
                    <table class="table table-bordered data-table">
                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>Name</th>
                            <th>Location</th>
                             <th>Status</th>
                            <th>Tour Plan</th>
                            <th>Admin </th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($salesPersons as $index => $salesPerson)
                            <tr>
                                <td>{{ $salesPersons->firstItem() + $index }}</td>
                               
                                <td>
                                <small>
                                {{ $salesPerson->full_name }} <br>
                                 <i class="fa fa-envelope"></i> {{ $salesPerson->email }}<br>
                                 <i class="fa fa-phone"></i> {{ $salesPerson->phone }}<br>
                                 MTD - {{ '₹'.$salesPerson->current_month_sales }}<br>
                                 DTD - {{ '₹'.$salesPerson->daily_sales }}<br>
                                 </small>
                                </td>
                                  <td>
                                        @php
                                            $data_cities = zone($salesPerson->id); 
                                            $groupedData = collect($data_cities)->groupBy('state_name');
                                        @endphp
                                    
                                        @foreach($groupedData as $state => $cities)
                                        <small><strong>State :</strong>  {{ $state }}</small></br>
                                    
                                            @php
                                                $zones = $cities->pluck('zone_name')->unique();
                                                $city_names = $cities->pluck('city_name')->unique();
                                            @endphp
                                            <small><strong>Zone :</strong>  {{ $zones->implode(', ') }}</small></br>
                                            <small><strong>City :</strong>  {{ $city_names[0] }} {{count($city_names)-1}}+ more.. </small>
                                        @endforeach
                                    </td>

                                <td>
                                <div class="form-check form-switch">
                                            <input  class="form-check-input"  type="checkbox" id='checkbox-{{$salesPerson->id}}'  wire:change="toggleStatus({{ $salesPerson->id }}, {{ $salesPerson->status == 1 ? 0 : 1 }})"   {{ $salesPerson->status == 1 ? 'checked' : '' }}>
                                        </div>
                                </td>
                                <td>
                                    <div class="form-check form-switch">
                                        <input  class="form-check-input"  type="checkbox" id='checkbox-{{$salesPerson->id}}'  wire:change="toggleTourPlan({{ $salesPerson->id }}, {{ $salesPerson->is_tour_enable == 1 ? 0 : 1 }})"   {{ $salesPerson->is_tour_enable == 1 ? 'checked' : '' }}  {{ $salesPerson->status == 0 ? 'disabled' : '' }} >
                                    </div>
                               </td>
                                <td>
                                    <div class="form-check form-switch">
                                        <input  class="form-check-input"  type="checkbox" id='checkbox-{{$salesPerson->id}}'  wire:change="toggleAdmin({{ $salesPerson->id }}, {{ $salesPerson->is_admin == 1 ? 0 : 1 }})"   {{ $salesPerson->is_admin == 1 ? 'checked' : '' }} {{ $salesPerson->status == 0 ? 'disabled' : '' }}>
                                    </div>
                               </td>
                                <td>
                                    @if(getRoleAccessRoute(['route' => 'erp.sales_person.edit']))
                                    <a href="{{ route('erp.sales_person_edit', ['id' => $salesPerson->id]) }}" class="btn btn-sm p-0"><i
                                            class="bx bxs-edit"></i> <span class="small"></span></a>
                                        @endif     
                                          @if(getRoleAccessRoute(['route' => 'erp.sales_person.delete']))
                                    <a wire:click="confirmDelete({{ $salesPerson->id }})" class="btn btn-sm p-0"><i
                                            class="fadeIn animated bx bx-trash"></i> <span class="small"></span></a>
                                            @endif
                                             @if(getRoleAccessRoute(['route' => 'erp.sales_person.view']))
                                       <a href="{{route('erp.salesowerview',['id' => $salesPerson->id]) }}" class="btn btn-sm p-0"><i
                                            class="fadeIn animated bx bx-chart"></i> <span class="small"></span></a>    
                                            @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
                <div>{{ $salesPersons->links() }}</div>
            @else
                <p>No sales persons found.</p>
            @endif
        </div>
    </div>
</div>

<script>
    document.addEventListener('livewire:init', () => {
        // Initialize Select2
        $('#state_id').select2({placeholder: "Select State"}).on('change', function () {
            @this.set('state_id', $(this).val());
        });

        $('#zone_id').select2({ placeholder: "Select Zones"}).on('change', function () {
            @this.set('zone_id', $(this).val());
        });

        $('#city_id').select2({ placeholder: "Select Cities" }).on('change', function () {
            @this.set('city_id', $(this).val());
        });

        // Re-initialize on DOM updates
        Livewire.hook('morphed', (message, component) => {
            $('#state_id').select2({placeholder: "Select State"});
            $('#zone_id').select2({ placeholder: "Select Zones"});
            $('#city_id').select2({ placeholder: "Select Cities" });
        });
    });
</script>
