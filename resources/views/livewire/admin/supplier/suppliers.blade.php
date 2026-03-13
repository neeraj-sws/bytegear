<div>

    {{-- HEADER --}}
    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fa fa-users"></i> Suppliers</h5>
            <button wire:click="create" class="btn btn-primary">
                <i class="bx bx-plus"></i> Add Supplier
            </button>
        </div>
    </div>


    <div class="card">
        <div class="card-body orderPage">
            <ul class="nav nav-pills nav-pills-success mb-3 text-white navpillbagdes" role="tablist">
                <li class="nav-item   deliverOrder me-2 mb-2 mobilewidth" role="presentation">
                    <a href="javascript:;" class="text-white nav-link  @if($status == 1) active @endif"  wire:click="updateStatus(1)">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="tab-title">Active
                            </div>
                            <span class="badge bg-dark">{{ $activeCount }}</span>
                        </div>
                    </a>
                </li>
                <li class="nav-item cancelOrder me-2 mb-2 mobilewidth" role="presentation">
                    <a href="javascript:;" class="text-white nav-link @if($status == 0) active @endif" wire:click="updateStatus(0)">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="tab-title">In Active
                            </div>
                            <span class="badge bg-dark">{{ $inactiveCount }}</span>
                        </div>
                    </a>
                </li>

            </ul>
            {{-- SUPPLIER TABLE --}}
            @if($items->count())
            <div class="table-responsive">
                <table class="table table-bordered data-table order-table table-custom">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Contact Person</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>City</th>
                            <th>Status</th>
                            <th width="120">Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        @foreach($items as $index => $supplier)
                        <tr class="@if($status == 1) deliverOrder  @elseif($status == 0) cancelOrder  @endif text-white" 
                            style="cursor: pointer;" 
                           
                            onmouseover="this.classList.add('dt-highlight')" 
                            onmouseout="this.classList.remove('dt-highlight')">
                            <td>{{ $items->firstItem() + $index }}</td>
                            <td>{{ $supplier->name }}</td>
                            <td>{{ $supplier->contact_person }}</td>
                            <td>{{ $supplier->email }}</td>
                            <td>{{ $supplier->mobile_number }}</td>
                            <td>{{ $supplier->city?->city_name ?? '-' }}</td>
                            <td id="{{ $supplier->id }}{{ $index }}">
                                <div class="form-check form-switch" >
                                    <input class="form-check-input" type="checkbox" id="{{ $index }}"
                                        wire:change="toggleStatus({{ $supplier->id }})" {{ $supplier->status ? 'checked'
                                    : '' }}
                                    >
                                </div>
                            </td>

                            <td>
                                <a  wire:click="edit({{ $supplier->id }})" class="btn btn-sm p-0 "><i class="bx bxs-edit"></i> <span class="small"></span></a>
                                <a wire:click="confirmDelete({{ $supplier->id }})"  class="btn btn-sm">
                                    <i class="bx bx-trash"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                {{ $items->links() }}
            </div>
            @else
            <div class="alert alert-info">No suppliers found.</div>
            @endif
        </div>
    </div>
    {{-- ADD / EDIT MODAL --}}
    <div class="modal fade @if($showModal) show @endif"
        style="display: {{ $showModal ? 'block' : 'none' }}; background:rgba(0,0,0,.6)">
        <div class="modal-dialog modal-lg">
            <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}" class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">
                        {{ $isEdit ? 'Edit Supplier' : 'Add Supplier' }}
                    </h5>
                    <button type="button" class="btn-close" wire:click="$set('showModal', false)"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        {{-- Supplier Name --}}
                        <div class="col-md-6">
                            <label class="form-label">Supplier Name *</label>
                            <input type="text" wire:model="name" class="form-control text-capitalize">
                            @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        {{-- Contact Person --}}
                        <div class="col-md-6">
                            <label class="form-label">Contact Person *</label>
                            <input type="text" wire:model="contact_person" class="form-control text-capitalize">
                            @error('contact_person') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        {{-- Email --}}
                        <div class="col-md-6">
                            <label class="form-label">Email *</label>
                            <input type="email" wire:model="email" class="form-control">
                            @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        {{-- Mobile --}}
                        <div class="col-md-6">
                            <label class="form-label">Mobile *</label>
                            <input type="text" wire:model="mobile_number" class="form-control" maxlength="10"
                                inputmode="numeric" oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                            @error('mobile_number') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        {{-- State --}}
                        <div class="col-md-6">
                            <label class="form-label">State *</label>
                            <select wire:model.live="state_id" class="form-select select2">
                                <option value="">Select State</option>
                                @foreach($states as $state)
                                <option value="{{ $state->id }}">{{ $state->state_title }}</option>
                                @endforeach
                            </select>
                            @error('state_id') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        {{-- City --}}
                        <div class="col-md-6">
                            <label class="form-label">City *</label>
                            <select wire:model="city_id" class="form-select select2">
                                <option value="">Select City</option>
                                @foreach($cities as $city)
                                <option value="{{ $city->id }}">{{ $city->city_name }}</option>
                                @endforeach
                            </select>
                            @error('city_id') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        {{-- Address --}}
                        <div class="col-md-12">
                            <label class="form-label">Address</label>
                            <textarea wire:model="address" class="form-control" rows="2"></textarea>
                        </div>

                        {{-- GST --}}
                        <div class="col-md-6">
                            <label class="form-label">GST Number</label>
                            <input type="text" wire:model="gst_number" class="form-control">
                        </div>

                        {{-- Pin --}}
                        <div class="col-md-3">
                            <label class="form-label">Pin Code *</label>
                            <input type="text" wire:model="pin_code" maxlength="6" class="form-control"
                                oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                            @error('pin_code') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        {{-- Status --}}
                        <div class="col-md-3">
                            <label class="form-label">Status *</label>
                            <select wire:model="status" class="form-select">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" wire:click="$set('showModal', false)">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        {{ $isEdit ? 'Update' : 'Save' }}
                        <span wire:loading class="spinner-border spinner-border-sm"></span>
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
