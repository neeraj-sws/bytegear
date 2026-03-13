<div>
    <div class="card">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title pe-2">Distributor {{ $isEdit ? 'Edit' : 'Add' }}</div>
            <div class="">
                <a href='{{route('erp.distributor')}}' class="btn btn-primary radius-30"><i
                        class="bx bx-arrow-to-left"></i>Back to List</a>
            </div>
        </div>
    </div>
    <div class="card mb-3">
        					
					<!--<div class="card-header border-0">-->
					<!--	<div class="d-lg-flex flex-lg-row align-items-lg-center justify-content-lg-between" role="tablist">-->
					<!--		<div class="step active" data-target="#test-l-1">-->
					<!--		  <div class="step-trigger" role="tab" id="stepper1trigger1" aria-controls="test-l-1" aria-selected="true">-->
					<!--			<div class="bs-stepper-circle mx-auto ">1</div>-->
					<!--			<div class="">-->
					<!--				<h5 class="mb-0 steper-title text-center">Personal Info</h5>-->
					<!--				<p class="mb-0 steper-sub-title text-center">Enter Your Details</p>-->
					<!--			</div>-->
					<!--		  </div>-->
					<!--		</div>-->
					<!--		<div class="bs-stepper-line"></div>-->
					<!--		<div class="step" data-target="#test-l-2">-->
					<!--			<div class="step-trigger" role="tab" id="stepper1trigger2" aria-controls="test-l-2" aria-selected="false" disabled="disabled">-->
					<!--			  <div class="bs-stepper-circle mx-auto">2</div>-->
					<!--			  <div class="">-->
     <!--                               <h5 class="mb-0 steper-title text-center">Firm Details</h5>-->
     <!--                               <p class="mb-0 steper-sub-title text-center">Setup Account Details</p>-->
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
							<h4> Personal Details </h4>
                            <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                            <div class="row g-3">
                                {{-- 1st steps start here  --}}
                                <div class="col-md-6">
                                    <div class="form-group mt-2">
                                        <label class="form-label">Name<sup class="text-danger">*</sup></label>
                                        <input type="text" wire:model="name"
                                        oninput="this.value = this.value.toUpperCase()"  class="form-control @error('name') is-invalid @enderror"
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
                                        <input type="text" wire:model="phone" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)" 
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

                                 <div class="col-md-6">
                                    <div class="form-group mt-2">
                                        <label class="form-label">Alternate Number </label>
                                        <input oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)" type="number" wire:model="alphone"
                                            class="form-control"
                                            placeholder="Enter Alternate Number">
                                    </div>
                                </div>
                                <div class="col-md-6">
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
                                {{-- <div class="col-md-6">
                                    <div class="form-group mt-2">
                                        <label class="form-label">State<sup class="text-danger">*</sup></label>
                                        <select id="state_id" class="form-select @error('state_id') is-invalid @enderror"wire:model="state_id"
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
                                </div> --}}
                                 <div class="col-md-6">
                                    <div class="form-group mt-2">
                                        <label class="form-label">State<sup class="text-danger">*</sup></label>
                                        <select id="state_id" class="form-select @error('state_id') is-invalid @enderror"wire:model="state_id">
                                            <option value="">Select State</option>
                                            @foreach ($states as $state)
                                                <option value="{{ $state->id }}" {{ $state->id == $state_id ? 'selected' : '' }}>{{ $state->state_title }}</option>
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
                                        <label class="form-label ">Zone<sup class="text-danger">*</sup></label>
                                        <select id="zone_id" class="form-select select2 @error('zone_id') is-invalid @enderror select-two select2"
                                            wire:model="zone_id" multiple data-property="zone_id">
                                            <option value="">Select Zone</option>
                                            @foreach ($zones as $zone)
                                                <option value="{{ $zone->id }}" {{ in_array($zone->id, (array) $zone_id) ? 'selected' : '' }}>{{ $zone->title }} </option>
                                            @endforeach
                                        </select>
                                        @error('zone_id')
                                            <span class="error text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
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
                                {{-- 1st Steps ends here  --}}
                            </div>


                            <div class="pe-3 my-4">
                                <button type="submit" class="btn btn-primary mt-2 mt-lg-0"><i
                                    class="bx bx-arrow-to-right"></i>{{ $isEdit ? 'Update' : 'Next' }}</button>
                            </div>
                            </form>
						  </div>
					  </div>
					   



					</div>


</div>

{{-- @section('footerscript')
    <script>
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
@endsection --}}

@section('footerscript')
<script>
    document.addEventListener('livewire:init', () => {
        // Initialize Select2
        $('#state_id').select2({placeholder: "Select State"}).on('change', function () {
            @this.set('state_id', $(this).val());
        });

        $('#zone_id').select2({ placeholder: "Select Zones"}).on('change', function () {
            @this.set('zone_id', $(this).val());
        });

        // Re-initialize on DOM updates
        Livewire.hook('morphed', (message, component) => {
            $('#state_id').select2({placeholder: "Select State"});
            $('#zone_id').select2({ placeholder: "Select Zones"});
        });
    });
</script>
@endsection