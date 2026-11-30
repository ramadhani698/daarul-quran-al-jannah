<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $produks = [
            ['nama' => 'Madu Pesantren Premium', 'kategori' => 'Makanan', 'deskripsi' => 'Madu murni produksi santri dari peternakan lebah pesantren. Tanpa campuran, berkualitas tinggi.', 'harga' => 85000, 'gambar' => 'produk/madu.jpg', 'badge' => 'Best Seller', 'urutan' => 1, 'is_active' => true],
            ['nama' => 'Kopi Robusta Pesantren', 'kategori' => 'Makanan', 'deskripsi' => 'Kopi robusta pilihan yang ditanam dan diproses oleh santri di kebun pesantren.', 'harga' => 45000, 'gambar' => 'produk/kopi.jpg', 'badge' => 'Baru', 'urutan' => 2, 'is_active' => true],
            ['nama' => 'Baju Koko Daarul Qur\'an', 'kategori' => 'Merchandise', 'deskripsi' => 'Baju koko premium dengan bordir logo Daarul Qur\'an Al-Jannah. Tersedia berbagai ukuran.', 'harga' => 150000, 'gambar' => 'produk/koko.jpg', 'badge' => null, 'urutan' => 3, 'is_active' => true],
            ['nama' => 'Buku Panduan Tahfidz', 'kategori' => 'Buku', 'deskripsi' => 'Panduan lengkap metode tahfidz Al-Qur\'an yang digunakan di pesantren. Ditulis oleh para pengajar berpengalaman.', 'harga' => 65000, 'gambar' => 'produk/buku.jpg', 'badge' => null, 'urutan' => 4, 'is_active' => true],
        ];

        foreach ($produks as $produk) {
            Produk::firstOrCreate(
                ['nama' => $produk['nama']],
                $produk
            );
        }
    }
}
