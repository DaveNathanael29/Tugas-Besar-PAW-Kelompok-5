<?php

namespace App\Services;

use App\Models\Medicine;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Layanan transaksi penjualan (Tahap 4).
 *
 * Menangani: generate kode transaksi, validasi stok, DB::transaction +
 * lockForUpdate, pemotongan stok, dan pengembalian stok saat pembatalan.
 */
class SaleService
{
    /**
     * Simpan transaksi penjualan baru dan potong stok obat.
     *
     * @param  array{items: array<int, array{medicine_id: int|string, jumlah: int|string}>, nama_pembeli?: string|null, jumlah_bayar: int|string, catatan?: string|null}  $data
     */
    public function createSale(array $data, User $user): Sale
    {
        return DB::transaction(function () use ($data, $user) {
            $items = collect($data['items']);
            $total = 0;
            $prepared = [];

            foreach ($items as $item) {
                /** @var Medicine $medicine */
                $medicine = Medicine::query()
                    ->lockForUpdate()
                    ->findOrFail($item['medicine_id']);

                $jumlah = (int) $item['jumlah'];

                if ($jumlah > $medicine->stok) {
                    throw ValidationException::withMessages([
                        'items' => 'Stok "'.$medicine->nama_obat.'" tidak mencukupi (tersedia '.$medicine->stok.').',
                    ]);
                }

                $subtotal = $medicine->harga_jual * $jumlah;
                $total += $subtotal;

                $prepared[] = [
                    'medicine' => $medicine,
                    'jumlah' => $jumlah,
                    'harga_satuan' => $medicine->harga_jual,
                    'subtotal' => $subtotal,
                ];
            }

            $jumlahBayar = (int) ($data['jumlah_bayar'] ?? 0);

            if ($jumlahBayar < $total) {
                throw ValidationException::withMessages([
                    'jumlah_bayar' => 'Jumlah bayar (Rp '.number_format($jumlahBayar, 0, ',', '.').') kurang dari total belanja (Rp '.number_format($total, 0, ',', '.').').',
                ]);
            }

            $sale = Sale::create([
                'kode_transaksi' => $this->generateCode(),
                'user_id' => $user->id,
                'nama_pembeli' => ($data['nama_pembeli'] ?? null) ?: 'Umum',
                'total_harga' => $total,
                'jumlah_bayar' => $jumlahBayar,
                'kembalian' => $jumlahBayar - $total,
                'status' => Sale::STATUS_SELESAI,
                'catatan' => $data['catatan'] ?? null,
                'tanggal_transaksi' => now(),
            ]);

            foreach ($prepared as $row) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'medicine_id' => $row['medicine']->id,
                    'jumlah' => $row['jumlah'],
                    'harga_satuan' => $row['harga_satuan'],
                    'subtotal' => $row['subtotal'],
                ]);

                $row['medicine']->decrement('stok', $row['jumlah']);
            }

            return $sale;
        });
    }

    /**
     * Batalkan transaksi selesai dan kembalikan stok tiap item.
     */
    public function cancelSale(Sale $sale): void
    {
        if (! $sale->isCompleted()) {
            throw ValidationException::withMessages([
                'sale' => 'Hanya transaksi berstatus selesai yang dapat dibatalkan.',
            ]);
        }

        DB::transaction(function () use ($sale) {
            $sale->load('items.medicine');

            foreach ($sale->items as $item) {
                if ($item->medicine) {
                    $item->medicine->increment('stok', $item->jumlah);
                }
            }

            $sale->update([
                'status' => Sale::STATUS_DIBATALKAN,
                'cancelled_at' => now(),
            ]);
        });
    }

    /**
     * Buat kode transaksi unik berformat TRX-YYYYMMDD-000N.
     */
    protected function generateCode(): string
    {
        $prefix = 'TRX-'.now()->format('Ymd').'-';

        $lastCode = Sale::query()
            ->where('kode_transaksi', 'like', $prefix.'%')
            ->orderByDesc('kode_transaksi')
            ->value('kode_transaksi');

        $sequence = $lastCode ? ((int) substr($lastCode, -4)) + 1 : 1;

        return $prefix.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
    }
}
