<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Model akun pengguna sistem (Pemilik dan Staf Apotek Rizqina Farma).
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_PEMILIK = 'pemilik';
    public const ROLE_STAF = 'staf';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'telepon',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isPemilik(): bool
    {
        return $this->role === self::ROLE_PEMILIK;
    }

    public function isStaf(): bool
    {
        return $this->role === self::ROLE_STAF;
    }

    /**
     * Transaksi penjualan yang dicatat oleh pengguna ini.
     */
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }
}
