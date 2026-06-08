@extends('layouts.admin')

@section('title', 'Dashboard - Merapi Store')

@section('admin-content')
<div class="ms-page-header">
    <div class="ms-page-title">Dashboard</div>
</div>

<div class="ms-stats">
    <div class="ms-stat">
        <div class="ms-stat-label">Penghasilan hari ini</div>
        <div class="ms-stat-val gold">
            Rp {{ number_format($totalHariIni, 0, ',', '.') }}
        </div>
    </div>
    <div class="ms-stat">
        <div class="ms-stat-label">Total transaksi</div>
        <div class="ms-stat-val">{{ $transaksis->count() }}</div>
    </div>
    <div class="ms-stat">
        <div class="ms-stat-label">Transaksi hari ini</div>
        <div class="ms-stat-val">
            {{ $transaksis->filter(fn($t) => $t->created_at->isToday())->count() }}
        </div>
    </div>
</div>

<div class="ms-table-wrap">
    <div class="ms-table-head">
        <span class="ms-table-title">Riwayat Transaksi</span>
    </div>
    <table class="ms-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Transaksi</th>
                <th>Total</th>
                <th>Bayar</th>
                <th>Kembalian</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksis as $i => $t)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td class="mono">{{ $t->kode_transaksi }}</td>
                <td class="gold">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($t->uang_bayar, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($t->kembalian, 0, ',', '.') }}</td>
                <td>{{ $t->created_at->format('d-m-Y H:i') }}</td>
                <td>
                    <form action="{{ route('admin.transaksi.destroy', $t->id_transaksi) }}"
                          method="POST" onsubmit="return confirm('Hapus transaksi ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="ms-btn ms-btn-danger">
                            <i class="ti ti-trash" aria-hidden="true"></i> Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center; color:#aaa; padding:32px;">
                    Belum ada transaksi.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection