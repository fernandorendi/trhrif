@extends('layouts.admin')

@section('title', 'Kategori - Merapi Store')

@section('admin-content')
<div class="ms-page-header">
    <div class="ms-page-title">Kategori</div>
    <a href="{{ route('admin.kategori.create') }}" class="ms-btn ms-btn-gold">
        <i class="ti ti-plus" aria-hidden="true"></i> Tambah Kategori
    </a>
</div>

<div class="ms-table-wrap">
    <table class="ms-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Kategori</th>
                <th>Keterangan</th>
                <th>Jumlah Produk</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kategoris as $k)
            <tr>
                <td>{{ $k->id_kategori }}</td>
                <td style="font-weight:500;">{{ $k->nama_kategori }}</td>
                <td style="color:#666;">{{ $k->keterangan ?? '-' }}</td>
                <td>{{ $k->produks->count() }} produk</td>
                <td>
                    <div style="display:flex; gap:6px; flex-wrap:wrap;">
                        <a href="{{ route('admin.kategori.show', $k->id_kategori) }}"
                           class="ms-btn ms-btn-outline" style="font-size:11px; padding:5px 10px;">
                            <i class="ti ti-eye" aria-hidden="true"></i> Detail
                        </a>
                        <a href="{{ route('admin.kategori.edit', $k->id_kategori) }}"
                           class="ms-btn ms-btn-outline" style="font-size:11px; padding:5px 10px;">
                            <i class="ti ti-edit" aria-hidden="true"></i> Edit
                        </a>
                        <form action="{{ route('admin.kategori.destroy', $k->id_kategori) }}"
                              method="POST" onsubmit="return confirm('Hapus kategori ini?')">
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
                    Belum ada kategori.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection