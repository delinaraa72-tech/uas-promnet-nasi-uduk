@extends('layouts.user')

@section('title', 'Menu Nasi Uduk Betawi')

@section('content')
<!-- Hero Banner Singkat -->
<div class="container-fluid bg-dark text-white py-5 mb-5 rounded-bottom">
    <div class="container text-center py-3">
        <h1 class="display-5 text-warning fw-bold mb-3">Nasi Uduk Gurih & Lauk Komplit</h1>
        <p class="lead mb-4">Dimasak dengan santan pilihan dan rempah asli setiap pagi. Pesan sekarang selagi hangat!</p>

        <!-- Form Pencarian Menu -->
        <form action="{{ route('home') }}#daftar-menu" method="GET" class="row justify-content-center g-2">
            @if(request('category_id'))
                <input type="hidden" name="category_id" value="{{ request('category_id') }}">
            @endif
            <div class="col-md-5">
                <input type="text" name="search" class="form-control form-control-lg" placeholder="Cari nasi uduk, ayam goreng, semur jengkol..." value="{{ request('search') }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-warning btn-lg px-4 fw-bold">
                    <i class="fa fa-search me-1"></i> Cari Menu
                </button>
                @if(request('search') || request('category_id'))
                    <a href="{{ route('home') }}#daftar-menu" class="btn btn-outline-light btn-lg">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Daftar Kategori & Kartu Menu -->
<div class="container" id="daftar-menu">
    <!-- Tab Filter Kategori -->
    <div class="text-center mb-5">
        <h5 class="text-warning fw-bold text-uppercase">Daftar Sajian</h5>
        <h2 class="mb-4">Pilih Menu Favoritmu</h2>

        <div class="d-flex flex-wrap justify-content-center gap-2">
            <a href="{{ route('home', ['search' => request('search')]) }}#daftar-menu"
               class="btn {{ !request('category_id') ? 'btn-warning fw-bold' : 'btn-outline-dark' }}">
                Semua Menu
            </a>
            @foreach($categories as $category)
                <a href="{{ route('home', ['category_id' => $category->id, 'search' => request('search')]) }}#daftar-menu"
                   class="btn {{ request('category_id') == $category->id ? 'btn-warning fw-bold' : 'btn-outline-dark' }}">
                    {{ $category->nama_kategori }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- Grid Kartu Produk -->
    <div class="row g-4">
        @forelse($products as $product)
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 shadow-sm border-0">
                <!-- Gambar Menu (Bisa Diklik untuk Buka Detail & Zoom saat Hover) -->
                <div class="overflow-hidden" style="height: 190px; cursor: pointer;" data-bs-toggle="modal" data-bs-target="#detailModal{{ $product->id }}">
                    @if($product->gambar)
                        <img src="{{ asset('storage/' . $product->gambar) }}" class="card-img-top w-100 h-100" alt="{{ $product->nama_produk }}" style="object-fit: cover;">
                    @else
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center h-100">
                            <i class="fa fa-utensils fa-3x"></i>
                        </div>
                    @endif
                </div>

                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-warning text-dark">{{ $product->category->nama_kategori }}</span>
                        <small class="text-muted">Stok: <strong>{{ $product->stok }}</strong></small>
                    </div>
                    <h5 class="card-title fw-bold" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#detailModal{{ $product->id }}">
                        {{ $product->nama_produk }}
                    </h5>
                    <p class="card-text text-muted small flex-grow-1">{{ Str::limit($product->deskripsi, 75) }}</p>
                    <h5 class="text-primary fw-bold mt-2 mb-3">Rp {{ number_format($product->harga, 0, ',', '.') }}</h5>

                    @if($product->stok > 0)
                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-dark w-100">
                                <i class="fa fa-cart-plus me-1"></i> Tambah ke Keranjang
                            </button>
                        </form>
                    @else
                        <button type="button" class="btn btn-secondary w-100" disabled>Stok Habis</button>
                    @endif
                </div>
            </div>
        </div>

        <!-- Modal Detail Menu saat Gambar/Judul Diklik -->
        <div class="modal fade" id="detailModal{{ $product->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header text-white" style="background-color: #1B4332;">
                        <h5 class="modal-title text-warning fw-bold">{{ $product->nama_produk }}</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        @if($product->gambar)
                            <img src="{{ asset('storage/' . $product->gambar) }}" class="img-fluid rounded mb-3 w-100" alt="{{ $product->nama_produk }}" style="max-height: 260px; object-fit: cover;">
                        @endif
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-warning text-dark">{{ $product->category->nama_kategori }}</span>
                            <span class="text-muted small">Tersedia: <strong>{{ $product->stok }} porsi</strong></span>
                        </div>
                        <h4 class="fw-bold text-success mb-3">Rp {{ number_format($product->harga, 0, ',', '.') }}</h4>
                        <p class="text-muted mb-0">{{ $product->deskripsi ?: 'Menu spesial Warung Nasi Uduk Ibu Dedeh.' }}</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        @if($product->stok > 0)
                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-warning fw-bold">
                                    <i class="fa fa-cart-plus me-1"></i> Tambah ke Keranjang
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <h5 class="text-muted">Maaf, menu yang kamu cari sedang tidak tersedia.</h5>
        </div>
        @endforelse
    </div>
</div>
@endsection