<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use App\Observers\MediaCleanupObserver;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[ObservedBy([MediaCleanupObserver::class])]
class Produk extends Model
{
    /**
     * Kolom media yang dikelola oleh MediaCleanupObserver.
     */
    public string $mediaColumn = 'gambar';

    use HasFactory;

    protected $fillable = [
        'kategori',
        'nama',
        'deskripsi',
        'harga',
        'gambar',
        'badge',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Accessor untuk format harga, dipakai di Blade: {{ $produk->harga_format }}
    /**

     * Accessor untuk atribut HargaFormat.

     */

    public function getHargaFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    // Generate link Whatsapp otomatis berdasarkan nama produk
    /**

     * Accessor untuk atribut WaLink.

     */

    public function getWaLinkAttribute(): string
    {
        $nomor = config('services.whatsapp.admin_number', '6285885428128');
        $pesan = "Halo Admin Daqu Store, saya ingin memesan {$this->nama}";

        return "https://wa.me/{$nomor}?text=" . urlencode($pesan);
    }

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


     * Scope query untuk memfilter Order.


     *


     * @param \Illuminate\Database\Eloquent\Builder $query


     * @return \Illuminate\Database\Eloquent\Builder


     */


    public function scopeOrder($query)
    {
        return $query->orderBy('urutan');
    }
}
