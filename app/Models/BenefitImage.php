<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use App\Observers\MediaCleanupObserver;

#[ObservedBy([MediaCleanupObserver::class])]
class BenefitImage extends Model
{
    /**
     * Kolom media yang dikelola oleh MediaCleanupObserver.
     */
    public string $mediaColumn = 'image';

    protected $fillable = [
        'image',
        'position',
    ];
}
