<div>
    <div class="card">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title pe-2">Distributor {{ $isEdit ? 'Edit' : 'Add' }}</div>
            <div class="pe-3">
                <a wire:click="back()" class="btn btn-primary radius-30"><i
                        class="bx bx-arrow-to-left"></i>Back to List</a>
            </div>
        </div>
    </div>
    <div class="card mt-4">

        <!--<div class="card-header border-0">-->
        <!--    <div class="d-lg-flex flex-lg-row align-items-lg-center justify-content-lg-between" role="tablist">-->
        <!--        <div class="step" data-target="#test-l-1">-->
        <!--            <div class="step-trigger" role="tab" id="stepper1trigger1" aria-controls="test-l-1" aria-selected="true">-->
        <!--                <div class="bs-stepper-circle mx-auto">1</div>-->
        <!--                <div class="">-->
        <!--                    <h5 class="mb-0 steper-title text-center">Personal Info</h5>-->
        <!--                    <p class="mb-0 steper-sub-title text-center">Enter Your Details</p>-->
        <!--                </div>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--        <div class="bs-stepper-line"></div>-->
        <!--        <div class="step " data-target="#test-l-2">-->
        <!--            <div class="step-trigger" role="tab" id="stepper1trigger2" aria-controls="test-l-2" aria-selected="true">-->
        <!--                <div class="bs-stepper-circle mx-auto">2</div>-->
        <!--                <div class="">-->
        <!--                    <h5 class="mb-0 steper-title text-center">Firm Details</h5>-->
        <!--                    <p class="mb-0 steper-sub-title text-center">Setup Account Details</p>-->
        <!--                </div>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--        <div class="bs-stepper-line"></div>-->
        <!--        <div class="step" data-target="#test-l-3">-->
        <!--            <div class="step-trigger" role="tab" id="stepper1trigger3" aria-controls="test-l-3" aria-selected="false" disabled="disabled">-->
        <!--                <div class="bs-stepper-circle mx-auto">3</div>-->
        <!--                <div class="">-->
        <!--                    <h5 class="mb-0 steper-title text-center">Bank Details</h5>-->
        <!--                    <p class="mb-0 steper-sub-title text-center">Bank Details</p>-->
        <!--                </div>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--        <div class="bs-stepper-line"></div>-->
        <!--        <div class="step active" data-target="#test-l-4">-->
        <!--            <div class="step-trigger" role="tab" id="stepper1trigger4" aria-controls="test-l-4" aria-selected="false" disabled="disabled">-->
        <!--                <div class="bs-stepper-circle mx-auto">4</div>-->
        <!--                <div class="">-->
        <!--                    <h5 class="mb-0 steper-title text-center">Partner Details</h5>-->
        <!--                    <p class="mb-0 steper-sub-title text-center">Details of the Proprietor</p>-->
        <!--                </div>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</div>-->
        <div class="card-body">

            <div class="bs-stepper-content">
                <div id="test-l-1" role="tabpanel" class="bs-stepper-pane active dstepper-block" aria-labelledby="stepper1trigger1">
                    {{-- 5th steps start from here  --}}
                    <h4> Details of the Proprietor/Partner/Director/Dealing Person </h4>


                    <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                        <div class="row g-3">
                            <div class="col-md-4 col-sm-3">
                                <div class="form-group mt-2 SelectFullWidth">
                                    <label class='form-label'> Name </label>
                                    <input type="tex" class="form-control" wire:model="partner_name.0" id="partner_name"
                                        oninput="this.value = this.value.toUpperCase()" placeholder="Fill Name">
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-3">
                                <div class="form-group mt-2 SelectFullWidth">
                                    <label class='form-label'> Designation </label>
                                    <input type="text" class="form-control" wire:model="partner_designation.0"
                                        oninput="this.value = this.value.toUpperCase()" id="partner_designation" placeholder="Fill Designation">
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-3">
                                <div class="form-group mt-2 SelectFullWidth">
                                    <label class='form-label'> Residence Address</label>
                                    <input type="text" class="form-control" wire:model="partner_address.0"
                                        oninput="this.value = this.value.toUpperCase()" id="designation_name" placeholder="Fill Residence Address">
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-3">
                                <div class="form-group mt-2 SelectFullWidth">
                                    <label class='form-label'> Residence Phone</label>
                                    <input type="number" class="form-control" wire:model="partner_residence_phone.0"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)" id="partner_residence_phone" placeholder="Fill Residence Phone">
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-3">
                                <div class="form-group mt-2 SelectFullWidth">
                                    <label class='form-label'> Mobile </label>
                                    <input type="number" class="form-control" wire:model="partner_mobile.0"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)" id="partner_mobile" placeholder="Fill Mobile">
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-3">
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
                            {{-- <div class="col-md-4 col-sm-3">
                                <div class="form-group mt-2 SelectFullWidth">
                                    <label class='form-label'> Name </label>
                                    <input type="text" class="form-control" wire:model="partner_name.1" id="partner_name"
                                        placeholder="Fill Name">
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-3">
                                <div class="form-group mt-2 SelectFullWidth">
                                    <label class='form-label'> Designation </label>
                                    <input type="text" class="form-control" wire:model="partner_designation.1"
                                        id="partner_designation" placeholder="Fill Designation">
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-3">
                                <div class="form-group mt-2 SelectFullWidth">
                                    <label class='form-label'> Residence Address </label>
                                    <input type="text" class="form-control" wire:model="partner_address.1"
                                        id="designation_name" placeholder="Fill  Residence Address">
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-3">
                                <div class="form-group mt-2 SelectFullWidth">
                                    <label class='form-label'> Residence Phone </label>
                                    <input type="number" class="form-control" wire:model="partner_residence_phone.1"
                                        id="partner_residence_phone" placeholder="Fill Residence Phone">
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-3">
                                <div class="form-group mt-2">
                                    <label class='form-label'> Mobile </label>
                                    <input type="number" class="form-control" wire:model="partner_mobile.1"
                                        id="partner_mobile" placeholder="Fill Mobile">
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-3">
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
                            </div> --}}
                            <div class="col-sm-12">
                                <div class="form-group mt-2 mb-0">
                                    <label class="form-label">Cheque</label>
                                    <livewire:image-uploader :unique-id="'cheque_id'" :preview="$chequeImg ? asset($chequeImg) : null" wire:listen="imageUploaded" />
                                    @error('cheque_id')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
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

                        <div class="pe-3 my-4">
                            <a href="javascript:history.back()" class="btn btn-primary   mt-2 mt-lg-0"><i
                                    class="bx bx-arrow-to-left"></i>Previous</a>
                            <button type="submit" class="btn btn-primary mt-2 mt-lg-0"><i
                                    class="bx bx-arrow-to-right"></i>{{ $isEdit ? 'Update' : 'Save' }}</button>
                        </div>
                    </form>
                    {{-- 6th steps end here  --}}
                </div>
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
        document.addEventListener('back',()=>{
        history.back();
    })
    </script>
    @endsection