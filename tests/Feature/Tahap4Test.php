<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Medicine;
use App\Models\Sale;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pengujian Tahap 4: transaksi penjualan (potong/kembalikan stok),
 * filter, pembatalan, dan laporan penjualan/stok.
 */
class Tahap4Test extends TestCase
{
    use RefreshDatabase;

    protected function pemilik(): User
    {
        return User::where('role', User::ROLE_PEMILIK)->firstOrFail();
    }

    protected function staf(): User
    {
        return User::where('role', User::ROLE_STAF)->firstOrFail();
    }

    protected function buatObat(int $stok = 10): Medicine
    {
        return Medicine::create([
            'kode_obat' => 'TST-'.uniqid(),
            'nama_obat' => 'Obat Uji '.uniqid(),
            'category_id' => Category::firstOrFail()->id,
            'supplier_id' => Supplier::firstOrFail()->id,
            'jenis_obat' => Medicine::JENIS_BEBAS,
            'satuan' => 'Strip',
            'harga_beli' => 1000,
            'harga_jual' => 2000,
            'stok' => $stok,
            'stok_minimum' => 2,
            'tanggal_kedaluwarsa' => now()->addYear()->toDateString(),
        ]);
    }

    public function test_transaksi_mengurangi_stok_dan_menghitung_kembalian(): void
    {
        $this->seed();
        $medicine = $this->buatObat(10);

        $response = $this->actingAs($this->staf())->post(route('sales.store'), [
            'nama_pembeli' => 'Pelanggan Uji',
            'jumlah_bayar' => 10000,
            'items' => [
                ['medicine_id' => $medicine->id, 'jumlah' => 3],
            ],
        ]);

        $sale = Sale::latest('id')->firstOrFail();

        $response->assertRedirect(route('sales.show', $sale));
        $this->assertSame(6000, $sale->total_harga);
        $this->assertSame(4000, $sale->kembalian);
        $this->assertSame(1, $sale->items()->count());
        $this->assertSame(7, $medicine->fresh()->stok);
    }

    public function test_transaksi_ditolak_bila_stok_kurang(): void
    {
        $this->seed();
        $medicine = $this->buatObat(2);

        $this->actingAs($this->staf())
            ->from(route('sales.create'))
            ->post(route('sales.store'), [
                'jumlah_bayar' => 100000,
                'items' => [['medicine_id' => $medicine->id, 'jumlah' => 5]],
            ])
            ->assertSessionHasErrors('items');

        $this->assertSame(2, $medicine->fresh()->stok);
    }

    public function test_transaksi_ditolak_bila_jumlah_bayar_kurang(): void
    {
        $this->seed();
        $medicine = $this->buatObat(10);

        $this->actingAs($this->staf())
            ->from(route('sales.create'))
            ->post(route('sales.store'), [
                'jumlah_bayar' => 100,
                'items' => [['medicine_id' => $medicine->id, 'jumlah' => 1]],
            ])
            ->assertSessionHasErrors('jumlah_bayar');

        $this->assertSame(10, $medicine->fresh()->stok);
    }

    public function test_pembatalan_transaksi_mengembalikan_stok(): void
    {
        $this->seed();
        $medicine = $this->buatObat(10);

        $this->actingAs($this->staf())->post(route('sales.store'), [
            'jumlah_bayar' => 5000,
            'items' => [['medicine_id' => $medicine->id, 'jumlah' => 2]],
        ]);

        $sale = Sale::latest('id')->firstOrFail();
        $this->assertSame(8, $medicine->fresh()->stok);

        $this->actingAs($this->pemilik())
            ->post(route('sales.cancel', $sale))
            ->assertRedirect(route('sales.show', $sale));

        $this->assertSame(10, $medicine->fresh()->stok);
        $this->assertTrue($sale->fresh()->isCancelled());
    }

    public function test_laporan_penjualan_dan_ekspor_csv(): void
    {
        $this->seed();

        $this->actingAs($this->pemilik())
            ->get(route('reports.sales'))
            ->assertOk()
            ->assertSee('Laporan Penjualan');

        $this->actingAs($this->pemilik())
            ->get(route('reports.sales.export'))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $this->actingAs($this->pemilik())
            ->get(route('reports.stock'))
            ->assertOk()
            ->assertSee('Laporan Stok');

        $this->actingAs($this->pemilik())
            ->get(route('reports.sales.print'))
            ->assertOk()
            ->assertSee('Laporan Penjualan');

        $this->actingAs($this->pemilik())
            ->get(route('reports.stock.print'))
            ->assertOk()
            ->assertSee('Laporan Stok');

        $this->actingAs($this->pemilik())
            ->get(route('reports.stock.export'))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }

    public function test_staf_tidak_dapat_mengakses_laporan(): void
    {
        $this->seed();

        $this->actingAs($this->staf())
            ->get(route('reports.sales'))
            ->assertForbidden();
    }
}
