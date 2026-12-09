<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Sale;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Laporan penjualan & stok (khusus Pemilik).
 *
 * Menyajikan data agregat, halaman cetak, dan ekspor CSV per periode.
 */
class ReportController extends Controller
{
    public function __construct(private readonly ReportService $service)
    {
    }

    public function sales(Request $request): View
    {
        $data = $this->service->salesReport(
            $request->input('from'),
            $request->input('to'),
            $request->input('status'),
        );

        return view('reports.sales', $data);
    }

    public function stock(Request $request): View
    {
        $data = $this->service->stockReport(
            $request->filled('category_id') ? $request->integer('category_id') : null,
            $request->input('status'),
            $request->input('sort', 'nama'),
        );

        return view('reports.stock', $data + [
            'categories' => Category::orderBy('nama_kategori')->get(),
        ]);
    }

    public function exportSales(Request $request): StreamedResponse
    {
        $data = $this->service->salesReport(
            $request->input('from'),
            $request->input('to'),
            $request->input('status'),
        );

        $filename = 'laporan-penjualan-'.now()->format('Ymd-His').'.csv';

        return $this->streamCsv($filename, [
            'Kode', 'Tanggal', 'Pembeli', 'Kasir', 'Jumlah Item', 'Total', 'Status',
        ], $data['sales']->map(fn (Sale $sale) => [
            $sale->kode_transaksi,
            $sale->tanggal_transaksi?->format('d/m/Y H:i'),
            $sale->nama_pembeli,
            $sale->user?->name ?? '-',
            $sale->items->sum('jumlah'),
            $sale->total_harga,
            $sale->status,
        ]));
    }

    public function exportStock(Request $request): StreamedResponse
    {
        $data = $this->service->stockReport(
            $request->filled('category_id') ? $request->integer('category_id') : null,
            $request->input('status'),
            $request->input('sort', 'nama'),
        );

        $filename = 'laporan-stok-'.now()->format('Ymd-His').'.csv';

        return $this->streamCsv($filename, [
            'Kode', 'Nama Obat', 'Kategori', 'Stok', 'Harga Beli', 'Nilai Stok', 'Kedaluwarsa',
        ], $data['medicines']->map(fn ($medicine) => [
            $medicine->kode_obat,
            $medicine->nama_obat,
            $medicine->category?->nama_kategori ?? '-',
            $medicine->stok,
            $medicine->harga_beli,
            $medicine->stok * $medicine->harga_beli,
            $medicine->tanggal_kedaluwarsa?->format('d/m/Y'),
        ]));
    }

    public function printSales(Request $request): View
    {
        $data = $this->service->salesReport(
            $request->input('from'),
            $request->input('to'),
            $request->input('status'),
        );

        return view('reports.print.sales', $data);
    }

    public function printStock(Request $request): View
    {
        $data = $this->service->stockReport(
            $request->filled('category_id') ? $request->integer('category_id') : null,
            $request->input('status'),
            $request->input('sort', 'nama'),
        );

        return view('reports.print.stock', $data);
    }

    /**
     * Stream data sebagai unduhan CSV (dengan BOM agar rapi di Excel).
     *
     * @param  array<int, string>  $headings
     * @param  \Illuminate\Support\Collection<int, array<int, mixed>>  $rows
     */
    protected function streamCsv(string $filename, array $headings, $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headings, $rows) {
            $handle = fopen('php://output', 'w');

            // BOM UTF-8 supaya karakter Indonesia tampil benar di Excel.
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, $headings);

            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
