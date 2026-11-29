<?php

namespace Database\Seeders;

use App\Models\CharacterCarousel;
use App\Models\CharacterSection;
use Illuminate\Database\Seeder;

class CharacterSeeder extends Seeder
{
    public function run(): void
    {
        CharacterSection::firstOrCreate(
            ['id' => 1],
            [
                'section_title' => 'Pendidikan Karakter',
                'title'         => 'Membina Jiwa Pemimpin Berakhlak Qur\'ani',
                'description'   => 'Di Pesantren Daarul Qur\'an Al-Jannah, pembentukan karakter tidak hanya lewat teori di kelas, melainkan terinternalisasi dalam siklus 24 jam kehidupan asrama santri — mulai dari disiplin bangun pagi, shalat berjamaah tepat waktu, kemandirian, hingga adab dan keteladanan.',
            ]
        );

        $items = [
            [
                'title'     => 'Kemandirian & Kedisiplinan Asrama',
                'image'     => 'character-carousel/character-1.jpg',
                'order'     => 1,
                'is_active' => true,
            ],
            [
                'title'     => 'Keteladanan Adab & Akhlak Karimah',
                'image'     => 'character-carousel/character-2.jpg',
                'order'     => 2,
                'is_active' => true,
            ],
            [
                'title'     => 'Kecintaan Terhadap Al-Qur\'an',
                'image'     => 'character-carousel/character-3.jpg',
                'order'     => 3,
                'is_active' => true,
            ],
            [
                'title'     => 'Jiwa Sosial & Kepedulian Umat',
                'image'     => 'character-carousel/character-4.jpg',
                'order'     => 4,
                'is_active' => true,
            ],
        ];

        foreach ($items as $item) {
            CharacterCarousel::firstOrCreate(
                ['title' => $item['title']],
                $item
            );
        }
    }
}
