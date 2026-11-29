<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Galeri;

class GaleriSeeder extends Seeder
{
    public function run(): void
    {
        $galeris = [
            ['judul' => 'Wisuda Tahfidz Angkatan ke-15', 'deskripsi' => 'Momen wisuda para santri penghafal Al-Qur\'an angkatan ke-15.', 'kategori' => 'Wisuda', 'foto' => 'galeri/wisuda.jpg', 'urutan' => 1, 'is_active' => true],
            ['judul' => 'Kegiatan Belajar Mengajar', 'deskripsi' => 'Suasana KBM di kelas tahfidz pesantren.', 'kategori' => 'Akademik', 'foto' => 'galeri/kbm.jpg', 'urutan' => 2, 'is_active' => true],
            ['judul' => 'Olahraga Pagi Santri', 'deskripsi' => 'Kegiatan olahraga pagi yang rutin dilaksanakan setiap hari.', 'kategori' => 'Kegiatan', 'foto' => 'galeri/olahraga.jpg', 'urutan' => 3, 'is_active' => true],
            ['judul' => 'Lomba Musabaqah Tahfidz', 'deskripsi' => 'Santri mengikuti lomba musabaqah tahfidz tingkat provinsi.', 'kategori' => 'Prestasi', 'foto' => 'galeri/lomba.jpg', 'urutan' => 4, 'is_active' => true],
            ['judul' => 'Buka Puasa Bersama Ramadan', 'deskripsi' => 'Kegiatan buka puasa bersama seluruh santri dan pengajar.', 'kategori' => 'Kegiatan', 'foto' => 'galeri/bukber.jpg', 'urutan' => 5, 'is_active' => true],
            ['judul' => 'Kunjungan Orang Tua Santri', 'deskripsi' => 'Momen kunjungan orang tua santri setiap akhir bulan.', 'kategori' => 'Kegiatan', 'foto' => 'galeri/kunjungan.jpg', 'urutan' => 6, 'is_active' => true],
        ];

        foreach ($galeris as $galeri) {
            Galeri::firstOrCreate(
                ['judul' => $galeri['judul']],
                $galeri
            );
        }
    }
}
