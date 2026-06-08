@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('admin-content')
<div class="ms-page-header">
    <div class="ms-page-title">Edit Produk</div>
    <a href="{{ route('admin.produk.index') }}" class="ms-btn ms-btn-outline">
        <i class="ti ti-arrow-left" aria-hidden="true"></i> Kembali
    </a>
</div>

<div class="ms-form-card">
    <form action="{{ route('admin.produk.update', $produk->id_produk) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="ms-form-group">
            <label class="ms-form-label">Nama Produk</label>
            <input type="text" name="nama_produk" class="ms-form-control"
                   value="{{ old('nama_produk', $produk->nama_produk) }}" required>
            @error('nama_produk')
                <div class="ms-error">{{ $message }}</div>
            @enderror
        </div>
        <div class="ms-form-group">
            <label class="ms-form-label">Harga Produk (Rp)</label>
            <input type="number" name="harga_produk" class="ms-form-control"
                   value="{{ old('harga_produk', $produk->harga_produk) }}"
                   min="0" required>
            @error('harga_produk')
                <div class="ms-error">{{ $message }}</div>
            @enderror
        </div>
        <div class="ms-form-group">
            <label class="ms-form-label">Kategori</label>
            <select name="id_kategori" class="ms-form-control" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategoris as $k)
                    <option value="{{ $k->id_kategori }}"
                        {{ old('id_kategori', $produk->id_kategori) == $k->id_kategori ? 'selected' : '' }}>
                        {{ $k->nama_kategori }}
                    </option>
                @endforeach
            </select>
            @error('id_kategori')
                <div class="ms-error">{{ $message }}</div>
            @enderror
        </div>
        <div style="display:flex; gap:8px;">
            <button type="submit" class="ms-btn ms-btn-gold">
                <i class="ti ti-check" aria-hidden="true"></i> Update
            </button>
            <a href="{{ route('admin.produk.index') }}" class="ms-btn ms-btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection