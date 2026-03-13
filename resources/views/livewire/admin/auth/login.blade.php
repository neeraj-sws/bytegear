@php
     $siteSetting =  siteSettingData();
@endphp
<div>
    <div class="container-fluid  h-100">
        <div class="row row-cols-1 row-cols-lg-3  row-cols-lg-2 h-100">
            <div class="col mx-auto   d-flex align-items-center justify-content-center  h-100">
                <div class="card bg-white">
                    <div class="card-body">
                        <div class="text-center mb-3">
                            @if ($siteSetting->logoImage)
                            <a href="{{ url('/') }}">
                                <img src="{{ asset($siteSetting->logoImage->file) }}" class="img-fluid logologin">
                            </a>
                                
                            @else
                            <a href="{{ url('/') }}">
                                <img src="{{ asset('assets/images/logo.png') }}" class="img-fluid logologin">
                            </a>
                                
                            @endif
                        </div>
                        <div class="text-center pb-1">
                            <h5 class="font-weight-bolder"><b>Admin Login</b></h5>
                        </div>
                        <div class="py-4 px-3 rounded">

                            <div class="form-body">
                                <form class="row g-3" wire:submit.prevent="login">
                                    @csrf
                                    <div class="col-12">
                                        <label for="inputEmailAddress" class="form-label"><b>Email Address</b></label>
                                        <input type="email" class="form-control" wire:model="email"
                                            id="inputEmailAddress" placeholder="Email Address" value=""
                                            autocomplete="email" autofocus>
                                        @error('email')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-12">
                                        <label for="inputChoosePassword" class="form-label"><b>Enter Password</b></label>
                                        <div class="input-group" id="show_hide_password">
                                            <input 
                                                type="password" 
                                                class="form-control border-end-0" 
                                                placeholder="Password" 
                                                id="inputChoosePassword" 
                                                wire:model="password" 
                                                autocomplete="password"
                                            >
                                            <a href="javascript:void(0);" class="input-group-text bg-transparent" onclick="togglePassword()">
                                                <i class='bx bx-hide' id="password-icon"></i>
                                            </a>
                                        </div>
                                        @error('password')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="remember"
                                                {{ old('remember') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="remember">Remember Me</label>
                                        </div>
                                    </div>
                                    @if (session()->has('error'))
                                        <div class="text-danger mt-2">{{ session('error') }}</div>
                                    @endif
                                    <!-- <div class="col-md-6 text-end"> <a href="#!" class="text-decoration-underline">Forgot
                                                Password ?</a>
                                        </div> -->
                                    <div class="col-12">
                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-primary  py-2" wire:loading.attr="disabled">
                                            <span wire:loading.remove><i class="bx bxs-lock-open"></i>Log in</span> 
                                                    <span wire:loading><i class="spinner-border spinner-border-sm" role="status"></i> Loading...</span>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@section('footerscript')
<<script>
function togglePassword() {
    const passwordInput = document.getElementById("inputChoosePassword");
    const passwordIcon = document.getElementById("password-icon");

    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        passwordIcon.classList.remove("bx-hide");
        passwordIcon.classList.add("bx-show");
    } else {
        passwordInput.type = "password";
        passwordIcon.classList.remove("bx-show");
        passwordIcon.classList.add("bx-hide");
    }
}
</script>
@endsection