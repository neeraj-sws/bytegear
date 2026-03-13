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
                        <h4 class="modal-title">{{ $isEdit ? 'Edit ' : 'Create ' }}</h4>
                        <button type="button" class="btn-close" wire:click="$set('showModal', false)"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="">
                            <div class="row">
                                  <!-- Heading -->
                                  <div class="col-md-12">
                                    <div class="form-group mt-2">
                                        <label class="form-label">Title<sup class="text-danger">*</sup></label>
                                        <input type="text" wire:model="title" class="form-control"
                                            placeholder="Enter State Name">
                                        @error('title')
                                            <span class="error">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <!-- Status -->
                                <div class="col-md-12">
                                    <div class="form-group mt-2">
                                        <label class="form-label">Status<sup class="text-danger">*</sup></label>
                                        <select class="form-select" wire:model="status">
                                            <option value="">Select Status</option>
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                        @error('status')
                                            <span class="error">{{ $message }}</span>
                                        @enderror
                                    </div>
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

    <!-- Delete Confirmation Modal -->
    <div class="modal @if ($confirmingDelete) show @endif" tabindex="-1"
        style="opacity:1; background-color:#0606068c; display:@if ($confirmingDelete) block @endif">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="btn-close" wire:click="$set('confirmingDelete', false)"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this EDM Category?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        wire:click="$set('confirmingDelete', false)">Cancel</button>
                    <button type="button" class="btn btn-danger" wire:click="delete">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scheme List -->
    <div class="card">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title pe-2 border-0"><i class="bx bx-envelope"></i> EDM Category List</div>
            <div class="">
                  @if(getRoleAccessRoute(['route' => 'erp.edncategory.create']))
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
        @if (!empty($edmCategories) && $edmCategories->count())
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>S.No.</th>
                                <th>Name</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($edmCategories as $index => $edmCategory)
                                <tr>
                                    <td>{{ $edmCategories->firstItem() + $index }}</td>
                                    <td>{{ $edmCategory->title }}</td>
                                    <td>{{ $edmCategory->status == 1 ? 'Active' : 'Inactive' }}</td>
                                    <td>
                                         @if(getRoleAccessRoute(['route' => 'erp.edncategory.edit']))
                                        <a wire:click="edit({{ $edmCategory->id }})" class="btn btn-sm"><i
                                                class="bx bxs-edit"></i></a>
                                                @endif
                                        @if(getRoleAccessRoute(['route' => 'erp.edncategory.delete']))
                                        <a wire:click="confirmDelete({{ $edmCategory->id }})" class="btn btn-sm"><i
                                                class="bx bx-trash"></i></a>
                                        @endif        
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="pagination-wrapper">
                        {{ $edmCategories->links() }}
                    </div>
                </div>
        @else
            <div class="my-2">
                <div class="alert alert-info">No State found!</div>
            </div>
        @endif
                    </div>

    </div>
</div>
