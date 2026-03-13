<div>    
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
                        <h4 class="modal-title">{{ $isEdit ? 'Edit Zone' : 'Create Zone' }}</h4>
                        <button type="button" class="btn-close" wire:click="$set('showModal', false)"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-3">
                            <div class="row g-3">
                                  <!-- Heading -->
                                  <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label">Title<sup class="text-danger">*</sup></label>
                                        <input type="text" wire:model="title" class="form-control"
                                            placeholder="Enter Zone Name">
                                    </div>
                                        @error('title')
                                            <span class="error text-danger">{{ $message }}</span>
                                        @enderror
                                </div>
                                <!-- Category -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label"> State <sup class="text-danger">*</sup></label>
                                        <select class="form-select select2" wire:model="state" data-property="state">
                                            <option value="">Select Category</option>
                                            @foreach($states as $state)
                                            <option value="{{$state->id}}">{{ $state->state_title }}</option>
                                            @endforeach
                                        </select>                                       
                                    </div>
                                    @error('state')
                                            <span class="error text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Status -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Status<sup class="text-danger">*</sup></label>
                                        <select class="form-select" wire:model="status">
                                            <option value="">Select Status</option>
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                    </div>
                                    @error('status')
                                        <span class="error text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="$set('showModal', false)"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            {{ $isEdit ? 'Update' : 'Create' }}
                            <i class="spinner-border spinner-border-sm" wire:loading wire:target="{{ $isEdit ? 'update' : 'store' }}"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Scheme List -->
    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title pe-2 border-0"><i class="bx bx-grid-alt"></i> Zone List</div>
            <div class="">
                @if(getRoleAccessRoute(['route' => 'erp.zone.create']))
                <a href="javascript:;" wire:click="create" class="btn btn-primary radius-30"><i
                        class="bx bxs-plus-square"></i>Add</a>
                @endif            
            </div>
        </div>
    </div>
    <div class="card mb-3">
                     <div class="card-body">           <div class='nav nav-pills nav-pills-success mb-3 text-white navpillbagdes justify-content-start'>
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
        @if (!empty($items) && $items->count())
           
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>S.No.</th>
                                <th>Name</th>
                                <th>State Name</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $index => $item)
                                <tr>
                                    <td>{{ $items->firstItem() + $index }}</td>
                                    <td>{{ $item->title }}</td>
                                    <td>{{ $item->stateName->state_title }}</td>
                                    <td>
                                    <div class="form-check form-switch">
                                            <input  class="form-check-input" id='checkbox-{{$item->id}}'  type="checkbox"  wire:change="toggleStatus({{ $item->id }}, {{ $item->status == 1 ? 0 : 1 }})"   {{ $item->status == 1 ? 'checked' : '' }}>
                                        </div>
                                    </td>
                                    <td>
                                        @if(getRoleAccessRoute(['route' => 'erp.zone.edit']))
                                        <a wire:click="edit({{ $item->id }})" class="btn btn-sm"><i
                                                class="bx bxs-edit"></i></a>
                                        @endif   
                                         @if(getRoleAccessRoute(['route' => 'erp.zone.delete']))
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
                <div class="alert alert-info">No State found!</div>
            </div>
        @endif
    </div>
</div>
@section('footerscript')   
    <script>
        document.addEventListener('livewire:init', function () { 
            Livewire.hook('morphed', (message, component) => {  
                $('.select2').select2().on('change', function(e){
                    const selectedValues = $(this).val();
                    @this.set(e.target.dataset.property,selectedValues);
              });
            });

            
        });
    </script>
@endsection