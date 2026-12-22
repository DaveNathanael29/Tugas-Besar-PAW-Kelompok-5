<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicCatalogController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Apotek Rizqina Farma
|--------------------------------------------------------------------------
| Tahap 1 : katalog publik + fondasi database/model.
| Tahap 2 : autentikasi, dashboard, katalog lengkap.
| Tahap 3 : CRUD data master.
| Tahap 4 : transaksi penjualan & laporan.
|
| Struktur rute sudah lengkap; aksi tulis masih berupa stub sampai tahap
| implementasi masing-masing.
*/

// ---------------------------------------------------------------------------
// Publik
// ---------------------------------------------------------------------------
Route::get('/', [PublicCatalogController::class, 'index'])->name('home');
Route::get('/katalog/{medicine}', [PublicCatalogController::class, 'show'])->name('catalog.show');

// ---------------------------------------------------------------------------
// Tamu (belum login)
// ---------------------------------------------------------------------------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

// ---------------------------------------------------------------------------
// Wajib login
// ---------------------------------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // -- Profil & ganti password: Pemilik & Staf ---------------------------
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // -- Data master khusus Pemilik ----------------------------------------
    Route::middleware('role:pemilik')->group(function () {
        // Obat: aksi tulis (create/store harus didaftarkan sebelum show).
        Route::get('/obat/baru', [MedicineController::class, 'create'])->name('medicines.create');
        Route::post('/obat', [MedicineController::class, 'store'])->name('medicines.store');
        Route::get('/obat/{medicine}/edit', [MedicineController::class, 'edit'])->name('medicines.edit');
        Route::put('/obat/{medicine}', [MedicineController::class, 'update'])->name('medicines.update');
        Route::delete('/obat/{medicine}', [MedicineController::class, 'destroy'])->name('medicines.destroy');

        Route::resource('kategori', CategoryController::class)
            ->except(['show'])
            ->names('categories')
            ->parameters(['kategori' => 'category']);

        Route::resource('pemasok', SupplierController::class)
            ->except(['show'])
            ->names('suppliers')
            ->parameters(['pemasok' => 'supplier']);

        Route::resource('pengguna', UserController::class)
            ->except(['show'])
            ->names('users')
            ->parameters(['pengguna' => 'user']);

        // Laporan & ekspor khusus Pemilik.
        Route::get('/laporan/penjualan', [ReportController::class, 'sales'])->name('reports.sales');
        Route::get('/laporan/stok', [ReportController::class, 'stock'])->name('reports.stock');
        Route::get('/laporan/penjualan/export', [ReportController::class, 'exportSales'])->name('reports.sales.export');
        Route::get('/laporan/stok/export', [ReportController::class, 'exportStock'])->name('reports.stock.export');
        Route::get('/laporan/penjualan/cetak', [ReportController::class, 'printSales'])->name('reports.sales.print');
        Route::get('/laporan/stok/cetak', [ReportController::class, 'printStock'])->name('reports.stock.print');
    });

    // -- Obat: Pemilik & Staf (lihat + update stok) ------------------------
    Route::get('/obat', [MedicineController::class, 'index'])->name('medicines.index');
    Route::patch('/obat/{medicine}/stok', [MedicineController::class, 'updateStok'])->name('medicines.stock');
    Route::get('/obat/{medicine}', [MedicineController::class, 'show'])->name('medicines.show');

    // -- Transaksi penjualan: Pemilik & Staf -------------------------------
    Route::get('/penjualan', [SaleController::class, 'index'])->name('sales.index');
    Route::get('/penjualan/baru', [SaleController::class, 'create'])->name('sales.create');
    Route::post('/penjualan', [SaleController::class, 'store'])->name('sales.store');
    Route::get('/penjualan/{sale}', [SaleController::class, 'show'])->name('sales.show');
    Route::post('/penjualan/{sale}/batal', [SaleController::class, 'cancel'])->name('sales.cancel');
});
