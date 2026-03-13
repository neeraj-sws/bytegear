@php
$siteSetting =  siteSettingData();
@endphp
<div class="sidebar-wrapper" data-simplebar="init">
    <div class="simplebar-wrapper" style="margin: 0px;">
        <div class="simplebar-height-auto-observer-wrapper">
            <div class="simplebar-height-auto-observer"></div>
        </div>
        <div class="simplebar-mask">
            <div class="simplebar-offset" style="right: 0px; bottom: 0px;">
                <div class="simplebar-content-wrapper" style="height: 100%; overflow: hidden scroll;">
                    <div class="simplebar-content mm-active" style="padding: 0px;">
                        <div class="sidebar-header">
                            <div class="text-center">
                                @if ($siteSetting->logoImage)
                                <img src="{{ asset($siteSetting->logoImage->file) }}" class="logo-icon" alt="logo icon">
                                @else
                                <img src="{{ asset('assets/images/logo.png') }}" class="logo-icon" alt="logo icon">
                                @endif
                            </div>
                            <!--<div>-->
                            <!--    <h4 class="logo-text">{{$siteSetting->title}}</h4>-->
                            <!--</div>-->
                            <div class="toggle-icon ms-auto"><i class="bx bx-arrow-to-left"></i>
                            </div>
                        </div>
                        <ul class="metismenu mm-show" id="menu">
                            <li>
                                <a href="{{route('user.dashboard')}}">
                                    <div class="parent-icon"><i class="bx bx-home-circle"></i>
                                    </div>
                                    <div class="menu-title">Dashboard</div>
                                </a>
                            </li>
                              <li>
                                <a href="javascript:;" class="has-arrow">
                                    <div class="parent-icon"><i class="fas fa-tasks fs-5"></i>
                                    </div>
                                    <div class="menu-title"> Job Card </div>
                                </a>
                                <ul class="mm-collapse">
                                    <li> <a href="{{route('jobcard.productstock')}}"><i class="bx bx-radio-circle"></i>Jobs</a></li>
                                    {{-- <li> <a href="{{route('pending.jobcard.stock')}}"><i class="bx bx-radio-circle"></i>Pending Jobs</a></li> --}}
                                    <li> <a href="{{route('Intransit.jobcard.history')}}"><i class="bx bx-radio-circle"></i>In-Transit</a></li>
                                    <li> <a href="{{route('deliver.jobcard.history')}}"><i class="bx bx-radio-circle"></i>Deliver</a></li>
                                   
                                </ul>
                            </li>
                             <li>
                                <a href="{{route('complaint')}}">
                                    <div class="parent-icon"><i class="fadeIn animated bx bx-comment-detail"></i>
                                    </div>
                                    <div class="menu-title">Complaints</div>
                                </a>
                            </li>
                            
                             <li>
                                <a href="{{route('jobcard.productstock.history')}}">
                                    <div class="parent-icon"><i class="fadeIn animated bx bx-comment-detail"></i>
                                    </div>
                                    <div class="menu-title">Stocks</div>
                                </a>
                            </li>
                            
                             <li>
                                <a href="{{route('resetpassword')}}">
                                    <div class="parent-icon"><i class="lni lni-lock-alt"></i>
                                    </div>
                                    <div class="menu-title">Change Password</div>
                                </a>
                            </li>
                             <li class="d-none">
                                <a href="{{route('setting')}}">
                                    <div class="parent-icon"><i class="bx bx-cog "></i>
                                    </div>
                                    <div class="menu-title">Setting</div>
                                </a>
                            </li>
                     
                        
                         
                          
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="simplebar-placeholder" style="width: auto; height: 1391px;"></div>
    </div>
    <div class="simplebar-track simplebar-horizontal" style="visibility: hidden;">
        <div class="simplebar-scrollbar simplebar-visible" style="width: 0px; display: none;"></div>
    </div>
    <div class="simplebar-track simplebar-vertical" style="visibility: visible;">
        <div class="simplebar-scrollbar simplebar-visible"
            style="height: 78px; transform: translate3d(0px, 0px, 0px); display: block;"></div>
    </div>
</div>
