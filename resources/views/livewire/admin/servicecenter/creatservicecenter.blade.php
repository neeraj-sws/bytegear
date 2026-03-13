<div>
<?php   // echo "<pre>"; print_r($telephoneNo); die; ?>
    <div class="card mt-4">
        <div class="card-body">
            <form wire:submit.prevent="{{ $is_Edit ? 'update' : 'store' }}">
                {{-- <!-- start -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="row">
                            <div class="mb-3 col-sm-6">
                                <label for="state" class="form-label">State</label>
                                <select wire:model="state_id" name="state" id="state" class="form-select"
                                    {{ $is_Edit ? '' : 'disabled' }}>
                                    <option value=""> Select State </option>
                                    @foreach ($states as $state)
                                        <option value="{{ $state->id }}"> {{ $state->state_title }} </option>
                                    @endforeach
                                </select>
                                @error('state_id')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3 col-sm-6">
                                <label for="city" class="form-label">City</label>
                                <select wire:model="city_id" name="city" id="city" class="form-select"
                                    {{ $is_Edit ? '' : 'disabled' }}>
                                    <option value=""> Select City </option>
                                    @foreach ($cities as $citie)
                                        <option value="{{ $citie->id }}">{{ $citie->city_name }}</option>
                                    @endforeach
                                </select>
                                @error('city_id')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3 col-sm-6">
                                <label for="name" class="form-label">Name</label>
                                <input wire:model="name" type="text" class="form-control" id="name"
                                    name="name" value="teat" {{ $is_Edit ? '' : 'disabled' }}>
                                @error('name')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3 col-sm-6">
                                <label for="date" class="form-label">Date</label>
                                <input wire:model="date" type="date" class="form-control" id="date"
                                    name="date" value="2025-01-04" {{ $is_Edit ? '' : 'disabled' }}>
                                @error('date')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3 col-sm-6">
                                <label for="vertical" class="form-label">Vertical</label>
                                <select wire:model="vertical" name="vertical" id="vertical" class="form-select"
                                    {{ $is_Edit ? '' : 'disabled' }}>
                                    <option value="">--Choose--</option>
                                    <option value="1">Yes</option>
                                    <option value="0">No</option>
                                </select>
                                @error('vertical')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3 col-sm-6">
                                <label for="request_type" class="form-label">Request Type</label>
                                <input wire:model="request_type" type="text" class="form-control" id="date"
                                    name="date" value="" {{ $is_Edit ? '' : 'disabled' }}>
                                @error('request_type')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3 col-sm-6">
                                <label for="request_by" class="form-label">Request By</label>
                                <input wire:model="request_by" type="text" class="form-control" id="date"
                                    name="date" value="" {{ $is_Edit ? '' : 'disabled' }}>
                                @error('request_by')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3 col-sm-6">
                                <label for="icpEmailId" class="form-label">ICP Email Id</label>
                                <input wire:model="icpEmailId" type="text" class="form-control" id="icpEmailId"
                                    name="icpEmailId"  {{ $is_Edit ? '' : 'disabled' }}>
                                @error('icpEmailId')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3 col-sm-6">
                                <label for="amsEmailId" class="form-label">AMS Email Id</label>
                                <input wire:model="amsEmailId" type="text" class="form-control" id="amsEmailId"
                                    name="amsEmailId" {{ $is_Edit ? '' : 'disabled' }}>
                                @error('amsEmailId')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
             
                            <div class="mb-3 col-sm-6">
                                <label for="mgApplicable" class="form-label">MG Applicable</label>
                                <div class="form-check form-check-inline">
                                    <input wire:model="mgApplicable" class="form-check-input" type="radio"
                                        id="mgApplicableYes" name="mgApplicable" value="yes"
                                        {{ $is_Edit ? '' : 'disabled' }}>
                                    <label class="form-check-label" for="mgApplicableYes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input wire:model="mgApplicable" class="form-check-input" type="radio"
                                        id="mgApplicableNo" name="mgApplicable" value="no"
                                        {{ $is_Edit ? '' : 'disabled' }}>
                                    <label class="form-check-label" for="mgApplicableNo">No</label>
                                </div>
                                @error('mgApplicable')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group col-6 mt-3">
                                <label for="password">File Download</label>
                                <a href="http://127.0.0.1:8000/upload/documents_attached/1735967260_41DirrEeS7L._SX450_.jpg"
                                    download>
                                    <i class="fa fa-download" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                        <!-- new inputs for front -->
                        <div class="row pb-2">
                            <div class="form-group col-6 mt-3">
                                <label for="requisitionNumber">Requisition Number</label>
                                <input type="text" class="form-control" id="requisitionNumber"
                                    wire:model.defer="requisitionNumber">
                                @error('requisitionNumber')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-6 mt-3">
                                <label for="requestDate">Request Date</label>
                                <input type="date" class="form-control" id="requestDate"
                                    wire:model.defer="requestDate">
                                @error('requestDate')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-6 mt-3">
                                <label for="aspName">ASP Name</label>
                                <input type="text" class="form-control" id="aspName"
                                    wire:model.defer="aspName">
                                @error('aspName')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-6 mt-3">
                                <label for="proprietorName">Proprietor Name</label>
                                <input type="text" class="form-control" id="proprietorName"
                                    wire:model.defer="proprietorName">
                                @error('proprietorName')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-6 mt-3">
                                <label for="fatherHusbandName">Father/Husband Name</label>
                                <input type="text" class="form-control" id="fatherHusbandName"
                                    wire:model.defer="fatherHusbandName">
                                @error('fatherHusbandName')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-6 mt-3">
                                <label for="partnerName">Partner Name (In case of Partnership)</label>
                                <input type="text" class="form-control" id="partnerName"
                                    wire:model.defer="partnerName">
                                @error('partnerName')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-12 mt-3">
                                <label for="registrationAddress">Registration Address of Company</label>
                                <textarea id="registrationAddress" class="form-control" wire:model.defer="registrationAddress" rows="4"></textarea>
                                @error('registrationAddress')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-6 mt-3">
                                <label for="pinCode">Pin Code</label>
                                <input type="text" class="form-control" id="pinCode"
                                    wire:model.defer="pinCode">
                                @error('pinCode')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-6 mt-3">
                                <label for="telephoneNo">Telephone No.</label>
                                <input type="text" class="form-control" id="telephoneNo"
                                    wire:model.defer="telephoneNo">
                                @error('telephoneNo')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-6 mt-3">
                                <label for="referBy">Refer By</label>
                                <input type="text" class="form-control" id="referBy"
                                    wire:model.defer="referBy">
                                @error('referBy')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-6 mt-3">
                                <label for="icpEmailID">ASP E-mail ID</label>
                                <input type="email" class="form-control" id="icpEmailID"
                                    wire:model.defer="icpEmailID">
                                @error('icpEmailID')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-6 mt-3">
                                <label for="asmEmailID">ASM E-mail ID</label>
                                <input type="email" class="form-control" id="asmEmailID"
                                    wire:model.defer="asmEmailID">
                                @error('asmEmailID')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-6 mt-3">
                                <label for="panNo">PAN No.</label>
                                <input type="text" class="form-control" id="panNo" wire:model.defer="panNo">
                                @error('panNo')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-6 mt-3">
                                <label for="aadharNo">Aadhar No.</label>
                                <input type="text" class="form-control" id="aadharNo"
                                    wire:model.defer="aadharNo">
                                @error('aadharNo')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group col-6 mt-3">
                                <label for="landlordName">Landlord Name</label>
                                <input type="text" class="form-control" id="landlordName"
                                    wire:model.defer="landlordName">
                                @error('landlordName')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-6 mt-3">
                                <label for="landlordAddress">Landlord Residence/Address</label>
                                <input type="text" class="form-control" id="landlordAddress"
                                    wire:model.defer="landlordAddress">
                                @error('landlordAddress')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            @if (!$is_Edit)
                                <div class="form-group col-6 mt-3">
                                    <label for="password">Password</label>
                                    <input type="text" class="form-control" id="password"
                                        wire:model.defer="password">
                                    @error('password')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            @endif
                            <div class="form-group col-6 mt-3">
                                <label for="gstNo">GST No</label>
                                <input type="text" class="form-control" id="gstNo" wire:model.defer="gstNo">
                                @error('gstNo')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-6 mt-3">
                                <label for="compositeGSTIN">Composite GSTIN</label>
                                <input type="text" class="form-control" id="compositeGSTIN"
                                    wire:model.defer="compositeGSTIN">
                                @error('compositeGSTIN')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-6 mt-3">
                                <label for="gstCertificate">GST Certificate</label>
                                <input type="text" class="form-control" id="gstCertificate"
                                    wire:model.defer="gstCertificate">
                                @error('gstCertificate')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <h3 class="my-2 fw-bold mt-3">Business Details</h3>

                            <div class="form-group col-6 mt-3">
                                <label for="companyType">Company Type</label>
                                <select class="form-select" id="companyType" wire:model.defer="companyType">
                                    <option value="" selected>Select</option>
                                    <option value="1">Option 1</option>
                                    <option value="2">Option 2</option>
                                </select>
                                @error('companyType')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-6 mt-3">
                                <label for="yearsSinceEstablishment">No. of Years Since Establishment</label>
                                <input type="text" class="form-control" id="yearsSinceEstablishment"
                                    wire:model.defer="yearsSinceEstablishment">
                                @error('yearsSinceEstablishment')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-6 mt-3">
                                <label for="bankName">Bank Name</label>
                                <input type="text" class="form-control" id="bankName"
                                    wire:model.defer="bankName">
                                @error('bankName')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-6 mt-3">
                                <label for="bankAcNo">Bank A/C No</label>
                                <input type="text" class="form-control" id="bankAcNo"
                                    wire:model.defer="bankAcNo">
                                @error('bankAcNo')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-6 mt-3">
                                <label for="bankAccHolderName">Bank A/C Holder Name</label>
                                <input type="text" class="form-control" id="bankAccHolderName"
                                    wire:model.defer="bankAccHolderName">
                                @error('bankAccHolderName')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-6 mt-3">
                                <label for="ifscCode">IFSC Code</label>
                                <input type="text" class="form-control" id="ifscCode"
                                    wire:model.defer="ifscCode">
                                @error('ifscCode')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group mt-2 mb-0">
                                    <label class="form-label">Pan Card Image</label>
                                    <livewire:image-uploader :unique-id="'img_id'" wire:listen="imageUploaded" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" wire:click="$set('showModal', false)"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        {{ $is_Edit ? 'Update' : 'Create' }}
                        <i class="spinner-border spinner-border-sm" wire:loading></i>
                    </button>
                </div> --}}
                <!-- start -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="row">
                            <div class="mb-3 col-lg-4">
                                <label for="state" class="form-label">State</label>
                                <select wire:model="state_id" name="state" id="state" class="form-select"
                                    {{ $is_Edit ? '' : 'disabled' }}>
                                    <option value=""> Select State </option>
                                    @foreach ($states as $state)
                                        <option value="{{ $state->id }}"> {{ $state->state_title }} </option>
                                    @endforeach
                                </select>
                                @error('state_id')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3 col-lg-4">
                                <label for="city" class="form-label">City</label>
                                <select wire:model="city_id" name="city" id="city" class="form-select"
                                    {{ $is_Edit ? '' : 'disabled' }}>
                                    <option value=""> Select City </option>
                                    @foreach ($cities as $citie)
                                        <option value="{{ $citie->id }}">{{ $citie->city_name }}</option>
                                    @endforeach
                                </select>
                                @error('city_id')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3 col-lg-4">
                                <label for="name" class="form-label">Name</label>
                                <input wire:model="name" type="text" class="form-control" id="name"
                                    name="name" value="teat" {{ $is_Edit ? '' : 'disabled' }}>
                                @error('name')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3 col-lg-4">
                                <label for="date" class="form-label">Date</label>
                                <input wire:model="date" type="date" class="form-control" id="date"
                                    name="date" value="2025-01-04" {{ $is_Edit ? '' : 'disabled' }}>
                                @error('date')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                            {{-- <div class="mb-3 col-lg-4">
                                            <label for="vertical" class="form-label">Vertical</label>
                                            <select wire:model="vertical" name="vertical" id="vertical" class="form-select"
                                                {{ $is_Edit ? '' : 'disabled' }}>
                                                <option value="">--Choose--</option>
                                                <option value="1">Yes</option>
                                                <option value="0">No</option>
                                            </select>
                                            @error('vertical')
                                                <span class="text-danger error">{{ $message }}</span>
                                            @enderror
                                        </div> --}}
                            <div class="mb-3 col-lg-4">
                                <label for="request_type" class="form-label">Request Type</label>
                                <input wire:model="request_type" type="text" class="form-control" id="date"
                                    name="date" value="" {{ $is_Edit ? '' : 'disabled' }}>
                                @error('request_type')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3 col-lg-4">
                                <label for="request_by" class="form-label">Request By</label>
                                <input wire:model="request_by" type="text" class="form-control" id="date"
                                    name="date" value="" {{ $is_Edit ? '' : 'disabled' }}>
                                @error('request_by')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3 col-lg-4">
                                <label for="icpEmailId" class="form-label">ICP Email Id</label>
                                <input wire:model="icpEmailId" type="text" class="form-control" id="icpEmailId"
                                    name="icpEmailId" value="test04-01@yopmail.com" {{ $is_Edit ? '' : 'disabled' }}>
                                @error('icpEmailId')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3 col-lg-4">
                                <label for="amsEmailId" class="form-label">AMS Email Id</label>
                                <input wire:model="amsEmailId" type="text" class="form-control" id="amsEmailId"
                                    name="amsEmailId" value="test@gmail.com" {{ $is_Edit ? '' : 'disabled' }}>
                                @error('amsEmailId')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                           {{-- <div class="mb-3 col-lg-4">
                                <label for="security" class="form-label">Security</label>
                                <input wire:model="security" type="text" class="form-control" id="security"
                                    name="security" value="test" {{ $is_Edit ? '' : 'disabled' }}>
                                @error('security')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div> --}}
                            <div class="mb-3 col-lg-4">
                                <label for="mgApplicable" class="form-label">MG Applicable</label>
                                <div class="form-check form-check-inline">
                                    <input wire:model="mgApplicable" class="form-check-input" type="radio"
                                        id="mgApplicableYes" name="mgApplicable" value="yes"
                                        {{ $is_Edit ? '' : 'disabled' }}>
                                    <label class="form-check-label" for="mgApplicableYes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input wire:model="mgApplicable" class="form-check-input" type="radio"
                                        id="mgApplicableNo" name="mgApplicable" value="no"
                                        {{ $is_Edit ? '' : 'disabled' }}>
                                    <label class="form-check-label" for="mgApplicableNo">No</label>
                                </div>
                                @error('mgApplicable')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>
                        
                        @if($serviceCenters->status != 0)
                        <!-- new inputs for front -->
                        <div class="row pb-2">
                            <div class="form-group col-4 mt-3">
                                <label for="requisitionNumber">Requisition Number</label>
                                <input type="text" class="form-control" id="requisitionNumber"
                                    wire:model.defer="requisitionNumber" readonly>
                                @error('requisitionNumber')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- <div class="form-group col-6 mt-3">
                                            <label for="requestDate">Request Date</label>
                                            <input type="date" class="form-control" id="requestDate"
                                                wire:model.defer="requestDate">
                                            @error('requestDate')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div> --}}

                            <div class="form-group col-4 mt-3">
                                <label for="aspName">ASC Name</label>
                                <input type="text" class="form-control" id="aspName"
                                    wire:model.defer="aspName">
                                @error('aspName')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-4 mt-3">
                                <label for="proprietorName">Proprietor Name</label>
                                <input type="text" class="form-control" id="proprietorName"
                                    wire:model.defer="proprietorName">
                                @error('proprietorName')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- <div class="form-group col-6 mt-3">
                                            <label for="fatherHusbandName">Father/Husband Name</label>
                                            <input type="text" class="form-control" id="fatherHusbandName"
                                                wire:model.defer="fatherHusbandName">
                                            @error('fatherHusbandName')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div> --}}

                            {{-- <div class="form-group col-6 mt-3">
                                            <label for="partnerName">Partner Name (In case of Partnership)</label>
                                            <input type="text" class="form-control" id="partnerName"
                                                wire:model.defer="partnerName">
                                            @error('partnerName')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div> --}}

                            <div class="form-group col-12 mt-3">
                                <label for="registrationAddress">ASC Address</label>
                                <textarea id="registrationAddress" class="form-control" wire:model.defer="registrationAddress" rows="2"></textarea>
                                @error('registrationAddress')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-4 mt-3">
                                <label for="pinCode">Pin Code</label>
                                <input type="text" class="form-control" id="pinCode"
                                    wire:model.defer="pinCode">
                                @error('pinCode')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        
                            <div class="form-group col-4 mt-3">
                                <label for="telephoneNo">Contact No.</label>
                                <input type="text" class="form-control" id="telephoneNo"
                                    wire:model.defer="contactNumber">
                                @error('contactNumber')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group col-4 mt-3">
                                <label for="telephoneNo">Alt Contact No.</label>
                                <input type="text" class="form-control" id="telephoneNo"
                                    wire:model.defer="altContactNumber">
                                @error('altContactNumber')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- <div class="form-group col-6 mt-3">
                                            <label for="referBy">Refer By</label>
                                            <input type="text" class="form-control" id="referBy"
                                                wire:model.defer="referBy">
                                            @error('referBy')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div> --}}

                         <div class="form-group col-6 mt-3">
                                <label for="gstNo">GST No</label>
                                <input type="text" class="form-control" id="gstNo" wire:model.defer="gstNo">
                                @error('gstNo')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>


                            {{-- <div class="form-group col-6 mt-3">
                                            <label for="asmEmailID">ASM E-mail ID</label>
                                            <input type="email" class="form-control" id="asmEmailID"
                                                wire:model.defer="asmEmailID">
                                            @error('asmEmailID')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div> --}}

                            <div class="form-group col-4 mt-3">
                                <label for="panNo">PAN No.</label>
                                <input type="text" class="form-control" id="panNo" wire:model.defer="panNo">
                                @error('panNo')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-4 mt-3">
                                <label for="aadharNo">Aadhar No.</label>
                                <input type="text" class="form-control" id="aadharNo"
                                    wire:model.defer="aadharNo">
                                @error('aadharNo')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- <div class="form-group col-6 mt-3">
                                            <label for="gstNo">GST No</label>
                                            <input type="text" class="form-control" id="gstNo" wire:model.defer="gstNo">
                                            @error('gstNo')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div> --}}

                            {{-- <div class="form-group col-6 mt-3">
                                            <label for="compositeGSTIN">Composite GSTIN</label>
                                            <input type="text" class="form-control" id="compositeGSTIN"
                                                wire:model.defer="compositeGSTIN">
                                            @error('compositeGSTIN')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div> --}}

                            {{-- <div class="form-group col-6 mt-3">
                                            <label for="gstCertificate">GST Certificate</label>
                                            <input type="text" class="form-control" id="gstCertificate"
                                                wire:model.defer="gstCertificate">
                                            @error('gstCertificate')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div> --}}

                            <h3 class="my-2 fw-bold mt-3">Business Details</h3>

                            {{-- <div class="form-group col-6 mt-3">
                                            <label for="companyType">Company Type</label>
                                            <select class="form-select" id="companyType" wire:model.defer="companyType">
                                                <option value="" selected>Select</option>
                                                <option value="1">Pro</option>
                                                <option value="2">Option 2</option>
                                            </select>
                                            @error('companyType')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div> --}}

                            {{-- <div class="form-group col-6 mt-3">
                                            <label for="yearsSinceEstablishment">No. of Years Since Establishment</label>
                                            <input type="text" class="form-control" id="yearsSinceEstablishment"
                                                wire:model.defer="yearsSinceEstablishment">
                                            @error('yearsSinceEstablishment')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div> --}}

                            <div class="form-group col-4 mt-3">
                                <label for="bankName">Bank Name</label>
                                <input type="text" class="form-control" id="bankName"
                                    wire:model.defer="bankName">
                                @error('bankName')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-4 mt-3">
                                <label for="bankAcNo">Bank A/C No</label>
                                <input type="text" class="form-control" id="bankAcNo"
                                    wire:model.defer="bankAcNo">
                                @error('bankAcNo')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-4 mt-3">
                                <label for="bankAccHolderName">Bank A/C Holder Name</label>
                                <input type="text" class="form-control" id="bankAccHolderName"
                                    wire:model.defer="bankAccHolderName">
                                @error('bankAccHolderName')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-4 mt-3">
                                <label for="ifscCode">IFSC Code</label>
                                <input type="text" class="form-control" id="ifscCode"
                                    wire:model.defer="ifscCode">
                                @error('ifscCode')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group col-4 mt-3">
                                <label for="landlordName">Landlord Name</label>
                                <input type="text" class="form-control" id="landlordName"
                                    wire:model.defer="landlordName">
                                @error('landlordName')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-4 mt-3">
                                <label for="landlordAddress">Landlord Contact Number</label>
                                <input type="text" class="form-control" id="landlordAddress"
                                    wire:model.defer="landlordContact">
                                @error('landlordContact')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group col-6 mt-3">
                                <label for="password">Download Agreement</label>
                                <a href="{{asset($demoImage)}}"
                                    download>
                                    <i class="fa fa-download" aria-hidden="true"></i>
                                </a>
                            </div>
                                 <div class="row align-items-center">
                                <!-- Attachment Agreement Image-->
                                <div class="col-10 mt-3">
                                    <div class="form-group">
                                        <label class="form-label"> Attachment Agreement Image</label>
                                        <input type="file" class="form-control"
                                            wire:model="agreement_image"/>
                                    </div>
                                </div>
                                <div class="col-2 mt-3">
                                    @if (!empty($agreementName))
                                    <img class="img-fluid mt-4 w-50" src="{{ asset($agreementName) }}">
                                    @else
                                    @if ($isEdit)
                                    <img class="img-fluid mt-4 w-50" src="{{ asset($agreementName) }}">
                                    @endif
                                    @endif
                                </div>
                                @error('agreement_image')
                                <span class="text-danger error">{{ $message }}</span>
                                @enderror
                                
                                 <!--Pan Card Image-->
                                
                                <div class="col-10 mt-3">
                                    <div class="form-group">
                                        <label class="form-label"> Pan Card Image</label>
                                        <input type="file" class="form-control"
                                            wire:model="pan_card_image"/>
                                    </div>
                                </div>
                                <div class="col-2 mt-3">
                                    @if (!empty($pancardName))
                                    <img class="img-fluid mt-4 w-50" src="{{ asset($pancardName) }}">
                                    @else
                                    @if ($isEdit)
                                    <img class="img-fluid mt-4 w-50" src="{{ asset($pancardName) }}">
                                    @endif
                                    @endif
                                </div>
                                @error('pan_card_image')
                                <span class="text-danger error">{{ $message }}</span>
                                @enderror
                                
                                   <!--GST Image-->
                                
                                <div class="col-10 mt-3">
                                    <div class="form-group">
                                        <label class="form-label"> GST Image </label>
                                        <input type="file" class="form-control"
                                            wire:model="gst_image"/>
                                    </div>
                                </div>
                                <div class="col-2 mt-3">
                                    @if (!empty($gstName))
                                    <img class="img-fluid mt-4 w-50" src="{{ asset($gstName) }}">
                                    @else
                                    @if ($isEdit)
                                    <img class="img-fluid mt-4 w-50" src="{{ asset($gstName) }}">
                                    @endif
                                    @endif
                                </div>
                                @error('gst_image')
                                <span class="text-danger error">{{ $message }}</span>
                                @enderror
                                
                                 <!-- Adhar Image -->
                                
                                <div class="col-10 mt-3">
                                    <div class="form-group">
                                        <label class="form-label"> Adhar Image</label>
                                        <input type="file" class="form-control"
                                            wire:model="adhar_image"/>
                                    </div>
                                </div>
                                <div class="col-2 mt-3">
                                    @if (!empty($adharName))
                                    <img class="img-fluid mt-4 w-50" src="{{ asset($adharName) }}">
                                    @else
                                    @if ($isEdit)
                                    <img class="img-fluid mt-4 w-50" src="{{ asset($adharName) }}">
                                    @endif
                                    @endif
                                </div>
                                @error('gst_image')
                                <span class="text-danger error">{{ $message }}</span>
                                @enderror
                                
                                
                                <!-- Landlord Adhar Image -->
                                <div class="col-10 mt-3">
                                    <div class="form-group">
                                        <label class="form-label"> Landlord Adhar Image </label>
                                        <input type="file" class="form-control"
                                            wire:model="landloard_adhar_image"/>
                                    </div>
                                </div>
                                <div class="col-2 mt-3">
                                    @if (!empty($landloardAdharName))
                                    <img class="img-fluid mt-4 w-50" src="{{ asset($landloardAdharName) }}">
                                    @else
                                    @if ($isEdit)
                                    <img class="img-fluid mt-4 w-75" src="{{ asset($landloardAdharName) }}">
                                    @endif
                                    @endif
                                </div>
                                @error('landloard_adhar_image')
                                <span class="text-danger error">{{ $message }}</span>
                                @enderror
                                
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <!-- end -->
                <div class="modal-footer">
                    <a href="{{ url()->previous() }}" type="button" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        {{ $is_Edit ? 'Update' : 'Create' }}
                        <i class="spinner-border spinner-border-sm" wire:loading></i>
                    </button>
                </div>
            </form>

        </div>
    </div>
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
