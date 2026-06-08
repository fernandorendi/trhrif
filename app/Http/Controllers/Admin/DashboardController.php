<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $transaksis     = Transaksi::with('detailTransaksis.produk')->latest()->get();
        $totalHariIni   = Transaksi::whereDate('created_at', Carbon::today())->sum('total_harga');

        return view('admin.dashboard', compact('transaksis', 'totalHariIni'));
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Transaksi berhasil dihapus.');
    }
}