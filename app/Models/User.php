<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'pengguna';

    protected $fillable = ['nama', 'email', 'password', 'peran'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function produk(): HasMany
    {
        return $this->hasMany(Produk::class, 'pengguna_id');
    }

    /** Nama yang ditampilkan di layar: semua akun admin tampil sebagai "Admin". */
    public function namaTampil(): string
    {
        return $this->isAdmin() ? 'Admin' : $this->nama;
    }

    public function isAdmin(): bool
    {
        return $this->peran === 'admin';
    }
}