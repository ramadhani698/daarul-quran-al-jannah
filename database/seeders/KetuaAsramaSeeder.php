<?php

namespace Database\Seeders;

use App\Constants\OrganisasiConstants;
use App\Models\KetuaAsrama;
use Illuminate\Database\Seeder;

class KetuaAsramaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_asrama' => 'Asrama Abu Bakar Ash-Shiddiq', 'nama_ketua' => 'Faisal Rahman', 'icon' => OrganisasiConstants::DEFAULT_ICON_ASRAMA, 'urutan' => 1, 'aktif' => true],
            ['nama_asrama' => 'Asrama Umar bin Khattab', 'nama_ketua' => 'Ridwan Mukhlis', 'icon' => OrganisasiConstants::DEFAULT_ICON_ASRAMA, 'urutan' => 2, 'aktif' => true],
            ['nama_asrama' => 'Asrama Utsman bin Affan', 'nama_ketua' => 'Naufal Hadi', 'icon' => OrganisasiConstants::DEFAULT_ICON_ASRAMA, 'urutan' => 3, 'aktif' => true],
        ];

        foreach ($data as $item) {
            KetuaAsrama::firstOrCreate(
                ['nama_asrama' => $item['nama_asrama']],
                $item
            );
        }
    }
}
