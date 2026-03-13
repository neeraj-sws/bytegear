<div>
    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <div class="card mb-2">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap">
            <div class="breadcrumb-title pe-2" style="border: none;"> Stock Reports</div>
            <div class="">
                <a href="#" wire:click='exportData' class="btn btn-success px-2 rounded-2 fs-14"><i class="fa-solid fa-file-excel"></i> Export Excel
                  <i class="spinner-border spinner-border-sm" wire:loading
                                                wire:target="exportData"></i>
                  </a>
            </div>
        </div>
    </div>

    <div class="modal @if ($showModal) show @endif" tabindex="-1"
    style="opacity:1; background-color:#0606068c; display:@if ($showModal) block @endif">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                 <div>
                <h4 class="modal-title">Serial  Number </h4>
                <h6>{{ $product_name }}</h6>
                </div>
                <div>
                <button type="button" class="btn-close" wire:click="$set('showModal', false)"
                    data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
            </div>
           
            <div class="modal-body py-3 table-responsive">
                  <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>S.No.</th>
                                <th>Fresh</th>
                                <th>Damage</th>
                                <th>In-transit Fresh</th>
                                <th>In-transit Damage</th>
                                 <th>Rejected</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(!empty($totalSerailNumbers))
                                @php
                                    $rows = max(
                                        count($totalSerailNumbers['fresh_serials'] ?? []),
                                        count($totalSerailNumbers['damage_serials'] ?? []),
                                        count($totalSerailNumbers['intransacte_fresh_serials'] ?? []),
                                        count($totalSerailNumbers['intransacte_damage_serials'] ?? []),
                                        count($totalSerailNumbers['rejected_damage'] ?? [])
                                    );
                                @endphp
                    
                                @for ($i = 0; $i < $rows; $i++)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>{{ $totalSerailNumbers['fresh_serials'][$i] ?? '' }}</td>
                                        <td>{{ $totalSerailNumbers['damage_serials'][$i] ?? '' }}</td>
                                        <td>{{ $totalSerailNumbers['intransacte_fresh_serials'][$i] ?? '' }}</td>
                                        <td>{{ $totalSerailNumbers['intransacte_damage_serials'][$i] ?? '' }}</td>
                                        <td>{{ $totalSerailNumbers['rejected_damage'][$i] ?? '' }}</td>
                                    </tr>
                                @endfor
                            @else
                                <tr>
                                    <td colspan="5" class="text-center">No data found</td>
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
    <div class="card mb-2">
        <div class="card-body ">
            <div class="row">
                {{-- <div class="col-sm-4 mb-2">
                    <select id="productType" class="form-select"  wire:model.live="productType" >
                        <option value="">Select Type</option>
                        <option value="1">Fresh Product</option>
                        <option value="2">Defective Product</option>
                     </select>
                </div> --}}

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
        <div class="card-body ">
            
           
            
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
                                 <th rowspan="2">Rejected</th>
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
                                        {{$productstock['product_name']}} 
                                    </td>
                                   
                                    <td> 
                                        @php
                                            $total = $productstock['admin_fresh'] + $productstock['admin_damage'] + $productstock['intransacte_fresh'] + $productstock['intransacte_damage'];
                                            echo $total;
                                        @endphp
                                    </td>

                                    <td> {{ $productstock['admin_fresh'] }}
                                    </td>
                                    <td> {{ $productstock['admin_damage'] }}
                                    </td>
                                    <td> {{ $productstock['intransacte_fresh'] }}
                                    </td>
                                    <td> {{ $productstock['intransacte_damage'] }}
                                    </td>
                                     <td> {{ $productstock['rejected_damage'] }} </td>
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
                
            </div>
        @else
            <div class="my-2">
                <div class="alert alert-info">No Stock History found!</div>
            </div>
        @endif
    </div>
</div>

