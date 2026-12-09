<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Sale;
use App\Services\SaleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Transaksi penjualan harian (Pemilik & Staf).
 *
 * Logika tulis memakai SaleService: DB::transaction + lockForUpdate,
 * potong stok, simpan item, dan kembalikan stok saat transaksi dibatalkan.
 */
class SaleController extends Controller
{
    public function __construct(private readonly SaleService $service)
    {
    }

    public function index(Request $request): View
    {
        $sales = Sale::query()
            ->with('user')
            ->withCount('items')
            ->when($request->filled('from'), fn ($query) => $query->whereDate('tanggal_transaksi', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($query) => $query->whereDate('tanggal_transaksi', '<=', $request->date('to')))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->latest('tanggal_transaksi')
            ->paginate(10)
            ->withQueryString();

        return view('sales.index', compact('sales'));
    }

    public function create(): View
    {
        $medicines = Medicine::with('category')
            ->where('stok', '>', 0)
            ->orderBy('nama_obat')
            ->get();

        return view('sales.create', compact('medicines'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pembeli' => ['nullable', 'string', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:255'],
            'jumlah_bayar' => ['required', 'integer', 'min:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.medicine_id' => ['required', 'integer', 'exists:medicines,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
        ], [
            'items.required' => 'Tambahkan minimal satu obat ke keranjang.',
            'items.min' => 'Tambahkan minimal satu obat ke keranjang.',
            'items.*.medicine_id.required' => 'Obat pada salah satu baris item tidak valid.',
            'items.*.medicine_id.exists' => 'Obat yang dipilih tidak ditemukan.',
            'items.*.jumlah.required' => 'Jumlah obat wajib diisi.',
            'items.*.jumlah.integer' => 'Jumlah obat harus berupa angka.',
            'items.*.jumlah.min' => 'Jumlah obat minimal 1.',
            'jumlah_bayar.required' => 'Jumlah bayar wajib diisi.',
            'jumlah_bayar.integer' => 'Jumlah bayar harus berupa angka.',
            'jumlah_bayar.min' => 'Jumlah bayar tidak boleh negatif.',
        ]);

        $sale = $this->service->createSale($validated, $request->user());

        return redirect()
            ->route('sales.show', $sale)
            ->with('success', 'Transaksi '.$sale->kode_transaksi.' berhasil disimpan.');
    }

    public function show(Sale $sale): View
    {
        $sale->load(['user', 'items.medicine']);

        return view('sales.show', compact('sale'));
    }

    public function cancel(Sale $sale): RedirectResponse
    {
        try {
            $this->service->cancelSale($sale);
        } catch (ValidationException $e) {
            return redirect()
                ->route('sales.show', $sale)
                ->with('error', collect($e->errors())->flatten()->first());
        }

        return redirect()
            ->route('sales.show', $sale)
            ->with('success', 'Transaksi berhasil dibatalkan dan stok obat dikembalikan.');
    }
}
