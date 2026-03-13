<div>
    <!-- Create / Edit Form (Modal) -->
    <div class="modal @if ($showModal) show @endif" tabindex="-1"
        style="opacity:1; background-color:#0606068c; display:@if ($showModal == 'show') block @endif">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form wire:submit.prevent="{{ $isEdit ? 'update' : 'storeStockChallan' }}">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ $isEdit ? 'Update' : 'Add' }}</h4>
                        <button type="button" class="btn-close" wire:click="$set('showModal', false)"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body ">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Name<sup class="text-danger">*</sup></label>
                                    <select class="form-select"  wire:change="selectData($event.target.value)" wire:model="product_id" >
                                        <option value="">-- Select Product --</option>
                                        @foreach ($products as $product)
                                            <option value="{{ $product->id }}">
                                                {{ $product->product_name }}</option>
                                        @endforeach
                                    </select>
                                    @error('product_id')
                                        <span class="text-danger error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Material Code<sup class="text-danger">*</sup></label>
                                    <input type="text" name="materialCode" class="form-control"
                                        wire:model="materialCode" readonly value="">
                                    @error('materialCode')
                                        <span class="text-danger error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Stock With Serail Number <sup class="text-danger">*</sup></label>
                                    <input type="text" class="form-control"
                                        wire:model="stockWithSerailNumber" readonly value="">
                                    @error('stockWithSerailNumber')
                                        <span class="text-danger error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Stock With Out Serail Number <sup class="text-danger">*</sup></label>
                                    <input type="text" class="form-control" wire:model="stockWithOutSerailNumber" readonly value="">
                                    @error('stockWithOutSerailNumber') <span class="text-danger error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Serail Number <sup class="text-danger">*</sup></label>
                                    <select class="form-select" id="serailnumber" wire:model="serailNumber"  multiple >
                                        @foreach ($productSerialNumber as $serialNumber)
                                            <option value="{{ $serialNumber->id }}"> {{ $serialNumber->serial_no }}</option>
                                        @endforeach
                                    </select>
                                    @error('serailNumber') <span class="text-danger error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">UnKnown Serail Qty <sup class="text-danger">*</sup></label>
                                    <input type="text" class="form-control"
                                        wire:model="unknownSerialQty" placeholder="Enter Unknown Serail Qty..." value="">
                                    @error('unknownSerialQty') <span class="text-danger error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                        </div>
                    </div>


                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="$set('showModal', false)"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Update' : 'Create' }} <i
                                class="st_loader spinner-border spinner-border-sm" style="display:none;"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
        @csrf
        <div class="form-body" style="max-height: 80vh; overflow-y: auto;">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    {{-- <div class="mb-3 col-lg-6">
                                        <label for="stoa_date" class="form-label">STOA Date</label>
                                        <div class="input-group">
                                            <input type="date" class="form-control" wire:model="stoa_date">
                                        </div>
                                        @error('stoa_date')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div> --}}
                                    <div class="mb-3 col-lg-4 col-sm-6">
                                        <label for="date" class="form-label">Date</label>
                                        <div class="input-group">
                                            <input type="date" class="form-control" wire:model="date" readonly>
                                        </div>
                                        @error('date')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    {{-- <div class="mb-3 col-lg-6">
                                        <label for="vertical_mobile" class="form-label">Vertical Mobile (Yes/No)</label>
                                        <div class="input-group">
                                            <input type="checkbox" class="form-check-input"
                                                wire:model="vertical_mobile">
                                        </div>
                                        @error('vertical_mobile')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div> --}}


                                    <div class="mb-3 col-lg-4  col-sm-6">
                                        <label for="plant" class="form-label">From Plant</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" wire:model="plant" readonly>
                                        </div>
                                        @error('plant')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-lg-4 col-sm-6">
                                        <label for="serviceCenter" class="form-label">Service Center</label>
                                        <div class="input-group">
                                            <select class="form-select select2" wire:model="serviceCenter">
                                                <option value="">--Choose--</option>
                                                @foreach ($services as $service)
                                                    <option value="{{ $service->id }}">{{ $service->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('serviceCenter')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-12">
                                        <label for="remark" class="form-label">Remark</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" wire:model="remark">
                                        </div>
                                        @error('remark')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="text-sm-end">
                                        <div class="">
                                            @if ($viewData == false)
                                            <a wire:click="addProduct"
                                            class="btn btn-primary radius-30">Add</a>
                                            
                                            @endif
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-md-12 table-responsive">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>Material Name</th>
                                                        <th>Material Code</th>
                                                        <th>Serial Number</th>
                                                        <th>Unknown Serial Qty</th>
                                                        <th>Model Number</th>
                                                        <th>Price</th>
                                                        <th>Tax</th>
                                                        <th>Sub-Total</th>
                                                        <th>Total</th>
                                                        @if ($viewData == false)
                                                        <th>Action</th>
                                                        @endif
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @if(!empty($productstock->ProductChallan))
                                                    @foreach($productstock->ProductChallan as $productStockChallan)
                                                    <tr>
                                                          <td>{{$productStockChallan->Product->product_name}}</td>
                                                          <td>{{$productStockChallan->Product->hsn_number}}</td>
                                                          <td>
                                                            @php
                                                                 $serialno = [];
                                                            @endphp
                                                            @foreach($productStockChallan->serialNumber as $productSerialNumber)
                                                                 @php
                                                                     $serialno[] = $productSerialNumber->serial->serial_no;
                                                                     @endphp 
                                                            @endforeach
                                                                    @php
                                                                    $serialNo = implode(',',$serialno);
                                                                    @endphp
                                                                {{$serialNo}}
                                                          </td>
                                                          <td>{{$productStockChallan->unknown_serial_qty ?? 0}}</td>
                                                          <td>{{$productStockChallan->model_num ?? 0}}</td>
                                                          <td>{{$productStockChallan->price ?? 0}}</td>
                                                          <td>{{$productStockChallan->tax ?? 0}}</td>
                                                          <td>{{$productStockChallan->sub_total ?? 0}}</td>
                                                          <td>{{$productStockChallan->total ?? 0}}</td>
                                                          @if ($viewData == false)
                                                          <td>
                                                            <a wire:click="confirmDelete({{ $productStockChallan->id }})" class="btn btn-sm p-0"><i
                                                            class="fadeIn animated bx bx-trash"></i> <span class="small"></span></a>
                                                        </td>
                                                        @endif
                                                        </tr>
                                                        @endforeach
                                                    @endif
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        @if ($viewData == false)      
                                        <button type="submit" class="btn btn-primary">
                                            {{ $isEdit ? 'Update' : 'Update' }}
                                            <i class="spinner-border spinner-border-sm" wire:loading></i>
                                        </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@section('footerscript')
    <script>
        document.addEventListener('livewire:init', () => {
            // Initialize Select2
            $('#serailnumber').select2({ placeholder: "Select Serail Number"
            }).on('change', function() { 
                @this.set('serailNumber', $(this).val());
            });
            $('#product_id').select2({ placeholder: "Select State"
            }).on('change', function() { @this.set('product_id', $(this).val());
            });
            Livewire.hook('morphed', (message, component) => {
                $('#serailnumber').select2({
                    placeholder: "Select Serail Number"
                });
                $('#product_id').select2({
                    placeholder: "Select State"
                });
            });
        });
    </script>
@endsection

