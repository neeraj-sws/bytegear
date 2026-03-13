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
                        <h4 class="modal-title">{{ $isEdit ? 'Edit Zonecity' : 'Create Zonecity' }}</h4>
                        <button type="button" class="btn-close" wire:click="$set('showModal', false)"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-3">
                            <div class="row g-3">
                            <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label"> City <sup class="text-danger">*</sup></label>
                                        <input type="text" wire:model="city_id" class="form-control"
                                        placeholder="Enter City Name">                                        
                                    </div>
                                    @error('city_id') <span class="error text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label"> Zone <sup class="text-danger">*</sup></label>
                                        <select class="form-select select2" wire:model="zone_id" {{ $isEdit ? '' : 'multiple' }} data-property="zone_id">
                                            <option value="">Select Zone</option>
                                            @foreach($zones as $zone)
                                                <option value="{{$zone->id}}">{{ $zone->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('zone_id') <span class="error text-danger">{{ $message }}</span> @enderror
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
                            <i class="spinner-border spinner-border-sm" wire:loading></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>   
    <!-- Scheme List -->
    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title pe-2 border-0"><i class="bx bx-buildings"></i> Zone City List</div>
            <div class="">
                 @if(getRoleAccessRoute(['route' => 'erp.zonecity.create']))
                <a href="javascript:;" wire:click="create" class="btn btn-primary radius-30"><i
                        class="bx bxs-plus-square"></i>Add</a>
                @endif        
            </div>
        </div>
    </div>


    
    <div class="card mb-3">
        <div class="card-body">
           <div class="row justify-content-between">
                     <div class="col-md-3 col-sm-4 mb-2">
                    <select class="form-select" wire:model.live="zoneSearch">
                        <option value="">Zone Name</option>
                        @foreach ($zones as $zone)
                            <option value="{{ $zone->id }}">{{ $zone->title }}</option>
                        @endforeach
                    </select>
                </div>
              <div class="col-sm-8 text-sm-end">
                   <button type="button" class="mr-2 btn btn-info text-white" wire:click="resetSerach">Reset</button>
                
              </div>
           </div>
        </div>
    </div>

    <div class="card mb-3">
                      <div class="card-body">
                                   <div class='nav nav-pills nav-pills-success mb-3 text-white navpillbagdes justify-content-start'>
<div class='nav-item me-2 mb-2 mobilewidth deliverOrder @if($activeState == 1) border border-dark @endif' >
                  <a href='#' wire:click.prevent="$set('activeState', 1);$wire.resetPagination()" class="text-white nav-link statusFilter"> 
                  <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="tab-title">Active
                            </div>
                                <span class="badge bg-dark">{{$activeCount}}</span>
                        </div>
                  </a>
              </div>
              <div class='nav-item cancelOrder me-2 mb-2 mobilewidth @if($activeState == 0) border border-dark @endif' >
                  <a href='#' wire:click.prevent="$set('activeState', 0);$wire.resetPagination()" class="text-white nav-link statusFilter"> 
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
                                <th>City</th>
                                <th>Zone</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $index => $item)
                                <tr>
                                    <td>{{ $items->firstItem() + $index }}</td>
                                    <td>{{ $item?->cityData?->city_name ?? 'NA' }}</td>
                                    <td>{{ $item->zoneData->title }}</td>
                                    <td>
                                    <div class="form-check form-switch">
                                            <input  class="form-check-input" id='checkbox-{{$item->id}}'  type="checkbox"  wire:change="toggleStatus({{ $item->id }}, {{ $item->status == 1 ? 0 : 1 }})"   {{ $item->status == 1 ? 'checked' : '' }}>
                                        </div>
                                    </td>
                                    <td> 
                                    @if(getRoleAccessRoute(['route' => 'erp.zonecity.edit']))
                                        <a wire:click="edit({{ $item->id }})" class="btn btn-sm"><i
                                                class="bx bxs-edit"></i></a>
                                    @endif   
                                    @if(getRoleAccessRoute(['route' => 'erp.zonecity.delete']))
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
                <div class="alert alert-info">No Zone City found!</div>
            </div>
        @endif
    </div>
</div>

@section('footerscript')
   
    <script> 
     //  console.log(window.Livewire);
        document.addEventListener('livewire:init', function () { 
            // Initialize Select2
            //$('.select2').select2();

            // Reinitialize Select2 when Livewire updates the component
            Livewire.hook('morphed', (message, component) => {  
                $('.select2').select2().on('change', function(e){
                    const selectedValues = $(this).val();
                    @this.set(e.target.dataset.property,selectedValues);
              });
            });

            
        });
    </script>
@endsection