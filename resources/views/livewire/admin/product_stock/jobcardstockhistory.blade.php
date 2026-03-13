<div>
    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title" style="border: none;"> Stock Reports</div>
            <div class="">
               
            </div>
        </div>
    </div>
    <div class="card mb-3">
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
              
            <div class='nav nav-pills nav-pills-success mb-3 text-white navpillbagdes justify-content-start'>
                <div class='nav-item me-2 mb-2 mobilewidth deliverOrder  @if($activeState == 1) border border-dark @endif' >
                    <a href='#' wire:click.prevent="$set('activeState', 1)" class="text-white nav-link statusFilter"> 
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="tab-title">Fresh
                            </div>
                                <span class="badge bg-dark">{{$activeCount}}</span>
                        </div>
                    </a>
                </div>
                <div class='nav-item cancelOrder me-2 mb-2 mobilewidth  @if($activeState == 2) border border-dark @endif' >
                    <a href='#' wire:click.prevent="$set('activeState', 2)" class="text-white nav-link statusFilter"> 
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="tab-title">Defective
                            </div>
                                <span class="badge bg-dark">{{$inactiveCount}}</span>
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
                                     <td> {{ $productstock->adminJobcardProductStocks->remaining }}
                                    </td>

                                    <td> {{ $productstock->adminJobcardProductStocks->fresh_product }}
                                    </td>
                                    <td> {{ $productstock->adminJobcardProductStocks->damage_product }}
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
        $('#productType').select2({placeholder: "Select Type"}).on('change', function () {
            @this.set('productType', $(this).val());
        });
 
        Livewire.hook('morphed', (message, component) => {
            $('#productType').select2({placeholder: "Select Type"});
        });
    });
</script>