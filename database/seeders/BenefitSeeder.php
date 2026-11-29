<?php

namespace Database\Seeders;

use App\Models\Benefit;
use App\Models\BenefitImage;
use Illuminate\Database\Seeder;

class BenefitSeeder extends Seeder
{
    public function run(): void
    {
        $benefits = [
            ['title' => 'Pembinaan Tahfidz Intensif', 'description' => 'Program tahfidz Al-Qur\'an yang terstruktur dan intensif dibimbing oleh hafidz/hafidzah berpengalaman.', 'order' => 1],
            ['title' => 'Pendidikan Karakter Islami', 'description' => 'Pembentukan akhlak mulia dan karakter Islami melalui pembiasaan sehari-hari di lingkungan pesantren.', 'order' => 2],
            ['title' => 'Kurikulum Terpadu', 'description' => 'Perpaduan kurikulum nasional dengan kurikulum pesantren yang komprehensif dan berimbang.', 'order' => 3],
            ['title' => 'Lingkungan Kondusif', 'description' => 'Lingkungan asrama yang aman, nyaman, dan mendukung proses belajar santri secara optimal.', 'order' => 4],
        ];

        foreach ($benefits as $benefit) {
            Benefit::firstOrCreate(
                ['title' => $benefit['title']],
                $benefit
            );
        }

        $benefitImages = [
            ['position' => 'left', 'image' => 'benefit-images/left.jpg'],
            ['position' => 'center', 'image' => 'benefit-images/center.jpg'],
            ['position' => 'right', 'image' => 'benefit-images/right.jpg'],
        ];

        foreach ($benefitImages as $img) {
            BenefitImage::updateOrCreate(
                ['position' => $img['position']],
                ['image' => $img['image']]
            );
        }
    }
}
