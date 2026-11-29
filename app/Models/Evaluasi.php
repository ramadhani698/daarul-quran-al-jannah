<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluasi extends Model
{
    protected $table = 'evaluasis';

    protected $fillable = [
        'tipe',
        'judul',
        'deskripsi',
        'urutan',
    ];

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
