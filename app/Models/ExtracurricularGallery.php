<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use App\Observers\MediaCleanupObserver;

#[ObservedBy([MediaCleanupObserver::class])]
class ExtracurricularGallery extends Model
{
    /**
     * Kolom media yang dikelola oleh MediaCleanupObserver.
     */
    public string $mediaColumn = 'image';

    protected $fillable = [
        'extracurricular_id',
        'image',
        'order',
    ];

    /**


     * Relasi Eloquent untuk extracurricular.


     *


     * @return \Illuminate\Database\Eloquent\Relations\Relation


     */


    public function extracurricular()
    {
        return $this->belongsTo(Extracurricular::class, 'extracurricular_id');
    }
}
