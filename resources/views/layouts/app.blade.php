<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('sedu/images/favicon.ico') }}">

    <title>Koperasi - @yield('title', 'Dashboard')</title>

    <!-- Vendors Style-->
    <link rel="stylesheet" href="{{ asset('sedu/css/vendors_css.css') }}">
    
    <!-- Icon Fonts CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/MaterialDesign-Webfont/5.9.55/css/materialdesignicons.min.css">


    <!-- Style-->
    <link rel="stylesheet" href="{{ asset('sedu/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('sedu/css/skin_color.css') }}">

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- Vite (Only JS to avoid Tailwind conflicts with template CSS) -->
    @vite(['resources/js/app.js'])

    @stack('styles')
</head>

<body class="hold-transition light-skin sidebar-mini theme-primary fixed">

<div class="wrapper">
    <div id="loader"></div>

    <!-- Header -->
    <header class="main-header">
        <div class="d-flex align-items-center logo-box justify-content-start">
            <a href="#" class="waves-effect waves-light nav-link d-none d-md-inline-block mx-10 push-btn bg-transparent" data-toggle="push-menu" role="button">
                <span class="icon-Align-left"><span class="path1"></span><span class="path2"></span><span class="path3"></span></span>
            </a>
            <!-- Logo -->
            <a href="{{ route('dashboard') }}" class="logo">
                <div class="logo-lg">
                    <span class="light-logo"><b class="text-primary fs-20">📦 Koperasi</b></span>
                    <span class="dark-logo"><b class="text-white fs-20">📦 Koperasi</b></span>
                </div>
            </a>
        </div>
        <!-- Header Navbar -->
        <nav class="navbar navbar-static-top">
            <div class="app-menu">
                <ul class="header-megamenu nav">
                    <li class="btn-group nav-item d-md-none">
                        <a href="#" class="waves-effect waves-light nav-link push-btn" data-toggle="push-menu" role="button">
                            <span class="icon-Align-left"><span class="path1"></span><span class="path2"></span><span class="path3"></span></span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="navbar-custom-menu r-side">
                <ul class="nav navbar-nav">
                    <li class="btn-group nav-item d-lg-inline-flex d-none">
                        <a href="#" data-provide="fullscreen" class="waves-effect waves-light nav-link full-screen" title="Full Screen">
                            <i class="icon-Expand-arrows"><span class="path1"></span><span class="path2"></span></i>
                        </a>
                    </li>

                    <!-- User Account-->
                    <li class="dropdown user user-menu">
                        <a href="#" class="waves-effect waves-light dropdown-toggle" data-bs-toggle="dropdown" title="User">
                            <i class="icon-User"><span class="path1"></span><span class="path2"></span></i>
                        </a>
                        <ul class="dropdown-menu animated flipInX">
                            <li class="user-body">
                                <div class="p-15 text-center">
                                    <h5 class="mb-0">{{ Auth::user()->username }}</h5>
                                    <p class="text-muted mb-0">{{ Auth::user()->email }}</p>
                                    <span class="badge badge-primary">{{ ucfirst(Auth::user()->user_access) }}</span>
                                </div>
                                <div class="dropdown-divider"></div>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="ti-lock me-2"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <!-- Sidebar -->
    <aside class="main-sidebar">
        <section class="sidebar position-relative">
            <div class="multinav">
                <div class="multinav-scroll" style="height: 100%;">
                    <ul class="sidebar-menu" data-widget="tree">
                        <li class="header">MENU UTAMA</li>

                        <li class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <a href="{{ route('dashboard') }}">
                                <i class="icon-Layout-4-blocks"><span class="path1"></span><span class="path2"></span></i>
                                <span>Dashboard</span>
                            </a>
                        </li>

                        <li class="{{ request()->routeIs('barang.*') ? 'active' : '' }}">
                            <a href="{{ route('barang.index') }}">
                                <i class="icon-Cart"><span class="path1"></span><span class="path2"></span></i>
                                <span>Data Barang</span>
                            </a>
                        </li>

                        <li class="{{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
                            <a href="{{ route('transaksi.index') }}">
                                <i class="icon-File"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                                <span>Transaksi Keluar</span>
                            </a>
                        </li>

                        <li class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                            <a href="{{ route('laporan.index') }}">
                                <i class="icon-Chart-pie"><span class="path1"></span><span class="path2"></span></i>
                                <span>Laporan & Grafik</span>
                            </a>
                        </li>

                        <li class="header">ADMINISTRASI</li>

                        <li class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                            <a href="{{ route('users.index') }}">
                                <i class="icon-User"><span class="path1"></span><span class="path2"></span></i>
                                <span>Manajemen User</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </section>
        <div class="sidebar-footer">
            <a href="javascript:void(0)" class="link" data-bs-toggle="tooltip" title="Settings"><span class="icon-Settings-2"></span></a>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="link border-0 bg-transparent" data-bs-toggle="tooltip" title="Logout">
                    <span class="icon-Lock-overturning"><span class="path1"></span><span class="path2"></span></span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <div class="container-full">
            <!-- Content Header -->
            <div class="content-header">
                <div class="d-flex align-items-center">
                    <div class="me-auto">
                        <h3 class="page-title">@yield('title', 'Dashboard')</h3>
                        <div class="d-inline-block align-items-center">
                            <nav>
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="mdi mdi-home-outline"></i></a></li>
                                    @yield('breadcrumb')
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main content -->
            <section class="content">
                @yield('content')
            </section>
        </div>
    </div>

    <!-- Footer -->
    <footer class="main-footer">
        &copy; {{ date('Y') }} <a href="#">Koperasi Management System</a>. All Rights Reserved.
    </footer>
</div>

<!-- Vendor JS -->
<script src="{{ asset('sedu/vendor_components/jquery-3.3.1/jquery-3.3.1.js') }}"></script>
<script src="{{ asset('sedu/js/vendors.min.js') }}"></script>
<script src="{{ asset('sedu/vendor_components/jquery-slimscroll/jquery.slimscroll.min.js') }}"></script>
<script src="https://unpkg.com/feather-icons"></script>
<script src="{{ asset('sedu/js/pages/chat-popup.js') }}"></script>
<script src="{{ asset('sedu/js/template.js') }}"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>

<!-- SweetAlert2 Flash Messages -->
<script>
    @if(session('swal_success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session("swal_success") }}',
            timer: 3000,
            showConfirmButton: false
        });
    @endif

    @if(session('swal_error'))
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '{{ session("swal_error") }}',
        });
    @endif
</script>

@stack('scripts')

</body>
</html>
