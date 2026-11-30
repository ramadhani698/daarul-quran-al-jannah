<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kurikulum extends Model
{
    protected $table = 'kurikulums';

    protected $fillable = [
        'tipe',
        'judul',
        'poin_poin',
        'urutan',
    ];

    protected $casts = [
        'poin_poin' => 'array',
    ];

    /**


     * Accessor untuk atribut PoinPoin.


     */


    public function getPoinPoinAttribute($value): array
    {
        $decoded = is_string($value) ? json_decode($value, true) : $value;
        return is_array($decoded) && !empty($decoded) ? $decoded : [''];
    }

    /**


     * Scope query untuk memfilter KolomKiri.


     *


     * @param \Illuminate\Database\Eloquent\Builder $query


     * @return \Illuminate\Database\Eloquent\Builder


     */


    public function scopeKolomKiri($query) { return $query->where('tipe', 'kolom_kiri')->orderBy('urutan'); }
    /**

     * Scope query untuk memfilter KolomKanan.

     *

     * @param \Illuminate\Database\Eloquent\Builder $query

     * @return \Illuminate\Database\Eloquent\Builder

     */

    public function scopeKolomKanan($query) { return $query->where('tipe', 'kolom_kanan')->orderBy('urutan'); }
}
