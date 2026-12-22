<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Medicine;
use App\Models\Supplier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pengujian halaman detail obat pada katalog publik (tanpa login).
 */
class PublicCatalogDetailTest extends TestCase
{
    use RefreshDatabase;

    protected function buatKategori(): Category
    {
        return Category::create([
            'nama_kategori' => 'Analgesik',
            'slug' => 'analgesik',
            'deskripsi' => 'Obat pereda nyeri dan demam.',
        ]);
    }

    protected function buatObat(array $overrides = []): Medicine
    {
        $category = $overrides['category_id'] ?? $this->buatKategori()->id;

        return Medicine::create(array_merge([
            'kode_obat' => 'OBT-'.uniqid(),
            'nama_obat' => 'Paracetamol 500 mg',
            'category_id' => $category,
            'supplier_id' => null,
            'jenis_obat' => Medicine::JENIS_BEBAS,
            'satuan' => 'Strip',
            'harga_beli' => 12345,
            'harga_jual' => 15000,
            'stok' => 25,
            'stok_minimum' => 5,
            'tanggal_kedaluwarsa' => now()->addYear()->toDateString(),
            'deskripsi' => 'Pereda demam dan nyeri ringan.',
        ], $overrides));
    }

    public function test_halaman_katalog_memuat_link_ke_detail_obat_publik(): void
    {
        $medicine = $this->buatObat();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee(route('catalog.show', $medicine), false)
            ->assertSee('Lihat Detail');
    }

    public function test_pengunjung_tanpa_login_dapat_melihat_detail_obat_bebas(): void
    {
        $supplier = Supplier::create([
            'kode_pemasok' => 'SUP-001',
            'nama_pemasok' => 'PT Pemasok Rahasia',
        ]);

        $medicine = $this->buatObat([
            'supplier_id' => $supplier->id,
            'harga_beli' => 11111,
            'harga_jual' => 15000,
            'stok' => 25,
            'stok_minimum' => 5,
        ]);

        $this->get(route('catalog.show', $medicine))
            ->assertOk()
            ->assertSee('Paracetamol 500 mg')
            ->assertSee('Analgesik')
            ->assertSee('Strip')
            ->assertSee('Rp 15.000')
            ->assertSee('Pereda demam dan nyeri ringan.')
            ->assertSee('Tersedia')
            ->assertDontSee('11.111')
            ->assertDontSee('PT Pemasok Rahasia');
    }

    public function test_pengunjung_tanpa_login_dapat_melihat_detail_obat_bebas_terbatas(): void
    {
        $medicine = $this->buatObat([
            'nama_obat' => 'CTM 4 mg',
            'jenis_obat' => Medicine::JENIS_BEBAS_TERBATAS,
        ]);

        $this->get(route('catalog.show', $medicine))
            ->assertOk()
            ->assertSee('CTM 4 mg')
            ->assertSee('Bebas Terbatas');
    }

    public function test_obat_keras_mengembalikan_404_pada_halaman_detail_publik(): void
    {
        $medicine = $this->buatObat([
            'nama_obat' => 'Amoxicillin 500 mg',
            'jenis_obat' => Medicine::JENIS_KERAS,
        ]);

        $this->get('/katalog/'.$medicine->id)
            ->assertNotFound();
    }

    public function test_status_stok_menipis_dan_habis_ditampilkan_dengan_benar(): void
    {
        $category = $this->buatKategori();

        $menipis = $this->buatObat([
            'category_id' => $category->id,
            'nama_obat' => 'Obat Menipis',
            'stok' => 3,
            'stok_minimum' => 5,
        ]);

        $habis = $this->buatObat([
            'category_id' => $category->id,
            'nama_obat' => 'Obat Habis',
            'stok' => 0,
            'stok_minimum' => 5,
        ]);

        $this->get(route('catalog.show', $menipis))
            ->assertOk()
            ->assertSee('Menipis')
            ->assertSee('Sisa 3 Strip');

        $this->get(route('catalog.show', $habis))
            ->assertOk()
            ->assertSee('Habis')
            ->assertSee('Stok Habis');
    }
}
