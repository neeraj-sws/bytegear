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
                            <div>
                                <img src="{{ asset('assets/images/logo.png') }}" class="logo-icon" alt="logo icon">
                            </div>
                            <div>
                                <h4 class="logo-text">Admin ARMS</h4>
                            </div>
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

                            <li>
                                <a href="{{route('admin.product.category')}}" >
                                    <div class="parent-icon"><i class="bx bx-category"></i>
                                    </div>
                                    <div class="menu-title">Product Categories</div>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('admin.product')}}" >
                                    <div class="parent-icon"><i class="bx bx-box"></i>
                                    </div>
                                    <div class="menu-title">Products</div>
                                </a>
                            </li>

                            <li>
                                <a href="javascript:;" class="has-arrow">
                                    <div class="parent-icon"><i class="fadeIn animated bx bx-map-pin"></i>
                                    </div>
                                    <div class="menu-title">Service Center </div>
                                </a>
                            <ul class="mm-collapse">
                                <li> <a href="{{route('admin.servicecenter')}}"><i class="bx bx-map"></i>Service Center</a></li>
                                <li> <a href="{{route('admin.inactive.servicecenter')}}"><i class="bx bx-map"></i>In-Actice Service Center</a></li>
                                <li> <a href="{{route('admin.active.servicecenter')}}"><i class="bx bx-map"></i> Actice Service Center</a></li>
                                
                            </ul>
                            </li>
                            <li>
                                <a href="{{route('admin.complaints')}}">
                                    <div class="parent-icon"><i class="bx bx-clipboard"></i>
                                    </div>
                                    <div class="menu-title"> Complaint </div>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('admin.product.serial')}}">
                                    <div class="parent-icon"><i class="bx bx-clipboard"></i>
                                    </div>
                                    <div class="menu-title"> Product Serial </div>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('admin.currier')}}">
                                    <div class="parent-icon"><i class="bx bx-clipboard"></i>
                                    </div>
                                    <div class="menu-title"> Courier </div>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('admin.td-doa.complaints')}}">
                                    <div class="parent-icon"><i class="bx bx-clipboard"></i>
                                    </div>
                                    <div class="menu-title"> TD/DOA  Complaint</div>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('admin.stockhistory')}}">
                                    <div class="parent-icon"><i class="bx bx-clipboard"></i>
                                    </div>
                                    <div class="menu-title"> Stock History</div>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('admin.servicecenter.stockhistory')}}">
                                    <div class="parent-icon"><i class="bx bx-clipboard"></i>
                                    </div>
                                    <div class="menu-title"> Service Center Stock History</div>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('admin.stock')}}">
                                    <div class="parent-icon"><i class="bx bx-clipboard"></i>
                                    </div>
                                    <div class="menu-title">Stock Report</div>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('admin.productstock')}}">
                                    <div class="parent-icon"><i class="bx bx-clipboard"></i>
                                    </div>
                                    <div class="menu-title">Stock Send to SC</div>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('admin.good.productstock')}}">
                                    <div class="parent-icon"><i class="bx bx-clipboard"></i>
                                    </div>
                                    <div class="menu-title">Good Product Stock</div>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('admin.defective.productstock')}}">
                                    <div class="parent-icon"><i class="bx bx-clipboard"></i>
                                    </div>
                                    <div class="menu-title">Defective Product Stock</div>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('admin.resetpassword')}}">
                                    <div class="parent-icon"><i class="bx bx-refresh"></i>
                                    </div>
                                    <div class="menu-title"> Reset Password </div>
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
