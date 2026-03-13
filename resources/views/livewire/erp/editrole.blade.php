<div>
    <!-- Success Message -->

    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title pe-2" style="border: none;"><i class="bx bx-category"></i> Edit Role</div>

        </div>
    </div>
    <div class="card">
        <div class="card-body ">
            <form wire:submit.prevent="update">
                <div class="">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group ">
                                <label class="form-label">Name<sup class="text-danger">*</sup></label>
                                <input type="text" wire:model="name" class="form-control" placeholder="Enter Name ..."
                                    value="">

                            </div>
                            @error('name')<span class="text-danger error">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6">
                            <div class="form-group ">
                                <label class="form-label">Status<sup class="text-danger">*</sup></label>
                                <select class="form-select" wire:model="status">
                                    <option value=""> Select Status </option>
                                    <option value="1"> Active</option>
                                    <option value="0"> Inactive </option>
                                </select>

                            </div>
                            @error('status') <span class="text-danger error">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-12 mt-4">
                    <div class="frmInputGroup">
                        <label class="form-label">Manage Permissions</label>
                    </div>

                    <div class="table-responsive">

                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Menu</th>
                                    <th scope="col">Permissions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($menus as $mkey => $mvalue)
                                @php
                                $subpermissions = App\Models\SubPermissions::where('menu_id',
                                $mvalue->id)->orderBy('id','asc')->get();
                                @endphp
                                <tr>
                                    <th scope="row">
                                        {{ ucwords(str_replace('_',' ',$mvalue->name)) }}
                                    </th>
                                    <td>
                                        <div class="form-group d-flex align-items-baseline gap-5">
                                            @foreach ($subpermissions as $key => $submodule)


                                            <div class="form-group d-flex align-items-baseline columnwidthflex">
                                                <input id=" chk{{ $submodule->id }}" class="mx-2 name{{ $mvalue->id }}"
                                                    type="checkbox" wire:model="rolePermissions.{{ $submodule->id }}"
                                                    value="{{
                                                $submodule->id
                                                }}" onchange="checkAll(this, {{ $mvalue->id }});">
                                                <label for="chk{{ $submodule->id }}" style="font-size:14px;">
                                                    {{ ucwords(str_replace('_',' ',$submodule->name)) }}
                                                </label>
                                            </div>


                                            @endforeach
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>
                </div>


                <button type="submit" class="btn btn-primary">Update <i
                        class="st_loader spinner-border spinner-border-sm" style="display:none;"></i></button>

            </form>
        </div>
    </div>

</div>
<script>
    function checkAll(e, id) {
        var isChecked = $(e).is(':checked');
        var checkboxes = $('.name' + id);

        if (e === checkboxes[0]) {
            // Check or uncheck all checkboxes based on the first checkbox
            checkboxes.each(function () {
                $(this).prop('checked', isChecked);
            });
        } else {
            let index = checkboxes.index(e); // Find the index of the clicked checkbox
            if (isChecked) {
                // Check all checkboxes up to the current index
                checkboxes.slice(0, index + 1).prop('checked', true);
            }
        }

        // Collect values of all checked checkboxes
        let selectedValues = $('input[type="checkbox"]:checked').map(function () {
            return $(this).val();
        }).get();

        console.log("All checked values: ", selectedValues); // Debug: Log all checked values

        // Emit all checked values to Livewire
        Livewire.dispatch('updateRolePermissions', [selectedValues]);
    }

</script>