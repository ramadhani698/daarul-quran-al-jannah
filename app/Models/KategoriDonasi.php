<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class KategoriDonasi extends Model
{
    protected $fillable = ['nama', 'slug', 'icon', 'is_active', 'urutan'];

    protected $casts = ['is_active' => 'boolean'];

    public function programs()
    {
        return $this->hasMany(ProgramDonasi::class, 'kategori_donasi_id');
    }

    public function programUmum()
    {
        return $this->hasOne(ProgramDonasi::class, 'kategori_donasi_id')->where('is_umum', true);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($kategori) {
            if (empty($kategori->slug)) {
                $kategori->slug = Str::slug($kategori->nama);
            }
        });

        // Tiap kategori baru otomatis punya program umum (wadah CTA)
        static::created(function ($kategori) {
            $kategori->programs()->create([
                'nama_program'  => $kategori->nama,
                'deskripsi'     => 'Program donasi umum untuk kategori ' . $kategori->nama . '.',
                'tanggal_mulai' => now()->toDateString(),
                'is_umum'       => true,
                'is_active'     => true,
            ]);
        });

        static::deleting(function ($kategori) {
            $programs = $kategori->programs()->withTrashed();

            // Program non-umum (termasuk yang soft-deleted) tetap memblok
            if ((clone $programs)->where('is_umum', false)->exists()) {
                throw new \Exception('Kategori tidak dapat dihapus karena masih memiliki program donasi (termasuk yang sudah dihapus/nonaktif).');
            }

            $umum = (clone $programs)->where('is_umum', true)->first();

            if ($umum) {
                if ($umum->donasis()->exists()) {
                    throw new \Exception('Kategori tidak dapat dihapus karena program umumnya sudah memiliki riwayat donasi.');
                }

                // Lepas flag dulu biar lolos guard force delete di ProgramDonasi
                $umum->update(['is_umum' => false]);
                $umum->forceDelete();
            }
        });
    }
}