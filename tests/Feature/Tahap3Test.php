<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Medicine;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pengujian Tahap 3: CRUD data master (kategori, obat, pemasok, pengguna)
 * beserta aturan otorisasi dan penolakan penghapusan relasional.
 */
class Tahap3Test extends TestCase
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

    public function test_pemilik_dapat_membuat_kategori_dan_obat(): void
    {
        $this->seed();

        $this->actingAs($this->pemilik())
            ->post(route('categories.store'), [
                'nama_kategori' => 'Alat Kesehatan',
                'slug' => 'alat-kesehatan',
                'deskripsi' => 'Perban, kasa, dan alat kesehatan lain.',
            ])
            ->assertRedirect(route('categories.index'));

        $this->assertDatabaseHas('categories', ['slug' => 'alat-kesehatan']);

        $this->actingAs($this->pemilik())
            ->post(route('medicines.store'), [
                'kode_obat' => 'OBT-999',
                'nama_obat' => 'Obat Uji Tahap Tiga',
                'category_id' => Category::first()->id,
                'supplier_id' => Supplier::first()->id,
                'jenis_obat' => Medicine::JENIS_BEBAS,
                'satuan' => 'Strip',
                'harga_beli' => 1000,
                'harga_jual' => 1500,
                'stok' => 20,
                'stok_minimum' => 5,
                'tanggal_kedaluwarsa' => now()->addYear()->toDateString(),
            ])
            ->assertRedirect(route('medicines.index'));

        $this->assertDatabaseHas('medicines', ['kode_obat' => 'OBT-999', 'stok' => 20]);
    }

    public function test_validasi_obat_menolak_kode_duplikat(): void
    {
        $this->seed();
        $medicine = Medicine::firstOrFail();

        $this->actingAs($this->pemilik())
            ->from(route('medicines.create'))
            ->post(route('medicines.store'), [
                'kode_obat' => $medicine->kode_obat,
                'nama_obat' => 'Duplikat',
                'category_id' => $medicine->category_id,
                'jenis_obat' => Medicine::JENIS_BEBAS,
                'satuan' => 'Strip',
                'harga_beli' => 1000,
                'harga_jual' => 1500,
                'stok' => 1,
                'stok_minimum' => 1,
                'tanggal_kedaluwarsa' => now()->toDateString(),
            ])
            ->assertSessionHasErrors('kode_obat');
    }

    public function test_staf_tidak_dapat_menyimpan_obat(): void
    {
        $this->seed();

        $this->actingAs($this->staf())
            ->post(route('medicines.store'), [])
            ->assertForbidden();
    }

    public function test_kategori_yang_masih_dipakai_tidak_bisa_dihapus(): void
    {
        $this->seed();
        $category = Category::has('medicines')->firstOrFail();

        $this->actingAs($this->pemilik())
            ->delete(route('categories.destroy', $category))
            ->assertRedirect(route('categories.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_obat_yang_dipakai_transaksi_tidak_bisa_dihapus(): void
    {
        $this->seed();
        $medicine = Medicine::whereHas('saleItems')->firstOrFail();

        $this->actingAs($this->pemilik())
            ->delete(route('medicines.destroy', $medicine))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('medicines', ['id' => $medicine->id]);
    }

    public function test_pemilik_dapat_membuat_akun_dan_memperbarui_stok(): void
    {
        $this->seed();
        $pemilik = $this->pemilik();

        $this->actingAs($pemilik)->post(route('users.store'), [
            'name' => 'Staf Baru',
            'email' => 'staf.baru@rizqinafarma.test',
            'role' => User::ROLE_STAF,
            'telepon' => '081200000000',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'is_active' => 1,
        ])->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('users', ['email' => 'staf.baru@rizqinafarma.test']);

        $medicine = Medicine::firstOrFail();

        $this->actingAs($pemilik)
            ->patch(route('medicines.stock', $medicine), ['stok' => 77])
            ->assertRedirect(route('medicines.show', $medicine));

        $this->assertSame(77, $medicine->fresh()->stok);
    }

    public function test_pengguna_tidak_bisa_menghapus_dirinya_sendiri(): void
    {
        $this->seed();
        $pemilik = $this->pemilik();

        $this->actingAs($pemilik)
            ->delete(route('users.destroy', $pemilik))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $pemilik->id]);
    }
}
