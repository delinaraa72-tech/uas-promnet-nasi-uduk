@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="row g-4">
    <!-- Card 1: Total Menu (Nuansa Hijau Daun Pisang) -->
    <div class="col-sm-6 col-xl-4">
        <div class="bg-white rounded shadow-sm d-flex align-items-center justify-content-between p-4" style="border-left: 6px solid #1B4332;">
            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 65px; height: 65px; background-color: #D8F3DC;">
                <i class="fa fa-utensils fa-2x" style="color: #1B4332;"></i>
            </div>
            <div class="ms-3 text-end">
                <p class="mb-1 text-muted fw-semibold">Total Menu</p>
                <h4 class="mb-0 fw-bold" style="color: #1B4332;">{{ \App\Models\Product::count() }} Menu</h4>
            </div>
        </div>
    </div>

    <!-- Card 2: Total Transaksi (Nuansa Kuning Kunyit / Emas) -->
    <div class="col-sm-6 col-xl-4">
        <div class="bg-white rounded shadow-sm d-flex align-items-center justify-content-between p-4" style="border-left: 6px solid #F59E0B;">
            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 65px; height: 65px; background-color: #FEF3C7;">
                <i class="fa fa-shopping-cart fa-2x" style="color: #D97706;"></i>
            </div>
            <div class="ms-3 text-end">
                <p class="mb-1 text-muted fw-semibold">Total Transaksi</p>
                <h4 class="mb-0 fw-bold" style="color: #B45309;">{{ \App\Models\Order::count() }} Pesanan</h4>
            </div>
        </div>
    </div>

    <!-- Card 3: Total Pelanggan (Nuansa Cokelat Kayu Jati / Rempah) -->
    <div class="col-sm-6 col-xl-4">
        <div class="bg-white rounded shadow-sm d-flex align-items-center justify-content-between p-4" style="border-left: 6px solid #7F4F24;">
            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 65px; height: 65px; background-color: #EDE0D4;">
                <i class="fa fa-users fa-2x" style="color: #7F4F24;"></i>
            </div>
            <div class="ms-3 text-end">
                <p class="mb-1 text-muted fw-semibold">Total Pelanggan</p>
                <h4 class="mb-0 fw-bold" style="color: #582F0E;">{{ \App\Models\User::where('role', 'customer')->count() }} Orang</h4>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded shadow-sm p-4 mt-4 text-center" style="border-top: 3px solid #F59E0B;">
    <p class="mb-0 text-muted">&copy; 2026 <strong style="color: #1B4332;">Warung Nasi Uduk Ibu Dedeh</strong></p>
</div>
@endsection