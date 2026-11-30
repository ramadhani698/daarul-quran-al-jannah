<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Berita;

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        $beritas = [
            [
                'judul'           => 'Wisuda Tahfidz Angkatan ke-15 Daarul Qur\'an Al-Jannah',
                'slug'            => 'wisuda-tahfidz-angkatan-15',
                'excerpt'         => 'Pesantren Daarul Qur\'an Al-Jannah kembali mengadakan wisuda tahfidz untuk angkatan ke-15 dengan meluluskan 85 santri penghafal Al-Qur\'an.',
                'konten'          => '<p>Alhamdulillah, Pesantren Daarul Qur\'an Al-Jannah kembali mengadakan wisuda tahfidz untuk angkatan ke-15. Sebanyak 85 santri berhasil menyelesaikan hafalan Al-Qur\'an 30 juz dalam program intensif selama 3 tahun.</p><p>Acara wisuda ini dihadiri oleh para wali santri, tokoh ulama, serta perwakilan dari Kementerian Agama Kabupaten.</p>',
                'gambar'          => 'berita/wisuda.jpg',
                'tanggal_publish' => now()->subDays(5),
                'status'          => 'terbit',
            ],
            [
                'judul'           => 'Lomba Musabaqah Tahfidz Tingkat Provinsi: Santri Daarul Qur\'an Raih Juara',
                'slug'            => 'lomba-musabaqah-tahfidz-provinsi',
                'excerpt'         => 'Dua santri Pesantren Daarul Qur\'an Al-Jannah berhasil meraih juara 1 dan 2 dalam Lomba Musabaqah Tahfidz tingkat Provinsi Jawa Barat.',
                'konten'          => '<p>Kebanggaan kembali ditorehkan oleh santri Pesantren Daarul Qur\'an Al-Jannah. Dua santri kami berhasil meraih juara 1 dan 2 dalam Lomba Musabaqah Tahfidz tingkat Provinsi Jawa Barat yang diselenggarakan di Bandung.</p>',
                'gambar'          => 'berita/lomba.jpg',
                'tanggal_publish' => now()->subDays(12),
                'status'          => 'terbit',
            ],
            [
                'judul'           => 'Pesantren Daarul Qur\'an Al-Jannah Terima Kunjungan Delegasi dari Malaysia',
                'slug'            => 'kunjungan-delegasi-malaysia',
                'excerpt'         => 'Delegasi dari Pertubuhan Tahfiz Al-Qur\'an Malaysia berkunjung ke Pesantren Daarul Qur\'an Al-Jannah untuk studi banding program tahfidz.',
                'konten'          => '<p>Pesantren Daarul Qur\'an Al-Jannah menerima kunjungan delegasi dari Pertubuhan Tahfiz Al-Qur\'an Malaysia. Kunjungan ini bertujuan untuk studi banding metode pembelajaran tahfidz yang telah terbukti menghasilkan banyak hafidz berkualitas.</p>',
                'gambar'          => 'berita/kunjungan.jpg',
                'tanggal_publish' => now()->subDays(20),
                'status'          => 'terbit',
            ],
            [
                'judul'           => 'Program Beasiswa Santri Berprestasi Tahun Ajaran 2026/2027',
                'slug'            => 'program-beasiswa-santri-berprestasi',
                'excerpt'         => 'Pesantren membuka pendaftaran beasiswa bagi calon santri berprestasi dari keluarga kurang mampu untuk tahun ajaran 2026/2027.',
                'konten'          => '<p>Dalam rangka mendukung pendidikan berkualitas yang merata, Pesantren Daarul Qur\'an Al-Jannah membuka program beasiswa santri berprestasi untuk tahun ajaran 2026/2027.</p>',
                'gambar'          => 'berita/beasiswa.jpg',
                'tanggal_publish' => now()->subDays(30),
                'status'          => 'terbit',
            ],
            [
                'judul'           => 'Kegiatan Ramadan Camp: Memperkuat Hafalan di Bulan Suci',
                'slug'            => 'ramadan-camp-2026',
                'excerpt'         => 'Selama bulan Ramadan, pesantren mengadakan program Ramadan Camp khusus untuk memperkuat dan menambah hafalan santri.',
                'konten'          => '<p>Program Ramadan Camp merupakan agenda tahunan Pesantren Daarul Qur\'an Al-Jannah yang bertujuan untuk memanfaatkan momentum bulan suci Ramadan dalam memperkuat dan menambah hafalan Al-Qur\'an para santri.</p>',
                'gambar'          => 'berita/ramadan.jpg',
                'tanggal_publish' => now()->subDays(45),
                'status'          => 'terbit',
            ],
        ];

        foreach ($beritas as $berita) {
            Berita::firstOrCreate(
                ['slug' => $berita['slug']],
                $berita
            );
        }
    }
}
