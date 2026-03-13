<div>
    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif
     <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title" style="border: none;">Reset Password</div>
            <div class="">
               
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
             <form wire:submit.prevent="{{ 'resetpassword' }}">
                @csrf
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group mt-2 position-relative">
                            <label class="form-label">Old Password<sup class="text-danger">*</sup></label>
                            <input type="{{ $showOld ? 'text' : 'password' }}" name="name" class="form-control" wire:model="old_password"
                                placeholder="Enter Password ..." value="">
                                <span class="position-absolute top-50 end-0 cursor-pointer pe-2 pt-1" 
                      wire:click="$toggle('showOld')">
                    <i class="fa {{ $showOld ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                </span>
                            @error('old_password')
                                <span class="error text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mt-2 position-relative">
                            <label class="form-label">New Password <sup class="text-danger">*</sup></label>
                            <input type="{{ $showNew ? 'text' : 'password' }}" wire:model="password" class="form-control" placeholder="Enter Password ..."
                                value="">
                                  <span class="position-absolute top-50 end-0 cursor-pointer pe-2 pt-1" 
                      wire:click="$toggle('showNew')">
                    <i class="fa {{ $showNew ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                </span>
                            @error('password')
                                <span class="error text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mt-2 position-relative">
                            <div class="form-group mt-2">
                                <label class="form-label">Confirm Password <sup class="text-danger">*</sup></label>
                                <input type="{{ $showConfirm ? 'text' : 'password' }}" wire:model="password_confirmation" class="form-control" placeholder="Enter Password ..."
                                    value="">
                                    <span class="position-absolute top-50 end-0 cursor-pointer pe-2 pt-1" 
                      wire:click="$toggle('showConfirm')">
                    <i class="fa {{ $showConfirm ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                </span>
                                @error('password_confirmation')
                                    <span class="error text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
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
