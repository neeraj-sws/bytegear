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
					<!--		<div class="step " data-target="#test-l-2">-->
					<!--			<div class="step-trigger" role="tab" id="stepper1trigger2" aria-controls="test-l-2" aria-selected="true">-->
					<!--			  <div class="bs-stepper-circle mx-auto">2</div>-->
					<!--			  <div class="">-->
					<!--				  <h5 class="mb-0 steper-title text-center">Firm Details</h5>-->
					<!--				  <p class="mb-0 steper-sub-title text-center">Setup Account Details</p>-->
					<!--			  </div>-->
					<!--			</div>-->
					<!--		  </div>-->
					<!--		<div class="bs-stepper-line"></div>-->
					<!--		<div class="step active" data-target="#test-l-3">-->
					<!--			<div class="step-trigger" role="tab" id="stepper1trigger3" aria-controls="test-l-3" aria-selected="false" disabled="disabled">-->
					<!--			  <div class="bs-stepper-circle mx-auto">3</div>-->
					<!--			  <div class="">-->
					<!--				  <h5 class="mb-0 steper-title text-center">Bank Detail</h5>-->
					<!--				  <p class="mb-0 steper-sub-title text-center">Education Details</p>-->
					<!--			  </div>-->
					<!--			</div>-->
					<!--		  </div>-->
					<!--		  <div class="bs-stepper-line"></div>-->
					<!--			<div class="step" data-target="#test-l-4">-->
					<!--				<div class="step-trigger" role="tab" id="stepper1trigger4" aria-controls="test-l-4" aria-selected="false" disabled="disabled">-->
					<!--				<div class="bs-stepper-circle mx-auto">4</div>-->
					<!--				<div class="">-->
     <!--                                   <h5 class="mb-0 steper-title text-center">Partner Details</h5>-->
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
							<h4> Bank Details </h4>
                            <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="form-group mt-2 SelectFullWidth">
                                        <label class='form-label'>Bank Name</label>
                                        <input type="text" class="form-control" wire:model="bank_name" id="bank_name"
                                        oninput="this.value = this.value.toUpperCase()"   placeholder="Fill Bank Name ">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group mt-2 SelectFullWidth">
                                        <label class='form-label'>Branch Name</label>
                                        <input type="text" class="form-control" wire:model="branch_name" id="branch_name"
                                        oninput="this.value = this.value.toUpperCase()"   placeholder="Fill Branch Name ">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group mt-2 SelectFullWidth">
                                        <label class='form-label'>City Name</label>
                                        <input type="text " class="form-control" wire:model="city_name" id="city_name"
                                        oninput="this.value = this.value.toUpperCase()"   placeholder="Fill City Name">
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
         document.addEventListener('back',()=>{
        history.back();
    })
    </script>
@endsection
