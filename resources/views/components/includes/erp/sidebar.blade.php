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
                                <a href="{{route('erp.dashboard')}}" >
                                    <div class="parent-icon"><i class="bx bx-home-circle"></i>
                                    </div>
                                    <div class="menu-title">Dashboard</div>
                                </a>
                            </li>
                            @if(getRoleAccessRoute(['route' => 'erp.orders.list']))
                            <li>
                                <a href="{{route('erp.orders')}}">
                                    <div class="parent-icon"><i class="bx bx-shopping-bag"></i>
                                    </div>
                                    <div class="menu-title"> Orders </div>
                                </a>
                            </li>
                            @endif
                            @if(getRoleAccessRoute(['route' => 'erp.primary_order.list']))
                            <li>
                                <a href="{{route('erp.primary_order')}}">
                                    <div class="parent-icon"><i class="bx bx-package"></i>
                                    </div>
                                    <div class="menu-title"> Primary Orders </div>
                                </a>
                            </li>
                            @endif
                            
                             @if(getRoleAccessRoute(['route' => 'erp.distributor.list']))
                            <li>
                                <a href="{{route('erp.distributor')}}">
                                    <div class="parent-icon"><i class="bx bx-store-alt"></i>
                                    </div>
                                    <div class="menu-title"> Distributors </div>
                                </a>
                            </li>
                            @endif
                             @if(getRoleAccessRoute(['route' => 'erp.sales_person.list']))
                            <li>
                                <a href="{{route('erp.sales_person')}}">
                                    <div class="parent-icon"><i class="bx bx-user-circle"></i>
                                    </div>
                                    <div class="menu-title"> Sales Persons </div>
                                </a>
                            </li>
                           @endif
                           
                             @if(getRoleAccessRoute(['route' => 'erp.reports.list']))
                            <li>
                                <a href="{{route('erp.reports')}}">
                                    <div class="parent-icon"><i class="bx bx-chart"></i>
                                    </div>
                                    <div class="menu-title"> Reports </div>
                                </a>
                            </li>
                            @endif
                           
                            @if(getRoleAccessRoute(['route' => 'erp.sales_target.list']))
                            <li>
                                <a href="{{route('erp.sales_target')}}">
                                    <div class="parent-icon"><i class="bx bx-package"></i>
                                    </div>
                                    <div class="menu-title"> Sales Target </div>
                                </a>
                            </li>
                            @endif
                           
                            @if(getRoleAccessRoute(['route' => 'erp.receipt.list']))
                            <li>
                                <a href="{{route('erp.receipt')}}" >
                                    <div class="parent-icon"><i class="bx bx-receipt"></i>
                                    </div>
                                    <div class="menu-title">Receipts</div>
                                </a>
                            </li>
                             @endif
                              @if(getRoleAccessRoute(['route' => 'erp.product_categories.list']))
                            <li>
                                <a href="{{route('erp.product.category')}}" >
                                    <div class="parent-icon"><i class="bx bx-category"></i>
                                    </div>
                                    <div class="menu-title">Product Categories</div>
                                </a>
                            </li>
                            @endif
                            @if(getRoleAccessRoute(['route' => 'erp.product.list']))
                            <li>
                                <a href="{{route('erp.product')}}" >
                                    <div class="parent-icon"><i class="bx bx-box"></i>
                                    </div>
                                    <div class="menu-title">Products</div>
                                </a>
                            </li>
                            @endif
                            @if(getRoleAccessRoute(['route' => 'erp.customer.list']))
                            <li>
                                <a href="{{route('erp.customer')}}" >
                                    <div class="parent-icon"><i class="bx bx-user"></i>
                                    </div>
                                    <div class="menu-title">Customers</div>
                                </a>
                            </li>
                            @endif
                            @if(getRoleAccessRoute(['route' => 'erp.schemes.list']))
                            <li>
                                <a href="{{route('erp.schemes')}}" >
                                    <div class="parent-icon"><i class="bx bx-gift"></i>
                                    </div>
                                    <div class="menu-title">Schemes</div>
                                </a>
                            </li>
                            @endif
                            @if(getRoleAccessRoute(['route' => 'erp.state.list']) || getRoleAccessRoute(['route' => 'erp.zone.list']) || getRoleAccessRoute(['route' => 'erp.zonecity.list']))
                            <li>
                                <a href="javascript:;" class="has-arrow">
                                    <div class="parent-icon"><i class="fadeIn animated bx bx-map-pin"></i>
                                    </div>
                                    <div class="menu-title">Location</div>
                                </a>
                            <ul class="mm-collapse">
                                <li> <a href="{{route('erp.state')}}"><i class="bx bx-map"></i>State</a></li>
                                <li> <a href="{{route('erp.city')}}"><i class="bx bx-map"></i>City</a></li>
                                <li> <a href="{{route('erp.zone')}}"><i class="bx bx-grid-alt"></i>Zone</a></li>
                                <li> <a href="{{route('erp.zonecity')}}"><i class="bx bx-buildings"></i>Zone City</a></li>
                                
                            </ul>
                            </li>
                            @endif
                            @if(getRoleAccessRoute(['route' => 'erp.campion_party.list']) || getRoleAccessRoute(['route' => 'erp.campion.list']) || getRoleAccessRoute(['route' => 'erp.import_log.list']))
                            <li>
                                <a href="javascript:;" class="has-arrow">
                                    <div class="parent-icon"><i class="fadeIn animated bx bx-map-pin"></i>
                                    </div>
                                    <div class="menu-title">Outstanding</div>
                                </a>
                            <ul class="mm-collapse">
                                <li> <a href="{{route('erp.campion_party')}}"><i class="bx bx-map"></i>Campion Party</a></li>
                                <li> <a href="{{route('erp.campion')}}"><i class="bx bx-grid-alt"></i>Campion</a></li>
                                <li> <a href="{{route('erp.import_log')}}"><i class="bx bx-buildings"></i>Import Log</a></li>
                                
                            </ul>
                            </li>
                            @endif
                            @if(getRoleAccessRoute(['route' => 'erp.edncategory.list']))
                            <li>
                                <a href="{{route('erp.edncategory')}}" >
                                    <div class="parent-icon"><i class="bx bx-envelope"></i>
                                    </div>
                                    <div class="menu-title"> Edm Categories </div>
                                </a>
                            </li>
                            @endif
                             @if(getRoleAccessRoute(['route' => 'erp.edm.list']))
                            <li>
                                <a href="{{route('erp.edm')}}">
                                    <div class="parent-icon"><i class="bx bx-folder"></i>
                                    </div>
                                    <div class="menu-title"> Edms </div>
                                </a>
                            </li>
                            @endif
                           
                           {{-- @if(getRoleAccessRoute(['route' => 'erp.courier.list']))
                            <li>
                                <a href="{{route('erp.courier')}}">
                                    <div class="parent-icon"><i class="bx bx-user-check"></i>
                                    </div>
                                    <div class="menu-title">  Courier </div>
                                </a>
                            </li>
                            @endif --}}
                          {{--  @if(getRoleAccessRoute(['route' => 'erp.complaint.list']))
                            <li>
                                <a href="{{route('erp.complaint')}}">
                                    <div class="parent-icon"><i class="bx bx-user-check"></i>
                                    </div>
                                    <div class="menu-title">Complaint </div>
                                </a>
                            </li>
                            @endif --}}
                            @if(getRoleAccessRoute(['route' => 'erp.claim.list']))
                            <li>
                                <a href="{{route('erp.claim')}}">
                                    <div class="parent-icon"><i class="bx bx-clipboard"></i>
                                    </div>
                                    <div class="menu-title">  Claims </div>
                                </a>
                            </li>
                            @endif
                            @if(getRoleAccessRoute(['route' => 'erp.claim_user.list']))
                            <li>
                                <a href="{{route('erp.claim_user')}}">
                                    <div class="parent-icon"><i class="bx bx-user-check"></i>
                                    </div>
                                    <div class="menu-title">  Claim Users </div>
                                </a>
                            </li>
                            @endif
                            @if(getRoleAccessRoute(['route' => 'erp.holiday.list']))
                            <li>
                                <a href="{{route('erp.holiday')}}">
                                    <div class="parent-icon"><i class="bx bx-clipboard"></i>
                                    </div>
                                    <div class="menu-title"> Holiday </div>
                                </a>
                            </li>
                             @endif
                           
                            
                             @if(getRoleAccessRoute(['route' => 'erp.role.list']))
                            <li>
                                <a href="{{route('erp.role')}}" >
                                    <div class="parent-icon"><i class="bx bx-home-circle"></i>
                                    </div>
                                    <div class="menu-title">Roles</div>
                                </a>
                            </li>
                            @endif
                            @if(getRoleAccessRoute(['route' => 'erp.staff.list']))
                            <li>
                                <a href="{{route('erp.staff')}}" >
                                    <div class="parent-icon"><i class="bx bx-home-circle"></i>
                                    </div>
                                    <div class="menu-title">Staff</div>
                                </a>
                            </li>
                            @endif
                          
                            <li>
                                <a href="javascript:;" class="has-arrow">
                                    <div class="parent-icon"><i class="fas fa-tasks fs-5"></i>
                                    </div>
                                    <div class="menu-title"> Job Card </div>
                                </a>
                                <ul class="mm-collapse">
                                    <li> <a href="{{route('erp.job_card')}}"><i class="bx bx-radio-circle"></i>Jobs</a></li>
                                    {{-- <li> <a href="{{route('erp.pending.jobcard.stock')}}"><i class="bx bx-radio-circle"></i>Pending Jobs</a></li> --}}
                                     <li> <a href="{{route('erp.Intransit.jobcard.history')}}"><i class="bx bx-radio-circle"></i>In-Transit</a></li>
                                    <li> <a href="{{route('erp.deliver.jobcard.history')}}"><i class="bx bx-radio-circle"></i>Deliver</a></li>
                                    <!--<li> <a href="{{route('erp.jobcard.history')}}"><i class="bx bx-radio-circle"></i>Stock History</a></li>-->
                                    {{-- <li> <a href="{{route('erp.all.jobcard.history')}}"><i class="bx bx-radio-circle"></i>All Job Card Stock History</a></li> --}}
                                  
                                </ul>
                            </li>
                             <li>
                                <a href="{{route('erp.jobcard.history')}}">
                                    <div class="parent-icon"><i class="fadeIn animated bx bx-box"></i>
                                    </div>
                                    <div class="menu-title"> Stocks </div>
                                </a>
                            </li>
                            <li>
                                <a href="{{route('erp.resetpassword')}}">
                                    <div class="parent-icon"><i class="lni lni-lock-alt"></i>
                                    </div>
                                    <div class="menu-title"> Change Password </div>
                                </a>
                            </li>
                            <li>
                               <a href="{{ route('erp.adminList') }}">
                                   <div class="parent-icon"><i class="bx bx-user"></i>
                                   </div>
                                   <div class="menu-title"> Admin </div>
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
