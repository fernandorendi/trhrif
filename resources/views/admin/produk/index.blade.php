@extends('layouts.admin')

@section('title', 'Produk - Merapi Store')

@section('admin-content')
<div class="ms-page-header">
    <div class="ms-page-title">Produk</div>
    <a href="{{ route('admin.produk.create') }}" class="ms-btn ms-btn-gold">
        <i class="ti ti-plus" aria-hidden="true"></i> Tambah Produk
    </a>
</div>

<div class="ms-table-wrap">
    <table class="ms-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Kategori</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($produks as $p)
            <tr>
                <td>{{ $p->id_produk }}</td>
                <td style="font-weight:500;">{{ $p->nama_produk }}</td>
                <td class="gold">Rp {{ number_format($p->harga_produk, 0, ',', '.') }}</td>
                <td>
                    <span style="background:rgba(201,168,76,0.12); color:#8a6a1a;
                                 font-size:11px; padding:3px 10px; border-radius:20px;">
                        {{ $p->kategori->nama_kategori ?? '-' }}
                    </span>
                </td>
                <td>
                    <div style="display:flex; gap:6px; flex-wrap:wrap;">
                        <a href="{{ route('admin.produk.show', $p->id_produk) }}"
                           class="ms-btn ms-btn-outline" style="font-size:11px; padding:5px 10px;">
                            <i class="ti ti-eye" aria-hidden="true"></i> Detail
                        </a>
                        <a href="{{ route('admin.produk.edit', $p->id_produk) }}"
                           class="ms-btn ms-btn-outline" style="font-size:11px; padding:5px 10px;">
                            <i class="ti ti-edit" aria-hidden="true"></i> Edit
                        </a>
                        <form action="{{ route('admin.produk.destroy', $p->id_produk) }}"
                              method="POST" onsubmit="return confirm('Hapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="ms-btn ms-btn-danger"
                                    style="font-size:11px; padding:5px 10px;">
                                <i class="ti ti-trash" aria-hidden="true"></i> Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center; color:#aaa; padding:32px;">
                    Belum ada produk.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection