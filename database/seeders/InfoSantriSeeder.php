<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\InfoSantri;

class InfoSantriSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kategori' => 'Tahfidz', 'judul' => 'Juara 1 Musabaqah Tahfidz Tingkat Nasional', 'deskripsi' => 'Berhasil menghafal 30 juz dengan tartil dan meraih juara 1 dalam kompetisi tingkat nasional.', 'nama' => 'Ahmad Fauzi', 'kelas' => 'Kelas IX Tahfidz', 'tahun' => 2025, 'foto' => 'info-santri/santri-1.jpg'],
            ['kategori' => 'Akademik', 'judul' => 'Juara 2 Olimpiade Matematika Tingkat Provinsi', 'deskripsi' => 'Meraih juara 2 dalam olimpiade matematika tingkat provinsi mewakili kabupaten.', 'nama' => 'Muhammad Ilyas', 'kelas' => 'Kelas VIII A', 'tahun' => 2025, 'foto' => 'info-santri/santri-2.jpg'],
            ['kategori' => 'Seni', 'judul' => 'Juara 1 Lomba Kaligrafi Islam', 'deskripsi' => 'Meraih juara 1 dalam lomba kaligrafi Islam kategori naskhi tingkat nasional.', 'nama' => 'Ibrahim Khalil', 'kelas' => 'Kelas X A', 'tahun' => 2024, 'foto' => 'info-santri/santri-3.jpg'],
            ['kategori' => 'Dakwah', 'judul' => 'Juara 1 Lomba Ceramah Bahasa Arab', 'deskripsi' => 'Meraih juara 1 dalam lomba ceramah berbahasa Arab tingkat provinsi.', 'nama' => 'Zaid Muhtadi', 'kelas' => 'Kelas XI', 'tahun' => 2024, 'foto' => 'info-santri/santri-4.jpg'],
        ];

        foreach ($data as $item) {
            InfoSantri::firstOrCreate(
                ['nama' => $item['nama'], 'judul' => $item['judul']],
                $item
            );
        }
    }
}
