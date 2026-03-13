<div>
    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif
    <div wire:loading class="global-loader">
        <div class="custom-loader"></div>
    </div>

    <!-- Add/Edit Modal -->
    <div class="modal @if ($showModal) show @endif" tabindex="-1"
        style="opacity:1; background-color:#0606068c; display:@if ($showModal) block @endif">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ $isEdit ? 'Edit Scheme' : 'Create Scheme' }}</h4>
                        <button type="button" class="btn-close" wire:click="$set('showModal', false)"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-3">
                       
                            <div class="row g-3">
                                  <!-- Heading -->
                                  <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label">Heading<sup class="text-danger">*</sup></label>
                                        <input type="text" wire:model="heading" class="form-control"
                                            placeholder="Enter Heading">
                                       
                                    </div>
                                    @error('heading')
                                            <span class="text-danger error">{{ $message }}</span>
                                        @enderror
                                </div>
                                <!-- Category -->
                                <div class="col-md-6">  
                                    <div class="form-group">
                                        <label class="form-label">Category<sup class="text-danger">*</sup></label>
                                        <select class="form-select" wire:model.change="category">
                                            <option value="amount">Amount</option>
                                            <option value="quantity">Quantity</option>
                                        </select>
                                      
                                    </div>
                                    @error('category')
                                            <span class="text-danger error">{{ $message }}</span>
                                        @enderror
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">
                                            @if ($category == 'amount')
                                                Price
                                            @elseif($category == 'quantity')
                                                Quantity
                                            @endif
                                            <sup class="text-danger">*</sup>
                                        </label>
                                        @if ($category == 'amount')
                                            <input type="number" wire:model="price" class="form-control"
                                                placeholder="Enter Price">
                                        @elseif($category == 'quantity')
                                            <input type="number" wire:model="quantity" class="form-control"
                                                placeholder="Enter Quantity">
                                        @endif
                                       
                                    </div>
                                    @error('price')
                                            <span class="text-danger error">{{ $message }}</span>
                                        @enderror
                                        @error('quantity')
                                            <span class="text-danger error">{{ $message }}</span>
                                        @enderror
                                </div>

                                <!-- Status -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label">Status<sup class="text-danger">*</sup></label>
                                        <select class="form-select" wire:model="status">
                                            <option value="">Select Status</option>
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                      
                                    </div>
                                    @error('status')
                                            <span class="text-danger error">{{ $message }}</span>
                                        @enderror
                                </div>
                                <!-- Products -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label">Products<sup class="text-danger">*</sup></label>
                                        <select id="product_id" multiple class="form-select select-two" wire:model="product_id"  >
                                            <option value="">Select Products</option>
                                            @foreach ($products as $product)
                                                <option value="{{ $product->id }}">{{ $product->product_name }}</option>
                                            @endforeach
                                        </select>
                                       
                                    </div>
                                    @error('product_id') <span class="text-danger error">{{ $message }}</span>   @enderror
                                </div>
                                
                                <!-- Note -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label">Note</label>
                                        <textarea wire:model="note" class="form-control" placeholder="Enter Note"></textarea>
                                    </div>
                                </div>
                            </div>
                       
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="$set('showModal', false)"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            {{ $isEdit ? 'Update' : 'Create' }}
                            <i class="spinner-border spinner-border-sm" wire:loading></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    

    <!-- Scheme List -->
    <div class="card">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title pe-2 border-0"><i class="bx bx-gift"></i> Schemes</div>
            <div class="">
                 @if(getRoleAccessRoute(['route' => 'erp.schemes.create']))
                <a href="javascript:;" wire:click="create" class="btn btn-primary radius-30"><i
                        class="bx bxs-plus-square"></i>Add</a>
                @endif        
            </div>
        </div>
    </div>
    <div class="card mt-4">
        <div class="card-body">
            <div class='nav nav-pills nav-pills-success mb-3 text-white navpillbagdes justify-content-start'>
<div class='nav-item me-2 mb-2 mobilewidth deliverOrder @if($activeState == 1) border border-dark @endif' >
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
        @if (!empty($items) && $items->count())
            
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>S.No.</th>
                                <th>Heading</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $index => $item)
                                <tr>
                                    <td>{{ $items->firstItem() + $index }}</td>
                                    <td>{{ $item->heading }}</td>
                                    <td>{{ $item->cat_type }}</td>
                                    <td>
                                    <div class="form-check form-switch">
                                                <input  class="form-check-input" id='checkbox-{{$item->id}}'  type="checkbox"  wire:change="toggleStatus({{ $item->id }}, {{ $item->status == 1 ? 0 : 1 }})"   {{ $item->status == 1 ? 'checked' : '' }}>
                                            </div>
                                    </td>
                                    <td>
                                        @if(getRoleAccessRoute(['route' => 'erp.schemes.edit']))
                                        <a wire:click="edit({{ $item->id }})" class="btn btn-sm"><i
                                                class="bx bxs-edit"></i></a>
                                        @endif   
                                        @if(getRoleAccessRoute(['route' => 'erp.schemes.delete']))
                                        <a wire:click="confirmDelete({{ $item->id }})" class="btn btn-sm"><i
                                                class="bx bx-trash"></i></a>
                                        @endif        
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="pagination-wrapper">
                        {{ $items->links() }}
                    </div>
                </div>
            </div>
        @else
            <div class="my-2">
                <div class="alert alert-info">No schemes found!</div>
            </div>
        @endif
    </div>
</div>



@section('footerscript')
<script>
    document.addEventListener('livewire:init', () => {
        // Initialize Select2
        $('#product_id').select2({placeholder: "Select State"}).on('change', function () {
            @this.set('product_id', $(this).val());
        });

       
        // Re-initialize on DOM updates
        Livewire.hook('morphed', (message, component) => {
            $('#product_id').select2({placeholder: "Select State"});
        });
    });
</script>
@endsection