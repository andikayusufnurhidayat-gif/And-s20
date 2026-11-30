<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    protected $table = 'produk';

    protected $fillable = [
        'pengguna_id',
        'kategori_id',
        'judul',
        'deskripsi_singkat',
        'deskripsi',
        'gambar_sampul',
        'versi',
        'engine',
        'platform',
        'status',
        'tanggal_rilis',
        'link_itch',
        'link_github',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_rilis' => 'date',
        ];
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pengguna_id');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function galeri(): HasMany
    {
        return $this->hasMany(GaleriProduk::class, 'produk_id')->orderBy('urutan');
    }

    // Alamat gambar sampul (null kalau belum ada)
    public function getUrlSampulAttribute(): ?string
    {
        if (! $this->gambar_sampul) {
            return null;
        }

        // Gambar bawaan yang ada di folder public/images
        if (str_starts_with($this->gambar_sampul, 'images/')) {
            return asset($this->gambar_sampul);
        }

        return asset('storage/'.$this->gambar_sampul);
    }

    public function getLabelStatusAttribute(): string
    {
        return $this->status === 'rilis' ? 'Tersedia' : 'Segera Hadir';
    }
}
