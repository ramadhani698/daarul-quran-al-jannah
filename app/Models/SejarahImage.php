<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use App\Observers\MediaCleanupObserver;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[ObservedBy([MediaCleanupObserver::class])]
class SejarahImage extends Model
{
    /**
     * Kolom media yang dikelola oleh MediaCleanupObserver.
     */
    public string $mediaColumn = 'gambar';

    use HasFactory;

    protected $fillable = [
        'sejarah_id',
        'gambar',
        'urutan',
    ];

    // Relasi balik ke induknya (Sejarah Pesantren / Yayasan)
    /**

     * Relasi Eloquent untuk sejarah.

     *

     * @return \Illuminate\Database\Eloquent\Relations\Relation

     */

    public function sejarah()
    {
        return $this->belongsTo(Sejarah::class);
    }

    /**
     * Accessor: otomatis menghasilkan URL lengkap gambar
     * Dipanggil dengan $image->url
     */
    protected function url(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return \Illuminate\Database\Eloquent\Casts\Attribute::make(
            get: fn () => asset('storage/' . $this->gambar),
        );
    }
}
