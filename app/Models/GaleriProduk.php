<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GaleriProduk extends Model
{
    protected $table = 'galeri_produk';

    protected $fillable = ['produk_id', 'path_gambar', 'keterangan', 'urutan'];

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/'.$this->path_gambar);
    }
}
