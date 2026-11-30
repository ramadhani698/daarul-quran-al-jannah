<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Stat;

class StatSeeder extends Seeder
{
    public function run(): void
    {
        $stats = [
            ['icon' => 'fas fa-user-graduate', 'number' => '500+', 'label' => 'Santri Aktif', 'order' => 1, 'is_active' => true],
            ['icon' => 'fas fa-users', 'number' => '1.200+', 'label' => 'Alumni', 'order' => 2, 'is_active' => true],
            ['icon' => 'fas fa-book-open', 'number' => '300+', 'label' => 'Hafidz/Hafidzah', 'order' => 3, 'is_active' => true],
            ['icon' => 'fas fa-award', 'number' => '50+', 'label' => 'Prestasi Nasional', 'order' => 4, 'is_active' => true],
        ];

        foreach ($stats as $stat) {
            Stat::firstOrCreate(
                ['label' => $stat['label']],
                $stat
            );
        }
    }
}
