<?php

namespace App\Services;

use App\Models\Medicine;
use App\Models\Sale;

/**
 * Layanan laporan penjualan & stok (Tahap 4).
 *
 * Menangani query agregat per periode dan penyiapan data untuk
 * tampilan web, cetak, serta ekspor CSV.
 */
class ReportService
{
    /**
     * Rekap penjualan per periode.
     *
     * @return array{sales: \Illuminate\Support\Collection<int, Sale>, summary: array{transaksi:int, item:int, pendapatan:int, rata_rata:int}}
     */
    public function salesReport(?string $from, ?string $to, ?string $status): array
    {
        $sales = Sale::query()
            ->with(['user', 'items'])
            ->when($from, fn ($query) => $query->whereDate('tanggal_transaksi', '>=', $from))
            ->when($to, fn ($query) => $query->whereDate('tanggal_transaksi', '<=', $to))
            ->when($status, fn ($query) => $query->where('status', $status))
            ->orderByDesc('tanggal_transaksi')
            ->get();

        $completed = $sales->where('status', Sale::STATUS_SELESAI);
        $transaksi = $completed->count();
        $pendapatan = (int) $completed->sum('total_harga');
        $item = (int) $completed->sum(fn (Sale $sale) => $sale->items->sum('jumlah'));

        return [
            'sales' => $sales,
            'summary' => [
                'transaksi' => $transaksi,
                'item' => $item,
                'pendapatan' => $pendapatan,
                'rata_rata' => $transaksi > 0 ? (int) round($pendapatan / $transaksi) : 0,
            ],
        ];
    }

    /**
     * Rekap stok obat dengan filter kategori/kondisi.
     *
     * @return array{medicines: \Illuminate\Support\Collection<int, Medicine>, summary: array{total_obat:int, nilai_stok:int, stok_menipis:int, mendekati_ed:int}}
     */
    public function stockReport(?int $categoryId, ?string $status, string $sort = 'nama'): array
    {
        $query = Medicine::query()
            ->with('category')
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->when($status === 'menipis', fn ($q) => $q->lowStock())
            ->when($status === 'ed', fn ($q) => $q->nearExpiry(30));

        match ($sort) {
            'stok' => $query->orderBy('stok'),
            'ed' => $query->orderBy('tanggal_kedaluwarsa'),
            default => $query->orderBy('nama_obat'),
        };

        $medicines = $query->get();

        return [
            'medicines' => $medicines,
            'summary' => [
                'total_obat' => $medicines->count(),
                'nilai_stok' => (int) $medicines->sum(fn (Medicine $m) => $m->stok * $m->harga_beli),
                'stok_menipis' => $medicines->filter(fn (Medicine $m) => $m->isLowStock())->count(),
                'mendekati_ed' => $medicines->filter(fn (Medicine $m) => $m->isNearExpiry(30))->count(),
            ],
        ];
    }
}
