<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('admin/assets/images/favicon.png') }}">
    <title>@yield('title', 'GadgetGrid Admin')</title>

    <link href="{{ asset('admin/assets/node_modules/morrisjs/morris.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/assets/node_modules/toast-master/css/jquery.toast.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/assets/node_modules/dropify/dist/css/dropify.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/dist/css/style.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/dist/css/pages/dashboard1.css') }}" rel="stylesheet">
    @stack('styles')
</head>

<body class="skin-blue fixed-layout">

    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">GadgetGrid Admin</p>
        </div>
    </div>

    <div id="main-wrapper">

        <header class="topbar">
            <nav class="navbar top-navbar navbar-expand-md navbar-dark">
                <div class="navbar-header">
                    <a class="navbar-brand" href="{{ route('dashboard') }}">
                        <b>
                            <img src="{{ asset('admin/assets/images/logo-icon.png') }}" alt="homepage" class="dark-logo">
                            <img src="{{ asset('admin/assets/images/logo-light-icon.png') }}" alt="homepage" class="light-logo">
                        </b>
                        <span>
                            <img src="{{ asset('admin/assets/images/logo-text.png') }}" alt="homepage" class="dark-logo">
                            <img src="{{ asset('admin/assets/images/logo-light-text.png') }}" alt="homepage" class="light-logo">
                        </span>
                    </a>
                </div>

                <div class="navbar-collapse">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item"><a class="nav-link nav-toggler d-block d-md-none waves-effect waves-dark" href="javascript:void(0)"><i class="ti-menu"></i></a></li>
                        <li class="nav-item"><a class="nav-link sidebartoggler d-none d-lg-block d-md-block waves-effect waves-dark" href="javascript:void(0)"><i class="icon-menu"></i></a></li>
                        <li class="nav-item">
                            <form class="app-search d-none d-md-block d-lg-block">
                                <input type="text" class="form-control" placeholder="Search & enter">
                            </form>
                        </li>
                    </ul>

                    <ul class="navbar-nav my-lg-0">
                        <li class="nav-item dropdown u-pro">
                            <a class="nav-link dropdown-toggle waves-effect waves-dark profile-pic" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <img src="{{ asset('admin/assets/images/users/1.jpg') }}" alt="user">
                                <span class="hidden-md-down">{{ auth()->user()->name }} &nbsp;<i class="fa fa-angle-down"></i></span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end animated flipInY">
                                <a href="{{ route('profile.edit') }}" class="dropdown-item"><i class="ti-user"></i> My Profile</a>
                                <div class="dropdown-divider"></div>
                                <a href="javascript:void(0)" class="dropdown-item" onclick="document.getElementById('LogoutForm').submit();"><i class="fa fa-power-off"></i> Logout</a>
                                <form action="{{ route('logout') }}" method="POST" id="LogoutForm">
                                    @csrf
                                </form>
                            </div>
                        </li>
                        <li class="nav-item right-side-toggle"><a class="nav-link waves-effect waves-light" href="javascript:void(0)"><i class="ti-settings"></i></a></li>
                    </ul>
                </div>
            </nav>
        </header>

        <aside class="left-sidebar">
            <div class="scroll-sidebar">
                <nav class="sidebar-nav">
                    <ul id="sidebarnav">
                        <li>
                            <a class="waves-effect waves-dark" href="{{ route('dashboard') }}" aria-expanded="false"><i class="icon-speedometer"></i><span class="hide-menu">Dashboard</span></a>
                        </li>
                        <li>
                            <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-layout-grid2"></i><span class="hide-menu">Category</span></a>
                            <ul aria-expanded="false" class="collapse">
                                <li><a href="{{ route('category.index') }}">Add Category</a></li>
                                <li><a href="{{ route('category.manage') }}">Manage Categories</a></li>
                            </ul>
                        </li>

                        @foreach ([
                            ['Sub Category', 'ti-email', ['Add Sub Category', 'Manage Sub Categories']],
                            ['Brands', 'ti-palette', ['Add Brand', 'Manage Brands']],
                            ['Units', 'ti-layout-media-right-alt', ['Add Unit', 'Manage Units']],
                            ['Colors', 'ti-layout-accordion-merged', ['Add Color', 'Manage Colors']],
                            ['Sizes', 'ti-settings', ['Add Size', 'Manage Sizes']],
                            ['Products', 'ti-gallery', ['Add Product', 'Manage Products']],
                            ['Orders', 'ti-files', ['Manage Orders']],
                            ['Customers', 'ti-pie-chart', ['Manage Customers']],
                            ['User Management', 'ti-light-bulb', ['Add User', 'Manage Users']],
                            ['Coupons', 'ti-location-pin', ['Add Coupons', 'Manage Coupons']],
                            ['Settings', 'ti-align-left', ['Company Settings', 'Tax Settings', 'Shipping Settings']],
                        ] as [$title, $icon, $links])
                            <li>
                                <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="{{ $icon }}"></i><span class="hide-menu">{{ $title }}</span></a>
                                <ul aria-expanded="false" class="collapse">
                                    @foreach ($links as $link)
                                        <li><a href="javascript:void(0)">{{ $link }}</a></li>
                                    @endforeach
                                </ul>
                            </li>
                        @endforeach
                    </ul>
                </nav>
            </div>
        </aside>

        <div class="page-wrapper">
            <div class="container-fluid">
                @yield('body')
            </div>
        </div>

        <footer class="footer">
            © {{ date('Y') }} Developed by Shamim Ahmed Shuvo &amp; Designed by WrapPixel
        </footer>
    </div>

    <script src="{{ asset('admin/assets/node_modules/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('admin/assets/node_modules/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('admin/dist/js/perfect-scrollbar.jquery.min.js') }}"></script>
    <script src="{{ asset('admin/dist/js/waves.js') }}"></script>
    <script src="{{ asset('admin/dist/js/sidebarmenu.js') }}"></script>
    <script src="{{ asset('admin/dist/js/custom.min.js') }}"></script>
    <script src="{{ asset('admin/assets/node_modules/toast-master/js/jquery.toast.js') }}"></script>
    <script src="{{ asset('admin/assets/node_modules/dropify/dist/js/dropify.min.js') }}"></script>
    <script>
        $(function () {
            if ($.fn.dropify) {
                $('.dropify').dropify();
            }
        });
    </script>

    @if (request()->routeIs('dashboard'))
        <script src="{{ asset('admin/assets/node_modules/raphael/raphael-min.js') }}"></script>
        <script src="{{ asset('admin/assets/node_modules/morrisjs/morris.min.js') }}"></script>
        <script src="{{ asset('admin/assets/node_modules/jquery-sparkline/jquery.sparkline.min.js') }}"></script>
        <script src="{{ asset('admin/dist/js/dashboard1.js') }}"></script>
    @endif

    @stack('scripts')
</body>
</html>