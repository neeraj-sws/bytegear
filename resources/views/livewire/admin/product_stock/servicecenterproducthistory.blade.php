<div>
    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <div class="modal @if ($showModal) show @endif" tabindex="-1"
    style="opacity:1; background-color:#0606068c; display:@if ($showModal) block @endif">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Serial Number</h4>
                <button type="button" class="btn-close" wire:click="$set('showModal', false)"
                    data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-3 table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>Fresh Product Serial No</th>
                            <th>Damage Product Serial No</th>
                            <th>In-transit Fresh Serial No</th>
                            <th>In-transit Damage Serial No</th>
                        </tr>
                    </thead>
                    <tbody>
                            @if(!empty($totalSerailNumbers))
                            @php
                                $rows = max(
                                    count($totalSerailNumbers['fresh_serials'] ?? []),
                                    count($totalSerailNumbers['damage_serials'] ?? []),
                                    count($totalSerailNumbers['intransacte_fresh_serials'] ?? []),
                                    count($totalSerailNumbers['intransacte_damage_serials'] ?? [])
                                );
                            @endphp
                        
                            @for ($i = 0; $i < $rows; $i++)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ $totalSerailNumbers['fresh_serials'][$i] ?? '' }}</td>
                                    <td>{{ $totalSerailNumbers['damage_serials'][$i] ?? '' }}</td>
                                    <td>{{ $totalSerailNumbers['intransacte_fresh_serials'][$i] ?? '' }}</td>
                                    <td>{{ $totalSerailNumbers['intransacte_damage_serials'][$i] ?? '' }}</td>
                                </tr>
                            @endfor
                        @else
                            <tr>
                                <td colspan="4" class="text-center">No data found</td>
                            </tr>
                        @endif
                    </tbody>
                </table>  
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" wire:click="$set('showModal', false)"
                    data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>

   
    <div class="card shadow-none border radius-7">
         <div class="card-body pt-3">
              <div class="breadcrumb-title mb-4" style="border: none;"><h5>Stocks Report</h5></div>
            <div class="d-flex align-items-top justify-content-between flex-wrap">
               <div class="d-flex align-items-center mb-2">
                  <div class="avatar avatar-xxl avatar-rounded border bg-light-primary text-primary border-primary me-3 flex-shrink-0">
                     <h6 class="mb-0 text-primary">{{ substr(strtoupper($serviceCenter->name), 0, 2) }}</h6>
                  </div>
                  <div>
                     <h5 class="mb-1">{{ $serviceCenter->name }}</h5>
                     <p class="mb-1"><i class="lni lni-phone me-1"></i>{{ $serviceCenter->email }}</p>
                     <p class="mb-0"><i class="bx bx-map-alt me-1"></i>{{ $serviceCenter->City->city_name }}, {{ $serviceCenter->State->state_title }}
                     </p>
                  </div>
               </div>
               <div class="d-flex  flex-column align-items-end justify-content-between">
                  <a href="{{ route('admin.servicecenter') }}" class="btn btn-primary btn-sm" style="font-size:13px;"><i class="bx bx-arrow-back"></i> Back</a>
                 
                
               </div>
            </div>
         </div>
      </div>
   
    <div class="card">
        <div class="card-body mt-2">
 <div class="row mb-5">
               <div class="col-sm-5">
                   <input type="text" class="form-control form-control-sm" placeholder="Search" wire:model.live="search">
               </div>
                
                <div class="col-auto ms-sm-auto text-sm-end">
                    <button type="button" class="mr-2 btn btn-sm btn-info text-white" wire:click="resetFilter">Clear</button>
                 </div>
              </div>

            @if (!empty($productstocks) && $productstocks->count())
            <div class="table-responsive">
                    <table class="table table-bordered data-table">
                           <thead>
    <tr>
        <th rowspan="2">#</th>
        <th rowspan="2">Product</th>
        <th rowspan="2">Total Quantity</th>
        <th colspan="2">Current Stock</th>
        <th colspan="2">In Transit</th>
        <th rowspan="2">Serial Number</th>
    </tr>
    <tr>
        <th>Fresh</th>
        <th>Damage</th>
        <th>Fresh</th>
        <th>Damage</th>
    </tr>
</thead>
                        <tbody>
                            
                            @foreach ($productstocks as $index => $productstock)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td> 
                                        {{$productstock['product_name']}} - {{$productstock['product_id']}} 
                                    </td>
                                   
                                    <td>    
                                        @php
                                        $total = $productstock['admin_fresh'] + $productstock['admin_damage'] + $productstock['intransacte_fresh'] + $productstock['intransacte_damage'];
                                        echo $total;
                                    @endphp
                                    </td>

                                    <td>  {{ $productstock['admin_fresh'] }} </td>
                                    <td> {{ $productstock['admin_damage'] }} </td>
                                    <td>  {{ $productstock['intransacte_fresh'] }} </td>
                                    <td> {{ $productstock['intransacte_damage'] }} </td>
                                    <td>
                                        @if ($productstock['unknown_serial_number'] == 0)
                                            <a href="javascript:void(0)" class="btn btn-sm btn-info text-white px-2" wire:click="showSerialNumber({{$productstock['product_id']}})" ><i class="fa-solid fa-eye"></i></a>
                                        @else
                                            <span class="badge bg-primary">No Serial Number</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
                {{-- <div class="pagination-wrapper">
                    {{ $productstocks->links() }} <!-- Correct pagination links -->
                </div> --}}
            </div>
        @else
            <div class="my-2">
                <div class="alert alert-info">No Stock History found!</div>
            </div>
        @endif
    </div>
</div>
