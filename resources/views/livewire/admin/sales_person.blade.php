<div>
    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <!-- Add/Edit Modal -->
    <div class="modal @if ($showModal) show @endif" tabindex="-1"
        style="display: @if ($showModal) block @endif">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ $isEdit ? 'Edit' : 'Create' }}</h4>
                        <button type="button" class="btn-close" wire:click="$set('showModal', false)"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <label>Name</label>
                                <input type="text" wire:model="name" class="form-control">
                                @error('name')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label>Email</label>
                                <input type="email" wire:model="email" class="form-control">
                                @error('email')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label>Phone Number</label>
                                <input type="text" wire:model="phone_number" class="form-control">
                                @error('phone_number')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label>State</label>
                                <select wire:model="state_id" wire:change="zonesData($event.target.value)"
                                    class="form-select">
                                    <option value="">Select State</option>
                                    @foreach ($states as $state)
                                        <option value="{{ $state->id }}">{{ $state->state_title }}</option>
                                    @endforeach
                                </select>
                                @error('state_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label>Zone</label>
                                <select wire:model="zone_id" wire:change="citiesData($event.target.value)"
                                    class="form-select">
                                    <option value="">Select Zone</option>
                                    @foreach ($zones as $zone)
                                        <option value="{{ $zone->id }}"
                                            @if ($zone_id == $zone->id) selected @endif>{{ $zone->title }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('zone_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label>City</label>
                                <select wire:model="city_id" class="form-select">
                                    <option value="">Select City</option>
                                    @foreach ($zonecities as $zonecity)
                                        @if ($zonecity->cityData)
                                            <option
                                                value="{{ $zonecity->cityData->id }}"{{ $zonecity->cityData->id == $city_id ? 'selected' : '' }}>
                                                {{ $zonecity->cityData->city_name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                                @error('city_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            @if (!$isEdit)
                                <div class="col-md-6">
                                    <label>Password</label>
                                    <input type="password" wire:model="password" class="form-control">
                                    @error('password')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            @endif
                            <div class="col-md-6">
                                <label>Status</label>
                                <select wire:model="status" class="form-select">
                                    <option value="">Select Status</option>
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                                @error('status')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="@if ($isEdit) ? col-md-6 :col-md-4 @endif">
                                <label>Category</label>
                                <select wire:model="category_id" class="form-select">
                                    <option value="">Select Category</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->title }}</option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="@if ($isEdit) ? col-md-6 :col-md-4 @endif">
                                <label>Admin</label>
                                <select wire:model="admin_id" class="form-select">
                                    <option value="">Select </option>
                                    <option value="1">Yes</option>
                                    <option value="0">No</option>
                                    <option value="2">Selected Admin</option>
                                </select>
                                @error('admin_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="@if ($isEdit) ? col-md-6 :col-md-4 @endif">
                                <label>Arrival time</label>
                                <input type="time" wire:model="arrival_time" class="form-control">
                                @error('arrival_time')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                            wire:click="$set('showModal', false)">Cancel</button>
                        <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Update' : 'Create' }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal @if ($confirmingDelete) show @endif" tabindex="-1"
        style="opacity:1; background-color:#0606068c; display:@if ($confirmingDelete) block @endif">

        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteConfirmationModalLabel">Confirm Delete</h5>
                    <button type="button" class="btn-close" wire:click="$set('confirmingDelete', false)"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        wire:click="$set('confirmingDelete', false)">Cancel</button>
                    <button type="button" class="btn btn-danger" wire:click="delete">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="card mt-4">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h4>Sales Person List</h4>
            <button wire:click="create" class="btn btn-primary">Add</button>
        </div>
        <div class="card-body">
            @if ($salesPersons->count())
                <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Categorty</th>
                            <th>MTD</th>
                            <th>DTD</th>
                            <th>Status</th>
                            <th>Tour Plan</th>
                            <th>Admin </th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($salesPersons as $index => $salesPerson)
                            <tr>
                                <td>{{ $salesPersons->firstItem() + $index }}</td>
                                <td>{{ $salesPerson->full_name }}</td>
                                <td>{{ $salesPerson->email }}</td>
                                <td>{{ $salesPerson->phone }}</td>
                                <td>{{ $salesPerson->cat->title }}</td>
                                <td>{{ 'Rs.'.$salesPerson->current_month_sales }}</td>
                                <td>{{ 'Rs.'. $salesPerson->daily_sales }}</td>
                                <td>
                                    <input type="checkbox"
                                        wire:click="toggleStatus({{ $salesPerson->id }}, {{ $salesPerson->status == 1 ? 0 : 1 }})"
                                        {{ $salesPerson->status ? 'checked' : '' }}>
                                </td>
                                <td>
                                    <div class="form-check form-switch">
                                        <input  class="form-check-input"  type="checkbox"  wire:change="toggleTourPlan({{ $salesPerson->id }}, {{ $salesPerson->status == 1 ? 0 : 1 }})"   {{ $salesPerson->status == 1 ? 'checked' : '' }}>
                                    </div>
                               </td>
                                <td>
                                    <div class="form-check form-switch">
                                        <input  class="form-check-input"  type="checkbox"  wire:change="toggleAdmin({{ $salesPerson->id }}, {{ $salesPerson->status == 1 ? 0 : 1 }})"   {{ $salesPerson->status == 1 ? 'checked' : '' }}>
                                    </div>
                               </td>
                                <td>
                                    <a wire:click="edit({{ $salesPerson->id }})" class="btn btn-sm p-0"><i
                                            class="bx bxs-edit"></i> <span class="small"></span></a>
                                    <a wire:click="confirmDelete({{ $salesPerson->id }})" class="btn btn-sm p-0"><i
                                            class="fadeIn animated bx bx-trash"></i> <span class="small"></span></a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
                <div>{{ $salesPersons->links() }}</div>
            @else
                <p>No sales persons found.</p>
            @endif
        </div>
    </div>
</div>
