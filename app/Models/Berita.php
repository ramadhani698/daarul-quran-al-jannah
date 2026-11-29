<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use App\Observers\MediaCleanupObserver;
use Illuminate\Support\Str;

#[ObservedBy([MediaCleanupObserver::class])]
class Berita extends Model
{
    /**
     * Kolom media yang dikelola oleh MediaCleanupObserver.
     */
    public string $mediaColumn = 'gambar';

    use HasFactory;

    protected $fillable = [
        'judul',
        'slug',
        'excerpt',
        'konten',
        'gambar',
        'tanggal_publish',
        'status',
    ];

    protected $casts = [
        'tanggal_publish' => 'date',
    ];

    // auto generate slug from judul
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->judul);
            }
        });

        static::updating(function ($model) {
            if ($model->isDirty('judul')) {
                $model->slug = Str::slug($model->judul);
            }
        });
    }

    // scope untuk berita yang sudah terbit
    /**

     * Scope query untuk memfilter Terbit.

     *

     * @param \Illuminate\Database\Eloquent\Builder $query

     * @return \Illuminate\Database\Eloquent\Builder

     */

    public function scopeTerbit($query) { return $query->where('status', 'terbit'); }
    /**

     * Scope query untuk memfilter Published.

     *

     * @param \Illuminate\Database\Eloquent\Builder $query

     * @return \Illuminate\Database\Eloquent\Builder

     */

    public function scopePublished($query) { return $query->where('status', 'terbit'); }
    /**

     * Scope query untuk memfilter Draft.

     *

     * @param \Illuminate\Database\Eloquent\Builder $query

     * @return \Illuminate\Database\Eloquent\Builder

     */

    public function scopeDraft($query) { return $query->where('status', 'draf'); }

    // format tanggal untuk tampil di frontend
    /**

     * Accessor untuk atribut TanggalFormat.

     */

    public function getTanggalFormatAttribute(): string
    {
        return $this->tanggal_publish->translatedFormat('d F Y');
    }
}
