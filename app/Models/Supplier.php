<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model master pemasok (supplier) obat Apotek Rizqina Farma.
 */
class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_pemasok',
        'nama_pemasok',
        'kontak_person',
        'telepon',
        'alamat',
    ];

    public function medicines(): HasMany
    {
        return $this->hasMany(Medicine::class);
    }
}
