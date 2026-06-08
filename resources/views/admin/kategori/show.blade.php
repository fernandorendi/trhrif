@extends('layouts.admin')

@section('title', 'Detail Kategori')

@section('admin-content')
<div class="ms-page-header">
    <div class="ms-page-title">Detail Kategori</div>
    <div style="display:flex; gap:8px;">
        <a href="{{ route('admin.kategori.edit', $kategori->id_kategori) }}"
           class="ms-btn ms-btn-gold">
            <i class="ti ti-edit" aria-hidden="true"></i> Edit
        </a>
        <a href="{{ route('admin.kategori.index') }}" class="ms-btn ms-btn-outline">
            <i class="ti ti-arrow-left" aria-hidden="true"></i> Kembali
        </a>
    </div>
</div>

<div class="ms-form-card" style="max-width:600px;">
    <div style="display:grid; gap:20px; margin-bottom:24px;">
        <div>
            <div class="ms-form-label">ID</div>
            <div style="font-size:14px; color:#1a1612;">{{ $kategori->id_kategori }}</div>
        </div>
        <div>
            <div class="ms-form-label">Nama Kategori</div>
            <div style="font-size:18px; font-weight:500; color:#1a1612;">
                {{ $kategori->nama_kategori }}
            </div>
        </div>
        <div>
            <div class="ms-form-label">Keterangan</div>
            <div style="font-size:14px; color:#555; line-height:1.6;">
                {{ $kategori->keterangan ?? '-' }}
            </div>
        </div>
    </div>

    <hr style="border:none; border-top:0.5px solid rgba(0,0,0,0.08); margin-bottom:18px;">

    <div class="ms-form-label" style="margin-bottom:12px;">
        Produk dalam kategori ini ({{ $kategori->produks->count() }})
    </div>

    @forelse($kategori->produks as $p)
    <div style="display:flex; justify-content:space-between; align-items:center;
                padding:10px 0; border-bottom:0.5px solid rgba(0,0,0,0.05); font-size:13px;">
        <div style="display:flex; align-items:center; gap:10px;">
            <div style="width:28px; height:28px; background:rgba(201,168,76,0.1);
                        border-radius:6px; display:flex; align-items:center;
                        justify-content:center; color:#c9a84c; font-size:14px;">
                <i class="ti ti-hanger" aria-hidden="true"></i>
            </div>
            <span style="color:#1a1612;">{{ $p->nama_produk }}</span>
        </div>
        <span style="color:#c9a84c; font-weight:500;">
            Rp {{ number_format($p->harga_produk, 0, ',', '.') }}
        </span>
    </div>
    @empty
    <div style="color:#aaa; font-size:13px; padding:10px 0;">Belum ada produk.</div>
    @endforelse
</div>
@endsection