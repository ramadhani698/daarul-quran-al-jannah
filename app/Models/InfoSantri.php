<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use App\Observers\MediaCleanupObserver;

#[ObservedBy([MediaCleanupObserver::class])]
class InfoSantri extends Model
{
    /**
     * Kolom media yang dikelola oleh MediaCleanupObserver.
     */
    public string $mediaColumn = 'foto';

    protected $fillable = [
        'foto',
        'kategori',
        'judul',
        'deskripsi',
        'nama',
        'kelas',
        'tahun',
        'urutan',
    ];
}
