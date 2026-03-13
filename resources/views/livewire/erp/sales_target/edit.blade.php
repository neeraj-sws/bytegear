<div>
  <!-- Create / Edit Form (Modal) -->
  <div class="modal @if ($showModal) show @endif"   tabindex="-1"  style="opacity:1; background-color:#0606068c; display:@if($showModal == 'show')block @endif" >
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form wire:submit.prevent="storeItem">
                        <div class="modal-header">
                            <h4 class="modal-title">Add Category</h4>
                            <button type="button" class="btn-close" wire:click="$set('showModal', false)"
                                data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body ">
                            @csrf
                         
                                <div class="row g-3">
                                <div class="col-md-6 col-sm-4">
                                        <div class="form-group ">
                                            <label class="form-label">Category<sup class="text-danger">*</sup></label>
                                            <select class="form-select" wire:model="category_id">
                                             <option value="">-- Select Category --</option>
                                             @foreach ($availableCategories  as $productcategory)
                                             <option value="{{ $productcategory->id }}">{{ $productcategory->title }}</option>
                                             @endforeach
                                         </select>
                                           
                                        </div>
                                        @error('category_id')<span class="text-danger error">{{ $message }}</span>  @enderror
                                    </div>
                                    <div class="col-md-6 col-sm-4">
                                        <div class="form-group ">
                                            <label class="form-label">Amount<sup class="text-danger">*</sup></label>
                                            <input type="text" wire:model="amount" class="form-control"
                                                placeholder="Enter Amount ..." value=""  oninput="this.value = this.value.replace(/[^0-9]/g, '')" >
                                           
                                        </div>
                                        @error('amount')<span class="text-danger error">{{ $message }}</span>  @enderror
                                    </div>
                                    
                                </div>
                            </div>
                      


                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" wire:click="$set('showModal', false)"
                                data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Add <i
                                    class="st_loader spinner-border spinner-border-sm"
                                    style="display:none;"></i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
   
        
   <div class="content-header">
      <div class="row">
         <div class="col-12">
         <div class="card mb-3">
        <div class="card-body">
           <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
              <div class="">
                <div class="breadcrumb-title pe-2" style="border: none;"><i class="bx bx-category"></i> Edit Sales Target</div>

              </div>
           
              <div class="text-sm-end">
                  <a href="{{route('erp.sales_target')}}"  class="btn btn-primary btn-sm"><i class="bx bx-arrow-back"></i> Back</a>
              </div>
           </div>
        </div>
    </div>
          
            </div>
            <div class="col-12">
            <form method="post" wire:submit.prevent="update">
               <div class="card mb-3">
                  <div class="card-body">
                    <div class="row g-4">
                         
                           <div class="col-md-6 col-sm-4">
                              <div class="form-group">
                                 <label class="mb-2" for="title" class="mb-2">Product Category Title<sup class="text-danger">*</sup></label>
                                 <input type="text" class="form-control" wire:model="title" name="title" id="title" placeholder="Enter Product Category Title Here...">
                              </div>
                              @error('title')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                           </div>
                           <div class="col-md-3 col-sm-4">
                              <div class="form-group">
                                 <label class="mb-2" for="start_date">Start Date<sup class="text-danger">*</sup></label>
                                 <input type="date" class="form-control" wire:model="start_date" name="start_date" id="start_date" placeholder="Enter Title Here...">
                              </div>
                              @error('start_date')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                           </div>
                           <div class="col-md-3 col-sm-4">
                              <div class="form-group">
                                 <label class="mb-2" for="end_date">End Date<sup class="text-danger">*</sup></label>
                                 <input type="date" class="form-control" wire:model="end_date" name="end_date" id="end_date" placeholder="Enter Title Here...">
                              </div>
                              @error('end_date')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                           </div>   
                           <div class="col-md-6 col-sm-4">
                              <div class="form-group">
                                  <label class="form-label">Sales Person<sup class="text-danger">*</sup></label>
                                  <select id="sales_man_id" class="form-select" wire:model="sales_man_id">
                                      <option value="">Select Sales Person</option>
                                      @foreach ($distributors as $distributor)
                                           <option value="{{ $distributor->id }}" {{ $distributor->id == $sales_man_id ? 'selected' : '' }}>{{ $distributor->full_name }}</option>
                                      @endforeach
                                  </select>                                            
                              </div> 
                              @error('sales_man_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror  
                          </div> 
                           <div class="col-md-3 col-sm-4">
                              <div class="form-group">
                                 <label class="mb-2" for="total_amount">Total Target Amount<sup class="text-danger">*</sup></label>
                                 <input type="text" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="form-control" wire:model="total_amount" name="total_amount" id="total_amount" placeholder="Enter Total Target Here...">
                              </div>
                              @error('total_amount')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror  
                           </div>
                           <div class="col-md-3 col-sm-4">
                              <div class="form-group">
                                 <label class="mb-2" for="status">Status<sup class="text-danger">*</sup></label>
                                 <select class="form-select" wire:model="status" name="status" id="status">
                                    <option value="">Select Status</option>
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                 </select>
                              </div>
                              @error('status')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror 
                           </div>
                        </div>
                        </div>
                        </div>
                          
                        <div class="card mb-3">
                        @if(count($availableCategories) > 0)
                        <div class="card-header">
                        <button type="button" class="btn btn-primary btn-sm float-end" wire:click="create"><i class="bx bx-plus"></i> Add Category</button>
                        </div>
                        @endif

                        @if(count($salesTargets) > 0)
                           <div class="card-body">
                           <div class="row">
                          
                           <div class="col-12 table-responsive mx-auto">
                              <table class="table table-bordered table-sm text-center">
                                 <thead>
                                    <tr>
                                       <th class="text-center">S.no.</th>
                                       <th class="text-center">Category</th>
                                       <th class="text-center" >Amount</th>
                                       <th >Action</th>
                                    </tr>
                                 </thead>
                                 <tbody id="cat_box">
                                    @foreach ($salesTargets as $index => $target)
                                    <tr>
                                       
                                       <td class="text-center srno">{{ $index + 1 }}</td> 
                                       <td>
                                       {{ $target['category_id'] ? $productcategries->firstWhere('id', $target['category_id'])?->title : 'N/A' }}
                                       </td>
                                       <td>
                                      ₹{{ $target['amount'] }}
                                      </td>
                                      <td>
                                       
                                          <button type="button" class="btn btn-danger btn-sm" wire:click="removeRow({{ $index }})">Remove</button>
                                      
                                       </td>
                                    </tr>
                                    @endforeach
                                 </tbody>
                              </table>
                           </div>
                        </div>
                           </div>  
                           @endif
                        </div>  


                        <div class="card mb-3">
                        <div class="card-footer">
                        <button type="submit" class="btn btn-primary" id="submitbtn">Update <i class="st_loader fa-btn-loader fa fa-refresh fa-spin fa-1x fa-fw" style="display:none;"></i></button>
                        </div>  
                        </div>  
                       
                        
                     </form>
                 
             
            </div>
         </div>
      </div>
    </div>

</div>



@section('footerscript')
<script>
    document.addEventListener('livewire:init', () => {
        // Initialize Select2
        $('#sales_man_id').select2({placeholder: "Select Sales Person"}).on('change', function () {
            @this.set('sales_man_id', $(this).val());
        });

         // Re-initialize on DOM updates
        Livewire.hook('morphed', (message, component) => {
            $('#sales_man_id').select2({placeholder: "Select Sales Person"});
        });
    });
</script>
@endsection