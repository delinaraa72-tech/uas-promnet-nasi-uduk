@extends('layouts.user')

@section('title', 'Checkout Pesanan')

@section('content')
<div class="container py-4">
    <h3 class="fw-bold mb-4"><i class="fa fa-check-circle text-warning me-2"></i>Konfirmasi Checkout Pesanan</h3>

    <div class="row g-4">
        <!-- Form Data Pengiriman -->
        <div class="col-md-7">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white fw-bold">
                    Data Penerima & Pengiriman
                </div>
                <div class="card-body">
                    <form action="{{ route('checkout.process') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nama Pemesan</label>
                            <input type="text" class="form-control bg-light" value="{{ Auth::user()->name }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor HP / WhatsApp</label>
                            <input type="text" class="form-control bg-light" value="{{ Auth::user()->no_hp ?? '-' }}" readonly>
                            <small class="text-muted">Ubah nomor HP di menu <strong>Profil</strong> jika diperlukan.</small>
                        </div>

                        <div class="mb-3">
                            <label for="alamat_pengiriman" class="form-label">Alamat Lengkap Pengiriman <span class="text-danger">*</span></label>
                            <textarea name="alamat_pengiriman" id="alamat_pengiriman" rows="3"
                                class="form-control @error('alamat_pengiriman') is-invalid @enderror"
                                placeholder="Masukkan alamat lengkap pengiriman..." required>{{ old('alamat_pengiriman', Auth::user()->alamat) }}</textarea>
                            @error('alamat_pengiriman')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="catatan" class="form-label">Catatan Pesanan (Opsional)</label>
                            <input type="text" name="catatan" id="catatan" class="form-control"
                                value="{{ old('catatan') }}" placeholder="Contoh: Sambal dipisah, kerupuk dibanyakin">
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary">
                                <i class="fa fa-arrow-left me-1"></i> Kembali ke Keranjang
                            </a>
                            <button type="submit" class="btn btn-warning btn-lg fw-bold px-4">
                                <i class="fa fa-paper-plane me-1"></i> Buat Pesanan Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Ringkasan Belanja -->
        <div class="col-md-5">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning text-dark fw-bold">
                    Ringkasan Pesanan
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush mb-3">
                        @foreach($cart as $item)
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <strong>{{ $item['nama_produk'] }}</strong><br>
                                <small class="text-muted">{{ $item['qty'] }} x Rp {{ number_format($item['harga'], 0, ',', '.') }}</small>
                            </div>
                            <span class="fw-bold">Rp {{ number_format($item['harga'] * $item['qty'], 0, ',', '.') }}</span>
                        </li>
                        @endforeach
                    </ul>

                    <div class="d-flex justify-content-between border-top pt-3">
                        <span class="fs-5 fw-bold">Total Bayar:</span>
                        <span class="fs-5 fw-bold text-success">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection