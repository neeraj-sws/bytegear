<div>
    <div class="card">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div class="breadcrumb-title pe-2">Distributor {{ $isEdit ? 'Edit' : 'Add' }}</div>
            <div class="pe-3">
                <a wire:click="back()" class="btn btn-primary radius-30 mt-2 mt-lg-0"><i
                        class="bx bx-arrow-to-left"></i>Back to List</a>
            </div>
        </div>
    </div>
    <div class="card mt-4">
        <div class="card-body">
            <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                {{-- 1st Steps start here  --}}
                <div class="row g-3">
                    {{-- 1st steps start here  --}}
                    <div class="col-md-6">
                        <div class="form-group mt-2">
                            <label class="form-label">Name<sup class="text-danger">*</sup></label>
                            <input type="text" wire:model="name"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Enter Name Here...">
                            @error('name')
                                <span class="error text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- email -->
                    <div class="col-md-6">
                        <div class="form-group mt-2">
                            <label class="form-label">Email<sup class="text-danger">*</sup></label>
                            <input type="email" wire:model="email"
                                class="form-control @error('email') is-invalid @enderror"
                                placeholder="Enter Email Here...">
                            @error('email')
                                <span class="error text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- email -->
                    <div class="col-md-6">
                        <div class="form-group mt-2">
                            <label class="form-label">Phone Number <sup class="text-danger">*</sup></label>
                            <input type="text" wire:model="phone"
                                class="form-control @error('phone') is-invalid @enderror"
                                placeholder="Enter Phone Number Here...">
                            @error('phone')
                                <span class="error text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- password -->
                    <div class="col-md-6">
                        <div class="form-group mt-2">
                            <label class="form-label">Password <sup class="text-danger">*</sup></label>
                            <input type="text" wire:model="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Enter Password Here...">
                            @error('password')
                                <span class="error text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Status -->
                    <div class="col-md-6">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-group mt-2">
                                    <label class="form-label">Status<sup class="text-danger">*</sup></label>
                                    <select class="form-select @error('status') is-invalid @enderror"
                                        wire:model="status">
                                        <option value="">Select Status</option>
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                    @error('status')
                                        <span class="error text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mt-2">
                                    <label class="form-label">Type<sup class="text-danger">*</sup></label>
                                    <select class="form-select @error('type') is-invalid @enderror" wire:model="type">
                                        <option value="">Select Type</option>
                                        <option value="t1">T1</option>
                                        <option value="t2">T2</option>
                                    </select>
                                    @error('type')
                                        <span class="error text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Pin -->
                    <div class="col-md-6">
                        <div class="form-group mt-2">
                            <label class="form-label">Pin <sup class="text-danger">*</sup></label>
                            <input type="text" wire:model="pin"
                                class="form-control @error('pin') is-invalid @enderror" placeholder="Enter pin Here...">
                            @error('pin')
                                <span class="error text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Stte -->
                    <div class="col-md-6">
                        <div class="form-group mt-2">
                            <label class="form-label">State<sup class="text-danger">*</sup></label>
                            <select class="form-select @error('state_id') is-invalid @enderror"wire:model="state_id"
                                wire:change="zonesData($event.target.value)">
                                <option value="">Select State</option>
                                @foreach ($states as $state)
                                    <option value="{{ $state->id }}">{{ $state->state_title }}</option>
                                @endforeach
                            </select>
                            @error('state_id')
                                <span class="error text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <!-- Zone -->
                    <div class="col-md-6">
                        <div class="form-group mt-2">
                            <label class="form-label">Zone<sup class="text-danger">*</sup></label>
                            <select class="form-select @error('zone_id') is-invalid @enderror select-two select2"
                                wire:model="zone_id" multiple data-property="zone_id">
                                <option value="">Select Zone</option>
                                @foreach ($zones as $zone)
                                    <option value="{{ $zone->id }}">{{ $zone->title }} </option>
                                @endforeach
                            </select>
                            @error('zone_id')
                                <span class="error text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    {{-- 1st Steps ends here  --}}
                    <div class="col-md-6">
                        <div class="form-group mt-2">
                            <label class="form-label">Category<sup class="text-danger">*</sup></label>
                            <select class="form-select select-two @error('category_id') is-invalid @enderror"
                                wire:model="category_id">
                                <option value="">-- Select Category --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->title }} </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <span class="error text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mt-2 ">
                            <label class="form-label">Admin<sup class="text-danger">*</sup></label>
                            <select class="form-select select-two @error('admin') is-invalid @enderror"
                                wire:model="admin">
                                <option value="">--Select Admin--</option>
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                            @error('admin')
                                <span class="error text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
                {{-- 1st steps ends here  --}}

                {{-- 2nd steps  --}}
                <div class="row border-top mt-4 pt-3">
                    <div class="col-md-4">
                        <div class="form-group mt-2">
                            <label class="form-label">Firm Name<sup class="text-danger">*</sup></label>
                            <input type="text" wire:model="firm_name"
                                class="form-control @error('firm_name') is-invalid @enderror"
                                placeholder="Enter Firm Name Here...">
                            @error('firm_name')
                                <span class="error text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mt-2">
                            <label class="form-label">GST Number<sup class="text-danger">*</sup></label>
                            <input type="text" wire:model="gst_num"
                                class="form-control @error('gst_num') is-invalid @enderror"
                                placeholder="Enter GST Number Here...">
                            @error('gst_num')
                                <span class="error text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mt-2">
                            <label class="form-label">Dated<sup class="text-danger">*</sup></label>
                            <input type="text" wire:model="dated"
                                class="form-control @error('dated') is-invalid @enderror"
                                placeholder="Enter Dated Here...">
                            @error('dated')
                                <span class="error text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mt-2">
                            <label class="form-label">Pan Number<sup class="text-danger">*</sup></label>
                            <input type="text" wire:model="pan_num"
                                class="form-control @error('pan_num') is-invalid @enderror"
                                placeholder="Enter Pan Number Here...">
                            @error('pan_num')
                                <span class="error text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mt-2">
                            <label class="form-label">Select Organization<sup class="text-danger">*</sup></label>
                            <select class="form-select @error('orginization') is-invalid @enderror"
                                wire:model="orginization">
                                <option value="">Select Status</option>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                            @error('orginization')
                                <span class="error text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mt-2">
                            <label class="form-label">Land<sup class="text-danger">*</sup></label>
                            <div class="row g-0">
                                <div class="form-check col-3">
                                    <input type="radio"
                                        class="form-check-input @error('land') is-invalid @enderror" id="own"
                                        name="land" wire:model="land">
                                    <label class="form-check-label" for="own">Own</label>
                                </div>
                                <div class="form-check  col-3">
                                    <input type="radio"
                                        class="form-check-input @error('land') is-invalid @enderror" id="ranted"
                                        name="land" wire:model="land">
                                    <label class="form-check-label" for="ranted">Ranted</label>
                                </div>
                            </div>
                            @error('land')
                                <span class="error text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mt-2">
                            <label class="form-label">Shop/Office Address<sup class="text-danger">*</sup></label>
                            <textarea type="text" wire:model="office_address"
                                class="form-control @error('office_address') is-invalid @enderror"
                                placeholder="Enter Shop/Office Address Here..." rows="3"></textarea>
                            @error('office_address')
                                <span class="error text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mt-2">
                            <label class="form-label">Delivery Address<sup class="text-danger">*</sup></label>
                            <textarea type="text" wire:model="delivery_address"
                                class="form-control @error('delivery_address') is-invalid @enderror" placeholder="Enter Delivery Address Here..."
                                rows="3"></textarea>
                            @error('delivery_address')
                                <span class="error text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mt-2">
                            <label class="form-label">Associate Concern (If any)<sup
                                    class="text-danger">*</sup></label>
                            <textarea type="text" wire:model="associate_concern"
                                class="form-control @error('associate_concern') is-invalid @enderror"
                                placeholder="Enter Associate Concern Here..." rows="3"></textarea>
                            @error('associate_concern')
                                <span class="error text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mt-2">
                            <label class="form-label">Business Description</label>
                            <textarea type="text" wire:model="business_description"
                                class="form-control @error('business_description') is-invalid @enderror"
                                placeholder="Enter Business Description Here..." rows="3"></textarea>
                            @error('business_description')
                                <span class="error text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group mt-2">
                            <label class="form-label" for="exampleFormControlTextarea1">Mention Two existing
                                companies/distributors with whom you are doing
                                maximum business.</label>
                            <textarea class="form-control" id="exampleFormControlTextarea3" name="maximum_business"
                                wire:model="maximum_business" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                {{-- ends here  --}}

                {{-- 3rd steps strt here  --}}
                <div class="row border-top mt-4 pt-3">
                    <table class="table table-bordered table-striped w-50 mx-auto ">
                        <thead>
                            <tr>
                                <th scope="col">Year</th>
                                <th scope="col">Bussiness Turnover </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><input type="text" class="form-control" wire:model="year.0"
                                        placeholder="Fill Bussiness Year <?php echo date('Y', strtotime('-3 year')); ?> -<?php echo date('Y', strtotime('-2 year')); ?> ">
                                </td>
                                <td><input type="text" class="form-control" wire:model="bussiness_turnover.0"
                                        placeholder="Fill Bussiness Turnover "></td>
                            </tr>
                            <tr>
                                <td><input type="text" class="form-control" wire:model="year.1"
                                        placeholder="Fill Bussiness Year <?php echo date('Y', strtotime('-2 year')); ?> -<?php echo date('Y', strtotime('-1 year')); ?>">
                                </td>
                                <td><input type="text" class="form-control" wire:model="bussiness_turnover.1"
                                        placeholder="Fill Bussiness Turnover "></td>
                            </tr>
                            <tr>
                                <td><input type="text" class="form-control" wire:model="year.2"
                                        placeholder="Fill Bussiness Year <?php echo date('Y', strtotime('-1 year')); ?>-<?php echo date('Y'); ?> ">
                                </td>
                                <td><input type="text" class="form-control" wire:model="bussiness_turnover.2"
                                        placeholder="Fill Bussiness Turnover "></td>
                            </tr>

                        </tbody>
                    </table>
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="form-group mt-2 SelectFullWidth">
                            <label class='form-label'> Credit days </label>
                            <input type="number" class="form-control" wire:model="credit_days" id="credit_days"
                                placeholder="Fill Credit days ">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mt-2 SelectFullWidth">
                            <label class='form-label'> PDC days </label>
                            <input type="number" class="form-control" wire:model="pdc_days" id="pdc_days"
                                placeholder="Fill PDC days ">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mt-2 SelectFullWidth">
                            <label class='form-label'> Reason for credit</label>
                            <input type="text" class="form-control" wire:model="reson_for_credit"
                                id="reson_for_credit" placeholder="Fill Reason for credit ">
                        </div>
                    </div>
                </div>
                {{-- 3rd steps ends here  --}}
                <hr>


                {{-- 4th Steps start here  --}}
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="form-group mt-2 SelectFullWidth">
                            <label class='form-label'>Bank Name</label>
                            <input type="text" class="form-control" wire:model="bank_name" id="bank_name"
                                placeholder="Fill Bank Name ">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mt-2 SelectFullWidth">
                            <label class='form-label'>Branch Name</label>
                            <input type="text" class="form-control" wire:model="branch_name" id="branch_name"
                                placeholder="Fill Branch Name ">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mt-2 SelectFullWidth">
                            <label class='form-label'>City Name</label>
                            <input type="text " class="form-control" wire:model="city_name" id="city_name"
                                placeholder="Fill City Name">
                        </div>
                    </div>

                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-group mt-2 SelectFullWidth">
                            <label class='form-label'>Bank Account No</label>
                            <input type="number" class="form-control" wire:model="bank_account_num"
                                id="bank_account_num">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mt-2 SelectFullWidth">
                            <label class='form-label'>IFSC Code</label>
                            <input type="text" class="form-control" wire:model="ifsc_code" id="ifsc_code">
                        </div>
                    </div>
                </div>
                {{-- 4th steps ends here  --}}

                <hr>

                {{-- 5th steps start from here  --}}
                <h4> Details of the Proprietor/Partner/Director/Dealing Person </h4>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="form-group mt-2 SelectFullWidth">
                            <label class='form-label'> Name </label>
                            <input type="tex" class="form-control" wire:model="partner_name.0" id="partner_name"
                                placeholder="Fill Name">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mt-2 SelectFullWidth">
                            <label class='form-label'> Designation </label>
                            <input type="text" class="form-control" wire:model="partner_designation.0"
                                id="partner_designation" placeholder="Fill Designation">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mt-2 SelectFullWidth">
                            <label class='form-label'> Residence Address</label>
                            <input type="text" class="form-control" wire:model="partner_address.0"
                                id="designation_name" placeholder="Fill Residence Address">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mt-2 SelectFullWidth">
                            <label class='form-label'> Residence Phone</label>
                            <input type="number" class="form-control" wire:model="partner_residence_phone.0"
                                id="partner_residence_phone" placeholder="Fill Residence Phone">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mt-2 SelectFullWidth">
                            <label class='form-label'> Mobile </label>
                            <input type="number" class="form-control" wire:model="partner_mobile.0"
                                id="partner_mobile" placeholder="Fill Mobile">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mt-2 SelectFullWidth">
                            <label class='form-label'> Pan No</label>
                            <input type="text" class="form-control" wire:model="partner_pan_num.0"
                                id="partner_pan_num" placeholder="Fill Pan Number">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mt-2 SelectFullWidth">
                            <label class='form-label'> Adhar No</label>
                            <input type="text" class="form-control" wire:model="partner_adhar_num.0"
                                id="partner_adhar_num" placeholder="Fill Adhar Number">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mt-2 SelectFullWidth">
                            <label class='form-label'> Email</label>
                            <input type="email" class="form-control" wire:model="partner_email.0"
                                id="partner_email" placeholder="Fill Email">
                        </div>
                    </div>
                </div>
                {{-- 5th ends here  --}}

                {{-- 6th steps strt here  --}}
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="form-group mt-2 SelectFullWidth">
                            <label class='form-label'> Name </label>
                            <input type="text" class="form-control" wire:model="partner_name.1" id="partner_name"
                                placeholder="Fill Name">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mt-2 SelectFullWidth">
                            <label class='form-label'> Designation </label>
                            <input type="text" class="form-control" wire:model="partner_designation.1"
                                id="partner_designation" placeholder="Fill Designation">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mt-2 SelectFullWidth">
                            <label class='form-label'> Residence Address </label>
                            <input type="text" class="form-control" wire:model="partner_address.1"
                                id="designation_name" placeholder="Fill  Residence Address">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mt-2 SelectFullWidth">
                            <label class='form-label'> Residence Phone </label>
                            <input type="number" class="form-control" wire:model="partner_residence_phone.1"
                                id="partner_residence_phone" placeholder="Fill Residence Phone">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mt-2">
                            <label class='form-label'> Mobile </label>
                            <input type="number" class="form-control" wire:model="partner_mobile.1"
                                id="partner_mobile" placeholder="Fill Mobile">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mt-2 SelectFullWidth">
                            <label class='form-label'> Pan No </label>
                            <input type="text" class="form-control" wire:model="partner_pan_num.1"
                                id="partner_pan_num" placeholder="Fill Pan Card Number">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mt-2 SelectFullWidth">
                            <label class='form-label'> Adhar No </label>
                            <input type="text" class="form-control" wire:model="partner_adhar_num.1"
                                id="partner_adhar_num" placeholder="Fill Adhar Number">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mt-2 SelectFullWidth">
                            <label class='form-label'> Email </label>
                            <input type="email" class="form-control" wire:model="partner_email.1"
                                id="partner_email" placeholder="Fill Email ">
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group mt-2 mb-0">
                            <label class="form-label">Profile</label>
                            <livewire:image-uploader :unique-id="'profile_id'" :preview="$profileImg ? asset($profileImg) : null" wire:listen="imageUploaded" />
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group mt-2 mb-0">
                            <label class="form-label">Pan Card Image</label>
                            <livewire:image-uploader :unique-id="'pan_id'" :preview="$panImg ? asset($panImg) : null" wire:listen="imageUploaded" />
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group mt-2 mb-0">
                            <label class="form-label">3 Month Bank Statement </label>
                            <livewire:image-uploader :unique-id="'bankstatement_id'" :preview="$bankstatementImg ? asset($bankstatementImg) : null" wire:listen="imageUploaded" />
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group mt-2 mb-0">
                            <label class="form-label">Company Registration copy </label>
                            <livewire:image-uploader :unique-id="'companyregistration_id'" :preview="$companyregistrationImg ? asset($companyregistrationImg) : null" wire:listen="imageUploaded" />
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group mt-2 mb-0">
                            <label class="form-label"> GST Registration Copy </label>
                            <livewire:image-uploader :unique-id="'gstregistration_id'" :preview="$gstregistrationImg ? asset($gstregistrationImg) : null" wire:listen="imageUploaded" />
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group mt-2 mb-0">
                            <label class="form-label">2nos Passport size Photo </label>
                            <livewire:image-uploader :unique-id="'passportsizephoto_id'" :preview="$passportsizephotoImg ? asset($passportsizephotoImg) : null"
                                wire:listen="imageUploaded" />
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group mt-2 mb-0">
                            <label class="form-label">Adhaar Card Copy </label>
                            <livewire:image-uploader :unique-id="'adaarcard_id'" :preview="$adaarcardImg ? asset($adaarcardImg) : null"
                                wire:listen="imageUploaded" />
                        </div>
                    </div>
                </div>
                {{-- 6th steps end here  --}}


                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">
                        {{ $isEdit ? 'Update' : 'Create' }}
                        <i class="spinner-border spinner-border-sm" wire:loading></i>
                    </button>
                </div>
            </form>

        </div>
        
    </div>

    <!-- <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        function initializeSelect2() {
            $('#select2').select2();
            $('#select2').on('change', function(e) {
                let selectedValues = $(this).val();
                @this.set('zone_id', selectedValues);
            });
        }

        initializeSelect2();

        Livewire.hook('message.processed', (message, component) => {
            initializeSelect2();
        });
    });
</script> -->

</div>

@section('footerscript')
    <script>
        console.log(window.Livewire);
        document.addEventListener('livewire:init', function() {
            // Initialize Select2
            $('.select2').select2();

            // Reinitialize Select2 when Livewire updates the component
        });


        Livewire.hook('morphed', (message, component) => {
            $('.select2').select2().on('change', function(e) {
                //console.log(e.target.value);
                const selectedValues = $(this).val();
                @this.set(e.target.dataset.property, selectedValues);
            });
        });
    </script>
@endsection
