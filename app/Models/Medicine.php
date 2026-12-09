<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model master data obat, stok, harga, dan tanggal kedaluwarsa.
 */
class Medicine extends Model
{
    use HasFactory;

    public const JENIS_BEBAS = 'bebas';
    public const JENIS_BEBAS_TERBATAS = 'bebas_terbatas';
    public const JENIS_KERAS = 'keras';

    protected $fillable = [
        'kode_obat',
        'nama_obat',
        'category_id',
        'supplier_id',
        'jenis_obat',
        'satuan',
        'harga_beli',
        'harga_jual',
        'stok',
        'stok_minimum',
        'tanggal_kedaluwarsa',
        'deskripsi',
    ];

    protected function casts(): array
    {
        return [
            'harga_beli' => 'integer',
            'harga_jual' => 'integer',
            'stok' => 'integer',
            'stok_minimum' => 'integer',
            'tanggal_kedaluwarsa' => 'date',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function isLowStock(): bool
    {
        return $this->stok <= $this->stok_minimum;
    }

    public function isExpired(): bool
    {
        return $this->tanggal_kedaluwarsa->isBefore(today());
    }

    public function isNearExpiry(int $days = 30): bool
    {
        return !$this->isExpired()
            && $this->tanggal_kedaluwarsa->lessThanOrEqualTo(today()->addDays($days));
    }

    /**
     * Obat bebas & bebas terbatas yang boleh tampil di katalog publik pelanggan.
     */
    public function scopePublicCatalog(Builder $query): Builder
    {
        return $query->whereIn('jenis_obat', [
            self::JENIS_BEBAS,
            self::JENIS_BEBAS_TERBATAS,
        ]);
    }

    public function scopeLowStock(Builder $query): Builder
    {
        return $query->whereColumn('stok', '<=', 'stok_minimum');
    }

    public function scopeNearExpiry(Builder $query, int $days = 30): Builder
    {
        return $query->whereDate('tanggal_kedaluwarsa', '<=', today()->addDays($days)->toDateString());
    }
}
