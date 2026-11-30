<?php

namespace Database\Seeders;

use App\Models\Sejarah;
use App\Models\SejarahImage;
use Illuminate\Database\Seeder;

class SejarahSeeder extends Seeder
{
    public function run(): void
    {
        $sejarahPesantren = Sejarah::firstOrCreate(
            ['tipe' => Sejarah::TIPE_PESANTREN],
            [
                'judul'  => 'Perjalanan Berdirinya Pesantren Daarul Qur\'an Al-Jannah',
                'konten' => '<p>Pesantren Daarul Qur\'an Al-Jannah didirikan dengan visi melahirkan generasi Qur\'ani yang berkarakter mulia, cerdas spiritual, dan berwawasan global. Dimulai dari sebuah halaqah tahfidz sederhana di lingkungan perkampungan yang asri, pesantren ini tumbuh berkat doa, ketulusan para perintis, dan dukungan para muhsinin.</p><p>Kini, Pesantren Daarul Qur\'an Al-Jannah telah menjadi wadah ribuan santri menuntut ilmu syar\'i, menghafal Al-Qur\'an 30 juz secara mutqin, serta menguasai sains dan bahasa internasional.</p>',
            ]
        );

        SejarahImage::firstOrCreate(
            [
                'sejarah_id' => $sejarahPesantren->id,
                'gambar'     => 'sejarah/pesantren.jpg',
            ],
            [
                'urutan' => 1,
            ]
        );

        $sejarahYayasan = Sejarah::firstOrCreate(
            ['tipe' => Sejarah::TIPE_YAYASAN],
            [
                'judul'  => 'Sejarah Yayasan Al-Jannah Darussalam',
                'konten' => '<p>Yayasan Al-Jannah Darussalam didirikan sebagai badan hukum pengelola pesantren yang amanah, akuntabel, dan profesional. Yayasan menaungi pengembangan sarana prasarana pendidikan, program beasiswa dhuafa dan yatim, serta dakwah sosial kemasyarakatan.</p><p>Dengan semangat pengabdian tanpa pamrih, yayasan terus berkomitmen menghadirkan fasilitas belajar yang layak, nyaman, dan kondusif bagi seluruh santri dan civitas pesantren.</p>',
            ]
        );

        SejarahImage::firstOrCreate(
            [
                'sejarah_id' => $sejarahYayasan->id,
                'gambar'     => 'sejarah/yayasan.jpg',
            ],
            [
                'urutan' => 1,
            ]
        );
    }
}
