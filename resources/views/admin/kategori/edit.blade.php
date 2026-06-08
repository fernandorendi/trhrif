@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('admin-content')
<div class="ms-page-header">
    <div class="ms-page-title">Edit Kategori</div>
    <a href="{{ route('admin.kategori.index') }}" class="ms-btn ms-btn-outline">
        <i class="ti ti-arrow-left" aria-hidden="true"></i> Kembali
    </a>
</div>

<div class="ms-form-card">
    <form action="{{ route('admin.kategori.update', $kategori->id_kategori) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="ms-form-group">
            <label class="ms-form-label">Nama Kategori</label>
            <input type="text" name="nama_kategori" class="ms-form-control"
                   value="{{ old('nama_kategori', $kategori->nama_kategori) }}" required>
            @error('nama_kategori')
                <div class="ms-error">{{ $message }}</div>
            @enderror
        </div>
        <div class="ms-form-group">
            <label class="ms-form-label">Keterangan</label>
            <textarea name="keterangan" class="ms-form-control"
                      rows="3">{{ old('keterangan', $kategori->keterangan) }}</textarea>
        </div>
        <div style="display:flex; gap:8px;">
            <button type="submit" class="ms-btn ms-btn-gold">
                <i class="ti ti-check" aria-hidden="true"></i> Update
            </button>
            <a href="{{ route('admin.kategori.index') }}" class="ms-btn ms-btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection