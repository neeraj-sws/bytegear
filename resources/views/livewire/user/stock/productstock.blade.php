<div>
    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

        <!-- Create / Edit Form (Modal) -->
        <div class="modal @if ($showModal) show @endif" tabindex="-1"
        style="opacity:1; background-color:#0606068c; display:@if ($showModal == 'show') block @endif">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ $isEdit ? 'Edit Receipt' : 'View Receipt' }}</h4>
                        <button type="button" class="btn-close" wire:click="$set('showModal', false)"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Tranject Id -->
                            <div class="mb-3 col-lg-6">
                                <label for="tranjectDetails" class="form-label">Tranject Id</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="tranjectDetails" placeholder="Tranject Id" wire:model.defer="tranjectId">
                                </div>
                                @error('tranjectId') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
            
                            <!-- Date Of Dispatch -->
                            <div class="mb-3 col-lg-6">
                                <label for="dateOfDispach" class="form-label">Date Of Dispatch</label>
                                <div class="input-group">
                                    <input type="date" class="form-control" id="dateOfDispach" placeholder="Date Of Dispatch" wire:model.defer="dateOfDispach">
                                </div>
                                @error('dateOfDispach') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
            
                            <!-- Bill No. Of Dispatch -->
                            <div class="mb-3 col-lg-6">
                                <label for="billNoDispach" class="form-label">Bill No. Of Dispatch</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="billNoDispach" placeholder="Bill No. Of Dispatch" wire:model.defer="billNoDispach">
                                </div>
                                @error('billNoDispach') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
            
                            <!-- Courier Name -->
                            <div class="mb-3 col-lg-6">
                                <label for="currierName" class="form-label">Courier Name</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="currierName" placeholder="Courier Name" wire:model.defer="currierName">
                                </div>
                                @error('currierName') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
            
                        <div class="col-sm-12">
                            <div class="form-group mt-2 mb-0">
                                <div class="mx-2">
                                    <a href="{{ asset($file_id) }}" download>
                                        @if (in_array($imageExtension, ['pdf', 'xls', 'xlsx', 'csv']))
                                              <i class="lni lni-download" ></i>
                                        @else
                                        <img src="{{ asset($file_id) }}" alt="Preview" style="max-width: 80px; max-height: 80px;">
                                        @endif
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="$set('showModal', false)"
                            data-bs-dismiss="modal">Cancel</button>
                        {{-- <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Update' : 'Create' }} <i
                                class="st_loader spinner-border spinner-border-sm" style="display:none;"></i></button> --}}
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title" style="border: none;">Product Stock List</div>
            <div class="">
               
            </div>
        </div>
    </div>
    <div class="card">
            <div class="card-body ">
        @if (!empty($productstocks) && $productstocks->count())
                <div class="table-responsive">
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Service Center</th>
                                <th>Product </th>
                                <th> Quantity</th>
                                <th>Stock (without serial no)</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($productstocks as $index => $sericeCenterStock)
                                <tr>
                                    <td>{{ $productstocks->firstItem() + $index }}</td>
                                    <td> 
                                        {{ $sericeCenterStock->ServiceCenter?->name}} 
                                    </td>
                                    <td>{{ App\Models\ProductStockChallan::where('product_stock_id', $sericeCenterStock->id)->count();}}</td>
                                    <td>  {{ App\Models\ProductStockChallan::where('product_stock_id', $sericeCenterStock->id)->sum('quantity'); }}  </td>
                                    <td>{{  App\Models\ProductStockChallan::where('product_stock_id', $sericeCenterStock->id)->sum('unknown_serial_qty'); }}</td>
                                    <td>
                                        @if ($sericeCenterStock->status == 1)
                                        <a wire:click="create({{ $sericeCenterStock->id }})" class="btn btn-sm p-0"> Intranject  <span
                                            class="small"></span></a>
                                        @elseif ($sericeCenterStock->status == 0)
                                        <a wire:click="create({{ $sericeCenterStock->id }})" class="btn btn-sm p-0"> Created  <span
                                            class="small"></span></a>
                                        @elseif ($sericeCenterStock->status == 3)
                                        <a wire:click="create({{ $sericeCenterStock->id }})" class="btn btn-sm p-0">  Canceled  <span
                                            class="small"></span></a>
                                        @else 
                                        <a wire:click="create({{ $sericeCenterStock->id }})" class="btn btn-sm p-0">  In Stock  <span
                                            class="small"></span></a>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($sericeCenterStock->status == '2')

                                            <span class="text-success btn">In Stock</span>
                                        @elseif ($sericeCenterStock->status == '1')
                                        <a wire:click.prevent="status(2, {{ $sericeCenterStock->id }})" class="btn btn-outline-info px-2"> Accept  </a>
                                        @else
                                            <span class="text-danger">Rejected</span>
                                        @endif
                                        <a href="{{ route('view.productstock', [base64_encode($sericeCenterStock->id)]) }}"
                                            class="btn btn-sm p-0"><i class="bx bx-show"></i> <span
                                                class="small"></span></a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
                <div class="pagination-wrapper">
                    {{ $productstocks->links() }} <!-- Correct pagination links -->
                </div>
        @else
            <div class="my-2">
                <div class="alert alert-info">No Stock History found!</div>
            </div>
        @endif
            </div>
    </div>
</div>
