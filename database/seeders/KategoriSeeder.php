<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        Kategori::insert([
            [
                'nama_kategori' => 'Kaos',
                'keterangan'    => 'Baju kaos polos dan bergambar',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'nama_kategori' => 'Kemeja',
                'keterangan'    => 'Kemeja formal dan casual',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'nama_kategori' => 'Jaket',
                'keterangan'    => 'Jaket berbagai model dan bahan',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
        ]);
    }
}