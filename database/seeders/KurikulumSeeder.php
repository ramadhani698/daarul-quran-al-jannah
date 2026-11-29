<?php

namespace Database\Seeders;

use App\Models\Kurikulum;
use Illuminate\Database\Seeder;

class KurikulumSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // Kolom Kiri
            [
                'tipe'      => 'kolom_kiri',
                'judul'     => 'Program Tahfidz Al-Qur\'an 30 Juz Bersanad',
                'poin_poin' => [
                    'Metode Talaqqi & Musyafahah bersanad ke Rasulullah SAW',
                    'Target hafalan minimal 1 juz per semester (intensif 3 tahun 30 juz)',
                    'Ujian Tasmi\' hafalan 5 juz, 10 juz, hingga 30 juz sekali duduk',
                    'Kajian matan Tajwid Tuhfatul Athfal dan Al-Jazariyyah',
                ],
                'urutan'    => 1,
            ],
            [
                'tipe'      => 'kolom_kiri',
                'judul'     => 'Dirasah Islamiyyah & Bahasa Arab Aktif',
                'poin_poin' => [
                    'Kewajiban berbahasa Arab aktif di lingkungan pondok sehari-hari',
                    'Kajian kitab kuning (Safinatun Naja, Jurumiyyah, Hadits Arbain)',
                    'Pelajaran Nahwu, Sharaf, Muthala\'ah, dan Insya\' bertahap',
                    'Praktik khutbah, ceramah, dan muhadharah berbahasa Arab',
                ],
                'urutan'    => 2,
            ],

            // Kolom Kanan
            [
                'tipe'      => 'kolom_kanan',
                'judul'     => 'Kurikulum Formal Kemenag & Kemendikbud',
                'poin_poin' => [
                    'Integrasi kurikulum sains, matematika, bahasa Inggris, dan IT',
                    'Asesmen Nasional Berbasis Komputer (ANBK) & Ujian Madrasah',
                    'Bimbingan sukses masuk PTN favorit dan Universitas Al-Azhar Mesir',
                    'Laboratorium komputer, IPA, dan perpustakaan digital',
                ],
                'urutan'    => 3,
            ],
            [
                'tipe'      => 'kolom_kanan',
                'judul'     => 'Pendidikan Karakter & Softskills Santri',
                'poin_poin' => [
                    'Pelatihan organisasi dan kepemimpinan santri (OSTDAQU)',
                    'Kewirausahaan santri dan pengelolaan agrobisnis pesantren',
                    'Praktek Pengabdian Masyarakat (PPM) santri kelas akhir',
                    'Pembiasaan shalat tahajjud, dhuha, dan shaum sunnah',
                ],
                'urutan'    => 4,
            ],
        ];

        foreach ($items as $item) {
            Kurikulum::firstOrCreate(
                ['judul' => $item['judul']],
                $item
            );
        }
    }
}
