<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Medicine;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Demo Pemilik & Staf Apotek Rizqina Farma
        $pemilik = User::updateOrCreate(
            ['email' => 'pemilik@rizqinafarma.test'],
            [
                'name' => 'apt. Hj. Dini Rohmatul Insani, S.Farm., M.Bio.M.',
                'password' => Hash::make('pemilik123'),
                'role' => User::ROLE_PEMILIK,
                'telepon' => '081280001001',
                'is_active' => true,
            ]
        );

        $staf1 = User::updateOrCreate(
            ['email' => 'staf@rizqinafarma.test'],
            [
                'name' => 'Rizkia Putri Handayani',
                'password' => Hash::make('staf123'),
                'role' => User::ROLE_STAF,
                'telepon' => '081280001002',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'staf2@rizqinafarma.test'],
            [
                'name' => 'Dave Nathanael Sitorus',
                'password' => Hash::make('staf123'),
                'role' => User::ROLE_STAF,
                'telepon' => '081280001003',
                'is_active' => true,
            ]
        );

        // 2. Kategori Obat
        $categoriesData = [
            ['nama_kategori' => 'Demam & Nyeri', 'slug' => 'demam-nyeri', 'deskripsi' => 'Obat pereda demam, sakit kepala, dan nyeri ringan hingga sedang.'],
            ['nama_kategori' => 'Batuk & Flu', 'slug' => 'batuk-flu', 'deskripsi' => 'Obat pereda gejala batuk, pilek, hidung tersumbat, dan flu.'],
            ['nama_kategori' => 'Pencernaan', 'slug' => 'pencernaan', 'deskripsi' => 'Obat maag, asam lambung, diare, dan gangguan pencernaan.'],
            ['nama_kategori' => 'Vitamin & Suplemen', 'slug' => 'vitamin-suplemen', 'deskripsi' => 'Suplemen daya tahan tubuh dan multivitamin harian.'],
            ['nama_kategori' => 'Antibiotik & Resep', 'slug' => 'antibiotik-resep', 'deskripsi' => 'Obat keras yang wajib diberikan berdasarkan resep dokter.'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }

        // 3. Pemasok (Supplier)
        $suppliersData = [
            [
                'kode_pemasok' => 'SUP-001',
                'nama_pemasok' => 'PT Kimia Farma Trading & Distribution',
                'kontak_person' => 'Hendra Wijaya',
                'telepon' => '021-4609310',
                'alamat' => 'Jl. Raya Bekasi Km 20, Jakarta Timur',
            ],
            [
                'kode_pemasok' => 'SUP-002',
                'nama_pemasok' => 'PT Enseval Putera Megatrading',
                'kontak_person' => 'Sari Kusuma',
                'telepon' => '021-4682242',
                'alamat' => 'Kawasan Industri Pulogadung, Jakarta Timur',
            ],
            [
                'kode_pemasok' => 'SUP-003',
                'nama_pemasok' => 'PT Bina San Prima',
                'kontak_person' => 'Rudi Hartono',
                'telepon' => '022-7301122',
                'alamat' => 'Jl. Soekarno Hatta No. 320, Bandung',
            ],
        ];

        $suppliers = [];
        foreach ($suppliersData as $sup) {
            $suppliers[$sup['kode_pemasok']] = Supplier::updateOrCreate(
                ['kode_pemasok' => $sup['kode_pemasok']],
                $sup
            );
        }

        // 4. Data Obat (termasuk contoh stok menipis & mendekati kedaluwarsa)
        $medicinesData = [
            [
                'kode_obat' => 'OBT-001',
                'nama_obat' => 'Paracetamol 500 mg (Sanmol)',
                'category_id' => $categories['demam-nyeri']->id,
                'supplier_id' => $suppliers['SUP-001']->id,
                'jenis_obat' => Medicine::JENIS_BEBAS,
                'satuan' => 'Strip',
                'harga_beli' => 3500,
                'harga_jual' => 5000,
                'stok' => 45,
                'stok_minimum' => 10,
                'tanggal_kedaluwarsa' => now()->addMonths(14)->toDateString(),
                'deskripsi' => 'Meredakan demam dan nyeri ringan seperti sakit kepala dan sakit gigi.',
            ],
            [
                'kode_obat' => 'OBT-002',
                'nama_obat' => 'Promag Tablet',
                'category_id' => $categories['pencernaan']->id,
                'supplier_id' => $suppliers['SUP-002']->id,
                'jenis_obat' => Medicine::JENIS_BEBAS,
                'satuan' => 'Strip',
                'harga_beli' => 7000,
                'harga_jual' => 9500,
                'stok' => 32,
                'stok_minimum' => 10,
                'tanggal_kedaluwarsa' => now()->addMonths(10)->toDateString(),
                'deskripsi' => 'Meredakan gejala sakit maag, nyeri ulu hati, dan kembung.',
            ],
            [
                'kode_obat' => 'OBT-003',
                'nama_obat' => 'OBH Combi Batuk Plus Flu 100 ml',
                'category_id' => $categories['batuk-flu']->id,
                'supplier_id' => $suppliers['SUP-001']->id,
                'jenis_obat' => Medicine::JENIS_BEBAS_TERBATAS,
                'satuan' => 'Botol',
                'harga_beli' => 14500,
                'harga_jual' => 19000,
                'stok' => 8, // Stok menipis (<= 10)
                'stok_minimum' => 10,
                'tanggal_kedaluwarsa' => now()->addMonths(8)->toDateString(),
                'deskripsi' => 'Sirup pereda batuk berdahak disertai gejala flu.',
            ],
            [
                'kode_obat' => 'OBT-004',
                'nama_obat' => 'Enervon-C Multivitamin',
                'category_id' => $categories['vitamin-suplemen']->id,
                'supplier_id' => $suppliers['SUP-002']->id,
                'jenis_obat' => Medicine::JENIS_BEBAS,
                'satuan' => 'Strip',
                'harga_beli' => 4500,
                'harga_jual' => 6500,
                'stok' => 50,
                'stok_minimum' => 12,
                'tanggal_kedaluwarsa' => now()->addDays(20)->toDateString(), // Mendekati kedaluwarsa (<= 30 hari)
                'deskripsi' => 'Kombinasi Vitamin C dan Vitamin B Kompleks untuk menjaga daya tahan tubuh.',
            ],
            [
                'kode_obat' => 'OBT-005',
                'nama_obat' => 'Diapet Kapsul',
                'category_id' => $categories['pencernaan']->id,
                'supplier_id' => $suppliers['SUP-003']->id,
                'jenis_obat' => Medicine::JENIS_BEBAS,
                'satuan' => 'Strip',
                'harga_beli' => 4000,
                'harga_jual' => 6000,
                'stok' => 5, // Stok menipis
                'stok_minimum' => 10,
                'tanggal_kedaluwarsa' => now()->addMonths(12)->toDateString(),
                'deskripsi' => 'Membantu mengurangi frekuensi buang air besar akibat diare.',
            ],
            [
                'kode_obat' => 'OBT-006',
                'nama_obat' => 'Decolgen Tablet',
                'category_id' => $categories['batuk-flu']->id,
                'supplier_id' => $suppliers['SUP-003']->id,
                'jenis_obat' => Medicine::JENIS_BEBAS_TERBATAS,
                'satuan' => 'Strip',
                'harga_beli' => 2500,
                'harga_jual' => 4000,
                'stok' => 28,
                'stok_minimum' => 10,
                'tanggal_kedaluwarsa' => now()->addDays(15)->toDateString(), // Mendekati kedaluwarsa
                'deskripsi' => 'Meredakan gejala flu seperti demam, bersin-bersin, dan hidung tersumbat.',
            ],
            [
                'kode_obat' => 'OBT-007',
                'nama_obat' => 'Imboost Force Tablet',
                'category_id' => $categories['vitamin-suplemen']->id,
                'supplier_id' => $suppliers['SUP-002']->id,
                'jenis_obat' => Medicine::JENIS_BEBAS,
                'satuan' => 'Strip',
                'harga_beli' => 62000,
                'harga_jual' => 75000,
                'stok' => 18,
                'stok_minimum' => 6,
                'tanggal_kedaluwarsa' => now()->addMonths(18)->toDateString(),
                'deskripsi' => 'Suplemen kesehatan untuk memelihara daya tahan tubuh.',
            ],
            [
                'kode_obat' => 'OBT-008',
                'nama_obat' => 'Amoxicillin 500 mg',
                'category_id' => $categories['antibiotik-resep']->id,
                'supplier_id' => $suppliers['SUP-001']->id,
                'jenis_obat' => Medicine::JENIS_KERAS,
                'satuan' => 'Strip',
                'harga_beli' => 6000,
                'harga_jual' => 9000,
                'stok' => 25,
                'stok_minimum' => 10,
                'tanggal_kedaluwarsa' => now()->addMonths(16)->toDateString(),
                'deskripsi' => 'Antibiotik spektrum luas (hanya dilayani dengan resep dokter).',
            ],
        ];

        $medicines = [];
        foreach ($medicinesData as $med) {
            $medicines[$med['kode_obat']] = Medicine::updateOrCreate(
                ['kode_obat' => $med['kode_obat']],
                $med
            );
        }

        // 5. Contoh Transaksi Penjualan Harian (idempotent)
        $sale1 = Sale::firstOrCreate(
            ['kode_transaksi' => 'TRX-20261209-0001'],
            [
                'user_id' => $staf1->id,
                'nama_pembeli' => 'Ibu Siti Aminah',
                'total_harga' => 19500,
                'jumlah_bayar' => 20000,
                'kembalian' => 500,
                'status' => Sale::STATUS_SELESAI,
                'catatan' => 'Pembelian tunai langsung di apotek.',
                'tanggal_transaksi' => now()->subHours(2),
            ]
        );

        if ($sale1->items()->count() === 0) {
            SaleItem::create([
                'sale_id' => $sale1->id,
                'medicine_id' => $medicines['OBT-001']->id,
                'jumlah' => 2,
                'harga_satuan' => 5000,
                'subtotal' => 10000,
            ]);
            SaleItem::create([
                'sale_id' => $sale1->id,
                'medicine_id' => $medicines['OBT-002']->id,
                'jumlah' => 1,
                'harga_satuan' => 9500,
                'subtotal' => 9500,
            ]);
        }

        $sale2 = Sale::firstOrCreate(
            ['kode_transaksi' => 'TRX-20261209-0002'],
            [
                'user_id' => $pemilik->id,
                'nama_pembeli' => 'Bapak Andi',
                'total_harga' => 19000,
                'jumlah_bayar' => 20000,
                'kembalian' => 1000,
                'status' => Sale::STATUS_DIBATALKAN,
                'catatan' => 'Pembeli batal membeli karena salah pilih varian sirup.',
                'tanggal_transaksi' => now()->subHour(),
                'cancelled_at' => now()->subMinutes(50),
            ]
        );

        if ($sale2->items()->count() === 0) {
            SaleItem::create([
                'sale_id' => $sale2->id,
                'medicine_id' => $medicines['OBT-003']->id,
                'jumlah' => 1,
                'harga_satuan' => 19000,
                'subtotal' => 19000,
            ]);
        }
    }
}
