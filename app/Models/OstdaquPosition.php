<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OstdaquPosition extends Model
{
    protected $table = 'ostdaqu_positions';

    protected $fillable = [
        'jabatan',
        'nama',
        'icon',
        'tipe',
        'urutan',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    /**


     * Scope query untuk memfilter Aktif.


     *


     * @param \Illuminate\Database\Eloquent\Builder $query


     * @return \Illuminate\Database\Eloquent\Builder


     */


    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }

    /**


     * Scope query untuk memfilter Ketua.


     *


     * @param \Illuminate\Database\Eloquent\Builder $query


     * @return \Illuminate\Database\Eloquent\Builder


     */


    public function scopeKetua($query)
    {
        return $query->where('tipe', 'ketua');
    }

    /**


     * Scope query untuk memfilter Anggota.


     *


     * @param \Illuminate\Database\Eloquent\Builder $query


     * @return \Illuminate\Database\Eloquent\Builder


     */


    public function scopeAnggota($query)
    {
        return $query->where('tipe', 'anggota');
    }
}
