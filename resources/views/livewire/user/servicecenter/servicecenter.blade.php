<div>
    <div class="card mt-4">
        <div class="card-body">
            <form wire:submit.prevent="{{ $is_Edit ? 'update' : 'store' }}">
                <!-- start -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="row">
                            <div class="mb-3 col-lg-4 col-md-6">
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
                            <div class="mb-3 col-lg-4 col-md-6">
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
                            <div class="mb-3 col-lg-4 col-md-6">
                                <label for="name" class="form-label">Name</label>
                                <input wire:model="name" type="text" class="form-control" id="name"
                                    name="name" value="teat" {{ $is_Edit ? '' : 'disabled' }}>
                                @error('name')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3 col-lg-4 col-md-6">
                                <label for="date" class="form-label">Date</label>
                                <input wire:model="date" type="date" class="form-control" id="date"
                                    name="date" value="2025-01-04" {{ $is_Edit ? '' : 'disabled' }}>
                                @error('date')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                            {{-- <div class="mb-3 col-lg-4 col-md-6">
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
                            <div class="mb-3 col-lg-4 col-md-6">
                                <label for="request_type" class="form-label">Request Type</label>
                                <input wire:model="request_type" type="text" class="form-control" id="date"
                                    name="date" value="" {{ $is_Edit ? '' : 'disabled' }}>
                                @error('request_type')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3 col-lg-4 col-md-6">
                                <label for="request_by" class="form-label">Request By</label>
                                <input wire:model="request_by" type="text" class="form-control" id="date"
                                    name="date" value="" {{ $is_Edit ? '' : 'disabled' }}>
                                @error('request_by')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3 col-lg-4 col-md-6">
                                <label for="icpEmailId" class="form-label">ICP Email Id</label>
                                <input wire:model="icpEmailId" type="text" class="form-control" id="icpEmailId"
                                    name="icpEmailId"  {{ $is_Edit ? '' : 'readonly' }}>
                                @error('icpEmailId')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mb-3 col-lg-4 col-md-6">
                                <label for="amsEmailId" class="form-label">AMS Email Id</label>
                                <input wire:model="amsEmailId" type="text" class="form-control" id="amsEmailId"
                                    name="amsEmailId"  {{ $is_Edit ? '' : 'readonly' }}>
                                @error('amsEmailId')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                          {{--  <div class="mb-3 col-lg-4 col-md-6">
                                <label for="security" class="form-label">Security</label>
                                <input wire:model="security" type="text" class="form-control" id="security"
                                    name="security" value="test" {{ $is_Edit ? '' : 'disabled' }}>
                                @error('security')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div> --}}
                            <div class="mb-3 col-lg-4 col-md-6">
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
                        <!-- new inputs for front -->
                        <div class="row pb-2">
                            <div class="form-group col-md-4 col-sm-6 mt-3">
                                <label for="requisitionNumber">Requisition Number</label>
                                <input type="text" class="form-control" id="requisitionNumber"
                                    wire:model.defer="requisitionNumber" readonly>
                                @error('requisitionNumber')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-md-4 col-sm-6 mt-3">
                                <label for="aspName">ASC Name<sup class="text-danger">*</sup></label>
                                <input type="text" class="form-control" id="aspName"
                                    wire:model.defer="aspName">
                                @error('aspName')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-md-4 col-sm-6 mt-3">
                                <label for="proprietorName">Proprietor Name<sup class="text-danger">*</sup></label>
                                <input type="text" class="form-control" id="proprietorName"
                                    wire:model.defer="proprietorName">
                                @error('proprietorName')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-12 mt-3">
                                <label for="registrationAddress">ASC Address<sup class="text-danger">*</sup></label>
                                <textarea id="registrationAddress" class="form-control" wire:model.defer="registrationAddress" rows="2"></textarea>
                                @error('registrationAddress')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-md-4 col-sm-6 mt-3">
                                <label for="pinCode">Pin Code<sup class="text-danger">*</sup></label>
                                <input type="text" class="form-control" id="pinCode"
                                    wire:model.defer="pinCode">
                                @error('pinCode')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-md-4 col-sm-6 mt-3">
                                <label for="telephoneNo">Contact No.<sup class="text-danger">*</sup></label>
                                <input type="text" class="form-control" wire:model.defer="telephoneNo">
                                @error('telephoneNo')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group col-md-4 col-sm-6 mt-3">
                                <label for="telephoneNo">Alt Contact No.<sup class="text-danger">*</sup></label>
                                <input type="text" class="form-control" wire:model.defer="altContactNumber">
                                @error('altContactNumber')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-md-4 col-sm-6 mt-3">
                                <label for="panNo">PAN No.<sup class="text-danger">*</sup></label>
                                <input type="text" class="form-control" id="panNo" wire:model.defer="panNo">
                                @error('panNo')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-md-4 col-sm-6 mt-3">
                                <label for="aadharNo">Aadhar No.<sup class="text-danger">*</sup></label>
                                <input type="text" class="form-control" id="aadharNo"
                                    wire:model.defer="aadharNo">
                                @error('aadharNo')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        
                            <h3 class="my-2 fw-bold mt-3">Business Details</h3>

                            <div class="form-group col-md-4 col-sm-6 mt-3">
                                <label for="bankName">Bank Name<sup class="text-danger">*</sup></label>
                                <input type="text" class="form-control" id="bankName"
                                    wire:model.defer="bankName">
                                @error('bankName')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-md-4 col-sm-6 mt-3">
                                <label for="bankAcNo">Bank A/C No.<sup class="text-danger">*</sup></label>
                                <input type="text" class="form-control" id="bankAcNo"
                                    wire:model.defer="bankAcNo">
                                @error('bankAcNo')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-md-4 col-sm-6 mt-3">
                                <label for="bankAccHolderName">Bank A/C Holder Name<sup class="text-danger">*</sup></label>
                                <input type="text" class="form-control" id="bankAccHolderName"
                                    wire:model.defer="bankAccHolderName">
                                @error('bankAccHolderName')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-md-4 col-sm-6 mt-3">
                                <label for="ifscCode">IFSC Code<sup class="text-danger">*</sup></label>
                                <input type="text" class="form-control" id="ifscCode"
                                    wire:model.defer="ifscCode">
                                @error('ifscCode')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group col-md-4 col-sm-6 mt-3">
                                <label for="landlordName">Landlord Name<sup class="text-danger">*</sup></label>
                                <input type="text" class="form-control" id="landlordName"
                                    wire:model.defer="landlordName">
                                @error('landlordName')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-md-4 col-sm-6 mt-3">
                                <label for="landlordAddress">Landlord Contact Number<sup class="text-danger">*</sup></label>
                                <input type="text" class="form-control" id="landlordAddress"
                                    wire:model.defer="landlordContact">
                                @error('landlordContact')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            @if(!empty($defofile))
                            <div class="form-group col-6 mt-3">
                                <label for="password">Download Agreement</label>
                                <a href="{{asset($defofile)}}"
                                    download>
                                    <i class="fa fa-download" aria-hidden="true"></i>
                                </a>
                            </div>
                            @endif
        
                            <div class="row align-items-center">
                                <!-- Attachment Agreement Image-->
                                <div class="col-sm-10 mt-3">
                                    <div class="form-group">
                                        <label class="form-label"> Attachment Agreement Image</label>
                                        <input type="file" class="form-control"
                                            wire:model="agreement_image"/>
                                    </div>
                                </div>
                                <div class="col-sm-2 mt-3">
                                    @if (!empty($agreementName))
                                    <img class="img-fluid mt-4 w-50" src="{{ asset($agreementName) }}">
                                   
                                    @endif
                                </div>
                                @error('agreement_image')
                                <span class="text-danger error">{{ $message }}</span>
                                @enderror
                                
                                 <!--Pan Card Image-->
                                
                                <div class="col-sm-10 mt-3">
                                    <div class="form-group">
                                        <label class="form-label"> Pan Card Image</label>
                                        <input type="file" class="form-control"
                                            wire:model="pan_card_image"/>
                                    </div>
                                </div>
                                <div class="col-sm-2 mt-3">
                                    @if (!empty($pancardName))
                                    <img class="img-fluid mt-4 w-50" src="{{ asset($pancardName) }}">
                                    
                                    @endif
                                </div>
                                @error('pan_card_image')
                                <span class="text-danger error">{{ $message }}</span>
                                @enderror
                                
                                   <!--GST Image-->
                                
                                <div class="col-sm-10 mt-3">
                                    <div class="form-group">
                                        <label class="form-label"> GST Image </label>
                                        <input type="file" class="form-control"
                                            wire:model="gst_image"/>
                                    </div>
                                </div>
                                <div class="col-sm-2 mt-3">
                                    @if (!empty($gstName))
                                    <img class="img-fluid mt-4 w-50" src="{{ asset($gstName) }}">
                                    
                                    @endif
                                </div>
                                @error('gst_image')
                                <span class="text-danger error">{{ $message }}</span>
                                @enderror
                                
                                 <!-- Adhar Image -->
                                
                                <div class="col-sm-10 mt-3">
                                    <div class="form-group">
                                        <label class="form-label"> Aadhar Image</label>
                                        <input type="file" class="form-control"
                                            wire:model="adhar_image"/>
                                    </div>
                                </div>
                                <div class="col-sm-2 mt-3">
                                    @if (!empty($adharName))
                                    <img class="img-fluid mt-4 w-50" src="{{ asset($adharName) }}">
                                    @endif
                                </div>
                                @error('gst_image')
                                <span class="text-danger error">{{ $message }}</span>
                                @enderror
                                
                                
                                <!-- Landlord Adhar Image -->
                                <div class="col-sm-10 mt-3">
                                    <div class="form-group">
                                        <label class="form-label"> Landlord Aadhar Image </label>
                                        <input type="file" class="form-control"
                                            wire:model="landloard_adhar_image"/>
                                    </div>
                                </div>
                                <div class="col-sm-2 mt-3">
                                    @if (!empty($landloardAdharName))
                                    <img class="img-fluid mt-4 w-50" src="{{ asset($landloardAdharName) }}">
                                    @endif
                                </div>
                                @error('landloard_adhar_image')
                                <span class="text-danger error">{{ $message }}</span>
                                @enderror
                                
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
