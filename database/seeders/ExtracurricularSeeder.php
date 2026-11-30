<?php

namespace Database\Seeders;

use App\Models\Extracurricular;
use App\Models\ExtracurricularCategory;
use App\Models\ExtracurricularGallery;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ExtracurricularSeeder extends Seeder
{
    public function run(): void
    {
        $categoriesData = [
            [
                'name'  => 'Olahraga & Ketangkasan',
                'order' => 1,
                'items' => [
                    [
                        'title'             => 'Futsal & Sepak Bola',
                        'icon'              => 'trophy',
                        'short_description' => 'Latihan fisik, kekompakan tim, dan turnamen antar-pesantren.',
                        'description'       => 'Ekstrakurikuler futsal melatih ketangkasan, stamina, dan sportivitas santri dengan pelatih berlisensi.',
                        'order'             => 1,
                        'is_active'         => true,
                        'gallery'           => ['extracurricular/gallery/futsal.jpg'],
                    ],
                    [
                        'title'             => 'Pencak Silat Tapak Suci',
                        'icon'              => 'shield',
                        'short_description' => 'Bela diri tradisional berlandaskan akhlak mulia.',
                        'description'       => 'Melatih pertahanan diri, kelincahan gerak fisik, serta kedisiplinan mental santri.',
                        'order'             => 2,
                        'is_active'         => true,
                        'gallery'           => ['extracurricular/gallery/silat.jpg'],
                    ],
                    [
                        'title'             => 'Panahan (Archery Sunnah)',
                        'icon'              => 'target',
                        'short_description' => 'Olahraga sunnah melatih konsentrasi dan ketenangan.',
                        'description'       => 'Santri diajarkan teknik memanah standar nasional untuk melatih fokus dan kestabilan emosi.',
                        'order'             => 3,
                        'is_active'         => true,
                        'gallery'           => ['extracurricular/gallery/panahan.jpg'],
                    ],
                ],
            ],
            [
                'name'  => 'Seni & Budaya Islam',
                'order' => 2,
                'items' => [
                    [
                        'title'             => 'Hadroh & Marawis Shalawat',
                        'icon'              => 'music',
                        'short_description' => 'Seni rebana dan lantunan shalawat cinta Rasulullah.',
                        'description'       => 'Mengembangkan bakat seni suara dan irama perkusi Islami dalam melantunkan puji-pujian kepada Nabi SAW.',
                        'order'             => 4,
                        'is_active'         => true,
                        'gallery'           => ['extracurricular/gallery/hadroh.jpg'],
                    ],
                    [
                        'title'             => 'Kaligrafi Arab (Khath Islam)',
                        'icon'              => 'pen-tool',
                        'short_description' => 'Seni menulis indah ayat suci Al-Qur\'an.',
                        'description'       => 'Mempelajari berbagai kaidah penulisan khath naskhi, tsuluts, dan diwani dengan bimbingan kaligrafer profesional.',
                        'order'             => 5,
                        'is_active'         => true,
                        'gallery'           => ['extracurricular/gallery/placeholder.jpg'],
                    ],
                ],
            ],
            [
                'name'  => 'Bahasa & Keilmuan',
                'order' => 3,
                'items' => [
                    [
                        'title'             => 'Muhadharah 3 Bahasa (Arab, Inggris, Indo)',
                        'icon'              => 'mic',
                        'short_description' => 'Latihan public speaking dan pidato dakwah.',
                        'description'       => 'Melatih keberanian berbicara di depan umum menggunakan bahasa Arab, Inggris, dan Indonesia secara bergantian.',
                        'order'             => 6,
                        'is_active'         => true,
                        'gallery'           => ['extracurricular/gallery/placeholder.jpg'],
                    ],
                    [
                        'title'             => 'Karya Ilmiah Remaja (KIR) & Jurnalistik',
                        'icon'              => 'book-open',
                        'short_description' => 'Menulis artikel, buletin pesantren, dan riset sains.',
                        'description'       => 'Wadah bagi santri yang gemar menulis, liputan berita pesantren, dan eksplorasi karya ilmiah.',
                        'order'             => 7,
                        'is_active'         => true,
                        'gallery'           => ['extracurricular/gallery/placeholder.jpg'],
                    ],
                ],
            ],
            [
                'name'  => 'Keterampilan & Kepanduan',
                'order' => 4,
                'items' => [
                    [
                        'title'             => 'Pramuka Santri (Gerakan Kepanduan)',
                        'icon'              => 'compass',
                        'short_description' => 'Kemandirian, survival skill, dan kepedulian sosial.',
                        'description'       => 'Melatih kedisiplinan, pioneering, pertolongan pertama, dan perkemahan alam terbuka.',
                        'order'             => 8,
                        'is_active'         => true,
                        'gallery'           => ['extracurricular/gallery/placeholder.jpg'],
                    ],
                ],
            ],
        ];

        foreach ($categoriesData as $catData) {
            $category = ExtracurricularCategory::firstOrCreate(
                ['slug' => Str::slug($catData['name'])],
                [
                    'name'  => $catData['name'],
                    'slug'  => Str::slug($catData['name']),
                    'order' => $catData['order'],
                ]
            );

            foreach ($catData['items'] as $itemData) {
                $extracurricular = Extracurricular::firstOrCreate(
                    ['slug' => Str::slug($itemData['title'])],
                    [
                        'category_id'       => $category->id,
                        'title'             => $itemData['title'],
                        'slug'              => Str::slug($itemData['title']),
                        'icon'              => $itemData['icon'],
                        'short_description' => $itemData['short_description'],
                        'description'       => $itemData['description'],
                        'order'             => $itemData['order'],
                        'is_active'         => $itemData['is_active'],
                    ]
                );

                if (isset($itemData['gallery'])) {
                    foreach ($itemData['gallery'] as $galleryOrder => $imagePath) {
                        ExtracurricularGallery::firstOrCreate(
                            [
                                'extracurricular_id' => $extracurricular->id,
                                'image'              => $imagePath,
                            ],
                            [
                                'order' => $galleryOrder + 1,
                            ]
                        );
                    }
                }
            }
        }
    }
}
