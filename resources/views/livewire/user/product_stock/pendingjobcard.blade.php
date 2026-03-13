<div>

    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title" style="border: none;">Job Card</div>
            <div class="">
                {{-- <a href="{{ route('admin.add.jobcard.productstock') }}" class="btn btn-primary radius-30"><i
                        class="bx bxs-plus-square"></i>Add</a> --}}
                {{-- <a href="{{route('pending.jobcard.stock')}}"  class="btn btn-primary btn-sm"><i class="bx bx-arrow-back"></i> Back</a> --}}
            </div>
        </div>
    </div>

  
    <div class="card mb-3">
        <div class="card-body ">
            <div class="row">
                <div class="col-sm-4 mb-2">
                    <select id="productType" class="form-select"  wire:model.live="productType" >
                        <option value="">Select Type</option>
                        <option value="1">Fresh Product</option>
                        <option value="2">Defective Product</option>
                      </select>
                </div>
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
                    <div class='nav-item me-2 mb-2 mobilewidth deliverOrder @if($activeState == 1) border border-dark @endif' >
                        <a href='#' wire:click.prevent="$set('activeState', 1)" class="text-white nav-link statusFilter"> 
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <div class="tab-title">Send
                                </div>
                                    <span class="badge bg-dark">{{$activeCount}}</span>
                            </div>
                        </a>
                    </div>
                    <div class='nav-item cancelOrder me-2 mb-2 mobilewidth @if($activeState == 2) border border-dark @endif' >
                        <a href='#' wire:click.prevent="$set('activeState', 2)" class="text-white nav-link statusFilter"> 
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <div class="tab-title">Return
                                </div>
                                    <span class="badge bg-dark">{{$inactiveCount}}</span>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Jobcard Code</th>
                                <th>Product </th>
                                <th>Product Type</th>
                                <th>Transfer Type</th>
                                <th>Action</th>

                            </tr>
                        </thead>
                    <tbody>
                        @if (!empty($productstocks) && $productstocks->count())
                            @foreach ($productstocks as $index => $productstock)
                                <tr>
                                    <td>{{ $productstocks->firstItem() + $index }}</td>
                                    <td>
                                        {{ $productstock->jobcard_unicode ?? '' }}
                                    </td>
                                    <td>{{ App\Models\JobCardProduct::where('jobcard_id', $productstock->id)->count() }}
                                    </td>
                              
                                 <td>
                                        @if($productstock->product_type == 1)
                                                Fresh Product
                                        @elseif ($productstock->product_type == 2)
                                                Defective Product
                                        @endif
                                    </td>
                                    <td>
                                        @if ($productstock->transfer_type == 1)
                                            Send
                                        @elseif ($productstock->transfer_type == 2)
                                          Return
                                        @endif
                                    </td>
                                 
                                    <td>
                                       <a href="{{ route('details.jobcard.productstock', [$productstock->id]) }}" class="btn btn-sm p-0">
                                            <i class="lni lni-eye"></i> <span class="small"></span>
                                        </a>
                                        @if($productstock->status == 0)
                                        <button wire:click="acceptRequest({{ $productstock->id }})"
                                            class="btn btn-sm {{ $productstock->status == 1 ? 'btn-outline-success' : 'btn-outline-primary' }}"
                                            {{ $productstock->status == 1 ? 'disabled' : '' }}>
                                            {{ $productstock->status == 1 ? 'Accepted' : 'Accept' }}
                                        </button>
                                        <button wire:click="declineRequest({{ $productstock->id }})"
                                            class="btn btn-sm {{ $productstock->status == 2 ? 'btn-outline-success' : 'btn-outline-danger' }}"
                                            {{ $productstock->status == 2 ? 'disabled' : '' }}>
                                            {{ $productstock->status == 2 ? 'Declined' : 'Decline' }}
                                        </button>
                                        @elseif($productstock->status == 1)
                                        <button wire:click="acceptRequest({{ $productstock->id }})"
                                            class="btn btn-sm {{ $productstock->status == 1 ? 'btn-outline-success' : 'btn-outline-primary' }}"
                                            {{ $productstock->status == 1 ? 'disabled' : '' }}>
                                            {{ $productstock->status == 1 ? 'Accepted' : 'Accept' }}
                                        </button>
                                        @elseif ($productstock->status == 2)
                                        <button wire:click="declineRequest({{ $productstock->id }})"
                                            class="btn btn-sm {{ $productstock->status == 2 ? 'btn-outline-success' : 'btn-outline-primary' }}"
                                            {{ $productstock->status == 2 ? 'disabled' : '' }}>
                                            {{ $productstock->status == 2 ? 'Declined' : 'Decline' }}
                                        </button>
                                    @endif
                                </td>
                                </tr>
                            @endforeach
                            @else
                            <tr>
                             <td class="text-center" colspan="7"> No Stock Reports found!</td>
                            </tr>
                        @endif
                        </tbody>
                    </table>

                </div>
                <div class="pagination-wrapper">
                    {{ $productstocks->links() }} <!-- Correct pagination links -->
                </div>
            </div>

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
