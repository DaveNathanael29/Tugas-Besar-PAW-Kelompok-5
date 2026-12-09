<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model header transaksi penjualan harian Apotek Rizqina Farma.
 */
class Sale extends Model
{
    use HasFactory;

    public const STATUS_SELESAI = 'selesai';
    public const STATUS_DIBATALKAN = 'dibatalkan';

    protected $fillable = [
        'kode_transaksi',
        'user_id',
        'nama_pembeli',
        'total_harga',
        'jumlah_bayar',
        'kembalian',
        'status',
        'catatan',
        'tanggal_transaksi',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'total_harga' => 'integer',
            'jumlah_bayar' => 'integer',
            'kembalian' => 'integer',
            'tanggal_transaksi' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_SELESAI;
    }

    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_DIBATALKAN;
    }
}
