<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Agenda;

class AgendaSeeder extends Seeder
{
    public function run(): void
    {
        $agendas = [
            ['judul' => 'Penerimaan Santri Baru 2026/2027', 'isi' => 'Penerimaan santri baru dengan orientasi, pengenalan lingkungan, dan pembagian kamar asrama.', 'tipe' => 'info', 'is_active' => true, 'urutan' => 1],
            ['judul' => 'Halaqah Nasional Tahfidz Al-Qur\'an', 'isi' => 'Kegiatan halaqah nasional yang dihadiri pesantren-pesantren tahfidz se-Indonesia.', 'tipe' => 'success', 'is_active' => true, 'urutan' => 2],
            ['judul' => 'Ujian Semester 1 Tahun Ajaran 2026/2027', 'isi' => 'Ujian semester mencakup ujian tertulis, ujian praktek, dan ujian tahfidz Al-Qur\'an.', 'tipe' => 'warning', 'is_active' => true, 'urutan' => 3],
        ];

        foreach ($agendas as $agenda) {
            Agenda::firstOrCreate(
                ['judul' => $agenda['judul']],
                $agenda
            );
        }
    }
}
