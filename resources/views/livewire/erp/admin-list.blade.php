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
                        <h4 class="modal-title">{{ $isEdit ? 'Edit Staff' : 'Create staff' }}</h4>
                        <button type="button" class="btn-close" wire:click="$set('showModal', false)"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-3">
                        @csrf

                        <div class="row g-3">
                            <!-- Name -->
                            <div class="col-md-8">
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


                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Role<sup class="text-danger">*</sup></label>
                                    <select class="form-select" wire:model="role">
                                        <option value="">Select Role</option>
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('role')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>


                            <!-- Email -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label"> Email <sup class="text-danger">*</sup></label>
                                    <input type="email" wire:model="email" class="form-control"
                                        placeholder="Enter Email">

                                </div>
                                @error('email')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label"> Phone <sup class="text-danger">*</sup></label>
                                    <input type="text" wire:model="phone" class="form-control"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)"
                                        placeholder="Enter 10-digit phone number">

                                </div>
                                @error('phone')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                            @if (!$isEdit)
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Password <sup class="text-danger">*</sup></label>
                                        <input type="password" wire:model="password" class="form-control"
                                            placeholder="Enter Password">
                                    </div>
                                    @error('password')
                                        <span class="text-danger error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Confirm Password <sup
                                                class="text-danger">*</sup></label>
                                        <input type="password" wire:model="password_confirmation" class="form-control"
                                            placeholder="Confirm Password">
                                    </div>
                                    @error('password_confirmation')
                                        <span class="text-danger error">{{ $message }}</span>
                                    @enderror
                                </div>
                            @endif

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
            <div class="breadcrumb-title pe-2" style="border: none;"><i class="bx bx-user"></i> Admin</div>
            <div class="">

                {{-- <a href="javascript:;" wire:click="create" class="btn btn-primary radius-30"><i
                        class="bx bxs-plus-square"></i>Add</a> --}}

            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body ">
            @if (!empty($items) && $items->count())

                <div class="table-responsive">
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>S.No.</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $index => $item)
                                <tr>
                                    <td>{{ $items->firstItem() + $index }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td> {{ $item->email }} </td>
                                    <td>
                                        <a href="javascript:void(0);" class="btn btn-outline-info px-5"
                                            wire:click="GeneratePassword({{ $item->id }})"
                                            wire:loading.attr="disabled"
                                            wire:target="GeneratePassword({{ $item->id }})">

                                            <span class="text-secondary" wire:loading.remove
                                                wire:target="GeneratePassword({{ $item->id }})">
                                                Generate password
                                            </span>

                                            <span wire:loading wire:target="GeneratePassword({{ $item->id }})">
                                                <i class="fas fa-spinner fa-spin"></i> Generating...
                                            </span>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="pagination-wrapper">
                        {{ $items->links() }}
                    </div>
                </div>
            @else
                <div class="my-2">
                    <div class="alert alert-info">No Customer found!</div>
                </div>
            @endif
        </div>
    </div>

</div>


@section('footerscript')
    <script>
        document.addEventListener('livewire:init', function() {

            Livewire.hook('morphed', (message, component) => {
                $('.select2').select2().on('change', function(e) {
                    const selectedValues = $(this).val();
                    @this.set(e.target.dataset.property, selectedValues);
                });
            });


        });
    </script>
@endsection
