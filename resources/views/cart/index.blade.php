@extends('layouts.user')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="container py-4">
    <h3 class="fw-bold mb-4"><i class="fa fa-shopping-cart text-warning me-2"></i>Keranjang Belanja Saya</h3>

    @if(count($cart) > 0)
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th width="90">Foto</th>
                                <th>Nama Menu</th>
                                <th>Harga Satuan</th>
                                <th width="180">Jumlah Porsi</th>
                                <th>Subtotal</th>
                                <th width="100">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cart as $id => $item)
                            <tr>
                                <td>
                                    @if($item['gambar'])
                                        <img src="{{ asset('storage/' . $item['gambar']) }}" width="65" height="65" class="rounded object-fit-cover" alt="{{ $item['nama_produk'] }}">
                                    @else
                                        <span class="badge bg-secondary">No Image</span>
                                    @endif
                                </td>
                                <td class="fw-bold">{{ $item['nama_produk'] }}</td>
                                <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                                <td>
                                    <form action="{{ route('cart.update', $id) }}" method="POST" class="d-flex gap-1">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="qty" value="{{ $item['qty'] }}" min="1" class="form-control form-control-sm text-center" style="width: 70px;">
                                        <button type="submit" class="btn btn-sm btn-outline-primary">Ubah</button>
                                    </form>
                                </td>
                                <td class="fw-bold text-primary">
                                    Rp {{ number_format($item['harga'] * $item['qty'], 0, ',', '.') }}
                                </td>
                                <td>
                                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus menu ini dari keranjang?')">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-light">
                                <td colspan="4" class="text-end fw-bold fs-5">Total Pembayaran:</td>
                                <td colspan="2" class="fw-bold fs-5 text-success">
                                    Rp {{ number_format($total, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('home') }}" class="btn btn-outline-dark">
                        <i class="fa fa-arrow-left me-1"></i> Tambah Menu Lain
                    </a>
                    <a href="{{ route('checkout.index') }}" class="btn btn-warning btn-lg fw-bold px-4">
                        Lanjut ke Checkout <i class="fa fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5 bg-light rounded">
            <i class="fa fa-shopping-basket fa-4x text-muted mb-3"></i>
            <h5 class="text-muted">Keranjang belanjamu masih kosong.</h5>
            <a href="{{ route('home') }}" class="btn btn-warning mt-3 fw-bold">Lihat Menu Nasi Uduk</a>
        </div>
    @endif
</div>
@endsection