@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="row g-4">
    <div class="col-sm-6 col-xl-3">
        <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
            <i class="fa fa-list fa-3x text-primary"></i>
            <div class="ms-3 text-end">
                <p class="mb-2">Kategori Menu</p>
                <h6 class="mb-0">{{ \App\Models\Category::count() }} Kategori</h6>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
            <i class="fa fa-utensils fa-3x text-primary"></i>
            <div class="ms-3 text-end">
                <p class="mb-2">Total Menu</p>
                <h6 class="mb-0">{{ \App\Models\Product::count() }} Menu</h6>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
            <i class="fa fa-shopping-bag fa-3x text-primary"></i>
            <div class="ms-3 text-end">
                <p class="mb-2">Total Pesanan</p>
                <h6 class="mb-0">{{ \App\Models\Order::count() }} Transaksi</h6>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
            <i class="fa fa-money-bill-wave fa-3x text-success"></i>
            <div class="ms-3 text-end">
                <p class="mb-2">Pendapatan Selesai</p>
                <h6 class="mb-0">Rp {{ number_format(\App\Models\Order::where('status', 'selesai')->sum('total_harga'), 0, ',', '.') }}</h6>
            </div>
        </div>
    </div>
</div>

<div class="bg-light rounded p-4 mt-4">
    <h5>Selamat Datang, {{ Auth::user()->name }}!</h5>
    <p class="mb-0 text-muted">Gunakan menu di sidebar kiri untuk mengelola kategori, stok & harga menu nasi uduk, serta memantau pesanan masuk dari pelanggan.</p>
</div>
@endsection