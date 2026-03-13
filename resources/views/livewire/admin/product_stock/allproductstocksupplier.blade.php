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
                <div>
                <h4 class="modal-title">Serial  Number </h4>
                <h6>{{ $product_name }}</h6></div>
                <div>
                <button type="button" class="btn-close" wire:click="$set('showModal', false)"
                    data-bs-dismiss="modal" aria-label="Close"></button></div>
            </div>
            <div class="modal-body py-3 table-responsive">
                   <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>Supplier Fresh</th>
                            <th>Supplier Damage</th>
                            <th>In-transit Fresh</th>
                            <th>In-transit Damage</th>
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

    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title" style="border: none;"> Supplier Stock Reports</div>
            <div class="">
               <a href="#" wire:click='exportData' class="btn btn-success px-2 rounded-2 fs-14"><i class="fa-solid fa-file-excel"></i> Export Excel
                  <i class="spinner-border spinner-border-sm" wire:loading
                                                wire:target="exportData"></i>
                  </a>
            </div>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-body ">
            <div class="row">
               <div class="col-sm-4 mb-3">
                   <input type="text" class="form-control " placeholder="Search" wire:model.live="search">
               </div>
              
             
              <div class="col-sm-4 mb-3">
                <select class="form-select select2" id="supplier" wire:model="supplier_id">
                    <option value="">Search By Supplier</option>
                    @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                    @endforeach
                </select>
              </div> 

                <div class="col-sm-auto ms-sm-auto text-sm-right">
                    <button type="button" class="mr-2 btn btn-info text-white" wire:click="resetFilter">Clear</button>
                 </div>
              </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body ">
              
                       {{-- <div class='nav nav-pills nav-pills-success mb-3 text-white navpillbagdes justify-content-start'>
                <div class='nav-item me-2 mb-2 mobilewidth deliverOrder @if($activeState == 1) border border-dark @endif' >
                    <a href='#' wire:click.prevent="$set('activeState', 1)" class="text-white nav-link statusFilter"> 
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="tab-title">Fresh
                            </div>
                                <span class="badge bg-dark">{{$activeCount}}</span>
                        </div>
                    </a>
                </div>
                <div class='nav-item cancelOrder me-2 mb-2 mobilewidth @if($activeState == 2) border border-dark @endif' >
                    <a href='#' wire:click.prevent="$set('activeState', 2)" class="text-white nav-link statusFilter"> 
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="tab-title">Defective
                            </div>
                                <span class="badge bg-dark">{{$inactiveCount}}</span>
                        </div>
                    </a>
                </div>
            </div> --}}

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
                                        {{$productstock['product_name']}} 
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
<script>
   
     document.addEventListener('livewire:init', () => {
        $('#supplier').select2({placeholder: "Search By Supplier"}).on('change', function () {
            @this.set('supplier', $(this).val());
        });
 
        Livewire.hook('morphed', (message, component) => {
            $('#supplier').select2({placeholder: "Search By Supplier"});
        });
    });
</script>
