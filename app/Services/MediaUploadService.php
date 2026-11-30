<?php

namespace App\Services;

use App\Constants\StorageConstants;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Menangani logic upload file baru dan penggantian file lama
 * (replace) secara terpusat, dipakai oleh seluruh controller admin
 * yang memiliki field upload gambar/media.
 */
class MediaUploadService
{
    /**
     * Upload file baru; jika ada path file lama, hapus dari storage sebelum menyimpan yang baru.
     *
     * @param string|null $oldPath Path berkas lama yang akan diganti (jika ada)
     * @param UploadedFile $file Berkas baru yang diunggah
     * @param string $storagePath Direktori tujuan di disk publik
     * @return string Path berkas yang baru tersimpan
     */
    public function replace(?string $oldPath, UploadedFile $file, string $storagePath): string
    {
        if ($oldPath && Storage::disk(StorageConstants::DISK_PUBLIC)->exists($oldPath)) {
            Storage::disk(StorageConstants::DISK_PUBLIC)->delete($oldPath);
        }

        return $file->store($storagePath, StorageConstants::DISK_PUBLIC);
    }

    /**
     * Hapus berkas dari storage disk publik jika berkas ada.
     *
     * @param string|null $path Path berkas yang akan dihapus
     * @return bool True jika berhasil dihapus, false jika berkas tidak ditemukan/null
     */
    public function delete(?string $path): bool
    {
        if ($path && Storage::disk(StorageConstants::DISK_PUBLIC)->exists($path)) {
            return Storage::disk(StorageConstants::DISK_PUBLIC)->delete($path);
        }

        return false;
    }
}
