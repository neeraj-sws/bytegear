<div>
      <style>
          #tags-input {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      min-height: 40px;
      border: 1px solid #ccc;
      padding: 5px;
      cursor: text;
    }
    #tags-input input {
      border: none;
      outline: none;
      flex: 1;
      min-width: 100px;
    }
    .badge {
      display: flex;
      align-items: center;
    }
    .remove-tag {
      margin-left: 6px;
      cursor: pointer;
    }
    </style>
    <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between flex-wrap gap-2">
                <h5>Add Complaint</h5>
                <a href="{{ route('complaint') }}" class="btn btn-primary btn-sm"><i class="bx bx-arrow-back"></i> Back</a>
        </div>
    </div>
    </div>

        <!-- Add/Edit Modal -->
    <div class="modal @if ($showModal) show @endif" tabindex="-1"
        style="opacity:1; background-color:#0606068c; display:@if ($showModal) block @endif">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form wire:submit.prevent="storeCustomer">
                    <div class="modal-header">
                        <h4 class="modal-title">Add Customer</h4>
                        <button type="button" class="btn-close" wire:click="closeCsForm"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-3">
                        @csrf
                     
                            <div class="row g-3">
                                <!-- Name -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Full Name<sup class="text-danger">*</sup></label>
                                        <input type="text" wire:model="cs_name" oninput="this.value = this.value.toUpperCase()" class="form-control"
                                            placeholder="Enter  Name">
                                        
                                    </div>
                                    @error('cs_name') <span class="text-danger error">{{ $message }}</span>  @enderror
                                </div>

                                <!-- Price -->
                                <div class="col-md-6 d-none">
                                    <div class="form-group">
                                        <label class="form-label"> Email </label>
                                        <input type="text" wire:model="cs_email" class="form-control"
                                            placeholder="Enter email">
                                        
                                    </div>
                                    @error('cs_email') <span class="text-danger error">{{ $message }}</span> @enderror
                                </div>

                                <!-- Modal Number -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label"> Mobile Number <sup class="text-danger">*</sup></label>
                                        <input type="text" wire:model="cs_mobile_number" class="form-control"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)" 
                                        placeholder="Enter 10-digit phone number">
                                        
                                    </div>
                                    @error('cs_mobile_number') <span class="text-danger error">{{ $message }}</span> @enderror
                                </div>

                                <!-- City  -->
                                <div class="col-md-6 my-2">
                                    <div class="form-group">
                                        <label class="form-label"> City <sup
                                                class="text-danger">*</sup></label>
                                            <select class="form-select select2" wire:model="cs_city_id"  id="cs_city_id" data-property="city_id">
                                                <option value="">Select City</option>
                                                @foreach ($cities as $city)
                                                <option value="{{$city->id}}"> {{ $city->city_name }} </option>
                                                @endforeach
                                            </select>
                                    </div>
                                    @error('cs_city_id')
                                            <span class="text-danger error">{{ $message }}</span>
                                        @enderror
                                </div>
  <div class="col-sm-6 my-2">
                            <label for="customerType" class="form-label">Customer Type <sup class="text-danger">*</sup>  </label>
                            <select class="form-select" wire:model="customerType">
                                <option value="">Select Customer Type</option>
                                <option value="0">Customer</option>
                                <option value="1">Distributor</option>
                                <option value="2">Dealer</option>
                            </select>
                            @error('customerType')
                            <span class="text-danger error">{{ $message }}</span>
                        @enderror
                        </div>
                                <!-- Status -->
                                <div class="col-md-6 d-none">
                                    <div class="form-group">
                                        <label class="form-label">Status<sup class="text-danger">*</sup></label>
                                        <select class="form-select" wire:model="cs_status">
                                            <option value="">Select Status</option>
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                       
                                    </div>
                                    @error('cs_status')
                                            <span class="text-danger error">{{ $message }}</span>
                                        @enderror
                                </div>
                            </div>
                       
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="closeCsForm"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            Create
                            <i class="spinner-border spinner-border-sm" wire:loading></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
        <div class="modal @if ($showSerailNumberModel) show @endif" tabindex="-1"
        style="opacity:1; background-color:#0606068c; display:@if ($showSerailNumberModel) block @endif">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form wire:submit.prevent="storeSerailCSNumber">
                    <div class="modal-header">
                        <h4 class="modal-title">Add Serial</h4>
                        <button type="button" class="btn-close" wire:click="closeSerailNumberModel"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-3">
                        @csrf
                        @for ($i = 0; $i < $serialNoCount; $i++)       
                            <div class="form-group pb-2">
                                <label class="form-label">Serial Number<sup class="text-danger">*</sup></label>
                                <input type="text" wire:key="{{$i}}" wire:model="serialNumbers.{{$i}}" class="form-control @error('serialNumbers.'.$i) is-invalid @enderror"
                                    placeholder="Enter  Name">
                            </div>
                            @error('serialNumbers.'.$i) <span class="text-danger error">{{ $message }}</span>  @enderror
                        @endfor
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="closeSerailNumberModel"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            Create
                            <i class="spinner-border spinner-border-sm" wire:loading></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="modal @if ($showProductModal) show @endif" tabindex="-1"
    style="opacity: 1; background-color: #0606068c; display: @if ($showProductModal) block @endif">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form wire:submit.prevent="{{ $isEdit ? 'update' : 'storeSerialNumber' }}">
                <div class="modal-header">
                    <h4 class="modal-title">Add</h4>
                    <button type="button" class="btn-close" wire:click="resetModelForm"
                        data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @csrf
                    
                    @if (session()->has('message'))
                    <div class="alert alert-success">
                        {{ session('message') }}
                    </div>
                    @endif

                    <!-- File upload form (this form is for file import action only) -->
                    
                    
                    <div class="row g-3">
                         <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Product Name<sup class="text-danger">*</sup></label>
                                <select class="form-select select2" id="product_id" wire:model="product_id">
                                    <option value="">-- Select Product --</option>
                                    @foreach ($products as $productData)
                                       <option value="{{ $productData->id }}">{{ $productData->product_name }}</option>
                                     @endforeach
                                </select>
                                @error('product_id')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6 my-2">
                            <div class="form-group">
                                <label class="form-label">Material Code<sup class="text-danger">*</sup></label>
                                <input type="text" name="materialCode" class="form-control"
                                    wire:model="materialCode" readonly value="{{ $materialCode }}">
                                @error('materialCode')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                         <div class="col-sm-6 my-2">
                            <label for="modelNumber" class="form-label">Model Number</label>
                            <input type="text" class="form-control" wire:model="modelNumber" readonly>
                            @error('modelNumber')
                                <span class="text-danger error">{{ $message }}</span>
                            @enderror
                        </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Quantity<sup class="text-danger">*</sup></label>
                                    <input type="text" name="quantity" class="form-control"
                                    wire:model.lazy="quantity" 
                                      >

                                    @error('quantity')
                                    <span class="text-danger error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            @if($unknownsSerialNumber === 0)
                             <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label d-block">Type</label>
                                    
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" 
                                               id="typeManual" 
                                               value="manual" 
                                               wire:model.change="type">
                                        <label class="form-check-label" for="typeManual">Manual</label>
                                    </div>
                            
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" 
                                               id="typeExcel" 
                                               value="excel" 
                                               wire:model.change="type">
                                        <label class="form-check-label" for="typeExcel">Excel</label>
                                    </div>
                                </div>
                            </div>

                            @if($this->type == 'excel')
                            <div class="col-md-12">
                                <div class="form-group mb-3">
                                    <label for="file" class="form-label">Choose Excel file</label>
                                    <input type="file" id="file" wire:model="file" class="form-control">
                                    @error('file') <span class="error text-danger">{{ $message }}</span> @enderror
                                     <div wire:loading wire:target="file">
                                        <small class="text-primary"><i class="spinner-border spinner-border-sm"></i> Uploading...</small>
                                    </div>
                                </div>
                            </div>
                             @else
                            <div class="col-md-12">
                                <div class="form-group mb-3" wire:ignore.self>
                                    <label for="file" class="form-label">Serial Numbers</label>
                                    <div id="tags-input" aria-label="tags input container"></div>
                                      <input type="hidden" id="tag-hidden" wire:model="tags" name="tags" value="">
                                    @error('tags') <span class="error text-danger">{{ $message }}</span> @enderror
                                   
                                </div>
                            </div>
                            @endif
                            @endif
    
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" wire:click="resetModelForm"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="storeSerialNumber">
                        {{ $isEdit ? 'Update' : 'Create' }}
                        <i class="st_loader spinner-border spinner-border-sm" style="display:none;"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
    
    <div class="container px-0">
        <div class="cardd">
            <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                <div class="cardbody  position-relative mt-4">
                    <div class="card">
                        <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-6 my-2">
                            <label for="jobSheetDate" class="form-label"> Date</label>
                            <input type="date" class="form-control" id="jobSheetDate" name="jobSheetDate"
                                value="" wire:model="jobSheetDate" readonly>
                            @error('jobSheetDate')
                                <span class="text-danger error">{{ $message }}</span>
                            @enderror
                        </div>
                        
                         <div class="col-sm-6 my-2">
                            <label for="jobSheetDate" class="form-label">Complaint No.</label>
                            <input type="text" class="form-control" readonly>
                          
                        </div>
                        
                        
                         
                    </div>
                    </div>
                    </div>
                     <div class="card">
                        <div class="card-body">
                    <div class="row">
                        <div class="col-12 d-flex justify-content-between align-items-center">
                            <h6 class="text-primary bg-white mb-0 rounded" style="margin-top: 0px !important;">
                                Customer Details</h6>
                            <div>
                                <a class="btn btn-primary" wire:click="showCsForm">  <i class="bx bxs-plus-square"></i>Customer</a>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4 my-2">
                            <label for="customerDetails" class="form-label">Search Customer  <sup class="text-danger">*</sup>  </label>
                            <select class="form-select" id="searchCustomer" wire:model="searchCustomer">
                                <option value="">Select Customer Number</option>
                                @foreach ($customers as $customer)
                                <option value="{{$customer->id}}" {{ $customer->id == $searchCustomer ? 'selected' : '' }}>{{$customer->phone}}-{{$customer->full_name}}</option>
                                @endforeach
                            </select>
                            @error('searchCustomer')
                            <span class="text-danger error">{{ $message }}</span>
                        @enderror
                        </div>
                        <div class="col-sm-4 my-2">
                            <label for="name" class="form-label">Customer Name</label>
                            <input type="text" class="form-control" id="name" name="name" wire:model="name" readonly>
                        </div>
                        <div class="col-sm-4 my-2 d-none">
                            <label for="address" class="form-label">Email</label>
                            <input type="text" class="form-control" id="email" name="email" wire:model="email" readonly>
                        </div>
                        <div class="col-sm-4 my-2">
                            <label for="mobile" class="form-label">Mobile</label>
                            <input type="text" class="form-control" id="mobile" name="mobile" wire:model="mobile" readonly>
                        </div>

                        <div class="col-sm-4 my-2 d-none">
                            <label for="address" class="form-label">Address</label>
                            <input type="text" class="form-control" id="address" name="address" wire:model="address" readonly>
                        </div>
                      
                      
                    </div>
                    </div>
                    </div>
                     <div class="card">
                        <div class="card-body">
                             
                        <div class="row">
                            <div class="col-12 d-flex justify-content-between align-items-center">
                            <h6 class="text-primary bg-white mb-0 rounded" style="margin-top: 0px !important;">
                                Invoice Details</h6>
                            
                        </div>
                            <div class="col-sm-4 my-2">
                                <label for="invoiceNo" class="form-label">Invoice No<sup class="text-danger">*</sup></label>
                                <input type="text" class="form-control" id="invoiceNo" name="invoiceNo"
                                    wire:model="invoiceNo">
                                @error('invoiceNo')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-sm-4 my-2">
                                <label for="invoiceDate" class="form-label">Invoice Date <sup class="text-danger">*</sup></label>
                                <input type="date" class="form-control" id="invoiceDate" name="invoiceDate"
                                    wire:model="invoiceDate"   max="{{ now()->toDateString() }}">
                                @error('invoiceDate')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>

                                <div class="col-4 my-2">
                                <div class="form-group">
                                    <label class="form-label">
                                        Invoice 
                                        <div wire:loading wire:target="invoiceFile" class="text-sm text-muted mt-1">
                                            Uploading...
                                        </div>
                                        @if($invoiceFileUrl)
                                        <a href="{{ asset($invoiceFileUrl?->file) }}" download target="_blank"
                                            class="text-primary fw-bold">
                                            ⬇ Download Uploaded File
                                        </a>
                                        @endif
                                    </label>
                                    <input type="file" class="form-control" wire:model="invoiceFile"
                                        accept="image/*,application/pdf" />
                                    @error('invoiceFile')
                                    <span class="text-danger error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                          
                        <div class="col-12 my-2">
                            <label for="remark" class="form-label">Remark  </label>
                            <textarea class="form-control" wire:model="remark"> </textarea>
                            @error('remark')
                            <span class="text-danger error">{{ $message }}</span>
                        @enderror
                        </div>
                    </div>
                    </div>
                    </div>
            <div class="card">
                        <div class="card-body">
                   
                    <div class="row">
                         <div class="col-12 d-flex justify-content-between align-items-center">
                            <h6 class="text-primary bg-white mb-0 rounded" style="margin-top: 0px !important;">
                                Products</h6>
                            
                        </div>
                        <div class="col-12">
                            <div class="text-sm-end">
                                        <div class="">
                                            <a wire:click="addItems"
                                            class="btn btn-primary radius-30 mt-2 mt-lg-0 {{ empty($searchCustomer) ? 'disabled pointer-events-none' : '' }}" ><i class="bx bxs-plus-square"></i>  Add  <i class="spinner-border spinner-border-sm" wire:loading wire:target="addItems"></i></a>
                                        </div>
                                    </div>
                                     <div class="row mt-2">
                                        <div class="col-md-12 table-responsive">
                                            @if(!empty($productStocks)  && $productStocks->count())
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>Material Name</th>
                                                        <th>Material Code</th>
                                                      
                                                        <th>Serial Number</th>
                                                        <th>Model Number</th>
                                                         <th>QTY</th>
                                                        <th>Price</th>
                                                     
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                  
                                                    @foreach($productStocks as $productStock)
                                                    <tr>
                                                          <td>{{$productStock->Product->product_name}}</td>
                                                          <td>{{$productStock->Product->hsn_number}}</td>
                                                         
                                                            <td>
                                                                @if($productStock->unknown_serial_number != 1)
                                                                <span class="text-wrap" style="width:200px; display: block;">
                                                                @php $formatesn =  $productStock->serial_number; @endphp
                                                                {{ $formatesn  }}
                                                                </span>
                                                                @endif
                                                              </td>
                                                          <td>{{$productStock->Product->model_num ?? 0}}</td>
                                                            <td>1</td>
                                                          <td>{{$productStock->Product->price ?? 0}}</td>
                                                         
                                                          
                                                          <td>
                                                            <a wire:click="confirmDelete({{ $productStock->id }})" class="btn btn-sm p-0"><i
                                                            class="fadeIn animated bx bx-trash"></i> <span class="small"></span></a>
                                                        </td>
                                                        </tr>
                                                        @endforeach
                                                </tbody>
                                            </table>
                                            @else
                                            <div class="my-2">
                                                <div class="alert alert-info text-center"> Product Not Found!</div>
                                            </div>
                                        @endif
                                        </div>
                                    </div>
                        </div>
                    </div>
                    </div>
                    </div>
                    <div class="card">
                    <div class="card-body">
                   <div class="row">
                         <div class="col-sm-3 my-2">
                                <label for="inWarranty" class="form-label">In Warranty <sup class="text-danger">*</sup></label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" id="inWarrantyYes" name="inWarranty"
                                            value="yes" wire:model="inWarranty">
                                        <label class="form-check-label" for="inWarrantyYes">Yes</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" id="inWarrantyNo" name="inWarranty"
                                            value="no" wire:model="inWarranty" >
                                        <label class="form-check-label" for="inWarrantyNo">No</label>
                                    </div>
                                    @error('inWarranty')
                                        <span class="text-danger error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                              <div class="{{($is_courier ? 'col-md-3 my-2' :  'col-md-3 my-2')}}">
                            <label for="receiveType" class="form-label">Receive Type <sup class="text-danger">*</sup> </label>
                            <select class="form-select"  wire:model.live="receiveType">
                                <option value="">Select Receive Type</option>
                                <option value="walkin">Walkin</option>
                                <option value="courier">Courier</option>
                            </select>
                            @error('receiveType')
                            <span class="text-danger error">{{ $message }}</span>
                        @enderror
                        </div>
                        <div class="{{($is_courier ? 'col-md-3 my-2' :  'd-none')}}">
                            <label for="selectEngineer" class="form-label">Courier <sup class="text-danger">*</sup></label>
                            <input type="text" class="form-control" wire:model="courierName">
                             @error('courierName')
                            <span class="text-danger error">{{ $message }}</span>
                        @enderror
                        </div>
                        <div class="{{($is_courier ? 'col-md-3 my-2' :  'd-none')}}">
                            <label for="engMobileNo" class="form-label">Docket Number <sup class="text-danger">*</sup></label>
                            <input type="text" class="form-control" wire:model="docketNumber">
                             @error('docketNumber')
                            <span class="text-danger error">{{ $message }}</span>
                        @enderror
                        </div>
                        @if($receiveType == 'walkin')
                         <div class="{{(!$is_courier ? 'col-md-3 my-2' :  'd-none')}}">
                            <label for="selectEngineer" class="form-label">Name <sup class="text-danger">*</sup></label>
                            <input type="text" class="form-control" wire:model="walkinName">
                             @error('walkinName')
                            <span class="text-danger error">{{ $message }}</span>
                        @enderror
                        </div>
                        <div class="{{(!$is_courier ? 'col-md-3 my-2' :  'd-none')}}">
                            <label for="engMobileNo" class="form-label">Phone Number <sup class="text-danger">*</sup></label>
                            <input type="text" class="form-control" wire:model="walkinNumber" maxlength="10"   oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,10)">
                             @error('walkinNumber')
                            <span class="text-danger error">{{ $message }}</span>
                        @enderror
                        </div>
                        @endif

                   </div>
                   </div>
                   </div>
                    <div class="row my-4">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary" @if (empty($this->productStocks) || count($this->productStocks) === 0) disabled @endif>  {{ $isEdit ? 'Update' : 'Create' }}    <i class="spinner-border spinner-border-sm" wire:loading></i>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@section('footerscript')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css">
<script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>
<script>
    
    document.addEventListener('livewire:init', () => {
        // Initialize Select2
        $('#cs_city_id').select2({placeholder: "Select Category"}).on('change', function () {
            @this.set('cs_city_id', $(this).val());
        });
        $('#productCategory').select2({placeholder: "Select Category"}).on('change', function () {
            @this.set('product_category', $(this).val());
        });

        $('#product_id').select2({ placeholder: "Select Product"}).on('change', function () {
            @this.set('product_id', $(this).val());
        });

        $('#searchCustomer').select2({ placeholder: "Select Customer Number" }).on('change', function () {
            @this.set('searchCustomer', $(this).val());
        });

        // Re-initialize on DOM updates
        Livewire.hook('morphed', (message, component) => {
            $('#productCategory').select2({placeholder: "Select Category"});
            $('#product_id').select2({ placeholder: "Select Product"});
            $('#searchCustomer').select2({ placeholder: "Select Customer Number" });
            $('#cs_city_id').select2({ placeholder: "Select City" });
        });
    });
    
    function initTagsComponent() {
  const container = document.getElementById('tags-input');
  const hidden = document.getElementById('tag-hidden'); // <input type="hidden" id="tag-hidden" wire:model="tags">

  if (!container || !hidden) return;

  // init tags from existing hidden value (if any)
  let tags = [];
  if (hidden.value && hidden.value.trim() !== '') {
    tags = hidden.value.split(',').map(t => t.trim().toUpperCase()).filter(Boolean); // ✅ uppercase on load
  }

  // helper: update hidden and notify Livewire
  function syncHidden() {
    hidden.value = tags.join(',');
    hidden.dispatchEvent(new Event('input', { bubbles: true }));
    hidden.dispatchEvent(new Event('change', { bubbles: true }));
  }

  function render() {
    container.innerHTML = '';
    tags.forEach((t, i) => {
      const sp = document.createElement('span');
      sp.className = 'badge bg-primary me-2 mb-2 text-white';
      sp.style.padding = '6px 10px';
      sp.innerHTML = `${escapeHtml(t)} <span data-index="${i}" class="remove-tag text-white fw-bold" role="button" aria-label="remove">×</span>`;
      container.appendChild(sp);
    });

    const inp = document.createElement('input');
    inp.type = 'text';
    inp.placeholder = 'Type here... (Enter / comma / Tab / Space)';
    inp.className = 'tag-input-field';

    // ✅ force uppercase while typing
    inp.addEventListener('input', () => {
      inp.value = inp.value.toUpperCase();
    });

    inp.addEventListener('keydown', (e) => {
      if (['Enter', ',', 'Tab', ' '].includes(e.key)) {
        e.preventDefault();
        const v = inp.value.trim();
        if (v) {
          addTag(v);
          inp.value = '';
        }
      } else if (e.key === 'Backspace' && inp.value === '') {
        tags.pop();
        render();
        syncHidden();
      }
    });

    inp.addEventListener('blur', () => {
      const v = inp.value.trim();
      if (v) {
        addTag(v);
        inp.value = '';
      }
    });

    container.appendChild(inp);
    setTimeout(() => inp.focus(), 10);

    syncHidden();
  }

  function addTag(v) {
    const parts = v.split(',').map(x => x.trim().toUpperCase()).filter(Boolean); // ✅ uppercase on add
    parts.forEach(p => {
      if (!tags.includes(p)) tags.push(p); // avoid duplicates
    });
    render();
  }

  // delegate click to remove
  container.addEventListener('click', (e) => {
    if (e.target.classList.contains('remove-tag')) {
      const idx = Number(e.target.dataset.index);
      tags.splice(idx, 1);
      render();
      syncHidden();
      return;
    }
    const i = container.querySelector('input');
    if (i) i.focus();
  });

  // Ensure last typed value is flushed on form submit
  const form = container.closest('form');
  if (form) {
    form.addEventListener('submit', (ev) => {
      const lastInput = container.querySelector('input');
      if (lastInput && lastInput.value.trim()) {
        addTag(lastInput.value.trim());
        lastInput.value = '';
      }
      syncHidden();
    });
  }

  // simple escape
  function escapeHtml(str) {
    return str.replace(/[&<>"']/g, (m) => ({
      '&':'&amp;',
      '<':'&lt;',
      '>':'&gt;',
      '"':'&quot;',
      "'":'&#39;'
    })[m]);
  }

  render();
}

document.addEventListener('DOMContentLoaded', initTagsComponent);

if (window.Livewire) {
  Livewire.hook('morphed', () => {
    initTagsComponent();
  });
}


</script>
@endsection
