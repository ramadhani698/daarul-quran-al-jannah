<?php

namespace Database\Seeders;

use App\Models\OstdaquPosition;
use Illuminate\Database\Seeder;
use RuntimeException;

class OstdaquSeeder extends Seeder
{
    public function run(): void
    {
        $daftarJabatanConfig = config('organisasi.jabatan', []);

        $personil = [
            ['jabatan' => 'Ketua OSTDAQU', 'nama' => 'Ahmad Fauzi Ramadhan', 'urutan' => 1, 'aktif' => true],
            ['jabatan' => 'Wakil Ketua', 'nama' => 'Muhammad Rizki Pratama', 'urutan' => 2, 'aktif' => true],
            ['jabatan' => 'Sekretaris', 'nama' => 'Abdullah Hakim', 'urutan' => 3, 'aktif' => true],
            ['jabatan' => 'Bendahara', 'nama' => 'Umar Faruq', 'urutan' => 4, 'aktif' => true],
            ['jabatan' => 'Bagian Keamanan', 'nama' => 'Salman Al-Farisi', 'urutan' => 5, 'aktif' => true],
        ];

        foreach ($personil as $item) {
            $jabatanInfo = $daftarJabatanConfig[$item['jabatan']] ?? null;

            if (! $jabatanInfo) {
                throw new RuntimeException(
                    "Jabatan '{$item['jabatan']}' di OstdaquSeeder tidak ditemukan di config('organisasi.jabatan'). Mohon periksa kembali definisi jabatan di config/organisasi.php."
                );
            }

            OstdaquPosition::firstOrCreate(
                ['jabatan' => $item['jabatan']],
                [
                    'jabatan' => $item['jabatan'],
                    'nama'    => $item['nama'],
                    'icon'    => $jabatanInfo['icon'],
                    'tipe'    => $jabatanInfo['tipe'],
                    'urutan'  => $item['urutan'],
                    'aktif'   => $item['aktif'],
                ]
            );
        }
    }
}
