<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JadwalHarian;

class JadwalHarianSeeder extends Seeder
{
    public function run(): void
    {
        $jadwals = [
            ['jam_mulai' => '03:30', 'jam_selesai' => '05:00', 'kegiatan' => 'Qiyamul Lail & Tahajud', 'urutan' => 1],
            ['jam_mulai' => '05:00', 'jam_selesai' => '06:00', 'kegiatan' => 'Shalat Subuh Berjamaah & Tilawah', 'urutan' => 2],
            ['jam_mulai' => '06:00', 'jam_selesai' => '07:00', 'kegiatan' => 'Setoran Hafalan Pagi', 'urutan' => 3],
            ['jam_mulai' => '07:00', 'jam_selesai' => '07:30', 'kegiatan' => 'Makan Pagi & Persiapan Sekolah', 'urutan' => 4],
            ['jam_mulai' => '07:30', 'jam_selesai' => '13:00', 'kegiatan' => 'Kegiatan Belajar Mengajar (KBM)', 'urutan' => 5],
            ['jam_mulai' => '13:00', 'jam_selesai' => '14:00', 'kegiatan' => 'Shalat Dzuhur Berjamaah & Makan Siang', 'urutan' => 6],
            ['jam_mulai' => '14:00', 'jam_selesai' => '15:30', 'kegiatan' => 'Murajaa\'ah (Murojaah Hafalan)', 'urutan' => 7],
            ['jam_mulai' => '15:30', 'jam_selesai' => '16:30', 'kegiatan' => 'Shalat Ashar & Ekstrakurikuler', 'urutan' => 8],
            ['jam_mulai' => '18:00', 'jam_selesai' => '19:00', 'kegiatan' => 'Shalat Maghrib & Tilawah Al-Qur\'an', 'urutan' => 9],
            ['jam_mulai' => '19:00', 'jam_selesai' => '20:00', 'kegiatan' => 'Shalat Isya Berjamaah', 'urutan' => 10],
            ['jam_mulai' => '20:00', 'jam_selesai' => '21:30', 'kegiatan' => 'Belajar Malam & Setoran Hafalan', 'urutan' => 11],
            ['jam_mulai' => '21:30', 'jam_selesai' => '22:00', 'kegiatan' => 'Istirahat Malam', 'urutan' => 12],
        ];

        foreach ($jadwals as $jadwal) {
            JadwalHarian::firstOrCreate(
                ['kegiatan' => $jadwal['kegiatan'], 'jam_mulai' => $jadwal['jam_mulai']],
                $jadwal
            );
        }
    }
}
