<?php

namespace Database\Seeders;

use App\Models\Carousel;
use Illuminate\Database\Seeder;

class CarouselSeeder extends Seeder
{
    public function run(): void
    {
        $carousels = [
            ['image' => 'carousels/banner-1.jpg', 'order' => 1, 'is_active' => true],
            ['image' => 'carousels/banner-2.jpg', 'order' => 2, 'is_active' => true],
            ['image' => 'carousels/banner-3.jpg', 'order' => 3, 'is_active' => false],
        ];

        foreach ($carousels as $carousel) {
            Carousel::firstOrCreate(
                ['order' => $carousel['order']],
                $carousel
            );
        }
    }
}
