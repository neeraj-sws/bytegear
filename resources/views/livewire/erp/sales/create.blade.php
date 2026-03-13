<div>

    <div class="card ">
        <div class="card-body">
           <div class="d-flex justify-content-between align-items-center flex-wrap">
              <div class="">
                <div class="breadcrumb-title pe-2" style="border: none;"><i class="bx bx-category"></i> Create Sales Person</div>

              </div>
           
              <div class="text-sm-end">
                  <a href="{{route('erp.sales_person')}}"  class="btn btn-primary btn-sm"><i class="bx bx-arrow-back"></i> Back</a>
              </div>
           </div>
        </div>
    </div>

    <!-- Table -->
    <div class="card mt-4">
    <form wire:submit.prevent="store">
       <div class="card-body">
       <div class="row g-3">
                            <div class="col-sm-6">
                            <div class="form-group">
                            <label class="form-label">Name<sup class="text-danger">*</sup></label>
                                <input type="text" wire:model="name" oninput="this.value = this.value.toUpperCase()" class="form-control">
                                </div>
                                @error('name')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-sm-6">
                            <div class="form-group">
                                <label class="form-label">Email<sup class="text-danger">*</sup></label>
                                <input type="email" wire:model="email" class="form-control">
                                </div>
                                @error('email')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-sm-6">
                            <div class="form-group">
                            <label class="form-label">Phone Number<sup class="text-danger">*</sup></label>
                                <input type="text" wire:model="phone_number" class="form-control" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)" 
                                placeholder="Enter 10-digit phone number">
                                </div>
                                @error('phone_number')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-sm-6">
                            <div class="form-group">
                            <label class="form-label">State<sup class="text-danger">*</sup></label>
                          
                                <select id="state_id" wire:model="state_id" 
                                    class="form-select select2" data-property="state_id">
                                    <option value="">Select State</option>
                                    @foreach ($states as $state)
                                        <option value="{{ $state->id }}">{{ $state->state_title }}</option>
                                    @endforeach
                                </select>
                                </div>
                                @error('state_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-sm-6">
                                    <div class="form-group mt-2">
                                        <label class="form-label">Alternate Number </label>
                                        <input oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)" type="number" wire:model="alphone"
                                            class="form-control"
                                            placeholder="Enter Alternate Number">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                </div>
                                
                            <div class="col-sm-6">
                            <div class="form-group">
                            <label class="form-label">Zone<sup class="text-danger">*</sup></label>
                                <select id="zone_id" wire:model="zone_id" multiple class="form-select select2"  data-property="zone_id">
                                    <option value="">Select Zone</option>
                                    @foreach ($zones as $zone)
                                        <option value="{{ $zone->id }}">{{ $zone->title }}
                                        </option>
                                    @endforeach
                                </select>
                                </div>
                                @error('zone_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-sm-6">
                            <div class="form-group">
                            <label class="form-label">City<sup class="text-danger">*</sup></label>
                                <select id="city_id" wire:model="city_id" multiple class="form-select select2" data-property="city_id">
                                    <option value="">Select City</option>
                                    @foreach ($zonecities as $zonecity)
                                        @if ($zonecity->cityData)
                                            <option
                                                value="{{ $zonecity->cityData->id }}" >
                                                {{ $zonecity->cityData->city_name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                                </div>
                                @error('city_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                           
                            <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="form-label">Password <sup class="text-danger">*</sup></label>
                                        <input type="password" wire:model="password" class="form-control" placeholder="Enter Password">
                                    </div>
                                    @error('password') <span class="text-danger error">{{ $message }}</span> @enderror
                                </div>

                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="form-label">Confirm Password <sup class="text-danger">*</sup></label>
                                        <input type="password" wire:model="password_confirmation" class="form-control" placeholder="Confirm Password">
                                    </div>
                                    @error('password_confirmation') <span class="text-danger error">{{ $message }}</span> @enderror
                                </div>
                           
                          
                         
                            <div class="col-md-4">
                            <div class="form-group">
                            <label class="form-label">Admin<sup class="text-danger">*</sup></label>
                                <select wire:model="is_admin" class="form-select">
                                    <option value="1">Yes</option>
                                    <option value="0">No</option>
                                </select>
                                </div>
                                @error('is_admin')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-4">
                            <div class="form-group">
                            <label class="form-label">Arrival time<sup class="text-danger">*</sup></label>
                                <input type="time" wire:model="arrival_time" class="form-control">
                                </div> 
                                @error('arrival_time')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-4">
                            <div class="form-group">
                            <label class="form-label">Status<sup class="text-danger">*</sup></label>
                                <select wire:model="status" class="form-select">
                                   <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                                </div>
                                @error('status')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
        </div>

        <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Create</button>
                    </div>
        </form>           
    </div>
</div>



@section('footerscript')
<script>
    document.addEventListener('livewire:init', () => {
      
        $('#state_id').select2({ placeholder: "Select State"}).on('change', function () {
            @this.set('state_id', $(this).val());
        });

        $('#zone_id').select2({ placeholder: "Select Zones"}).on('change', function () {
            @this.set('zone_id', $(this).val());
        });

        $('#city_id').select2({ placeholder: "Select Cities" }).on('change', function () {
            @this.set('city_id', $(this).val());
        });

        // Re-initialize on DOM updates
        Livewire.hook('morphed', (message, component) => {
             $('#state_id').select2({ placeholder: "Select State"});
            $('#zone_id').select2({ placeholder: "Select Zones"});
            $('#city_id').select2({ placeholder: "Select Cities" });
        });
    });
</script>
@endsection
