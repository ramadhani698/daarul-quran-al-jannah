<?php

namespace Database\Seeders;

use App\Models\CuriculumItem;
use App\Models\CuriculumSection;
use Illuminate\Database\Seeder;

class CuriculumSeeder extends Seeder
{
    public function run(): void
    {
        CuriculumSection::firstOrCreate(
            ['id' => 1],
            [
                'title' => 'Kurikulum Terpadu & Unggulan',
                'intro' => 'Pesantren Daarul Qur\'an Al-Jannah memadukan kurikulum kepesantrenan salaf dan modern dengan kurikulum nasional Kemendikbud, menghasilkan santri yang mutafaqqih fiddin dan cakap menghadapi tantangan zaman.',
            ]
        );

        $items = [
            [
                'icon'        => 'book-open',
                'title'       => 'Tahfidz Al-Qur\'an Intensif',
                'description' => 'Target hafalan mutqin 30 juz dengan bimbingan metode talaqqi dan tasmi berkala bersama masyayikh.',
                'order'       => 1,
                'is_active'   => true,
            ],
            [
                'icon'        => 'languages',
                'title'       => 'Dirasah Islamiyyah & Bahasa Arab',
                'description' => 'Pendalaman ilmu syar\'i (Fiqih, Aqidah, Hadits) dengan pengantar bahasa Arab aktif sehari-hari.',
                'order'       => 2,
                'is_active'   => true,
            ],
            [
                'icon'        => 'graduation-cap',
                'title'       => 'Kurikulum Nasional (Kemenag & Kemendikbud)',
                'description' => 'Pendidikan formal jenjang SMP/SMA dengan kurikulum sains, matematika, dan bahasa Inggris.',
                'order'       => 3,
                'is_active'   => true,
            ],
            [
                'icon'        => 'cpu',
                'title'       => 'Sains & Teknologi Terapan',
                'description' => 'Penguasaan literasi digital, dasar koding, dan riset sains untuk membekali masa depan santri.',
                'order'       => 4,
                'is_active'   => true,
            ],
            [
                'icon'        => 'shield-check',
                'title'       => 'Pendidikan Karakter & Kepemimpinan',
                'description' => 'Pembiasaan adab, kemandirian, kepemimpinan organisasi santri, dan kepekaan sosial.',
                'order'       => 5,
                'is_active'   => true,
            ],
        ];

        foreach ($items as $item) {
            CuriculumItem::firstOrCreate(
                ['title' => $item['title']],
                $item
            );
        }
    }
}
