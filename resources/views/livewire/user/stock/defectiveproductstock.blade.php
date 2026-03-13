<div>
    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title" style="border: none;">Defective Product List</div>
            <div class="">
                <a href="{{ route('add.defectiveproduct') }}" class="btn btn-primary radius-30"><i
                        class="bx bxs-plus-square mx-auto"></i>Add</a>
            </div>
        </div>
    </div>

    <!-- Create / Edit Form (Modal) -->
    <div class="modal @if ($showModal) show @endif" tabindex="-1"
        style="opacity:1; background-color:#0606068c; display:@if ($showModal == 'show') block @endif">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ $isEdit ? 'Edit Receipt' : 'Create Receipt' }}</h4>
                        <button type="button" class="btn-close" wire:click="$set('showModal', false)"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Tranject Id -->
                            <div class="mb-3 col-lg-6">
                                <label for="tranjectDetails" class="form-label">Tranject Id</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="tranjectDetails"
                                        placeholder="Tranject Id" wire:model.defer="tranjectId">
                                </div>
                                @error('tranjectId')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Date Of Dispatch -->
                            <div class="mb-3 col-lg-6">
                                <label for="dateOfDispach" class="form-label">Date Of Dispatch</label>
                                <div class="input-group">
                                    <input type="date" class="form-control" id="dateOfDispach"
                                        placeholder="Date Of Dispatch" wire:model.defer="dateOfDispach">
                                </div>
                                @error('dateOfDispach')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Bill No. Of Dispatch -->
                            <div class="mb-3 col-lg-6">
                                <label for="billNoDispach" class="form-label">Bill No. Of Dispatch</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="billNoDispach"
                                        placeholder="Bill No. Of Dispatch" wire:model.defer="billNoDispach">
                                </div>
                                @error('billNoDispach')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Courier Name -->
                            <div class="mb-3 col-lg-6">
                                <label for="currierName" class="form-label">Courier Name</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="currierName"
                                        placeholder="Courier Name" wire:model.defer="currierName">
                                </div>
                                @error('currierName')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group mt-2 mb-0">
                                <label class="form-label">Image</label>
                                <livewire:image-uploader :unique-id="'image_id'" wire:listen="imageUploaded" />
                            </div>
                            @error('image_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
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

    <div class="card">
            <div class="card-body ">
        @if (!empty($defectiveProducts) && $defectiveProducts->count())
                <div class="table-responsive">
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Service Center</th>
                                <th>Product </th>
                                <th>Quantity </th>
                                <th> Quantity (without serial no)</th>
                                <th>Status</th>
                                <th>Transaction Id</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($defectiveProducts as $index => $complaint)
                                <tr>
                                    <td>{{ $defectiveProducts->firstItem() + $index }}</td>
                                    <td>
                                        {{ $complaint->ServiceCenter?->name }}
                                    </td>
                                    <td>{{ App\Models\DefectiveProductChallan::where('good_products_id', $complaint->id)->count() }}
                                    </td>
                                    <td> {{ App\Models\DefectiveProductChallan::where('good_products_id', $complaint->id)->sum('quantity') }}
                                    </td>
                                    <td>{{ App\Models\DefectiveProductChallan::where('good_products_id', $complaint->id)->sum('unknown_serial_qty') }}
                                    </td>
                                    <td>
                                        @if ($complaint->status == 1)
                                            Intranject
                                        @elseif ($complaint->status == 0)
                                            Created
                                        @elseif ($complaint->status == 2)
                                            In Stock
                                        @else
                                            Rejected
                                        @endif
                                    </td>
                                    <td>
                                        @if ($complaint->status == 0)
                                            <a wire:click="create({{ $complaint->id }})" class="btn btn-sm p-0">Add
                                                Transaction Id <span class="small"></span></a>
                                        @else
                                            <a class="btn btn-sm p-0">Transaction <span class="small"></span></a>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('editdefectiveproductstock', [base64_encode($complaint->id)]) }}"
                                            class="btn btn-sm p-0"><i class="bx bxs-edit"></i> <span
                                                class="small"></span></a>
                                        <a href="{{ route('editdefectiveproductstock', [base64_encode($complaint->id), base64_encode(true)]) }}"
                                            class="btn btn-sm p-0">
                                            <i class="bx bx-show"></i> <span class="small"></span>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
                <div class="pagination-wrapper">
                    {{ $defectiveProducts->links() }} <!-- Correct pagination links -->
                </div>
        @else
            <div class="my-2">
                <div class="alert alert-info">No Defective Product Stock found!</div>
            </div>
        @endif
            </div>
    </div>
</div>
