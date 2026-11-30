<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use App\Observers\MediaCleanupObserver;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[ObservedBy([MediaCleanupObserver::class])]
class Galeri extends Model
{
    /**
     * Kolom media yang dikelola oleh MediaCleanupObserver.
     */
    public string $mediaColumn = 'foto';

    use HasFactory;

    protected $table = 'galeris';

    protected $fillable = [
        'foto',
        'judul',
        'deskripsi',
        'kategori',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'urutan' => 'integer',
    ];
}
