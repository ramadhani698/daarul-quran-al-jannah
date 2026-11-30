<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mudabbir;

class MudabbirSeeder extends Seeder
{
    public function run(): void
    {
        $mudabbirs = [
            ['kamar' => 'Asrama Abu Bakar - Kamar 1', 'nama' => 'Ustadz Ali Muttaqin', 'urutan' => 1, 'aktif' => true],
            ['kamar' => 'Asrama Abu Bakar - Kamar 2', 'nama' => 'Ustadz Hasan Basri', 'urutan' => 2, 'aktif' => true],
            ['kamar' => 'Asrama Umar - Kamar 1', 'nama' => 'Ustadz Zain Al-Abidin', 'urutan' => 3, 'aktif' => true],
            ['kamar' => 'Asrama Umar - Kamar 2', 'nama' => 'Ustadz Yahya Mansur', 'urutan' => 4, 'aktif' => true],
        ];

        foreach ($mudabbirs as $mudabbir) {
            Mudabbir::firstOrCreate(
                ['kamar' => $mudabbir['kamar'], 'nama' => $mudabbir['nama']],
                $mudabbir
            );
        }
    }
}
