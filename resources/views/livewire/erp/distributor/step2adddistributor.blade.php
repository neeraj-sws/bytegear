<div>
    <div class="card">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title pe-2">Distributor {{ $isEdit ? 'Edit' : 'Add' }}</div>
            <div class="pe-3">
                <a wire:click="back()" class="btn btn-primary radius-30 mt-2 mt-lg-0"><i
                        class="bx bx-arrow-to-left"></i>Back to List</a>
            </div>
        </div>
    </div>
    <div class="card mt-4">
        					
					<!--<div class="card-header border-0">-->
					<!--	<div class="d-lg-flex flex-lg-row align-items-lg-center justify-content-lg-between" role="tablist">-->
					<!--		<div class="step" data-target="#test-l-1">-->
					<!--		  <div class="step-trigger" role="tab" id="stepper1trigger1" aria-controls="test-l-1" aria-selected="true">-->
					<!--			<div class="bs-stepper-circle mx-auto">1</div>-->
					<!--			<div class="">-->
					<!--				<h5 class="mb-0 steper-title text-center">Personal Info</h5>-->
					<!--				<p class="mb-0 steper-sub-title text-center">Enter Your Details</p>-->
					<!--			</div>-->
					<!--		  </div>-->
					<!--		</div>-->
					<!--		<div class="bs-stepper-line"></div>-->
					<!--		<div class="step active" data-target="#test-l-2">-->
					<!--			<div class="step-trigger" role="tab" id="stepper1trigger2" aria-controls="test-l-2" aria-selected="true">-->
					<!--			  <div class="bs-stepper-circle mx-auto">2</div>-->
					<!--			  <div class="">-->
					<!--				  <h5 class="mb-0 steper-title text-center">Firm Details</h5>-->
					<!--				  <p class="mb-0 steper-sub-title text-center">Setup Account Details</p>-->
					<!--			  </div>-->
					<!--			</div>-->
					<!--		  </div>-->
					<!--		<div class="bs-stepper-line"></div>-->
					<!--		<div class="step" data-target="#test-l-3">-->
					<!--			<div class="step-trigger" role="tab" id="stepper1trigger3" aria-controls="test-l-3" aria-selected="false" disabled="disabled">-->
					<!--			  <div class="bs-stepper-circle mx-auto">3</div>-->
					<!--			  <div class="">-->
     <!--                               <h5 class="mb-0 steper-title text-center">Bank Details</h5>-->
     <!--                               <p class="mb-0 steper-sub-title text-center">Bank Details</p>-->
					<!--			  </div>-->
					<!--			</div>-->
					<!--		  </div>-->
					<!--		  <div class="bs-stepper-line"></div>-->
					<!--			<div class="step" data-target="#test-l-4">-->
					<!--				<div class="step-trigger" role="tab" id="stepper1trigger4" aria-controls="test-l-4" aria-selected="false" disabled="disabled">-->
					<!--				<div class="bs-stepper-circle mx-auto">4</div>-->
					<!--				<div class="">-->
					<!--					<h5 class="mb-0 steper-title text-center">Partner Details</h5>-->
					<!--					<p class="mb-0 steper-sub-title text-center">Details of the Proprietor</p>-->
					<!--				</div>-->
					<!--				</div>-->
					<!--			</div>-->
					<!--	  </div>-->
					<!--</div>-->
				    <div class="card-body">
					
					  <div class="bs-stepper-content">
						  <div id="test-l-1" role="tabpanel" class="bs-stepper-pane active dstepper-block" aria-labelledby="stepper1trigger1">
							{{-- 1st Steps start here  --}}
							<h4> Firm Details </h4>
                            <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                            <div class="row mt-2 pt-3">
                                <div class="col-md-4 col-sm-3">
                                    <div class="form-group mt-2">
                                        <label class="form-label">Firm Name<sup class="text-danger">*</sup></label>
                                        <input type="text" wire:model="firm_name"
                                        oninput="this.value = this.value.toUpperCase()"  class="form-control @error('firm_name') is-invalid @enderror"
                                            placeholder="Enter Firm Name Here...">
                                        @error('firm_name')
                                            <span class="error text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-3">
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
                                <div class="col-md-4 col-sm-3">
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
                                <div class="col-md-4 col-sm-3">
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
                                <div class="col-md-4 col-sm-3">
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
                                <div class="col-md-4 col-sm-3">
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
                                        oninput="this.value = this.value.toUpperCase()"  class="form-control @error('office_address') is-invalid @enderror"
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
                                        oninput="this.value = this.value.toUpperCase()"  class="form-control @error('delivery_address') is-invalid @enderror" placeholder="Enter Delivery Address Here..."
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
                                        oninput="this.value = this.value.toUpperCase()"  class="form-control @error('associate_concern') is-invalid @enderror"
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
                                        oninput="this.value = this.value.toUpperCase()"  class="form-control @error('business_description') is-invalid @enderror"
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
                                        oninput="this.value = this.value.toUpperCase()"  wire:model="maximum_business" rows="3"></textarea>
                                    </div>
                                </div>

                                <div class="row border-top mt-4 pt-3 mx-auto">
                                <div class="col-md-6 table-responsive">
                                    <table class="table table-bordered table-striped mx-auto ">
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
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-4 col-sm-3">
                                        <div class="form-group mt-2 SelectFullWidth">
                                            <label class='form-label'> Credit days </label>
                                            <input type="number" class="form-control" wire:model="credit_days" id="credit_days"
                                                placeholder="Fill Credit days ">
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-3">
                                        <div class="form-group mt-2 SelectFullWidth">
                                            <label class='form-label'> PDC days </label>
                                            <input type="number" class="form-control" wire:model="pdc_days" id="pdc_days"
                                                placeholder="Fill PDC days ">
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-3">
                                        <div class="form-group mt-2 SelectFullWidth">
                                            <label class='form-label'> Reason for credit</label>
                                            <input type="text" class="form-control" wire:model="reson_for_credit"
                                            oninput="this.value = this.value.toUpperCase()"  id="reson_for_credit" placeholder="Fill Reason for credit ">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="pe-3 my-4">
                                <a href="javascript:history.back()" class="btn btn-primary   mt-2 mt-lg-0"><i
                                    class="bx bx-arrow-to-left"></i>Previous</a>
                                    <button type="submit" class="btn btn-primary mt-2 mt-lg-0"><i
                                        class="bx bx-arrow-to-right"></i>{{ $isEdit ? 'Update' : 'Next' }}</button>
                            </div>
                            </form>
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
