<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Admin Warung Nasi Uduk')</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- Google Web Fonts & Icon Font -->
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Bootstrap 5 & Template Admin CSS -->
    <link href="{{ asset('assets-admin/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets-admin/css/style.css') }}" rel="stylesheet">

    <style>
        :root {
            --primary: #1B4332;
            --secondary: #2D6A4F;
            --accent: #F59E0B;
        }
        body, .content {
            background-color: #F8FAF5 !important;
        }
        /* Toggler Icons */
        .sidebar-toggler i,
        .content .navbar .sidebar-toggler i {
            color: #1B4332 !important;
        }
        .sidebar-toggler:hover i,
        .content .navbar .sidebar-toggler:hover i {
            color: #D97706 !important;
        }
        /* Sidebar & Topbar Admin Hijau Daun Pisang Tua */
        .sidebar, .navbar {
            background-color: #1B4332 !important;
        }
        .sidebar .navbar {
            background-color: #1B4332 !important;
        }
        /* Logo, Nama Admin, & Link Atas */
        .sidebar .navbar-brand h3,
        .sidebar .navbar-brand i,
        .content .navbar .nav-link,
        .content .navbar .dropdown-toggle {
            color: #F59E0B !important;
        }
        .sidebar .ms-3 h6 {
            color: #FFFFFF !important;
        }
        .sidebar .ms-3 span {
            color: #B7E4C7 !important;
        }
        /* Menu Sidebar (Normal, Hover, & Active) */
        .sidebar .navbar .navbar-nav .nav-link {
            color: #F8FAF5 !important;
        }
        .sidebar .navbar .navbar-nav .nav-link i {
            background-color: #2D6A4F !important;
            color: #F59E0B !important;
        }
        .sidebar .navbar .navbar-nav .nav-link:hover,
        .sidebar .navbar .navbar-nav .nav-link.active {
            color: #F59E0B !important;
            background-color: #2D6A4F !important;
            border-color: #F59E0B !important;
        }
        .sidebar .navbar .navbar-nav .nav-link:hover i,
        .sidebar .navbar .navbar-nav .nav-link.active i {
            background-color: #F59E0B !important;
            color: #1B4332 !important;
        }
        /* Tombol Utama & Ikon Statistik */
        .btn-primary, .btn-dark {
            background-color: #1B4332 !important;
            border-color: #1B4332 !important;
            color: #FFFFFF !important;
            font-weight: 600;
        }
        .btn-primary:hover, .btn-dark:hover {
            background-color: #2D6A4F !important;
            border-color: #2D6A4F !important;
        }
        .text-primary, .text-success {
            color: #1B4332 !important;
        }
        .table-dark {
            --bs-table-bg: #1B4332 !important;
            --bs-table-border-color: #2D6A4F !important;
        }
    </style>
</head>
<body>
    <div class="container-xxl position-relative bg-white d-flex p-0">
        <!-- Sidebar Start -->
        <div class="sidebar pe-4 pb-3">
            <nav class="navbar bg-light navbar-light">
                <a href="{{ route('admin.dashboard') }}" class="navbar-brand mx-4 mb-3">
                    <h4 class="text-primary"><i class="fa fa-utensils me-2"></i>NASI UDUK</h4>
                </a>
                <div class="d-flex align-items-center ms-4 mb-4">
                    <div class="ms-3">
                        <h6 class="mb-0">{{ Auth::user()->name }}</h6>
                        <span>Administrator</span>
                    </div>
                </div>
                <div class="navbar-nav w-100">
                    <a href="{{ route('admin.dashboard') }}" class="nav-item nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fa fa-tachometer-alt me-2"></i>Dashboard
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="nav-item nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                        <i class="fa fa-tags me-2"></i>Kategori Menu
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="nav-item nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                        <i class="fa fa-hamburger me-2"></i>Menu Nasi Uduk
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="nav-item nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                        <i class="fa fa-shopping-bag me-2"></i>Data Penjualan
                    </a>
                    <a href="{{ route('profile.edit') }}" class="nav-item nav-link">
                        <i class="fa fa-user-cog me-2"></i>Profil Saya
                    </a>
                    <a href="{{ url('/') }}" class="nav-item nav-link text-success">
                        <i class="fa fa-globe me-2"></i>Lihat Web Depan
                    </a>
                </div>
            </nav>
        </div>
        <!-- Sidebar End -->

        <!-- Content Start -->
        <div class="content">
            <!-- Navbar Start -->
            <nav class="navbar navbar-expand bg-light navbar-light sticky-top px-4 py-0">
                <a href="#" class="sidebar-toggler flex-shrink-0"><i class="fa fa-bars"></i></a>
                <div class="navbar-nav align-items-center ms-auto">
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <span class="d-none d-lg-inline-flex">{{ Auth::user()->name }}</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end bg-light border-0 rounded-0 rounded-bottom m-0">
                            <a href="{{ route('profile.edit') }}" class="dropdown-item">Profil</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </nav>
            <!-- Navbar End -->

            <!-- Main Content -->
            <div class="container-fluid pt-4 px-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
        <!-- Content End -->
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets-admin/js/main.js') }}"></script>
    @stack('scripts')
</body>
</html>