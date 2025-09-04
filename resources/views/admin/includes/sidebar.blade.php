<!-- SIDEBAR -->

<aside class="app-sidebar sticky" id="sidebar">

    <!-- Start::main-sidebar-header -->
    <div class="main-sidebar-header">
        {{-- <a href="index.html" class="header-logo">
            <img src="{{ asset('build/assets/images/brand-logos/desktop-logo.png') }}" alt="logo" class="desktop-logo"><h6 style="color: #fff">Property-RBS</h6>
        </a> --}}

    </div>
    <!-- End::main-sidebar-header -->

    <!-- Start::main-sidebar -->
    <div class="main-sidebar" id="sidebar-scroll">

        <!-- Start::nav -->
        <nav class="main-menu-container nav nav-pills flex-column sub-open">
            <div class="slide-left" id="slide-left">
                <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24">
                    <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z"></path>
                </svg>
            </div>
            <ul class="main-menu">
                <!-- Start::slide__category -->
                <li class="slide__category"><span class="category-name">Main</span></li>
                <!-- End::slide__category -->

                <li class="slide has-sub">
                    <a href="{{ url('/') }}" class="side-menu__item">
                        <i class="bx bx-home side-menu__icon"></i>
                        <span class="side-menu__label">Dashboards</span>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0);">Dashboards</a>
                        </li>
                    </ul>
                </li>


                <!-- Start::slide__category -->
                <li class="slide__category"><span class="category-name">Pages</span></li>
                <!-- End::slide__category -->
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <i class="las la-user side-menu__icon"></i>
                        <span class="side-menu__label">Users</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0);">Users</a>
                        </li>
                        <li class="slide">
                            <a href="{{ route('broker.index') }}" class="side-menu__item">Brokers</a>
                        </li>
                        <li class="slide">
                            <a href="{{ route('customer.index') }}" class="side-menu__item">Customers</a>
                        </li>
                        <li class="slide">
                            <a href="{{ route('employee.index') }}" class="side-menu__item">Employees</a>
                        </li>
                    </ul>
                </li>
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <i class="las la-home side-menu__icon"></i>
                        <span class="side-menu__label">Properties</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0);">Properties</a>
                        </li>
                        <li class="slide">
                            <a href="{{ route('property.index') }}" class="side-menu__item">All Properties</a>
                        </li>
                        <li class="slide">
                            <a href="{{ route('property.index', ['status' => 1]) }}" class="side-menu__item d-flex align-items-center text-nowrap">
                                <span>Pending Properties</span>
                                @if($pendingCount > 0)
                                    <span class="badge badge-warning ms-2">{{ $pendingCount }}</span>
                                @endif
                            </a>
                        </li>
                        
                        
                        <li class="slide">
                            <a href="{{ route('property.index',['status'=>2]) }}" class="side-menu__item">Accepted Properties</a>
                        </li>
                        <li class="slide">
                            <a href="{{ route('property.index',['status'=>3]) }}" class="side-menu__item">Rejected Properties</a>
                        </li>

                    </ul>
                </li>
                <li class="slide">
                    <a href="{{ route('banner.index') }}" class="side-menu__item">
                        <i class="las la-image side-menu__icon"></i>
                        <span class="side-menu__label">Banners</span>
                    </a>
                </li>
                <li class="slide">
                    <a href="{{ route('city.index') }}" class="side-menu__item">
                        <i class="las la-map-marker side-menu__icon"></i>
                        <span class="side-menu__label">Cities</span>
                    </a>
                </li>
                <li class="slide">
                    <a href="{{ route('feature.index') }}" class="side-menu__item">
                        <i class="las la-star  side-menu__icon"></i>
                        <span class="side-menu__label">Features</span>
                    </a>
                </li>
                <li class="slide">
                    <a href="{{ route('category.index') }}" class="side-menu__item">
                        <i class="las la-th  side-menu__icon"></i>
                        <span class="side-menu__label">Categories</span>
                    </a>
                </li>
              
                <li class="slide">
                    <a href="{{ route('plan.index') }}" class="side-menu__item">
                        <i class="las la-shopping-cart  side-menu__icon"></i>
                        <span class="side-menu__label">Plans</span>
                    </a>
                </li>
                <li class="slide">
                    <a href="{{ route('subscription.index') }}" class="side-menu__item">
                        <i class="las la-list side-menu__icon"></i>
                        <span class="side-menu__label">Subscriptions</span>
                    </a>
                </li>
                <li class="slide">
                    <a href="{{ route('wallet.index') }}" class="side-menu__item">
                        <i class="las la-wallet side-menu__icon"></i>
                        <span class="side-menu__label">Wallets</span>
                    </a>
                </li>
                <li class="slide">
                    <a href="{{ route('notification.index') }}" class="side-menu__item">
                        <i class="las la-bell side-menu__icon"></i>
                        <span class="side-menu__label">Push Notifications</span>
                    </a>
                </li>
              
            </ul>
            <div class="slide-right" id="slide-right"><svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24"
                    height="24" viewBox="0 0 24 24">
                    <path d="M10.707 17.707 16.414 12l-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z"></path>
                </svg></div>
        </nav>
        <!-- End::nav -->

    </div>
    <!-- End::main-sidebar -->

</aside>
<!-- END SIDEBAR -->
