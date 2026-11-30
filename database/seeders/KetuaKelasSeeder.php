<?php

namespace Database\Seeders;

use App\Constants\OrganisasiConstants;
use App\Models\KetuaKelas;
use Illuminate\Database\Seeder;

class KetuaKelasSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_kelas' => 'Kelas VII A', 'nama_ketua' => 'Ahmad Syafi\'i', 'icon' => OrganisasiConstants::DEFAULT_ICON_KELAS, 'urutan' => 1, 'aktif' => true],
            ['nama_kelas' => 'Kelas VIII A', 'nama_ketua' => 'Muhammad Ilyas', 'icon' => OrganisasiConstants::DEFAULT_ICON_KELAS, 'urutan' => 2, 'aktif' => true],
            ['nama_kelas' => 'Kelas IX A', 'nama_ketua' => 'Ibrahim Khalil', 'icon' => OrganisasiConstants::DEFAULT_ICON_KELAS, 'urutan' => 3, 'aktif' => true],
            ['nama_kelas' => 'Kelas X A', 'nama_ketua' => 'Ismail Hanafi', 'icon' => OrganisasiConstants::DEFAULT_ICON_KELAS, 'urutan' => 4, 'aktif' => true],
        ];

        foreach ($data as $item) {
            KetuaKelas::firstOrCreate(
                ['nama_kelas' => $item['nama_kelas']],
                $item
            );
        }
    }
}
