@extends('layouts.admin')

@section('title', 'Tambah Kategori Menu')

@section('content')
<div class="bg-light rounded p-4 col-md-6">
    <h5 class="mb-4">Tambah Kategori Baru</h5>

    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nama_kategori" class="form-label">Nama Kategori</label>
            <input type="text" class="form-control @error('nama_kategori') is-invalid @enderror"
                   id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori') }}"
                   placeholder="Contoh: Paket Hemat, Sambal, Gorengan" required>
            @error('nama_kategori')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-primary">Simpan Kategori</button>
    </form>
</div>
@endsection