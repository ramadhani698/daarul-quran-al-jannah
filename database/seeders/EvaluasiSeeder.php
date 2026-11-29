<?php

namespace Database\Seeders;

use App\Models\Evaluasi;
use Illuminate\Database\Seeder;

class EvaluasiSeeder extends Seeder
{
    public function run(): void
    {
        $evaluasis = [
            // Kolom Kiri
            [
                'tipe'      => 'kolom_kiri',
                'judul'     => 'Evaluasi Harian (Sabaq & Manzil)',
                'deskripsi' => 'Penyetoran hafalan baru (sabaq) dan murojaah hafalan lama (manzil) setiap hari bada shalat Shubuh dan bada shalat Ashar kepada musyrif halaqah masing-masing.',
                'urutan'    => 1,
            ],
            [
                'tipe'      => 'kolom_kiri',
                'judul'     => 'Evaluasi Mingguan (Tasmi Halaqah)',
                'deskripsi' => 'Ujian kelancaran hafalan mingguan yang diperdengarkan di hadapan teman satu halaqah guna menguji ketepatan tajwid, makharijul huruf, dan fashahah.',
                'urutan'    => 2,
            ],

            // Kolom Kanan
            [
                'tipe'      => 'kolom_kanan',
                'judul'     => 'Evaluasi Bulanan (Ujian Blok & Tahfidz Camp)',
                'deskripsi' => 'Pengujian hafalan kumulatif bulanan sebanyak 1/2 juz atau 1 juz penuh, dilengkapi laporan evaluasi adab, kedisiplinan asrama, dan kebersihan.',
                'urutan'    => 3,
            ],
            [
                'tipe'      => 'kolom_kanan',
                'judul'     => 'Evaluasi Semester (Imtihan & Tasmi Akbar)',
                'deskripsi' => 'Ujian akhir semester mencakup tes akademik, kitab kuning, serta tasmi hafalan 5 juz atau 30 juz sekali duduk yang disaksikan orang tua dan penguji bersanad.',
                'urutan'    => 4,
            ],
        ];

        foreach ($evaluasis as $evaluasi) {
            Evaluasi::firstOrCreate(
                ['judul' => $evaluasi['judul']],
                $evaluasi
            );
        }
    }
}
