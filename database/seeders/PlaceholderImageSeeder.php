<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PlaceholderImageSeeder extends Seeder
{
    /**
     * Buat file placeholder dummy jika belum ada agar semua gambar di tabel admin & frontend langsung tampil rapi.
     */
    public function run(): void
    {
        $images = [
            // Carousels
            ['path' => 'carousels/banner-1.jpg', 'text' => 'Pesantren Daarul Quran 1', 'w' => 1200, 'h' => 600, 'rgb' => [13, 148, 136]],
            ['path' => 'carousels/banner-2.jpg', 'text' => 'Penerimaan Santri Baru', 'w' => 1200, 'h' => 600, 'rgb' => [14, 116, 144]],
            ['path' => 'carousels/banner-3.jpg', 'text' => 'Tahfidz Al-Quran 30 Juz', 'w' => 1200, 'h' => 600, 'rgb' => [15, 118, 110]],

            // Benefit Images
            ['path' => 'benefit-images/left.jpg', 'text' => 'Gedung Asrama Santri', 'w' => 600, 'h' => 600, 'rgb' => [20, 184, 166]],
            ['path' => 'benefit-images/center.jpg', 'text' => 'Masjid Jami Al-Jannah', 'w' => 600, 'h' => 600, 'rgb' => [13, 148, 136]],
            ['path' => 'benefit-images/right.jpg', 'text' => 'Laboratorium Terpadu', 'w' => 600, 'h' => 600, 'rgb' => [15, 118, 110]],

            // Berita
            ['path' => 'berita/wisuda.jpg', 'text' => 'Wisuda Tahfidz Angkatan 15', 'w' => 800, 'h' => 500, 'rgb' => [13, 148, 136]],
            ['path' => 'berita/lomba.jpg', 'text' => 'Musabaqah Tahfidz Provinsi', 'w' => 800, 'h' => 500, 'rgb' => [180, 83, 9]],
            ['path' => 'berita/kunjungan.jpg', 'text' => 'Delegasi Malaysia', 'w' => 800, 'h' => 500, 'rgb' => [3, 105, 161]],
            ['path' => 'berita/beasiswa.jpg', 'text' => 'Program Beasiswa Santri', 'w' => 800, 'h' => 500, 'rgb' => [4, 120, 87]],
            ['path' => 'berita/ramadan.jpg', 'text' => 'Ramadan Camp Santri', 'w' => 800, 'h' => 500, 'rgb' => [109, 40, 217]],

            // Galeri
            ['path' => 'galeri/placeholder.jpg', 'text' => 'Galeri Foto Pesantren', 'w' => 800, 'h' => 600, 'rgb' => [13, 148, 136]],
            ['path' => 'galeri/wisuda.jpg', 'text' => 'Wisuda Santri Tahfidz', 'w' => 800, 'h' => 600, 'rgb' => [13, 148, 136]],
            ['path' => 'galeri/kbm.jpg', 'text' => 'Suasana KBM Kelas', 'w' => 800, 'h' => 600, 'rgb' => [14, 116, 144]],
            ['path' => 'galeri/olahraga.jpg', 'text' => 'Olahraga Pagi Santri', 'w' => 800, 'h' => 600, 'rgb' => [4, 120, 87]],
            ['path' => 'galeri/lomba.jpg', 'text' => 'Juara Lomba Tahfidz', 'w' => 800, 'h' => 600, 'rgb' => [180, 83, 9]],
            ['path' => 'galeri/bukber.jpg', 'text' => 'Buka Bersama Santri', 'w' => 800, 'h' => 600, 'rgb' => [109, 40, 217]],
            ['path' => 'galeri/kunjungan.jpg', 'text' => 'Kunjungan Wali Santri', 'w' => 800, 'h' => 600, 'rgb' => [3, 105, 161]],

            // Produk
            ['path' => 'produk/placeholder.jpg', 'text' => 'Produk Pesantren', 'w' => 600, 'h' => 600, 'rgb' => [13, 148, 136]],
            ['path' => 'produk/madu.jpg', 'text' => 'Madu Murni Pesantren', 'w' => 600, 'h' => 600, 'rgb' => [217, 119, 6]],
            ['path' => 'produk/kopi.jpg', 'text' => 'Kopi Robusta Pilihan', 'w' => 600, 'h' => 600, 'rgb' => [120, 53, 15]],
            ['path' => 'produk/koko.jpg', 'text' => 'Baju Koko Eksklusif', 'w' => 600, 'h' => 600, 'rgb' => [13, 148, 136]],
            ['path' => 'produk/buku.jpg', 'text' => 'Buku Panduan Tahfidz', 'w' => 600, 'h' => 600, 'rgb' => [3, 105, 161]],

            // Alumni
            ['path' => 'alumni/placeholder.jpg', 'text' => 'Foto Alumni', 'w' => 400, 'h' => 400, 'rgb' => [13, 148, 136]],
            ['path' => 'alumni/ahmad.jpg', 'text' => 'Ahmad Fauzi', 'w' => 400, 'h' => 400, 'rgb' => [13, 148, 136]],
            ['path' => 'alumni/fatimah.jpg', 'text' => 'Fatimah Az-Zahra', 'w' => 400, 'h' => 400, 'rgb' => [14, 116, 144]],
            ['path' => 'alumni/ilham.jpg', 'text' => 'M. Ilham Pratama', 'w' => 400, 'h' => 400, 'rgb' => [4, 120, 87]],
            ['path' => 'alumni/maryam.jpg', 'text' => 'Maryam Salsabila', 'w' => 400, 'h' => 400, 'rgb' => [109, 40, 217]],

            // Character Carousel
            ['path' => 'character-carousel/placeholder.jpg', 'text' => 'Pendidikan Karakter', 'w' => 800, 'h' => 500, 'rgb' => [13, 148, 136]],
            ['path' => 'character-carousel/character-1.jpg', 'text' => 'Kemandirian Asrama', 'w' => 800, 'h' => 500, 'rgb' => [13, 148, 136]],
            ['path' => 'character-carousel/character-2.jpg', 'text' => 'Adab & Akhlak Mulia', 'w' => 800, 'h' => 500, 'rgb' => [14, 116, 144]],
            ['path' => 'character-carousel/character-3.jpg', 'text' => 'Cinta Al-Quran', 'w' => 800, 'h' => 500, 'rgb' => [4, 120, 87]],
            ['path' => 'character-carousel/character-4.jpg', 'text' => 'Jiwa Sosial & Peduli', 'w' => 800, 'h' => 500, 'rgb' => [180, 83, 9]],

            // Extracurricular Gallery
            ['path' => 'extracurricular/gallery/placeholder.jpg', 'text' => 'Ekstrakurikuler', 'w' => 800, 'h' => 500, 'rgb' => [13, 148, 136]],
            ['path' => 'extracurricular/gallery/futsal.jpg', 'text' => 'Futsal Santri', 'w' => 800, 'h' => 500, 'rgb' => [4, 120, 87]],
            ['path' => 'extracurricular/gallery/silat.jpg', 'text' => 'Pencak Silat', 'w' => 800, 'h' => 500, 'rgb' => [180, 83, 9]],
            ['path' => 'extracurricular/gallery/panahan.jpg', 'text' => 'Panahan Sunnah', 'w' => 800, 'h' => 500, 'rgb' => [3, 105, 161]],
            ['path' => 'extracurricular/gallery/hadroh.jpg', 'text' => 'Hadroh & Shalawat', 'w' => 800, 'h' => 500, 'rgb' => [109, 40, 217]],

            // Sejarah
            ['path' => 'sejarah/placeholder.jpg', 'text' => 'Sejarah Pesantren', 'w' => 800, 'h' => 500, 'rgb' => [13, 148, 136]],
            ['path' => 'sejarah/pesantren.jpg', 'text' => 'Gedung Awal Pesantren', 'w' => 800, 'h' => 500, 'rgb' => [13, 148, 136]],
            ['path' => 'sejarah/yayasan.jpg', 'text' => 'Pendiri Yayasan Al-Jannah', 'w' => 800, 'h' => 500, 'rgb' => [14, 116, 144]],

            // Info Santri
            ['path' => 'info-santri/placeholder.jpg', 'text' => 'Prestasi Santri', 'w' => 500, 'h' => 500, 'rgb' => [13, 148, 136]],
            ['path' => 'info-santri/santri-1.jpg', 'text' => 'Ahmad Fauzi', 'w' => 500, 'h' => 500, 'rgb' => [13, 148, 136]],
            ['path' => 'info-santri/santri-2.jpg', 'text' => 'Muhammad Ilyas', 'w' => 500, 'h' => 500, 'rgb' => [14, 116, 144]],
            ['path' => 'info-santri/santri-3.jpg', 'text' => 'Ibrahim Khalil', 'w' => 500, 'h' => 500, 'rgb' => [180, 83, 9]],
            ['path' => 'info-santri/santri-4.jpg', 'text' => 'Zaid Muhtadi', 'w' => 500, 'h' => 500, 'rgb' => [4, 120, 87]],
        ];

        foreach ($images as $imgData) {
            $fullPath = storage_path('app/public/' . $imgData['path']);
            $dir = dirname($fullPath);
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            if (!file_exists($fullPath) && extension_loaded('gd')) {
                $img = imagecreatetruecolor($imgData['w'], $imgData['h']);
                [$r, $g, $b] = $imgData['rgb'];
                $bg = imagecolorallocate($img, $r, $g, $b);
                imagefilledrectangle($img, 0, 0, $imgData['w'], $imgData['h'], $bg);
                $white = imagecolorallocate($img, 255, 255, 255);
                $text = $imgData['text'];
                $font = 5;
                $textX = max(10, (int)(($imgData['w'] - strlen($text) * 9) / 2));
                $textY = (int)(($imgData['h'] - 16) / 2);
                imagestring($img, $font, $textX, $textY, $text, $white);
                imagejpeg($img, $fullPath, 90);
                imagedestroy($img);
            }
        }
    }
}
