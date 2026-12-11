@extends('layouts.admin')

@section('title', 'Edit Menu Nasi Uduk')

@section('content')
<div class="bg-light rounded p-4 col-md-8">
    <h5 class="mb-4">Edit Menu: {{ $product->nama_produk }}</h5>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="category_id" class="form-label">Kategori Menu</label>
            <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->nama_kategori }}
                    </option>
                @endforeach
            </select>
            @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="nama_produk" class="form-label">Nama Menu</label>
            <input type="text" name="nama_produk" id="nama_produk" class="form-control @error('nama_produk') is-invalid @enderror" value="{{ old('nama_produk', $product->nama_produk) }}" required>
            @error('nama_produk')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="harga" class="form-label">Harga (Rp)</label>
                <input type="number" name="harga" id="harga" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga', $product->harga) }}" min="0" required>
                @error('harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="stok" class="form-label">Stok Tersedia (Porsi)</label>
                <input type="number" name="stok" id="stok" class="form-control @error('stok') is-invalid @enderror" value="{{ old('stok', $product->stok) }}" min="0" required>
                @error('stok')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi Menu</label>
            <textarea name="deskripsi" id="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $product->deskripsi) }}</textarea>
            @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="gambar" class="form-label">Ganti Foto Menu (Kosongkan jika tidak ingin mengubah)</label>
            @if($product->gambar)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $product->gambar) }}" alt="Foto Lama" width="100" class="rounded">
                </div>
            @endif
            <input type="file" name="gambar" id="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*">
            @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-warning">Update Menu</button>
    </form>
</div>
@endsection