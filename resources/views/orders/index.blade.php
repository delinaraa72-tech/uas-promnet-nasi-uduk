@extends('layouts.user')

@section('title', 'Pesanan Saya')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0" style="color: #1B4332;">
            <i class="fa fa-receipt me-2 text-warning"></i>Riwayat Pesanan Saya
        </h3>
        <a href="{{ route('home') }}#daftar-menu" class="btn btn-warning fw-bold px-3">
            <i class="fa fa-plus me-1"></i> Pesan Lagi
        </a>
    </div>

    @forelse($orders as $order)
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center py-3 text-white" style="background-color: #1B4332;">
                <div>
                    <span class="fw-bold text-warning">{{ $order->kode_transaksi }}</span>
                    <small class="ms-2 text-light">({{ $order->created_at->format('d M Y, H:i') }} WIB)</small>
                </div>
                <div>
                    @if($order->status === 'pending')
                        <span class="badge bg-warning text-dark fw-bold px-3 py-2">Menunggu Konfirmasi (Pending)</span>
                    @elseif($order->status === 'diproses')
                        <span class="badge bg-info text-dark fw-bold px-3 py-2">Sedang Diproses</span>
                    @elseif($order->status === 'selesai')
                        <span class="badge bg-success fw-bold px-3 py-2">Selesai</span>
                    @else
                        <span class="badge bg-danger fw-bold px-3 py-2">Dibatalkan</span>
                    @endif
                </div>
            </div>

            <div class="card-body">
                <!-- Baris Atas: Tombol Aksi sesuai Status & Total Bayar -->
                <div class="d-flex flex-wrap justify-content-between align-items-center pb-3 mb-3 border-bottom gap-2">
                    <div class="d-flex flex-wrap gap-2">
                        @if($order->status === 'selesai')
                            <a href="{{ route('orders.receipt', $order->id) }}" target="_blank" class="btn btn-sm btn-outline-success fw-semibold">
                                <i class="fa fa-print me-1"></i> CETAK STRUK
                            </a>
                        @endif

                        @if($order->status === 'pending')
                            <form action="{{ route('orders.cancel', $order->id) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan pesanan {{ $order->kode_transaksi }}?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold">
                                    <i class="fa fa-times-circle me-1"></i> BATALKAN PESANAN
                                </button>
                            </form>
                        @endif

                        @if($order->status === 'diproses')
                            <span class="text-muted small fst-italic">Pesanan sedang dimasak, struk tersedia setelah selesai.</span>
                        @endif
                    </div>

                    <h5 class="mb-0 fw-bold" style="color: #1B4332;">
                        Total Bayar: Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                    </h5>
                </div>

                <!-- Tabel Rincian Menu -->
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-3">
                        <thead class="table-light">
                            <tr>
                                <th>Menu</th>
                                <th style="width: 18%;">Harga Satuan</th>
                                <th style="width: 14%;">Jumlah</th>
                                <th style="width: 18%;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td class="fw-semibold">{{ $item->product->nama_produk ?? 'Menu Dihapus' }}</td>
                                <td>Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                                <td>{{ $item->jumlah }} Porsi</td>
                                <td class="fw-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Baris Bawah: Alamat Pengiriman & Total Bayar -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <p class="text-muted small mb-0">
                        {{ $order->catatan ?? ($order->user->alamat ?? '-') }}
                    </p>
                    <h5 class="mb-0 fw-bold" style="color: #1B4332;">
                        Total Bayar: Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                    </h5>
                </div>
            </div>
        </div>
    @empty
        <div class="card border-0 shadow-sm text-center py-5">
            <div class="card-body">
                <i class="fa fa-shopping-bag fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Belum ada riwayat pesanan.</h5>
                <a href="{{ route('home') }}#daftar-menu" class="btn btn-warning mt-2 fw-bold">Mulai Pesan Sekarang</a>
            </div>
        </div>
    @endforelse
</div>
@endsection