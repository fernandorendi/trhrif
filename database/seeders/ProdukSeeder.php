<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        Produk::insert([
            [
                'nama_produk'  => 'Kaos Polos Putih',
                'harga_produk' => 75000,
                'id_kategori'  => 1,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'nama_produk'  => 'Kaos Bergambar Hitam',
                'harga_produk' => 95000,
                'id_kategori'  => 1,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'nama_produk'  => 'Kemeja Flannel Merah',
                'harga_produk' => 150000,
                'id_kategori'  => 2,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'nama_produk'  => 'Kemeja Putih Formal',
                'harga_produk' => 125000,
                'id_kategori'  => 2,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'nama_produk'  => 'Jaket Bomber Navy',
                'harga_produk' => 275000,
                'id_kategori'  => 3,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
        ]);
    }
}