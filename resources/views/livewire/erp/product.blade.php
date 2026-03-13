<div>
    <!-- Success Message -->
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
                        <h4 class="modal-title">{{ $isEdit ? 'Edit Product' : 'Create Product' }}</h4>
                        <button type="button" class="btn-close" wire:click="$set('showModal', false)"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-3">
                        @csrf
                        
                            <div class="row g-3">
                                <!-- Product Name -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label">Product Name<sup class="text-danger">*</sup></label>
                                        <input type="text" wire:model="product_name" class="form-control"
                                            placeholder="Enter Product Name">
                                    </div>
                                    @error('product_name')
                                            <span class="text-danger error">{{ $message }}</span>
                                        @enderror
                                </div>

                                 <!-- Modal Number -->
                                 <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Modal Number<sup class="text-danger">*</sup></label>
                                        <input type="text" wire:model="modal_number" class="form-control"
                                            placeholder="Enter Modal Number">
                                       
                                    </div>
                                    @error('modal_number')
                                            <span class="text-danger error">{{ $message }}</span>
                                        @enderror
                                </div>

                                <!-- Master Carton -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Master Carton<sup class="text-danger">*</sup></label>
                                        <input type="text" wire:model="master_carton" class="form-control"
                                            placeholder="Enter Master Carton">
                                       
                                    </div>
                                    @error('master_carton')
                                            <span class="text-danger error">{{ $message }}</span>
                                        @enderror
                                </div>

                              
                              

                                <!-- hsn_number -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">HSN number<sup class="text-danger">*</sup></label>
                                        <input type="text" wire:model="hsn_number" class="form-control"
                                            placeholder="Enter Tax">
                                        
                                    </div>
                                    @error('hsn_number') <span class="text-danger error">{{ $message }}</span>  @enderror
                                </div>

                                <!-- Price -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Price<sup class="text-danger">*</sup></label>
                                        <div class="input-group "> <span class="input-group-text">₹</span>
                                            <input type="text" wire:model="price" class="form-control"
                                            placeholder="Enter Price">
                                        </div>
                                    </div>
                                    @error('price')
                                            <span class="text-danger error">{{ $message }}</span>
                                        @enderror
                                </div>


                                 

                                <!-- Tax -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Tax<sup class="text-danger">*</sup></label>
                                        <input type="text" wire:model="tax" class="form-control"
                                            placeholder="Enter Tax">
                                       
                                    </div>
                                    @error('tax')
                                            <span class="text-danger error">{{ $message }}</span>
                                        @enderror
                                </div>

                                  <!-- Commission -->
                                  <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Commission<sup class="text-danger">*</sup></label>
                                        <input type="text" wire:model="commission" class="form-control"
                                            placeholder="Enter Commission">
                                        
                                    </div>
                                    @error('commission')
                                            <span class="text-danger error">{{ $message }}</span>
                                        @enderror
                                </div>

                               

                              

                                  <!-- Product Category -->
                                  <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Product Category<sup
                                                class="text-danger">*</sup></label>
                                        <select class="form-select" wire:model="product_category_id">
                                            <option value="">Select Category</option>
                                            @foreach ($productCategories as $productCategory)
                                                <option value="{{ $productCategory->id }}">
                                                    {{ $productCategory->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                        
                                    </div>
                                    @error('product_category_id')
                                            <span class="text-danger error">{{ $message }}</span>
                                        @enderror
                                </div>


                                 <!-- Status -->
                                 <div class="col-md-4">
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
                                 <!-- is_serail_number -->
                                 <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Confirm Serial Number<sup class="text-danger">*</sup></label>
                                        <select class="form-select" wire:model="confirm_serail_number">
                                            <option value="">Select Yes or No</option>
                                            <option value="0">Yes</option>
                                            <option value="1">No</option>
                                        </select>
                                        
                                    </div>
                                    @error('confirm_serail_number')
                                            <span class="text-danger error">{{ $message }}</span>
                                        @enderror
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

   


    <div class="card">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title pe-2" style="border: none;"><i class="bx bx-box"></i> Products</div>
            <div class="">
                 <a wire:click="export" class="btn btn-primary radius-30"><i
                    class="lni lni-exit-down"></i>Export
                    <i class="spinner-border spinner-border-sm" wire:loading wire:target="export"></i>
                    </a>
                @if(getRoleAccessRoute(['route' => 'erp.product.create']))
                <a href="javascript:;" wire:click="create" class="btn btn-primary radius-30"><i
                        class="bx bxs-plus-square"></i>Add</a>
                        @endif
            </div>
        </div>
    </div>
    
        <div class="card mt-4">
        <div class="card-body">
        <div class="row">
            <div class="col-md-3 col-sm-6">
                <div class="form-group mt-2">
                    <label class="form-label">Product Name </label>
                    <input type="text" wire:model.live="name" class="form-control" placeholder="Enter Product Name">
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="form-group mt-2">
                    <label class="form-label">Modal Number </label>
                    <input type="text" wire:model.live="modal_num" class="form-control"
                        placeholder="Enter Modal Number">
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="form-group mt-2">
                    <label class="form-label">Select Category</label>
                    <select id="category" wire:model.change="category" class="form-select select2"
                        data-property="category">
                        <option value="">Select Category</option>
                        @foreach ($cat as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->title }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="form-group mt-2">
                    <label class="form-label">Master Carton </label>
                    <input type="text" wire:model.live="master_car" class="form-control"
                        placeholder="Enter Master Carton">
                </div>
            </div>

            <div class="col-sm-6">
                <div class="form-group mt-2">
                    <label class="form-label">HSN Number </label>
                    <input type="text" wire:model.live="hsn_num" class="form-control" placeholder="Enter HSN Number">
                </div>
            </div>

            <div class="col-sm-6 mb-3">
                <div class="form-group mt-2">
                    <label class="form-label">Price </label>
                    <input type="text" wire:model.live="filter_price" class="form-control" placeholder="Enter Price">
                </div>
            </div>

        </div>
        <div class="text-sm-end">
            <button type="button" class="mb-3 btn btn-info text-white"
                    wire:click="resetFilter">Clear</button>
        </div>
    </div>
    </div>
    
    
    <div class="card mt-4">
            <div class='card-body'>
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
                    <input type="text" class="form-control w-50" placeholder="Search" wire:model.live="name">
                </div>
            </div>
        </div>
        
        
        
        @if (!empty($items) && $items->count())
            <div class="table-responsive">
                <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>S.No.</th>
                                <th>Product</th>
                                <th>Modal Number</th>
                                <th> Category </th>
                                <th> Master Carton </th>
                                <th> HSN Number </th>
                                <th> Price </th>
                                <th> Status </th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $index => $item)
                                <tr>
                                    <td>{{ $items->firstItem() + $index }}</td>
                                    <td>{{ $item->product_name }}</td>
                                    <td> {{ $item->model_num }} </td>
                                    <td> {{ $item->productCategory ? $item->productCategory->title : 'NA' }} </td>
                                   <td> {{ $item->master_cartoon }} </td>
                                    <td> {{ $item->hsn_number }} </td>
                                    <td> ₹{{ $item->price }} </td>
                                    <td>                                    <div class="form-check form-switch">
                                            <input  class="form-check-input" id='checkbox-{{$item->id}}'  type="checkbox"  wire:change="toggleStatus({{ $item->id }}, {{ $item->status == 1 ? 0 : 1 }})"   {{ $item->status == 1 ? 'checked' : '' }}>
                                        </div>
                                </td>
                                    <td>
                                        @if(getRoleAccessRoute(['route' => 'erp.product.edit']))
                                        <a wire:click="edit({{ $item->id }})" class="btn btn-sm p-0"><i
                                                class="bx bxs-edit"></i> <span class="small"></span></a>
                                                @endif
                                        @if(getRoleAccessRoute(['route' => 'erp.product.delete']))
                                        <a wire:click="confirmDelete({{ $item->id }})"
                                            class="btn btn-sm p-0"><i class="fadeIn animated bx bx-trash"></i> <span
                                                class="small"></span></a>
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
                <div class="alert alert-info">No Receipts found!</div>
            </div>
        @endif
    </div>
     
</div>

<script>
    document.addEventListener('livewire:init', () => {
        // Initialize Select2
        $('#category').select2({placeholder: "Select Category"}).on('change', function () {
            @this.set('category', $(this).val());
        });

        Livewire.hook('morphed', (message, component) => {
            $('#category').select2({placeholder: "Select Category"});
        });
    });
</script>
