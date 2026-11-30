<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stat extends Model
{
    protected $fillable = [
        'icon',
        'number',
        'label',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**


     * Scope query untuk memfilter Active.


     *


     * @param \Illuminate\Database\Eloquent\Builder $query


     * @return \Illuminate\Database\Eloquent\Builder


     */


    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**


     * Scope query untuk memfilter Ordered.


     *


     * @param \Illuminate\Database\Eloquent\Builder $query


     * @return \Illuminate\Database\Eloquent\Builder


     */


    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }
}
