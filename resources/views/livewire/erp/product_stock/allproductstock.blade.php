<div>
    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <div class="card">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div class="breadcrumb-title pe-2" style="border: none;">Stock History List</div>
            <div class="pe-3">
               
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body ">
            <div class="row">
               <div class="col-3">
                   <input type="text" class="form-control " placeholder="Search" wire:model.live="search">
               </div>
              
              <div class="col-3">
                <select class="form-select" wire:model.live="erp_id">
                    <option value="">Search By Erp Admin</option>
                    <option value="1">Erp Admin</option>
                    {{-- @foreach ($erps as $erp)
                        <option value="{{ $erp->id }}">{{ $erp->name }}</option>
                    @endforeach --}}
                </select>
              </div>

              <div class="col-3">
                <select class="form-select select2" wire:model.live="admin_id">
                    <option value="">Search By Admin</option>
                    @foreach ($admins as $admin)
                        <option value="{{ $admin->id }}">{{ $admin->name }}</option>
                    @endforeach
                </select>
              </div>

              <div class="col-3">
                <select class="form-select select2" id="servicecenter" wire:model="servicenter_id">
                    <option value="">Search By Servicecenter</option>
                    @foreach ($serviceCenters as $serviceCenter)
                        <option value="{{ $serviceCenter->id }}">{{ $serviceCenter->name }}</option>
                    @endforeach
                </select>
              </div>

                <div class="my-2 text-right">
                    <button type="button" class="mr-2 btn btn-info text-white rounded-0  float-end" wire:click="resetFilter">Clear</button>
                 </div>
              </div>
        </div>
    </div>
    <div class="card mt-4">
        <div class="card-body ">
              
            <div class='d-flex my-4'>
                <div class='deliverOrder mx-3 @if($activeState == 1) border border-dark @endif' >
                    <a href='#' wire:click.prevent="$set('activeState', 1)" class="text-white nav-link statusFilter mx-3"> 
                        <div class="d-flex align-items-center">
                            <div class="tab-title">Fresh
                                <span class="badge bg-dark">{{$activeCount}}</span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class='cancelOrder @if($activeState == 2) border border-dark @endif' >
                    <a href='#' wire:click.prevent="$set('activeState', 2)" class="text-white nav-link statusFilter mx-3"> 
                        <div class="d-flex align-items-center">
                            <div class="tab-title">Defective
                                <span class="badge bg-dark">{{$inactiveCount}}</span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            @if (!empty($productstocks) && $productstocks->count())
            <div class="table-responsive">
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Product</th>
                                <th>Total Quantity</th>
                                <th>Fresh Product</th>
                                <th>Defective Product</th>
                               
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($productstocks as $index => $productstock)
                           
                                <tr>
                                    <td>{{ $productstocks->firstItem() + $index }}</td>
                                    <td> 
                                        {{$productstock->product_name}} 
                                    </td>
                                   
                                    <td>
                                         {{ $totalProducts = $productstock->fresh_count + $productstock->damage_count }}
                                    </td>

                                    <td>
                                         {{-- {{ App\Models\JobcardSerialNumber::where('is_fresh',1)->where('is_damage',0)->where('product_id', $productstock->id)->count() }} --}}
                                         {{ $productstock->fresh_count }}
                                    </td>
                                    <td>
                                        {{ $productstock->damage_count }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
                <div class="pagination-wrapper">
                    {{ $productstocks->links() }} <!-- Correct pagination links -->
                </div>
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
    $('#search').select2({placeholder: "Select type"}).on('change', function () {
        @this.set('search', $(this).val());
    });

    Livewire.hook('morphed', (message, component) => {
        $('#search').select2({placeholder: "Select Distributor"});
    });
    });
     document.addEventListener('livewire:init', () => {
        $('#servicecenter').select2({placeholder: "Search By Servicecenter"}).on('change', function () {
            @this.set('servicecenter', $(this).val());
        });
 
        Livewire.hook('morphed', (message, component) => {
            $('#servicecenter').select2({placeholder: "Search By Servicecenter"});
        });
    });
</script>
