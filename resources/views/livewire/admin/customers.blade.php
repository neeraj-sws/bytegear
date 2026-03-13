<div>
    <!-- Success Message -->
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
                        <h4 class="modal-title">{{ $isEdit ? 'Edit Customer' : 'Create Customer' }}</h4>
                        <button type="button" class="btn-close" wire:click="$set('showModal', false)"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-3">
                        @csrf

                        <div class="row g-3">
                            <!-- Name -->
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Full Name<sup class="text-danger">*</sup></label>
                                    <input type="text" wire:model="name"
                                        oninput="this.value = this.value.toUpperCase()" class="form-control"
                                        placeholder="Enter  Name">

                                </div>
                                @error('name')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Price -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label"> Email </label>
                                    <input type="text" wire:model="email" class="form-control"
                                        placeholder="Enter email">

                                </div>
                                @error('email')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Modal Number -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label"> Mobile Number <sup class="text-danger">*</sup></label>
                                    <input type="text" wire:model="mobile_number" class="form-control"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)"
                                        placeholder="Enter 10-digit phone number">

                                </div>
                                @error('mobile_number')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- City  -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label"> City <sup class="text-danger">*</sup></label>
                                    <select class="form-select select2" wire:model="city_id" data-property="city_id">
                                        <option value="">Select City</option>
                                        @foreach ($cities as $city)
                                            <option value="{{ $city->id }}"> {{ $city->city_name }} </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('city_id')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Status -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Status<sup class="text-danger">*</sup></label>
                                    <select class="form-select" wire:model="status">
                                        <option value="">Select Status</option>
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>

                                </div>
                                @error('status')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-sm-12">
                                <label for="customerType" class="form-label">Customer Type <sup
                                        class="text-danger">*</sup> </label>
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


    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title pe-2" style="border: none;"><i class="bx bx-user"></i> Customers</div>
            <div class="">
                <a wire:click='export' wire:click="create" class="btn btn-primary radius-30 mb-2"><i
                        class="lni lni-exit-down"></i>Export
                    <i class="spinner-border spinner-border-sm" wire:loading wire:target="export"></i>
                </a>
                <!--<a href="javascript:;"  class="btn btn-primary radius-30 mb-2"><i-->
                <!--        class="lni lni-exit-up"></i>Import</a>-->
            </div>
        </div>
    </div>


    <div class="card mb-3">
        <div class="card-body">
            <div class="row">
                <div class="col-sm-4 mb-2">
                    <input type="text" class="form-control" placeholder="Search" wire:model.live="search">
                </div>

                 <div class="col-sm-4 mb-2">
                    <select class="form-select select2" wire:model.live="searchCustomer"
                        data-property="searchCustomer">
                        <option value="">Select Customer Type</option>
                        <option value="0">Customer</option>
                        <option value="1">Distributor</option>
                        <option value="2">Dealer</option>
                    </select>

                </div>
                
                <div class="col-sm-4 text-sm-end">
                    <button type="button" class="mr-2 btn btn-info text-white" wire:click="resetFilter">Clear</button>
                </div>
            </div>

        </div>
    </div>

    <div class="card">
        <div class="card-body ">

            <div class='nav nav-pills nav-pills-success mb-3 text-white navpillbagdes justify-content-start'>
                <div
                    class='nav-item me-2 mb-2 mobilewidth deliverOrder @if ($activeState == 1) border border-dark @endif'>
                    <a href='#' wire:click.prevent="$set('activeState', 1)"
                        class="text-white nav-link statusFilter">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="tab-title">Active
                                <span class="badge bg-dark">{{ $activeCount }}</span>
                            </div>
                        </div>
                    </a>
                </div>
                <div
                    class='nav-item cancelOrder me-2 mb-2 mobilewidth @if ($activeState == 0) border border-dark @endif'>
                    <a href='#' wire:click.prevent="$set('activeState', 0)"
                        class="text-white nav-link statusFilter">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="tab-title">In Active
                                <span class="badge bg-dark">{{ $inactiveCount }}</span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>


            <div class="row justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div class="col-auto">
                    <div class="dataTables_length text-left" id="datatable_length">
                        <label class="d-flex align-items-center">
                            Show&nbsp;
                            <select wire:model.live="perPage" aria-controls="datatable"
                                class="custom-select custom-select-sm form-select form-control-sm">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                                <option value="100000">All</option>
                            </select>
                            &nbsp;entries
                        </label>
                    </div>
                </div>
                <!--<div class="col-5"></div>-->
                <div class="col-md-4 col-sm-5 col-10">
                    <div class="d-flex justify-content-sm-end align-items-center">Search&nbsp;
                        <input type="text" class="form-control w-50" placeholder="Search"
                            wire:model.live="search">
                    </div>
                </div>
            </div>



            @if (!empty($items) && $items->count())
                <div class="table-responsive">
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>S.No.</th>
                                <th> Name</th>
                                <th>Mobile Number</th>
                                <th>City</th>
                                <th>Customer  Type</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $index => $item)
                                <tr>
                                    <td>{{ $items->firstItem() + $index }}</td>
                                    <td>{{ $item->full_name }}</td>
                                    <td> {{ $item->phone }} </td>
                                    <td> {{ $item->cityName ? $item->cityName->city_name : 'NA' }} </td>
                                   <td>
                                        {{ match ($item->claim_user_type) {
                                            0 => 'Customer',
                                            1 => 'Distributor',
                                            2 => 'Dealer',
                                            default => 'NA',
                                        } }}
                                    </td>
                                    <td>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" id='checkbox-{{ $item->id }}'
                                                type="checkbox"
                                                wire:change="toggleStatus({{ $item->id }}, {{ $item->status == 1 ? 0 : 1 }})"
                                                {{ $item->status == 1 ? 'checked' : '' }}>
                                        </div>
                                    </td>
                                    <td>

                                        <a wire:click="edit({{ $item->id }})" class="btn btn-sm p-0"><i
                                                class="bx bxs-edit"></i> <span class="small"></span></a>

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
            <div class="alert alert-info">No Customer found!</div>
        </div>
        @endif
    </div>

</div>


@section('footerscript')
    <script>
        document.addEventListener('livewire:init', () => {

            function initSelect2() {
                $('.select2').select2();

                $('.select2').on('change', function() {
                    let value = $(this).val();
                    let property = $(this).data('property');
                    @this.set(property, value);
                });
            }

            initSelect2();

            Livewire.hook('morphed', () => {
                initSelect2();
            });
        });
    </script>
@endsection
