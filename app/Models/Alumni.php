<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use App\Observers\MediaCleanupObserver;

#[ObservedBy([MediaCleanupObserver::class])]
class Alumni extends Model
{
    /**
     * Kolom media yang dikelola oleh MediaCleanupObserver.
     */
    public string $mediaColumn = 'foto';

    protected $table = 'alumnis';

    protected $fillable = [
        'tipe',
        'nama',
        'tahun_lulus',
        'badge',
        'profesi_atau_kampus',
        'deskripsi',
        'hafalan_juz',
        'foto',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'is_active'   => 'boolean',
        'tahun_lulus' => 'integer',
        'hafalan_juz' => 'integer',
        'urutan'      => 'integer',
    ];

    // Scope tipe
    /**

     * Scope query untuk memfilter Sebaran.

     *

     * @param \Illuminate\Database\Eloquent\Builder $query

     * @return \Illuminate\Database\Eloquent\Builder

     */

    public function scopeSebaran($query)
    {
        return $query->where('tipe', 'sebaran');
    }

    /**


     * Scope query untuk memfilter Kiprah.


     *


     * @param \Illuminate\Database\Eloquent\Builder $query


     * @return \Illuminate\Database\Eloquent\Builder


     */


    public function scopeKiprah($query)
    {
        return $query->where('tipe', 'kiprah');
    }

    // Scope aktif + urut
    /**

     * Scope query untuk memfilter Aktif.

     *

     * @param \Illuminate\Database\Eloquent\Builder $query

     * @return \Illuminate\Database\Eloquent\Builder

     */

    public function scopeAktif($query)
    {
        return $query->where('is_active', true)->orderBy('urutan');
    }

    // Helper URL foto
    /**

     * Accessor untuk atribut FotoUrl.

     */

    public function getFotoUrlAttribute(): string
    {
        return $this->foto
            ? asset('storage/' . $this->foto)
            : asset('images/default-alumni.jpg');
    }
}
