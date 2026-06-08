<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Kasir\KasirController;

// Landing Page
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::delete('transaksi/{id}', [DashboardController::class, 'destroy'])->name('transaksi.destroy');
    Route::resource('kategori', KategoriController::class);
    Route::resource('produk', ProdukController::class);
});

// Kasir Routes
Route::prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/', [KasirController::class, 'index'])->name('index');
    Route::post('simpan', [KasirController::class, 'simpanTransaksi'])->name('simpan');
});