@extends('layouts.admin')

@section('title', 'Kelola Pesanan - Admin Warung Nasi Uduk Ibu Dedeh')

@section('content')
<div class="bg-white rounded shadow-sm p-4" style="border-top: 4px solid #1B4332;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0 fw-bold" style="color: #1B4332;">
            <i class="fa fa-shopping-bag me-2 text-warning"></i>Daftar Pesanan Masuk
        </h5>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="text-white" style="background-color: #1B4332;">
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 18%;">Kode Transaksi</th>
                    <th style="width: 24%;">Pelanggan</th>
                    <th style="width: 13%;">Total Harga</th>
                    <th style="width: 10%;">Status</th>
                    <th style="width: 18%;">Ubah Status</th>
                    <th style="width: 12%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $index => $order)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <span class="fw-bold">{{ $order->kode_transaksi }}</span><br>
                        <small class="text-muted">{{ $order->created_at->format('d M Y, H:i') }}</small>
                    </td>
                    <td>
                        <strong>{{ $order->user->name ?? 'Pelanggan' }}</strong><br>
                        <small class="text-muted">{{ $order->catatan }}</small>
                    </td>
                    <td class="fw-semibold text-nowrap">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                    <td>
                        @if($order->status === 'pending')
                            <span class="badge bg-warning text-dark">Pending</span>
                        @elseif($order->status === 'diproses')
                            <span class="badge bg-info text-dark">Diproses</span>
                        @elseif($order->status === 'selesai')
                            <span class="badge bg-success">Selesai</span>
                        @else
                            <span class="badge bg-danger">Dibatalkan</span>
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="d-flex gap-1">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="form-select form-select-sm" style="min-width: 115px;">
                                <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="diproses" {{ $order->status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                                <option value="selesai" {{ $order->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="dibatalkan" {{ $order->status === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-warning fw-bold">Simpan</button>
                        </form>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <button type="button" class="btn btn-sm btn-primary text-nowrap" data-bs-toggle="modal" data-bs-target="#detailOrderModal{{ $order->id }}">
                                <i class="fa fa-eye"></i> Detail
                            </button>
                            @if($order->status === 'selesai')
                                <a href="{{ route('orders.receipt', $order->id) }}" target="_blank" class="btn btn-sm btn-outline-success text-nowrap">
                                    <i class="fa fa-print"></i> Struk
                                </a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Belum ada pesanan masuk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Semua Modal Detail ditaruh di luar <table> agar struktur tabel tidak rusak -->
@foreach($orders as $order)
<div class="modal fade" id="detailOrderModal{{ $order->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header text-white" style="background-color: #1B4332;">
                <h6 class="modal-title text-warning fw-bold">Detail Pesanan: {{ $order->kode_transaksi }}</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-1"><strong>Pelanggan:</strong> {{ $order->user->name ?? '-' }}</p>
                <p class="text-muted small mb-3">{{ $order->catatan ?? '-' }}</p>

                <table class="table table-sm table-bordered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Menu</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td>{{ $item->product->nama_produk ?? 'Menu Dihapus' }}</td>
                            <td>{{ $item->jumlah }}x</td>
                            <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="2">Total Bayar</td>
                            <td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection