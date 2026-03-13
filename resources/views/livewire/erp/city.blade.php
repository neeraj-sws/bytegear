<div>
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
                        <h4 class="modal-title">{{ $isEdit ? 'Edit city' : 'Create city' }}</h4>
                        <button type="button" class="btn-close" wire:click="$set('showModal', false)"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-3">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label"> City <sup class="text-danger">*</sup></label>
                                    <input type="text" wire:model="city_name" class="form-control"
                                        placeholder="Enter City Name">
                                </div>
                                @error('city_name')
                                    <span class="error text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label"> State <sup class="text-danger">*</sup></label>
                                    <select class="form-select select2" wire:model="state_id" data-property="state_id">
                                        <option value="">Select State</option>
                                        @foreach ($states as $stateTitle => $stateId)
                                            <option value="{{ $stateId }}">{{ $stateTitle }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('state_id')
                                    <span class="error text-danger">{{ $message }}</span>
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
    <!-- Scheme List -->
    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title pe-2 border-0"><i class="bx bx-buildings"></i> City List</div>
            <div class="">
                @if (getRoleAccessRoute(['route' => 'erp.zonecity.create']))
                    <a href="javascript:;" wire:click="create" class="btn btn-primary radius-30"><i
                            class="bx bxs-plus-square"></i>Add</a>
                @endif
            </div>
        </div>
    </div>

    <!-- Search Filter -->
    <div class="card mb-3">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <input type="text" wire:model.live="search" class="form-control"
                        placeholder="Search by City or State Name">
                </div>
                <div class="col-md-6">
                    <button type="button" class="btn btn-info text-white" wire:click="resetSearch">
                        <i class="bx bx-refresh"></i> Reset
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            @if (!empty($items) && $items->count())
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>S.No.</th>
                                <th>City</th>
                                <th>State</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $index => $item)
                                <tr>
                                    <td>{{ $items->firstItem() + $index }}</td>
                                    <td>{{ $item->city_name ?? 'NA' }}</td>
                                    <td>{{ $item->state?->state_title ?? 'NA' }}</td>
                                    <td>
                                        @if (getRoleAccessRoute(['route' => 'erp.zonecity.edit']))
                                            <a wire:click="edit({{ $item->id }})" class="btn btn-sm"><i
                                                    class="bx bxs-edit"></i></a>
                                        @endif

                                        {{-- <a wire:click="confirmDelete({{ $item->id }})" class="btn btn-sm"><i
                                                    class="bx bx-trash"></i></a> --}}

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
                    <div class="alert alert-info">No City found!</div>
                </div>
            @endif
        </div>
    </div>
</div>

@section('footerscript')
    <script>
        //  console.log(window.Livewire);
        document.addEventListener('livewire:init', function() {
            // Initialize Select2
            //$('.select2').select2();

            // Reinitialize Select2 when Livewire updates the component
            Livewire.hook('morphed', (message, component) => {
                $('.select2').select2().on('change', function(e) {
                    const model = $(this).attr('wire:model');
                    if (model) {
                        @this.set(model, $(this).val());
                    }
                });
            });


        });
    </script>
@endsection
