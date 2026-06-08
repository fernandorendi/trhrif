@extends('layouts.admin')

@section('title', 'Detail Produk')

@section('admin-content')
<div class="ms-page-header">
    <div class="ms-page-title">Detail Produk</div>
    <div style="display:flex; gap:8px;">
        <a href="{{ route('admin.produk.edit', $produk->id_produk) }}" class="ms-btn ms-btn-gold">
            <i class="ti ti-edit" aria-hidden="true"></i> Edit
        </a>
        <a href="{{ route('admin.produk.index') }}" class="ms-btn ms-btn-outline">
            <i class="ti ti-arrow-left" aria-hidden="true"></i> Kembali
        </a>
    </div>
</div>

<div class="ms-form-card" style="max-width:520px;">
    <div style="display:grid; gap:20px;">
        <div>
            <div class="ms-form-label">ID</div>
            <div style="font-size:14px; color:#1a1612;">{{ $produk->id_produk }}</div>
        </div>
        <div>
            <div class="ms-form-label">Nama Produk</div>
            <div style="font-size:20px; font-weight:500; color:#1a1612;">
                {{ $produk->nama_produk }}
            </div>
        </div>
        <div>
            <div class="ms-form-label">Harga</div>
            <div style="font-size:26px; font-weight:500; color:#c9a84c;">
                Rp {{ number_format($produk->harga_produk, 0, ',', '.') }}
            </div>
        </div>
        <div>
            <div class="ms-form-label">Kategori</div>
            <span style="background:rgba(201,168,76,0.12); color:#8a6a1a;
                         font-size:12px; padding:5px 14px; border-radius:20px;">
                {{ $produk->kategori->nama_kategori ?? '-' }}
            </span>
        </div>
    </div>
</div>
@endsection