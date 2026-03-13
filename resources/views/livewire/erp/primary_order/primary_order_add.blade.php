<div>
    {{-- <!-- Success Message -->
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif --}}

    <div class="content-header">
        <div class="row">
            <div class="col-12">
                <div class="card mb-2">
                    <div class="card-body d-flex justify-content-between gap-2 flex-wrap">
                        <h4 class="mb-0">{{$edit ? ($partial ? 'Partial':'Update') : "Add"}} Primary Orders</h4>
                        <div class="text-sm-end">
                  <a href="{{route('erp.primary_order')}}"  class="btn btn-primary btn-sm"><i class="bx bx-arrow-back"></i> Back</a>
              </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <form wire:submit.prevent={{$edit ? 'update' : "store"}}>
                        <div class="card mt-2 mb-3">
                            <div class="card-body pt-4">                            
                                    <div class="row">
                                        <div class="col-md-4 mb-2">
                                            <div class="form-group">
                                                <label class="mb-2">Distributor<sup class="text-danger">*</sup></label>
                                                <select class="form-select"  id="distributor_id" wire:model.live="distributor_id" >
                                                    <option value="">--Select Distributor--</option>
                                                    @foreach($distributors as $dist)
                                                        <option value="{{ $dist->id }}" @if($distributor_id == $dist->id) selected @endif>{{ $dist->full_name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('distributor_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                                            </div>
                                        </div>

                                                 @if ($edit)
                                                     <div class="col-md-4 mb-2">
                                            <div class="form-group mb-0">
                                                <label class="mb-2" for="credit_days">Status<sup class="text-danger">*</sup></label>
                                                 <select @if($order->status == 5 || $order->status == 3)disabled @endif id='status_id' class="form-select"  wire:model.change="status_id" >
                                                    <option value="0">--Select Status--</option>
                                                    <option value="2"  @selected($order->status == 2)>Pending</option>
                                                    <option value="3" @selected($order->status == 3)>Reject</option>
                                                    <option @selected($order->status == 5) value="5">Complete</option>
                                                </select>
                                                 @error('status_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                                            </div>
                                            
                                        </div>
                                                 @endif

                                        


                                        <div class="col-md-4 mb-2">
                                            <div class="form-group mb-0">
                                                <label class="mb-2" for="credit_days">Credit days<sup class="text-danger">*</sup></label>
                                                <input type="text" wire:model="credit_days" placeholder='Please Provide Credit Days' class="form-control" id="credit_days">
                                           @error('credit_days')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                                            </div>
                                            
                                        </div>
                                        @if($selectedDistributor)
                                            <div class="col-12 distributorDetails">
                                <span>Address:</span> <span>{{ $selectedDistributor->distributorDetail->shop_address ?? 'NA' }}</span><br>
                                                <span>Contact Person:</span> <span>{{ $phone }}</span><br>
                                                <span>Email:</span> <span>{{ $email }}</span><br>
                                                <span>GST Number:</span> <span>{{ $gstNumber }}</span><br>
                                            </div>
                                        @endif

                                        @if ($complete && count($comImages) == 0)
                                                     <div class="col-12">
                                            <div class="form-group mb-0">
                                        <label class="form-label">Image<sup class="text-danger">*</sup></label>
       <livewire:multi-image-uploader :unique-id="'com_id'" :preview="$comImg ? $comImg : []" wire:listen="multiimageUploaded" />
                                                @error('com_id') <span class="error text-danger">{{ $message }}</span> @enderror
                                            </div>
                                            
                                        </div>
                                        @elseif ($status_id == 2 || $status_id == 3 )
                                        <div class="col-12">
                                            <div class="form-group mb-0">
                                                <label class="mb-2" for="remark_data">Remark<sup class="text-danger">*</sup></label>
                                                <textarea type="text" wire:model.live="remark_data"  placeholder='Please Provide Remark' class="form-control"></textarea>
                                           @error('remark_data')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                                            </div>
                                            
                                        </div>
                                                 @endif

                                                        {{-- @if ($comImages)
                                                     <div class="d-flex flex-wrap justify-content-start">
            @foreach ($comImages as $imagePreview)
                <div class="position-relative m-2 shadow-sm border rounded" style="width: 150px; height: 150px; overflow: hidden;">
                    <a href="{{ asset($imagePreview) }}" download>
                        <img src="{{ asset('assets/uploads/claims/'.$imagePreview) }}" alt="Preview" 
                            style="width: 100%; height: 100%; object-fit: cover;">
                    </a>
                </div>
            @endforeach
        </div>
                                                 @endif --}}
                                                 
                                                  @if ($comImages)
                                                 <div class="d-flex flex-wrap justify-content-start">
                                                     @foreach ($comImages as $imagePreview)
                                                         @php
                                                             $extension = strtolower(pathinfo(parse_url($imagePreview, PHP_URL_PATH), PATHINFO_EXTENSION));
                                                         @endphp
                                                         <div class="position-relative m-2 shadow-sm border rounded" style="width: 150px; height: 150px; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                                                             @if ($extension === 'pdf')
                                                             <a href="{{ asset($imagePreview) }}" download>    
                                                             <i class="fas fa-file-pdf" style="font-size: 50px; color: red;"></i>
                                                            </a>
                                                             @else
                                                                 <a href="{{ asset($imagePreview) }}" download>
                                                                     <img src="{{ asset('assets/uploads/claims/'.$imagePreview) }}" alt="Preview" style="width: 100%; height: 100%; object-fit: cover;">
                                                                 </a>
                                                             @endif
                                                         </div>
                                                     @endforeach
                                                 </div>
                                             @endif


                                    <div class="col-12 table-responsive mx-auto">
                                        <table class="table table-borderless table-sm table-striped border-top tablecol">
                                            <thead>
                                                <tr>
                                                    <th class="text-center py-2" style="width:70px;">S.no.</th>
                                                    <th class="py-2">Product Name</th>
                                                    <th class="py-2" style="width:150px;">Quantity</th>
                                                    <th class="py-2" style="width:150px;">Tax</th>
                                                    <th class="py-2" style="width:150px;">Price</th>
                                                    <th class="py-2" style="width:150px;">Sub Total</th>
                                                    @if ($edit && $order?->status == 1)
                                                        <th class="py-2 text-center" style="width:150px;">Partial</th>
                                                    @endif
                                                    @if (!$edit)
                                                        <th class="py-2" style="width:50px;">
                                                        <button type="button" wire:click="addProduct" class="btn btn-primary btn-sm">Add
                                                         <i class="spinner-border spinner-border-sm" wire:loading wire:target="addProduct"></i>
                                                        </button>
                                                    </th>
                                                    @endif
                                                   
                                                </tr>
                                            </thead>
                                            <tbody id="cat_box">
                                                @foreach ($products as $index => $target)
                                                <tr> 
                                                    <th class="text-center srno py-2">{{ $index + 1 }}</th> 
                                                    <td class="py-2">
                                                        <!-- Trigger 'updateProductDetails' when product selection changes -->
                                                        <select class="form-select product-select" 
                                                            data-index="{{ $index }}" 
                                                            wire:model="products.{{ $index }}.product_name">
                                                            <option value="">-- Select Product --</option>
                                                            @foreach ($productnames as $productname)
                                                                <option value="{{ $productname->id }}"  @if(isset($products[$index]['product_name']) && $products[$index]['product_name'] == $productname->id) selected @endif>{{$productname->model_num}} | {{ $productname->product_name }} | MC {{$productname->master_cartoon}}</option>
                                                            @endforeach
                                                        </select>
 
                                                        
                                                    </td>
                                                    <td class="py-2">
                                                        <input @if ($edit && isset($products_copy[$index])) max={{$products_copy[$index]['quantity']}} @endif type="number" wire:model="products.{{ $index }}.quantity" 
                                                        wire:blur="updateProductDetails({{ $index }})" class="form-control" placeholder="Enter Quantity Here..." min="0">
                                                    </td>
                                                    <td class="py-2">
                                                        <input type="number" wire:model="products.{{ $index }}.tax" class="form-control" readonly>
                                                    </td>
                                                    <td class="py-2">
                                                        <input type="number" wire:model="products.{{ $index }}.price" class="form-control" readonly>
                                                    </td>   
                                                    <td class="py-2">
                                                        <input type="number" wire:model="products.{{ $index }}.sub_total" class="form-control" readonly>
                                                    </td>
                                                    @if ($edit&& $order?->status == 1)
                                                        <td class="py-2 text-center">
                                                         <input class="form-check-input" 
                                                         type="checkbox" id="inlineCheckbox1" @if ($products[$index]['is_par'] == 1)checked @endif @if ($products[$index]['is_par'] == 0)disabled @endif>
                                                    </td>
                                                    @endif
                                                    @if (!$edit)
                                                    <td class="py-2">
                                                        <button type="button" class="btn btn-danger btn-sm mt-1" wire:click="removeProduct({{ $index }})">Delete
                                                        <i class="spinner-border spinner-border-sm" wire:loading wire:target="removeProduct({{ $index }})"></i>
                                                        </button>
                                                    </td>
                                                    @endif
                                                </tr>
                                                @endforeach
                                            </tbody>

                                            <div class='d-flex my-2'>
 @error('products.*.product_name')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                                
                                    @error('products.*.quantity')
                                    <span class="text-danger ms-3">{{ $message }}</span>
                                @enderror
                                            </div>
                                            
                                        </table>
                                    </div>
                                    
                                    <div class="col-12">
                                        <div class="row">
                                            <div class="col"></div>
                                            <div class="col"></div>
                                            <div class="col-auto" id="total">
                                                <div>
                                                    <b class="font-weight-bold">Total Basic Amount:</b>
                                                    <span>₹{{ number_format($totalBasicAmount,2) }}</span>
                                                </div>
                                                <div id="totalgst">
                                                    <b class="font-weight-bold">GST:</b>
                                                    <span>{{ $totalGST }}</span>
                                                </div>
                                                <div>
                                                    <b class="font-weight-bold">Round Off:</b>
                                                    <span>₹{{ $roundOffAmount }}</span>
                                                </div>
                                                <div>
                                                    <b class="font-weight-bold">Total Amount:</b>
                                                    <span>₹{{ number_format($totalAmount,2) }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                               
                        </div>
                    </div>

                    <div class="bottompart">
                        <div class="row justify-content-end mx-0">
                            <div class="">
                                <div class="submitbtn">
                                    <div class="d-flex justify-content-end">
                                       @if ($order?->status !=5 && $order?->status !=3)
                                            <button type="submit" class="btn btn-primary text-left">{{$edit ? ($partial ? 'Partial':'Update') : "Create"}} Order<i class="st_loader fa-btn-loader fa fa-refresh fa-spin fa-1x fa-fw" style="display:none;"></i></button>
                                       @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@section('footerscript')
<script>
    document.addEventListener('livewire:init', () => {
        // Initialize Select2
        $('#distributor_id').select2({placeholder: "Select Distributor"}).on('change', function () {
            @this.set('distributor_id', $(this).val());
        });
        
        function initializeProductSelect2() {
            $('.product-select').select2({ placeholder: "Select Product" }).on('change', function () {
                let index = $(this).data('index'); // Get correct index
                let productId = $(this).val();

                // Update Livewire model
                @this.set(`products.${index}.product_name`, productId)
                    .then(() => {
                        // Call updateProductDetails after setting the product
                        @this.call('updateProductDetails', index);
                    });
            });
        }

        // Call function to initialize Select2
        initializeProductSelect2();
        
        Livewire.hook('morphed', (message, component) => {
            $('#distributor_id').select2({placeholder: "Select Status"});
            
            initializeProductSelect2();
            
        });
    });
</script>
@endsection