<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Http\Request;

class KasirController extends Controller
{
    public function index()
    {
        $produks = Produk::with('kategori')->get();
        return view('kasir.index', compact('produks'));
    }

    public function simpanTransaksi(Request $request)
    {
        $request->validate([
            'cart'       => 'required|array|min:1',
            'uang_bayar' => 'required|numeric|min:0',
        ]);

        $cart       = $request->cart;
        $uangBayar  = $request->uang_bayar;
        $totalHarga = collect($cart)->sum(fn($item) => $item['subtotal']);
        $kembalian  = $uangBayar - $totalHarga;

        if ($kembalian < 0) {
            return response()->json(['error' => 'Uang bayar kurang!'], 422);
        }

        $kodeTransaksi = 'TRX-' . strtoupper(uniqid());

        $transaksi = Transaksi::create([
            'kode_transaksi' => $kodeTransaksi,
            'total_harga'    => $totalHarga,
            'uang_bayar'     => $uangBayar,
            'kembalian'      => $kembalian,
        ]);

        foreach ($cart as $item) {
            DetailTransaksi::create([
                'id_transaksi' => $transaksi->id_transaksi,
                'id_produk'    => $item['id_produk'],
                'jumlah'       => $item['jumlah'],
                'harga_satuan' => $item['harga_satuan'],
                'subtotal'     => $item['subtotal'],
            ]);
        }

        $transaksi->load('detailTransaksis.produk');

        return response()->json([
            'success'    => true,
            'transaksi'  => $transaksi,
            'kode'       => $kodeTransaksi,
            'total'      => $totalHarga,
            'bayar'      => $uangBayar,
            'kembalian'  => $kembalian,
            'items'      => $transaksi->detailTransaksis,
        ]);
    }
}