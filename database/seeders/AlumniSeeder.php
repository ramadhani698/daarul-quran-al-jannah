<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Alumni;

class AlumniSeeder extends Seeder
{
    public function run(): void
    {
        $alumnis = [
            ['tipe' => 'kiprah', 'nama' => 'Dr. Hafidz Ahmad Maulana', 'tahun_lulus' => 2015, 'hafalan_juz' => 30, 'profesi_atau_kampus' => 'Dokter Spesialis — RS Islam Jakarta', 'badge' => 'Hafidz 30 Juz', 'deskripsi' => 'Alumnus berprestasi yang kini menjadi dokter spesialis sekaligus aktif mengajar tahfidz di masjid.', 'foto' => 'alumni/ahmad.jpg', 'urutan' => 1, 'is_active' => true],
            ['tipe' => 'kiprah', 'nama' => 'Ustadz Muhammad Farid, Lc.', 'tahun_lulus' => 2012, 'hafalan_juz' => 30, 'profesi_atau_kampus' => 'Pengajar — Universitas Al-Azhar Cairo', 'badge' => 'Hafidz 30 Juz', 'deskripsi' => 'Melanjutkan studi ke Universitas Al-Azhar Cairo dan kini aktif mengajar ilmu-ilmu Islam.', 'foto' => 'alumni/ilham.jpg', 'urutan' => 2, 'is_active' => true],
            ['tipe' => 'sebaran', 'nama' => 'Ir. Abdullah Shaleh', 'tahun_lulus' => 2010, 'hafalan_juz' => 30, 'profesi_atau_kampus' => 'Engineer — Pertamina', 'badge' => 'Hafidz 30 Juz', 'deskripsi' => 'Bekerja sebagai insinyur di Pertamina sambil aktif dalam kegiatan dakwah.', 'foto' => 'alumni/placeholder.jpg', 'urutan' => 3, 'is_active' => true],
            ['tipe' => 'sebaran', 'nama' => 'Hafidz Zaki Mubarok', 'tahun_lulus' => 2018, 'hafalan_juz' => 30, 'profesi_atau_kampus' => 'Pengusaha Muslim', 'badge' => 'Hafidz 30 Juz', 'deskripsi' => 'Membangun bisnis halal dan aktif dalam program pemberdayaan ekonomi umat.', 'foto' => 'alumni/placeholder.jpg', 'urutan' => 4, 'is_active' => true],
            ['tipe' => 'kiprah', 'nama' => 'Ustadzah Maryam Fatimah, M.Pd.', 'tahun_lulus' => 2014, 'hafalan_juz' => 30, 'profesi_atau_kampus' => 'Kepala Sekolah — SD Islam Terpadu', 'badge' => 'Hafidzah 30 Juz', 'deskripsi' => 'Mendedikasikan diri di dunia pendidikan Islam dan kini memimpin sekolah Islam terpadu.', 'foto' => 'alumni/maryam.jpg', 'urutan' => 5, 'is_active' => true],
        ];

        foreach ($alumnis as $alumni) {
            Alumni::firstOrCreate(
                ['nama' => $alumni['nama']],
                $alumni
            );
        }
    }
}
