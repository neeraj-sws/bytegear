<div>
   <!-- Success Message -->
   @if (session()->has('message'))
   <div class="alert alert-success">{{ session('message') }}</div>
   @endif
   <div class="card mb-3">
      <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
         <div class="breadcrumb-title" style="border: none;">Setting</div>
         <div class="">
         </div>
      </div>
   </div>
    <div class="row">
    <div class="col-3">
    <div class="card">
      <div class="card-body">
          <ul class="nav nav-pills mb-sm-3 flex-sm-column flex-nowrap overflow-auto" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active text-nowrap" data-bs-toggle="pill" href="#address" role="tab" aria-selected="true">
                                <div class="d-flex align-items-center">
                                    
                                    <div class="tab-title">Address</div>
                                </div>
                            </a>
                        </li>
                       
                    </ul>
          </div>
          </div>
          </div>
   <div class="col-9">
   <div class="card">
      <div class="card-body">
         <form wire:submit.prevent="store">
            @csrf
            <div class="row">
               <div class="mb-3 col-sm-6">
                  <label for="state" class="form-label">State</label>
                  <select wire:model="state_id" name="state" id="state" class="form-select">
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
                  <select wire:model="city_id" name="city" id="city" class="form-select">
                  <option value=""> Select City </option>
                  @foreach ($cities as $citie)
                  <option value="{{ $citie->id }}">{{ $citie->city_name }}</option>
                  @endforeach
                  </select>
                  @error('city_id')
                  <span class="text-danger error">{{ $message }}</span>
                  @enderror
               </div>
               <div class="col-md-12 text-end mt-3">
                  <button type="submit" class="btn btn-primary">Save <i
                     class="st_loader spinner-border spinner-border-sm" style="display:none;"></i></button>
               </div>
            </div>
         </form>
      </div>
   </div>
   </div>
   </div>
</div>