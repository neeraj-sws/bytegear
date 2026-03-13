<div>
    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <div class="content-header">
        <div class="row">
            <div class="col-12">
                <div class="card mb-2">
                    <div class="card-body d-flex justify-content-between">
                        <h4 class="mb-0">Add Primary Order</h4>
                        <a href="{{ route('erp.primary_order') }}">
                            <span class="close"><img id="icon" src="{{ asset('assets/images/back.png') }}" alt="Back"></span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <form wire:submit.prevent="store">
                        <div class="card mt-2 mb-3">
                            <div class="card-body pt-4">                            
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="mb-2">Distributor<sup class="text-danger">*</sup></label>
                                                <select class="form-select"  wire:model.change="distributor_id" >
                                                    <option value="">--Select Distributor--</option>
                                                    @foreach($distributors as $dist)
                                                        <option value="{{ $dist->id }}">{{ $dist->full_name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group mb-3">
                                                <label class="mb-2" for="credit_days">Credit days:</label>
                                                <input type="text" wire:model="credit_days" class="form-control" id="credit_days">
                                            </div>
                                        </div>
                                        @if($selectedDistributor)
                                            <div class="col-12 distributorDetails">
                                                <span>Address:</span> <span>{{ $address }}</span><br>
                                                <span>Contact Person:</span> <span>{{ $phone }}</span><br>
                                                <span>Email:</span> <span>{{ $email }}</span><br>
                                                <span>GST Number:</span> <span>{{ $gstNumber }}</span><br>
                                            </div>
                                        @endif


                                    <div class="col-12 mx-auto">
                                        <table class="table table-borderless table-sm table-striped border-top">
                                            <thead>
                                                <tr>
                                                    <th class="text-center py-2" style="width:70px;">S.no.</th>
                                                    <th class="text-center py-2">Product Name</th>
                                                    <th class="text-center py-2" style="width:150px;">Quantity</th>
                                                    <th class="py-2" style="width:150px;">Tax</th>
                                                    <th class="py-2" style="width:150px;">Price</th>
                                                    <th class="py-2" style="width:150px;">Sub Total</th>
                                                    <th class="py-2" style="width:50px;">
                                                        <button type="button" wire:click="addProduct" class="btn btn-primary btn-sm">Add</button>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody id="cat_box">
                                                @foreach ($products as $index => $target)
                                                <tr> 
                                                    <th class="text-center srno py-2">{{ $index + 1 }}</th> 
                                                    <td class="py-2">
                                                        <!-- Trigger 'updateProductDetails' when product selection changes -->
                                                        <select class="form-select" wire:model="products.{{ $index }}.product_name" wire:change="updateProductDetails({{ $index }})">
                                                            <option value="">-- Select Product --</option>
                                                            @foreach ($productnames as $productname)
                                                                <option value="{{ $productname->id }}">{{ $productname->product_name }}</option>
                                                            @endforeach
                                                        </select>  
                                                    </td>
                                                    <td class="py-2">
                                                        <input type="number" wire:model="products.{{ $index }}.quantity" wire:input="updateProductDetails({{ $index }})" class="form-control" placeholder="Enter Quantity Here..." min="0">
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
                                                    <td class="py-2">
                                                        <button type="button" class="btn btn-danger btn-sm mt-1" wire:click="removeProduct({{ $index }})">Delete</button>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                            
                                            
                                        </table>
                                    </div>
                                    
                                    <div class="col-12">
                                        <div class="row">
                                            <div class="col"></div>
                                            <div class="col"></div>
                                            <div class="col-auto" id="total">
                                                <div>
                                                    <span class="font-weight-bold">Total Basic Amount:</span>
                                                    <span>{{ $totalBasicAmount }}</span>
                                                </div>
                                                <div id="totalgst">
                                                    <span class="font-weight-bold">GST:</span>
                                                    <span>{{ $totalGST }}</span>
                                                </div>
                                                <div>
                                                    <span class="font-weight-bold">Round Off:</span>
                                                    <span>{{ $roundOffAmount }}</span>
                                                </div>
                                                <div>
                                                    <span class="font-weight-bold">Total Amount:</span>
                                                    <span>{{ $totalAmount }}</span>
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
                                        <button type="submit" class="btn btn-primary text-left">Create Order<i class="st_loader fa-btn-loader fa fa-refresh fa-spin fa-1x fa-fw" style="display:none;"></i></button>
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