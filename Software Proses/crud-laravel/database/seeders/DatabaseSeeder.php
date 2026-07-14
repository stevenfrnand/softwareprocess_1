<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $produks = [
            [
                'kode_produk' => 'PRD001',
                'nama_produk' => 'Laptop ASUS VivoBook',
                'kategori'    => 'Elektronik',
                'harga'       => 8500000,
                'stok'        => 15,
                'deskripsi'   => 'Laptop ringan cocok untuk pelajar dan pekerja.',
            ],
            [
                'kode_produk' => 'PRD002',
                'nama_produk' => 'Mouse Wireless Logitech',
                'kategori'    => 'Aksesoris',
                'harga'       => 150000,
                'stok'        => 50,
                'deskripsi'   => 'Mouse nirkabel dengan baterai tahan lama.',
            ],
            [
                'kode_produk' => 'PRD003',
                'nama_produk' => 'Keyboard Mechanical RGB',
                'kategori'    => 'Aksesoris',
                'harga'       => 750000,
                'stok'        => 25,
                'deskripsi'   => 'Keyboard mekanikal dengan lampu RGB.',
            ],
        ];

        foreach ($produks as $p) {
            Produk::create($p);
        }
    }
}
