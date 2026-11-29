<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Prestasi;

class PrestasiSeeder extends Seeder
{
    public function run(): void
    {
        $prestasis = [
            ['judul' => 'Juara 1 Musabaqah Tahfidz Nasional', 'deskripsi' => 'Santri kami berhasil meraih juara 1 dalam ajang Musabaqah Tahfidz Al-Qur\'an tingkat nasional yang diselenggarakan di Jakarta.', 'urutan' => 1, 'is_active' => true],
            ['judul' => 'Juara 2 Olimpiade Sains Pesantren Tingkat Provinsi', 'deskripsi' => 'Tim santri Daarul Qur\'an meraih juara 2 dalam Olimpiade Sains Pesantren tingkat Provinsi Jawa Barat bidang Matematika.', 'urutan' => 2, 'is_active' => true],
            ['judul' => 'Penghargaan Pesantren Terbaik Kabupaten', 'deskripsi' => 'Pesantren Daarul Qur\'an Al-Jannah mendapatkan penghargaan sebagai pesantren terbaik dalam penyelenggaraan pendidikan karakter.', 'urutan' => 3, 'is_active' => true],
            ['judul' => 'Juara 1 Lomba Kaligrafi Tingkat Nasional', 'deskripsi' => 'Santri berbakat kami meraih juara 1 dalam Lomba Kaligrafi Islam tingkat nasional kategori naskhi.', 'urutan' => 4, 'is_active' => true],
        ];

        foreach ($prestasis as $prestasi) {
            Prestasi::firstOrCreate(
                ['judul' => $prestasi['judul']],
                $prestasi
            );
        }
    }
}
