<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Warung Nasi Uduk Ibu Dedeh')</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- Google Web Fonts & Icon Font -->
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Bootstrap 5 & Template User CSS -->
    <link href="{{ asset('assets-user/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets-user/css/style.css') }}" rel="stylesheet">

    <style>
        :root {
            --primary: #1B4332;   /* Hijau Daun Pisang Tua */
            --secondary: #2D6A4F; /* Hijau Pandan */
            --accent: #F59E0B;    /* Kuning Kunyit / Emas */
            --cream: #F8FAF5;     /* Krem Santan Hangat */
        }
        html {
            scroll-behavior: smooth;
        }
        body {
            background-color: #F8FAF5 !important;
        }
        /* Navbar & Hero Section Hijau Daun Pisang Tua */
        .bg-dark, .navbar-dark {
            background-color: #1B4332 !important;
        }
        /* Aksen Kuning Kunyit pada Logo & Judul Utama */
        .text-warning, .navbar-brand {
            color: #F59E0B !important;
        }
        /* Tombol Utama Kuning Kunyit */
        .btn-warning {
            background-color: #F59E0B !important;
            border-color: #F59E0B !important;
            color: #1B4332 !important;
            font-weight: 700;
        }
        .btn-warning:hover {
            background-color: #D97706 !important;
            border-color: #D97706 !important;
            color: #FFFFFF !important;
        }
        .btn-outline-warning {
            border-color: #F59E0B !important;
            color: #F59E0B !important;
        }
        .btn-outline-warning:hover {
            background-color: #F59E0B !important;
            color: #1B4332 !important;
        }
        /* Aksen Hijau Daun untuk Harga & Total */
        .text-success, .text-primary {
            color: #1B4332 !important;
        }
        .bg-success {
            background-color: #2D6A4F !important;
        }
        /* Header Tabel Hijau Daun Pisang */
        .table-dark {
            --bs-table-bg: #1B4332 !important;
            --bs-table-border-color: #2D6A4F !important;
        }
        /* Efek Zoom Halus pada Gambar Kartu Menu */
        .card {
            overflow: hidden;
        }
        .card-img-top {
            transition: transform 0.3s ease;
        }
        .card:hover .card-img-top {
            transform: scale(1.06);
        }
    </style>
</head>
<body>
    <div class="container-xxl bg-white p-0">
     <!-- Navbar Start -->
        <nav class="navbar navbar-expand-lg px-4 px-lg-5 py-3 shadow-sm" style="position: relative !important; background-color: #0F172B !important;">
            <a href="{{ url('/') }}" class="navbar-brand p-0">
                <h2 class="text-warning m-0"><i class="fa fa-utensils me-3"></i>Nasi Uduk Ibu Dedeh</h2>
            </a>
            <button class="navbar-toggler text-warning border-warning" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto py-0 pe-4">
                    <a href="{{ url('/#daftar-menu') }}" class="nav-item nav-link fw-semibold {{ request()->is('/') ? 'text-warning' : 'text-white' }}">Menu</a>
                    @auth
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="nav-item nav-link text-warning fw-semibold">Dashboard Admin</a>
                        @else
                            <a href="{{ route('orders.index') }}" class="nav-item nav-link fw-semibold {{ request()->routeIs('orders.*') ? 'text-warning' : 'text-white' }}">Pesanan Saya</a>
                        @endif
                        <a href="{{ route('profile.edit') }}" class="nav-item nav-link fw-semibold {{ request()->routeIs('profile.*') ? 'text-warning' : 'text-white' }}">Profil</a>
                    @endauth
                </div>

                <!-- Tombol Keranjang -->
                <a href="{{ route('cart.index') }}" class="btn btn-outline-warning py-2 px-3 me-2">
                    <i class="fa fa-shopping-cart"></i> Keranjang
                    <span class="badge bg-danger ms-1">{{ count(session('cart', [])) }}</span>
                </a>

                @guest
                    <a href="{{ route('login') }}" class="btn btn-warning py-2 px-4 me-2">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-light py-2 px-3">Daftar</a>
                @else
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger py-2 px-3">Logout</button>
                    </form>
                @endguest
            </div>
        </nav>
        <!-- Navbar End -->

        <!-- Alert Notifikasi -->
        <div class="container mt-3">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>

        <!-- Konten Utama -->
        <main class="py-4">
            @yield('content')
        </main>

        <!-- Footer -->
        <div class="container-fluid bg-dark text-light footer pt-4 mt-5">
            <div class="container text-center pb-4">
                <p class="mb-0">&copy; {{ date('Y') }} <strong>Warung Nasi Uduk Ibu Dedeh</strong>. Nikmat, Gurih, dan Hangat Setiap Hari.</p>
            </div>
        </div>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets-user/js/main.js') }}"></script>
    @stack('scripts')
</body>
</html>