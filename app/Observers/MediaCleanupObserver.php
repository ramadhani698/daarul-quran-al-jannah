<?php

namespace App\Observers;

use App\Constants\StorageConstants;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * Menghapus file media terkait dari storage disk publik secara otomatis
 * saat record model dihapus, mencegah orphaned file menumpuk di disk.
 */
class MediaCleanupObserver
{
    /**
     * Handle the Model "deleting" event.
     *
     * @param Model $model Instance model yang sedang dalam proses penghapusan
     * @return void
     */
    public function deleting(Model $model): void
    {
        $column = property_exists($model, 'mediaColumn') ? $model->mediaColumn : ($model->mediaColumn ?? null);

        if ($column && ! empty($model->{$column})) {
            if (Storage::disk(StorageConstants::DISK_PUBLIC)->exists($model->{$column})) {
                Storage::disk(StorageConstants::DISK_PUBLIC)->delete($model->{$column});
            }
        }
    }
}
