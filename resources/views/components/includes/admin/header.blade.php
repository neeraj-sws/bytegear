@php
$siteSetting =  siteSettingData();
@endphp
<style>
    span.notification-badge {
    position: absolute;
    bottom: 10px;
    left: 8px;
    width: 18px;
    height: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    font-size: 12px;
    font-weight: 500;
    color: #fff;
    background: #f62718;
}
</style>
<header>
    <div class="topbar d-flex align-items-center">
        <nav class="navbar navbar-expand">
            <div class="mobile-toggle-menu"><i class="bx bx-menu"></i>
            </div>
            
           <div class="row search-bar flex-grow-1">
                <div class="col-lg-6 mb-3">
                    <label for="plant" class="form-label"></label>
                    <form id="formSubmit" method="GET" action="{{ route('admin.search.jobcard.serailnumber') }}">
                        <div class="input-group">
                            @php $jobcardSn = App\Models\JobcardSerialNumber::where('is_unknown_serailnumber',0)->where('is_admin',1)->where('is_servicecenter',0)->where('is_erp',0)->where('is_customer',0)->get(); @endphp
                            <select id="serailNumber" class="form-select select2" name="query" wire:ignore>
                                <option value="">Search</option>
                                @foreach ($jobcardSn as $jobcard)
                                <option  value="{{ $jobcard->serial_number }}">{{ $jobcard->serial_number }}</option>
                               @endforeach
                            </select>
                            
                            <button type="submit" class="btn btn-sm btn-primary mx-2">Search</button>
                        </div>
                    </form>
                </div>                   
            </div>
            
              <div class="dropdown mt-2">
                <ul class="pt-2" style="list-style: none;">
                    <li class="nav-item dropdown dropdown-large">
                    <a class="border-0 position-relative bellbtn text-dark" href="#" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false" style="background-color: transparent;">
                        <i class="fa-regular fa-bell h5 mt-1"></i>
                        <span class="notification-badge">{{ App\Models\NotificationLog::where('admin_id',1)->where('is_admin',0)->where('receiver',1)->count() }}</span>
                    </a>
                    @php
                        $notifications = App\Models\NotificationLog::with('NotificationMessages','jobcard')->where('is_admin',0)->where('admin_id',1)->where('receiver',1)->limit(5)->get();
                    @endphp
                    <div class="dropdown-menu dropdown-menu-end " data-bs-popper="static">
                        <a href="javascript:;">
                            <div class="msg-header">
                                <p class="msg-header-title">Notifications</p>
                            </div>
                        </a>
                        @if(!$notifications->isEmpty())
                        <div class="header-notifications-list ps" style="max-height: 300px; overflow-y: auto;">
                            @foreach ($notifications->take(4) as $notification) 
                                <a class="dropdown-item" href="{{ route('admin.details.jobcard.productstock', [$notification->type_id]) }}">
                                    <div class="d-flex align-items-center">

                                        <div class="flex-grow-1">
                                            <h6 class="msg-name">
                                                Jobcard
                                                <span class="msg-time float-end">{{ $notification->created_at->diffForHumans() }}</span>
                                            </h6>
                                            @if($notification->servicecenter_id)
                                            <p class="msg-info">{{ notificationmessage($notification->id) }}</p>
                                            @else
                                             <p class="msg-info">{{ $notification?->NotificationMessages?->message ?? 'No message available' }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                        @else
                        <p class="text-center mt-2"> No Notifications </p>
                        @endif
                    </div>
                </li>
                </ul>
            </div>

            <div class="user-box-width d-flex align-items-center justify-content-between">
            <div class="user-box dropdown">
                <a class="d-flex align-items-center nav-link dropdown-toggle dropdown-toggle-nocaret" href="#"
                    role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    @if ($siteSetting->faviconImage)
                    <img src="{{ asset($siteSetting->faviconImage->file) }}" class="user-img" alt="user avatar">

                    @else                
                    <img src="{{ asset('assets/images/logo.png') }}" class="user-img" alt="user avatar">
                    @endif
                    <div class="user-info ps-3">
                        {{-- <p class="user-name mb-0">{{ ucwords(Auth::guard('admin')->user()->name ?? '') }}</p> --}}
                        <p class="designattion mb-0">{{ ucwords(Auth::guard('admin')->user()->name ?? '') }}</p>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end userboxdropmenu">
                    {{-- <li>
                        <a class="dropdown-item" href="">
                            <i class="bx bx-user"></i>
                            <span>Profile</span>
                        </a>
                    </li> --}}
                    <li><a class="dropdown-item" href="{{route('admin.resetpassword')}}"><i class="lni lni-lock-alt"></i><span>Change Password</span></a>

 
                    </li>
                    <li><a class="dropdown-item" href="{{route('admin.logout')}}"><i
                                class="bx bx-log-out-circle"></i><span>Logout</span></a>

                    </li>
                </ul>
                 
            </div>
            <div class="userlogout">
                    <a class="fs-6" href="{{route('erp.logout')}}"><i
                                    class="bx bx-log-out-circle align-bottom"></i><span>Logout</span></a>
                </div>
            </div>
        </nav>
    </div>
</header>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        $('#serailNumber').select2();

        Livewire.hook('message.processed', (message, component) => {
            $('#serailNumber').select2();
        });
    });
</script>
