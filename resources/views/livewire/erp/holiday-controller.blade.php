<div>

   @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif
      <div wire:loading class="global-loader">
        <div class="custom-loader"></div>
    </div>

    <div class="modal @if ($showModal) show @endif"   tabindex="-1"  style="opacity:1; background-color:#0606068c; display:@if($showModal == 'show')block @endif" >
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                        <div class="modal-header">
                            <h4 class="modal-title">{{ $isEdit ? 'Edit Holiday' : 'Create Holiday' }}</h4>
                            <button type="button" class="btn-close" wire:click="$set('showModal', false)"
                                data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body ">
                            @csrf
                            
                                <div class="row g-3">
                                <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Holiday Tittle<sup class="text-danger">*</sup></label>
                                            <input type="text" wire:model="tittle" class="form-control"
                                                placeholder="Enter Name ..." value="">
                                            @error('tittle')
                                                <span class="text-danger error">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Date<sup class="text-danger">*</sup></label>
                                            <input type="date" name="holiday_date" class="form-control"
                                                wire:model="holiday_date"  value="">
                                            @error('holiday_date')
                                                <span class="text-danger error">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="form-label">Status<sup class="text-danger">*</sup></label>
                                            <select class="form-select" wire:model="status">
                                                <option value=""> Select Status </option>
                                                <option value="1"> Active</option>
                                                <option value="0"> Inactive </option>
                                            </select>
                                            @error('status')
                                                <span class="text-danger error">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                           
                        </div>


                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" wire:click="$set('showModal', false)"
                                data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Update' : 'Create' }} <i
                                    class="st_loader spinner-border spinner-border-sm"
                                    style="display:none;"></i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


        <div class="card">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title pe-2" style="border: none;"><i class="bx bx-receipt"></i> Holidays</div>
            <div class="">
                @if(getRoleAccessRoute(['route' => 'erp.holiday.create']))
                <a href="javascript:;" wire:click="create" class="btn btn-primary radius-30"><i
                        class="bx bxs-plus-square"></i>Add</a>
                @endif        
            </div>
        </div>
    </div>

        <div class="card mt-4">  
        <div class="card-body ">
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
         @if(!empty($items) && $items->count())
      
            <div class="table-responsive">
                <table class="table table-bordered data-table">
                    <thead>
                        <tr>
                             <th>#</th>
                            <th>Name</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $index => $item)
                            <tr>
                                <td>{{ $items->firstItem() + $index }}</td>
                                <td>{{ $item->tittle }}</td>
                                <td>{{ $item->holiday_date }}</td>
                                <td>
                                <div class="form-check form-switch">
                                            <input  class="form-check-input" id='checkbox-{{$item->id}}'  type="checkbox"  wire:change="toggleStatus({{ $item->id }}, {{ $item->status == 1 ? 0 : 1 }})"   {{ $item->status == 1 ? 'checked' : '' }}>
                                        </div>
                                </td>
                                <td>
                                      @if(getRoleAccessRoute(['route' => 'erp.holiday.edit']))
                                    <a wire:click="edit({{ $item->id }})" class="btn btn-sm p-0"><i
                                            class="bx bxs-edit"></i> <span class="small"></span></a>
                                        @endif  
                                         @if(getRoleAccessRoute(['route' => 'erp.holiday.delete']))
                                    <a wire:click="confirmDelete({{ $item->id }})" class="btn btn-sm p-0"><i
                                            class="fadeIn animated bx bx-trash"></i> <span class="small"></span></a>
                                        @endif    
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
               
            </div>
            <div class="pagination-wrapper">
        {{ $items->links() }} <!-- Correct pagination links -->
    </div>
         @else
            <div class="my-2">
                <div class="alert alert-info">No Holidays found!</div>
            </div>
        @endif
        </div>
    </div>
</div>
