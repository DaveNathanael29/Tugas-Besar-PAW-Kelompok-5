<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Sale;
use Illuminate\View\View;

/**
 * Dashboard ringkas Pemilik & Staf.
 *
 * Query read-only ringkas; agregasi laporan lengkap ditangani ReportService.
 */
class DashboardController extends Controller
{
    public function index(): View
    {
        $todaySales = Sale::query()
            ->whereDate('tanggal_transaksi', today())
            ->where('status', Sale::STATUS_SELESAI);

        $totalToday = (clone $todaySales)->sum('total_harga');
        $countToday = (clone $todaySales)->count();

        $lowStock = Medicine::with('category')
            ->lowStock()
            ->orderBy('stok')
            ->take(5)
            ->get();

        $nearExpiry = Medicine::with('category')
            ->nearExpiry(30)
            ->orderBy('tanggal_kedaluwarsa')
            ->take(5)
            ->get();

        $recentSales = Sale::with('user')
            ->latest('tanggal_transaksi')
            ->take(5)
            ->get();

        return view('dashboard.index', [
            'totalToday' => $totalToday,
            'countToday' => $countToday,
            'lowStock' => $lowStock,
            'lowStockCount' => Medicine::lowStock()->count(),
            'nearExpiry' => $nearExpiry,
            'nearExpiryCount' => Medicine::nearExpiry(30)->count(),
            'recentSales' => $recentSales,
        ]);
    }
}
