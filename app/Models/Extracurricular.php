<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Extracurricular extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'icon',
        'short_description',
        'description',
        'is_active',
        'order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**


     * Relasi Eloquent untuk category.


     *


     * @return \Illuminate\Database\Eloquent\Relations\Relation


     */


    public function category()
    {
        return $this->belongsTo(ExtracurricularCategory::class, 'category_id');
    }

    /**


     * Relasi Eloquent untuk galleries.


     *


     * @return \Illuminate\Database\Eloquent\Relations\Relation


     */


    public function galleries()
    {
        return $this->hasMany(ExtracurricularGallery::class, 'extracurricular_id');
    }
}
