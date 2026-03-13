<div>
    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <!-- Add/Edit Modal -->

    <div class="modal @if ($showModal) show @endif" tabindex="-1"
        style="opacity:1; background-color:#0606068c; display:@if ($showModal) block @endif">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ $isEdit ? 'Edit Service Center' : 'Create Service Center' }}</h4>
                        <button type="button" class="btn-close" wire:click="closeAddForm"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-3">
                        @csrf

                        <div class="row g-3">
                            <!-- Name -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">ASC Name<sup class="text-danger">*</sup></label>
                                    <input type="text" wire:model="name" class="form-control"
                                        placeholder="Enter Name">
                                </div>
                                @error('name')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- date -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Date <sup class="text-danger">*</sup></label>
                                    <input type="date" wire:model="date" class="form-control"
                                        placeholder="Enter Date" readonly>

                                </div>
                                @error('date')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>

                            <!--  State -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label"> State <sup class="text-danger">*</sup></label>
                                    <select class="form-select" wire:model="state_id">
                                        <option value="">Select State</option>
                                        @foreach ($states as $state)
                                            <option value="{{ $state->id }}">
                                                {{ $state->state_title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('state_id')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                            <!--  city -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label"> City <sup class="text-danger">*</sup></label>
                                    <select class="form-select" wire:model="city_id">
                                        <option value="">Select City</option>
                                        @foreach ($cities as $city)
                                            <option value="{{ $city->id }}">
                                                {{ $city->city_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('city_id')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                            <!-- Request Type -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label"> Category <sup class="text-danger">*</sup></label>
                                    <select class="form-select" wire:model="category">
                                        <option value="">Select Category </option>
                                        <option value="Admin">Admin</option>
                                        <option value="ASC">ASC</option>
                                        <option value="WAREHOUSE">WAREHOUSE</option>
                                    </select>
                                </div>
                                @error('category')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                            <!-- Request Type -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label"> Request Type<sup class="text-danger">*</sup></label>
                                    <select class="form-select" wire:model="request_type">
                                        <option value="">Select Request Type</option>
                                        <option value="New">New</option>
                                        <option value="Replacement">Replacement</option>
                                    </select>
                                </div>
                                @error('request_type')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                            <!-- Request By -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Request By<sup class="text-danger">*</sup></label>
                                    <input type="text" wire:model="request_by" class="form-control"
                                        placeholder="Enter Request By">
                                </div>
                                @error('request_by')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                            <!-- Mobile number -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Mobile Number<sup class="text-danger">*</sup></label>
                                    <input type="text" wire:model="mobile_number" class="form-control"
                                        placeholder="Enter Mobile Number">
                                </div>
                                @error('mobile_number')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                            <!-- ICP Email Id -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">ASC Email Id<sup class="text-danger">*</sup></label>
                                    <input type="email" wire:model="icp_email" class="form-control"
                                        placeholder="Enter ASC Email">
                                </div>
                                @error('icp_email')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                              <!-- AMS Email Id -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">ASM Email Id<sup class="text-danger">*</sup></label>
                                    <input type="email" wire:model="ams_email" class="form-control"
                                        placeholder="Enter AMS Email">
                                </div>
                                @error('ams_email')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                              <!-- Password -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Password<sup class="text-danger">*</sup></label>
                                    <input type="{{$isEdit ? 'text' : 'password'}}" wire:model="password" class="form-control"
                                        placeholder="Enter password">
                                </div>
                                @error('password')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                              <!-- Security -->
                            {{-- <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Security<sup class="text-danger">*</sup></label>
                                    <input type="text" wire:model="security" class="form-control"
                                        placeholder="Enter Security">
                                </div>
                                @error('security')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div> --}}
                            {{-- <div class="col-md-4">
                                <label class="form-label">MG Applicable<sup class="text-danger">*</sup></label>
                                <div class="input-group">
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" id="mgApplicableYes" wire:model="mgApplicable" value="yes">
                                            <label class="form-check-label" for="mgApplicableYes">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" id="mgApplicableNO" wire:model="mgApplicable" value="no">
                                            <label class="form-check-label" for="mgApplicableNO">No</label>
                                        </div>
                                    </div>

                                </div>
                            </div> --}}
                            <div class="col-md-4">
                                <label class="form-label">GST No.<sup class="text-danger">*</sup></label>
                                <div class="input-group">
                                    <div>
                                        <div class="form-check form-check-inline">
                                          <input class="form-check-input" type="radio" id="GSTNoYes" wire:model="GSTNo" value="yes">
                                            <label class="form-check-label" for="GSTNoYes">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" id="GSTNoNo" wire:model="GSTNo" value="no">
                                            <label class="form-check-label" for="GSTNoNo">No</label>
                                        </div>
                                    </div>
                                     @error('GSTNo')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                                </div>
                            </div>
                            {{-- <div class="col-sm-12">
                                <div class="form-group mt-2 mb-0">
                                    <label class="form-label">Profile</label>
                                    @if ($isEdit)
                                    <livewire:image-uploader :unique-id="'demo_file'" wire:listen="imageUploaded" :preview="asset($demo_filePrivew)" />
                                    @else
                                    <livewire:image-uploader :unique-id="'demo_file'" wire:listen="imageUploaded"  />
                                    @endif
                                </div>
                            </div> --}}
                            <div class="row align-items-center">
                                <div class="col-6 mt-3">
                                    <div class="form-group">
                                        <label class="form-label">Profile</label>
                                        <input type="file" class="form-control" id="profile_image"
                                            wire:model="profile_image" accept="image/*" />
                                    </div>
                                </div>
                                <div class="col-6 mt-3">
                                    @if (!empty($profileName))
                                    <img class="img-fluid mt-4 w-25" src="{{ asset($profileName) }}">
                                    @else
                                    @if ($isEdit)
                                    <img class="img-fluid mt-4 w-25" src="{{ asset($profileName) }}">
                                    @endif
                                    @endif
                                </div>
                                @error('profile_image')
                                <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="closeAddForm"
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
            <div class="breadcrumb-title pe-2" style="border: none;"> Service Center</div>
            <div class="">
                <a href="javascript:;" wire:click="create" class="btn btn-primary radius-30"><i
                        class="bx bxs-plus-square mx-auto"></i>Add</a>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body ">
            @if (!empty($servicecenters) && $servicecenters->count())
                    <div class="table-responsive">
                        <table class="table table-bordered data-table">
                            <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>Registration Number</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th> City </th>
                                    <th> Status </th>
                                    <th> Resend Email </th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($servicecenters as $index => $servicecenter)
                                    <tr>
                                        <td>{{ $servicecenters->firstItem() + $index }}</td>
                                        <td>{{ $servicecenter->CsProfile?->unique_id }}</td>
                                        <td>{{ $servicecenter->name }}</td>
                                        <td> {{ $servicecenter->email }} </td>
                                        <td> {{ $servicecenter->City?->city_name }} </td>
                                        <td>
                                            @if($servicecenter->status == '2')
                                                <p class="badge bg-success text-white">Accepted</p>
                                            @elseif($servicecenter->status == '0')
                                               <p class="badge bg-warning text-white">Pending</p>
                                            @else
                                               <p class="badge bg-danger text-white">Rejected</p>
                                            @endif
                                            </td>
                                            <td class="text-center">
                                                <span wire:loading.remove wire:target="resindEmail({{ $servicecenter->id }})" >
                                                    <a wire:click="resindEmail({{ $servicecenter->id }})" class="btn btn-sm p-0">
                                                        <i class="fadeIn animated bx bx-mail-send"></i>
                                                    </a>
                                                </span> <span wire:loading wire:target="resindEmail({{ $servicecenter->id }})" class="spinner-border spinner-border-sm"></span>
                                            </td>
                                            
                                        <td>
                                            <a wire:click="edit({{ $servicecenter->id }})" class="btn btn-sm p-0"><i
                                                    class="bx bxs-edit"></i> <span class="small"></span></a>
                                            {{-- <a wire:click="confirmDelete({{ $servicecenter->id }})"
                                                class="btn btn-sm p-0"><i class="fadeIn animated bx bx-trash"></i> <span
                                                    class="small"></span></a> --}}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="pagination-wrapper">
                            {{ $servicecenters->links() }}
                        </div>
                    </div>
            @else
                <div class="my-2">
                    <div class="alert alert-info">No Product found!</div>
                </div>
            @endif
        </div>
    </div>
</div>
