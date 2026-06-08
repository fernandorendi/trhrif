@extends('layouts.kasir')

@section('title', 'Kasir - Transaksi')

@section('kasir-content')
<div class="ms-kasir-body">

    {{-- DAFTAR PRODUK --}}
    <div>
        <div class="ms-produk-panel-title">DAFTAR PRODUK</div>
        <div class="ms-produk-grid">
            @foreach($produks as $p)
            <div class="ms-produk-card produk-item"
                 data-id="{{ $p->id_produk }}"
                 data-nama="{{ $p->nama_produk }}"
                 data-harga="{{ $p->harga_produk }}">
                <div class="ms-produk-card-icon">
                    <i class="ti ti-hanger" aria-hidden="true"></i>
                </div>
                <div class="ms-produk-card-name">{{ $p->nama_produk }}</div>
                <div class="ms-produk-card-kat">{{ $p->kategori->nama_kategori ?? '-' }}</div>
                <div class="ms-produk-card-harga">
                    Rp {{ number_format($p->harga_produk, 0, ',', '.') }}
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- CART PANEL --}}
    <div class="ms-cart-panel">
        <div class="ms-cart-header">KERANJANG BELANJA</div>

        <div class="ms-cart-body">
            <table class="ms-cart-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="cart-body">
                    <tr>
                        <td colspan="4" style="text-align:center; color:#aaa; padding:20px 0;">
                            Keranjang kosong
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="ms-cart-footer">
            <div class="ms-total-row">
                <span class="ms-total-label">Total Belanja</span>
                <span class="ms-total-val gold">Rp <span id="total-harga">0</span></span>
            </div>
            <div class="ms-total-row">
                <span class="ms-total-label">Kembalian</span>
                <span class="ms-total-val">Rp <span id="kembalian">0</span></span>
            </div>
            <div class="ms-bayar-row">
                <label class="ms-bayar-label">Uang bayar</label>
                <input type="number" id="uang-bayar" class="ms-bayar-input"
                       min="0" placeholder="0" oninput="hitungKembalian()">
                <button class="ms-btn-pas" onclick="uangPas()">Uang Pas</button>
            </div>
            <button class="ms-btn-nota" onclick="prosesTransaksi()">
                <i class="ti ti-printer" aria-hidden="true"></i> Cetak Nota
            </button>
        </div>
    </div>
</div>

{{-- MODAL NOTA --}}
<div id="modal-nota" class="ms-modal-overlay">
    <div class="ms-modal">
        <div class="ms-modal-logo">
            <div class="ms-nav-icon" style="margin:0 auto 10px; width:38px; height:38px; font-size:18px; background:#c9a84c; border-radius:6px; display:flex; align-items:center; justify-content:center; color:#1a1612;">
                <i class="ti ti-hanger" aria-hidden="true"></i>
            </div>
            <div class="ms-modal-logo-name">MERAPI STORE</div>
            <div class="ms-modal-logo-sub">TOKO THRIFT &amp; SECOND HAND</div>
        </div>

        <hr class="ms-nota-divider">

        <div class="ms-nota-row">
            <span>Kode Transaksi</span>
            <span id="nota-kode" style="font-family:monospace; font-size:11px;"></span>
        </div>
        <div class="ms-nota-row">
            <span>Tanggal</span>
            <span id="nota-tanggal"></span>
        </div>

        <hr class="ms-nota-divider">

        <div class="ms-nota-items" id="nota-items"></div>

        <hr class="ms-nota-divider">

        <div class="ms-nota-row bold">
            <span>Total</span>
            <span style="color:#c9a84c;">Rp <span id="nota-total"></span></span>
        </div>
        <div class="ms-nota-row">
            <span>Bayar</span>
            <span>Rp <span id="nota-bayar"></span></span>
        </div>
        <div class="ms-nota-row bold">
            <span>Kembalian</span>
            <span>Rp <span id="nota-kembalian"></span></span>
        </div>

        <hr class="ms-nota-divider">

        <div style="text-align:center; font-size:11px; color:#aaa; margin-bottom:16px; letter-spacing:1px;">
            Terima kasih telah berbelanja!
        </div>

        <button class="ms-btn-nota" onclick="selesaiTransaksi()">
            <i class="ti ti-check" aria-hidden="true"></i> Selesai &amp; Tutup
        </button>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/kasir.js') }}"></script>
@endpush