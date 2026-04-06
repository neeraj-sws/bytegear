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
                                <a href="{{route('admin.dashboard')}}" >
                                    <div class="parent-icon"><i class="bx bx-home-circle"></i>
                                    </div>
                                    <div class="menu-title">Dashboard</div>
                                </a>
                            </li>
                            <li class="d-none">
                                <a href="javascript:;" class="has-arrow" aria-expanded="false">
                                    <div class="parent-icon"><i class="bx bx-cart"></i>
                                    </div>
                                    <div class="menu-title">Product</div>
                                </a>
                                <ul class="mm-collapse" >
                                    <li> <a href="{{route('admin.product.category')}}"><i class="bx bx-radio-circle"></i>Product Categories</a>
                                    </li>
                                    <li> <a href="{{route('admin.product')}}"><i class="bx bx-radio-circle"></i>Products</a>
                                    </li>
                                    <li> <a href="{{route('admin.product.serial')}}"><i class="bx bx-radio-circle"></i>Product Serial</a>
                                    </li>
                                </ul>
                            </li>
   <li>
                                <a href="{{route('admin.active.servicecenter')}}">
                                    <div class="parent-icon"><i class="bx bx-user-circle"></i>
                                    </div>
                                    <div class="menu-title"> Service Center </div>
                                </a>
                            </li>
                            <li class="d-none">
                                <a href="javascript:;" class="has-arrow">
                                    <div class="parent-icon"><i class="bx bx-user-circle"></i>
                                    </div>
                                    <div class="menu-title">Service Center </div>
                                </a>
                                <ul class="mm-collapse">
                                    <li> <a href="{{route('admin.servicecenter')}}"><i class="bx bx-radio-circle"></i>Service Center</a></li>
                                    <li> <a href="{{route('admin.inactive.servicecenter')}}"><i class="bx bx-radio-circle"></i>In-Active Service Center</a></li>
                                    <li> <a href="{{route('admin.active.servicecenter')}}"><i class="bx bx-radio-circle"></i> Actice Service Center</a></li>
                                    
                                </ul>
                            </li>
                              <li>
                                <a href="{{route('admin.suppliers')}}">
                                    <div class="parent-icon"><i class="fa-solid fa-users"></i>
                                    </div>
                                    <div class="menu-title"> Suppliers </div>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('admin.customer')}}">
                                    <div class="parent-icon"><i class="fa-solid fa-users"></i>
                                    </div>
                                    <div class="menu-title"> Customers </div>
                                </a>
                            </li>
                            
                              <li>
                                <a href="javascript:;" class="has-arrow">
                                    <div class="parent-icon"><i class="fas fa-tasks fs-5"></i>
                                    </div>
                                    <div class="menu-title"> Job Cards </div>
                                </a>
                                <ul class="mm-collapse">
                                    <li> <a href="{{route('admin.jobcard.productstock')}}"><i class="bx bx-radio-circle"></i>Jobs</a></li>
                                    <li> <a href="{{route('admin.Intransit.jobcard.history')}}"><i class="bx bx-radio-circle"></i>In-Transit</a></li>
                                    <li> <a href="{{route('admin.deliver.jobcard.history')}}"><i class="bx bx-radio-circle"></i>Deliver</a></li>
                                    {{-- <li> <a href="{{route('admin.pending.jobcard.stock')}}"><i class="bx bx-radio-circle"></i>Pending Jobs</a></li> --}}
                                 {{-- <li> <a href="{{route('admin.jobcard.productstock.history')}}"><i class="bx bx-radio-circle"></i>Stock History</a></li> --}}
                                    <!--<li> <a href="{{route('admin.all.jobcard.history')}}"><i class="bx bx-radio-circle"></i> All Stock History</a></li>-->
                                  
                                </ul>
                            </li>

                            <li class="d-none">
                                <a href="javascript:;" class="has-arrow">
                                    <div class="parent-icon"><i class="bx bx-support"></i>
                                    </div>
                                    <div class="menu-title"> Complaint </div>
                                </a>
                                <ul class="mm-collapse">
                                    <li> <a href="{{route('admin.complaints')}}"><i class="bx bx-radio-circle"></i>Complaint</a></li>
                                    <li> <a href="{{route('admin.td-doa.complaints')}}"><i class="bx bx-radio-circle"></i> TD/DOA  Complaint </a></li>
                                </ul>
                            </li>
                            
                            <li>
                                <a href="{{route('admin.complaints')}}">
                                    <div class="parent-icon"><i class="bx bx-support"></i>
                                    </div>
                                    <div class="menu-title"> Complaint </div>
                                </a>
                            </li>
                            
                             <li>
                                <a href="{{route('admin.all.jobcard.history')}}">
                                    <div class="parent-icon"><i class="fadeIn animated bx bx-box"></i>
                                    </div>
                                    <div class="menu-title"> Stocks </div>
                                </a>
                            </li>
                            
                             <li>
                                <a href="{{route('admin.all.jobcard.supplier.history')}}">
                                    <div class="parent-icon"><i class="fadeIn animated bx bx-box"></i>
                                    </div>
                                    <div class="menu-title"> Supplier Stocks </div>
                                </a>
                            </li>
                         
                            <li>
                                <a href="javascript:;" class="has-arrow d-none">
                                    <div class="parent-icon"><i class="fadeIn animated bx bx-box"></i>
                                    </div>
                                    <div class="menu-title"> Stock </div>
                                </a>
                                <ul class="mm-collapse">
                                    <li> <a href="{{route('admin.stockhistory')}}"><i class="bx bx-radio-circle"></i>Stock History</a></li>
                                    <li> <a href="{{route('admin.servicecenter.stockhistory')}}"><i class="bx bx-radio-circle"></i> Service Center Stock History </a></li>
                                    <li> <a href="{{route('admin.stock')}}"><i class="bx bx-radio-circle"></i> Stock Report</a></li>
                                    <li> <a href="{{route('admin.productstock')}}"><i class="bx bx-radio-circle"></i> Stock Send to SC </a></li>
                                    <li> <a href="{{route('admin.good.productstock')}}"><i class="bx bx-radio-circle"></i> Good Product Stock </a></li>
                                    <li> <a href="{{route('admin.defective.productstock')}}"><i class="bx bx-radio-circle"></i> Defective Product Stock </a></li>
                                </ul>
                            </li>


                            <li class="d-none">
                                <a href="{{route('admin.currier')}}">
                                    <div class="parent-icon"><i class="lni lni-delivery"></i>
                                    </div>
                                    <div class="menu-title"> Courier </div>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.block-serial-number') }}">
                                    <div class="parent-icon"><i class="bx bx-barcode"></i></div>
                                    <div class="menu-title">Block Serial Number</div>
                                </a>
                            </li>
                         
                        
                            <li>
                                <a href="{{route('admin.resetpassword')}}">
                                    <div class="parent-icon"><i class="lni lni-lock-alt"></i>
                                    </div>
                                    <div class="menu-title"> Change Password</div>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('admin.setting')}}">
                                    <div class="parent-icon"><i class="bx bx-cog "></i>
                                    </div>
                                    <div class="menu-title"> Setting</div>
                                </a>
                            </li>
                              <li>
                             <a href="{{route('admin.logout')}}" >
                                    <div class="parent-icon"><i
                                        class="bx bx-log-out-circle"></i>
                                    </div>
                                    <div class="menu-title">Logout</div>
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
