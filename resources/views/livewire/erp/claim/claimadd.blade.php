<div>
    <div class="content-header">
        <div class="row">
            <div class="col-12">
                <div class="card mb-2">
                    <div class="card-body d-flex justify-content-between flex-wrap gap-2">
                        <h4 class="mb-0">{{$id ? 'Update' : 'Create'}} Claim</h4>
                        <div class="text-sm-end">
                            <a href="{{route('erp.claim')}}" class="btn btn-primary btn-sm"><i
                                    class="bx bx-arrow-back"></i> Back</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <form wire:submit.prevent={{ $id ? 'update' :"store" }}>
                    <div class="card mt-2 mb-3">
                        <div class="card-body pt-4">
                            <div class="row">


                                <div class="col-md-4 col-sm-6">
                                    <div class="form-group mb-3">
                                        <label class="mb-2" for="purchase_date">Purchase Date<sup
                                                class="text-danger">*</sup></label>
                                        <input type="date" wire:model="purchase_date" class="form-control">
                                        @error('purchase_date')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>

                                <div class="col-md-4 col-sm-6">
                                    <div class="form-group">
                                        <label class="mb-2">Distributor<sup class="text-danger">*</sup></label>
                                        <select id='distributor_id' class="form-select"
                                            wire:model.live="distributor_id">
                                            <option value="">--Select Distributor--</option>
                                            @foreach($dist_list as $dist)
                                            <option value="{{ $dist->id }}" {{ $dist->id == $distributor_id ? 'selected'
                                                : '' }}>{{ $dist->full_name }}</option>
                                            @endforeach
                                        </select>
                                        @error('distributor_id')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4 col-sm-6">
                                    <div class="form-group mb-3">
                                        <label class="mb-2" for="invoice_no">Invoice No<sup
                                                class="text-danger">*</sup></label>
                                        <input type="text" wire:model="invoice_no"
                                            placeholder='Please Provide Invoice Number' class="form-control"
                                            id="invoice_no">
                                        @error('invoice_no')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>

                                <div class="col-md-4 col-sm-6">
                                    <div class="form-group mb-3">
                                        <label class="mb-2" for="freight_amount">Freight Amount<sup
                                                class="text-danger">*</sup></label>
                                        <input type="number" wire:model="freight_amount"
                                            placeholder='Please Provide Freight Amount' class="form-control"
                                            id="freight_amount">
                                        @error('freight_amount')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4 col-sm-6">
                                    <div class="form-group">
                                        <label class="mb-2">User Name<sup class="text-danger">*</sup></label>
                                        <select id='user' class="form-select" wire:model.live="user">
                                            <option value="">--Select User Name--</option>
                                            @foreach($user_list as $dist)
                                            <option value="{{ $dist->id }}" {{ $dist->id == $user ? 'selected' : ''
                                                }}>{{ $dist->full_name }}</option>
                                            @endforeach
                                        </select>
                                        @error('user')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4 col-sm-6">
                                    <div class="form-group">
                                        <label class="mb-2">Status<sup class="text-danger">*</sup></label>
                                        <select id='status' class="form-select" wire:model.live="status">
                                            <option value="">--Select Status--</option>
                                            <option value="in_progress">In progress</option>
                                            <option value="pending">Pending</option>
                                            <option value="approve">Approve</option>
                                            <option value="reject">Reject</option>
                                            <option value="paid">Paid</option>
                                        </select>
                                        @error('status')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group mb-3">
                                        <label class="mb-2" for="remark">Remark (Optional)</label>
                                        <textarea wire:model='remark' class="form-control" id="" cols="20"
                                            rows="3"></textarea>
                                        @error('remark')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-12">
                                        <label class="form-label">Invoice Image<sup class="text-danger">*</sup></label>
                                     {{-- <div class="form-group mb-3">
                                        <livewire:multi-image-uploader :unique-id="'in_id'"
                                            :preview="$inImg ? $inImg : []"
                                             wire:listen="multiimageUploaded" />
                                        @error('in_id') <span class="error text-danger">{{ $message }}</span> @enderror
                                    </div> --}}
                                    
                                    <div>
                                        <div>
                                            <input type="file" wire:model="inImages" class="form-control" multiple>
                                            <div>
                                                @error('inImages.*')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                                @if ($successMSGIN)
                                                    <span class="text-success">Images Uploaded Successfully!</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="d-flex flex-wrap justify-content-start">
                                            @foreach ($inImg as $key => $imagePreview)
                                                <div class="position-relative m-2 shadow-sm border rounded"
                                                    style="width: 150px; height: 150px; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                                                    @php
                                                        $extension = strtolower(
                                                            pathinfo(
                                                                parse_url($imagePreview, PHP_URL_PATH),
                                                                PATHINFO_EXTENSION,
                                                            ),
                                                        );
                                                    @endphp

                                                    @if ($extension === 'pdf')
                                                        <i class="fas fa-file-pdf"
                                                            style="font-size: 50px; color: red;"></i>
                                                    @else
                                                        <a href="{{ $imagePreview }}" download>
                                                            <img src="{{ $imagePreview }}" alt="Preview"
                                                                style="width: 100%; height: 100%; object-fit: cover;">
                                                        </a>
                                                    @endif

                                                    <!-- Cross remove icon -->
                                                    <button type="button"
                                                        style="position: absolute; top: 5px; right: 5px; background: red; color: white; border: none; border-radius: 50%; width: 25px; height: 25px; cursor: pointer;"
                                                        wire:click="removePreviewInImg({{ $key }})">
                                                        ×
                                                    </button>
                                                </div>
                                            @endforeach
                                        </div>


                                        <div>
                                            <button type="button" wire:click="uploadImagesIn"
                                                class="btn btn-primary btn-sm mt-3">
                                                Upload Images
                                                <i class="spinner-border spinner-border-sm" wire:loading
                                                    wire:target="inImages"></i>
                                            </button>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-12">
                                    <label class="form-label">Transport Image<sup class="text-danger">*</sup></label>
                                   {{-- <div class="form-group mb-3">
                                        <livewire:multi-image-uploader :unique-id="'tr_id'" :preview="$trImg ? $trImg : []"
                                            wire:listen="multiimageUploaded" />
                                        @error('tr_id')
                                            <span class="error text-danger">{{ $message }}</span>
                                        @enderror
                                    </div> --}}
                                        
                                    <div>
                                        <div>
                                            <input type="file" wire:model="trImages" class="form-control"
                                                multiple>
                                            <div>
                                                @error('trImages.*')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                                @if ($successMSGTR)
                                                    <span class="text-success">Images Uploaded Successfully!</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="d-flex flex-wrap justify-content-start">
                                            @foreach ($trImg as $key => $imagePreview)
                                                <div class="position-relative m-2 shadow-sm border rounded"
                                                    style="width: 150px; height: 150px; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                                                    @php
                                                        $extension = strtolower(
                                                            pathinfo(
                                                                parse_url($imagePreview, PHP_URL_PATH),
                                                                PATHINFO_EXTENSION,
                                                            ),
                                                        );
                                                    @endphp

                                                    @if ($extension === 'pdf')
                                                        <i class="fas fa-file-pdf"
                                                            style="font-size: 50px; color: red;"></i>
                                                    @else
                                                        <a href="{{ $imagePreview }}" download>
                                                            <img src="{{ $imagePreview }}" alt="Preview"
                                                                style="width: 100%; height: 100%; object-fit: cover;">
                                                        </a>
                                                    @endif

                                                    <!-- Cross remove icon -->
                                                    <button type="button"
                                                        style="position: absolute; top: 5px; right: 5px; background: red; color: white; border: none; border-radius: 50%; width: 25px; height: 25px; cursor: pointer;"
                                                        wire:click="removePreviewTrImg({{ $key }})">
                                                        ×
                                                    </button>
                                                </div>
                                            @endforeach
                                        </div>


                                        <div>
                                            <button type="button" wire:click="uploadImagesTr"
                                                class="btn btn-primary btn-sm mt-3">
                                                Upload Images
                                                <i class="spinner-border spinner-border-sm" wire:loading
                                                    wire:target="trImages"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>


                                <div class="col-12 table-responsive mx-auto">
                                    <table class="table table-borderless table-sm table-striped border-top tablecol">
                                        <thead>
                                            <tr>
                                                <th class="text-center py-2" style="width:70px;">S.no.</th>
                                                <th class="text-center py-2">Product Name</th>
                                                <th class="text-center py-2">Quantity</th>
                                                <th class="py-2">Price</th>
                                                <th class="py-2" style="width:150px;">Sub Total</th>

                                                <th class="py-2" style="width:50px;">
                                                    <button type="button" wire:click="addProduct"
                                                        class="btn btn-primary btn-sm">Add
                                                        <i class="spinner-border spinner-border-sm" wire:loading
                                                            wire:target="addProduct"></i>
                                                    </button>
                                                </th>

                                            </tr>
                                        </thead>
                                        <tbody id="cat_box">
                                            @foreach ($products as $index => $target)
                                            <tr>
                                                <th class="text-center srno py-2">{{ $index + 1 }}</th>
                                                <td class="py-2">

                                                    <select class="form-select"
                                                        wire:model.change="products.{{ $index }}.product_name">
                                                        <option value="">-- Select Product --</option>
                                                        @foreach ($product_list as $productname)
                                                        <option value="{{ $productname->id }}">{{
                                                            $productname->product_name }}</option>
                                                        @endforeach
                                                    </select>

                                                </td>
                                                <td class="py-2">
                                                    <input type="number" wire:model="products.{{ $index }}.quantity"
                                                        class="form-control" placeholder="Enter Quantity Here..."
                                                        min="0" wire:input="updateProductDetails({{ $index }})">
                                                </td>
                                                <td class="py-2">
                                                    <input min="0" type="number"
                                                        wire:model="products.{{ $index }}.price" class="form-control"
                                                        wire:input="updateProductDetails({{ $index }})">
                                                </td>
                                                <td class="py-2">
                                                    <input type="number" wire:model="products.{{ $index }}.sub_total"
                                                        class="form-control" readonly>
                                                </td>
                                                <td class="py-2">
                                                    <button type="button" class="btn btn-danger btn-sm mt-1"
                                                        wire:click="removeProduct({{ $index }})">Delete
                                                        <i class="spinner-border spinner-border-sm" wire:loading
                                                            wire:target="removeProduct({{ $index }})"></i>
                                                    </button>
                                                </td>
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
                                        <div class="col-auto" id="total">
                                            <div>
                                                <h6 class="font-weight-bold">Total Amount: <span>{{$totalAmount}}</span>
                                                </h6>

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
                                        <button type="submit" class="btn btn-primary text-left">{{$id ? 'update' : 'Create'}} Claim<i
                                                class="st_loader fa-btn-loader fa fa-refresh fa-spin fa-1x fa-fw"
                                                style="display:none;"></i></button>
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
        $('#distributor_id').select2({placeholder: "Select Distributor"}).on('change', function () {
            @this.set('distributor_id', $(this).val());
        });
        $('#user').select2({placeholder: "Select User Name"}).on('change', function () {
            @this.set('user', $(this).val());
        });
        Livewire.hook('morphed', (message, component) => {
            $('#distributor_id').select2({placeholder: "Select Distributor"});
        });
        Livewire.hook('morphed', (message, component) => {
            $('#user').select2({placeholder: "Select  User Name"});
        });
    });
</script>
@endsection