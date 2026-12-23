# Apotek Rizqina Farma — Sistem Informasi Manajemen & Katalog Obat

Aplikasi web berbasis **Laravel 12** untuk mengelola katalog obat, stok, pemasok, pengguna, transaksi penjualan harian, serta laporan penjualan dan stok **Apotek Rizqina Farma** (*Tugas Besar Pengembangan Aplikasi Website — Kelompok 5*).

---

## Fitur Utama

- **Katalog Publik (`/`, `/katalog/{medicine}`):** Menampilkan obat **bebas** dan **bebas terbatas** tanpa perlu login (obat keras disembunyikan), lengkap dengan pencarian (`?q=` berdasarkan nama/kode obat) dan filter kategori (`?kategori=`).
- **Autentikasi Kustom (`/login`, `/logout`):** Validasi kredensial dan pengecekan status aktif akun (`is_active`), sehingga akun nonaktif otomatis ditolak saat login.
- **Otorisasi Berbasis Peran (`RoleMiddleware`):** Pemisahan hak akses antara **Pemilik** (`pemilik`) dan **Staf** (`staf`).
- **Dashboard (`/dashboard`):** Ringkasan statistik apotek, peringatan stok menipis, dan obat mendekati kedaluwarsa.
- **Manajemen Data Master (khusus Pemilik):** CRUD Kategori (`/kategori`), Pemasok (`/pemasok`), Obat (`/obat`), dan Pengguna (`/pengguna`), dengan proteksi penghapusan relasional.
- **Operasional Obat & Penjualan (Pemilik & Staf):** Lihat katalog internal obat, perbarui stok (`/obat/{medicine}/stok`), catat transaksi penjualan dengan pemotongan stok otomatis (`/penjualan`), dan pembatalan transaksi yang mengembalikan stok (`/penjualan/{sale}/batal`).
- **Laporan & Ekspor (khusus Pemilik):** Laporan penjualan (`/laporan/penjualan`), laporan stok (`/laporan/stok`), cetak halaman, dan ekspor ke CSV.
- **Profil & Ganti Password (`/profil`):** Pembaruan password mandiri untuk pengguna yang sedang login.

---

## Hak Akses per Peran

| Fitur / Rute | Tamu | Staf | Pemilik |
| --- | :---: | :---: | :---: |
| Katalog Publik (`/`, `/katalog/{id}`) | Ya | Ya | Ya |
| Login (`/login`) | Ya | — | — |
| Dashboard (`/dashboard`) & Profil (`/profil`) | — | Ya | Ya |
| Lihat Obat & Update Stok (`/obat`, `/obat/{id}/stok`) | — | Ya | Ya |
| Transaksi Penjualan (`/penjualan`, `/penjualan/baru`) | — | Ya | Ya |
| Tambah/Edit/Hapus Obat (`/obat/baru`, dll.) | — | 403 | Ya |
| Master Kategori (`/kategori`) | — | 403 | Ya |
| Master Pemasok (`/pemasok`) | — | 403 | Ya |
| Manajemen Pengguna (`/pengguna`) | — | 403 | Ya |
| Laporan Penjualan & Stok (`/laporan/*`) | — | 403 | Ya |

---

## Prasyarat Lingkungan

- **PHP** >= 8.2 (disertai ekstensi `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`)
- **Composer**
- **MySQL / MariaDB** (misalnya melalui XAMPP, Laragon, Docker, atau native)
- **Git**
- **Node.js & NPM** *(diperlukan untuk menjalankan `npm run build` agar aset Tailwind CSS / Vite di `public/build/` tersedia saat membuka aplikasi di browser)*

---

## Panduan Setup Lokal & Database MySQL

### 1. Clone Repositori & Masuk ke Folder Proyek
```bash
git clone <URL_REPOSITORY_GITHUB>
cd Tugas-Besar-PAW-Kelompok-5-main
```

### 2. Install Dependensi PHP
```bash
composer install
```

### 3. Salin File `.env` & Generate Application Key
- **macOS / Linux / Git Bash:**
  ```bash
  cp .env.example .env
  ```
- **Windows (Command Prompt / PowerShell):**
  ```cmd
  copy .env.example .env
  ```

Lalu generate kunci aplikasi:
```bash
php artisan key:generate
```

### 4. Buat Database MySQL / phpMyAdmin
1. Jalankan service **Apache** dan **MySQL/MariaDB** (misalnya dari XAMPP Control Panel / Manager).
2. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`) atau klien MySQL, lalu buat database baru:
   ```sql
   CREATE DATABASE apotek_rizqina_farma
     CHARACTER SET utf8mb4
     COLLATE utf8mb4_unicode_ci;
   ```
3. Sesuaikan konfigurasi database pada file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=apotek_rizqina_farma
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   > **Catatan macOS / XAMPP:** Jika komputer Anda juga menjalankan MySQL bawaan di port `3306` sehingga MariaDB XAMPP menggunakan port lain (misalnya `3308`), sesuaikan `DB_PORT=3308` agar cocok dengan instance XAMPP/phpMyAdmin Anda.

### 5. Jalankan Migrasi & Seeder
```bash
php artisan migrate --seed
```
Untuk mereset ulang database dari awal sekaligus mengisi data demo:
```bash
php artisan migrate:fresh --seed
```

### 6. Kompilasi Aset Frontend (Vite / Tailwind CSS)
```bash
npm install
npm run build
```
*(Wajib dilakukan minimal sekali agar `public/build/manifest.json` tersedia dan halaman tampil dengan styling penuh di browser.)*

### 7. Jalankan Server Lokal
```bash
php artisan serve
```
Buka browser di `http://127.0.0.1:8000`.

---

## Daftar Akun Demo (Seeder)

Akun berikut dibuat otomatis oleh `database/seeders/DatabaseSeeder.php`:

| Peran | Nama | Email | Password | Status |
| --- | --- | --- | --- | --- |
| **Pemilik** | apt. Hj. Dini Rohmatul Insani, S.Farm., M.Bio.M. | `pemilik@rizqinafarma.test` | `pemilik123` | Aktif |
| **Staf** | Rizkia Putri Handayani | `staf@rizqinafarma.test` | `staf123` | Aktif |
| **Staf** | Dave Nathanael Sitorus | `staf2@rizqinafarma.test` | `staf123` | Aktif |

---

## Automated Testing

Pengujian otomatis menggunakan **PHPUnit** dengan database SQLite in-memory (dikonfigurasi di `phpunit.xml`) dan `withoutVite()` pada `tests/TestCase.php`, sehingga tidak mengubah data MySQL lokal dan tetap bisa berjalan tanpa build Vite.

Jalankan seluruh suite pengujian:
```bash
php artisan test
```

Jalankan khusus pengujian autentikasi, role middleware, dan katalog publik:
```bash
php artisan test tests/Feature/AuthAndRoleTest.php
```

### Ringkasan File Feature Test
- `tests/Feature/AuthAndRoleTest.php` — login sukses (Pemilik & Staf), logout, login gagal (password salah), penolakan akun nonaktif (`is_active = false`), proteksi `RoleMiddleware` (Staf `403` pada `/kategori`, `/pemasok`, `/pengguna`, `/laporan/penjualan`), redirect tamu ke `/login`, serta pencarian (`?q=`) dan filter (`?kategori=`) pada katalog publik `/`.
- `tests/Feature/PublicCatalogDetailTest.php` — halaman detail katalog publik dan penyembunyian obat keras (`404`).
- `tests/Feature/Tahap3Test.php` — CRUD data master, validasi duplikat, proteksi hapus relasional, dan otorisasi.
- `tests/Feature/Tahap4Test.php` — transaksi penjualan, pembatalan, pengembalian stok, dan laporan/ekspor CSV.
- `tests/Feature/ExampleTest.php` — smoke test katalog publik dan relasi data seeder.

---

## Daftar Anggota Kelompok 5

| No | Nama Lengkap | NIM | Peran / Bagian Tugas | Branch |
| :---: | --- | --- | --- | --- |
| 1 | *[Isi Nama Anggota 1]* | *[Isi NIM]* | *[Isi Bagian Tugas]* | — |
| 2 | *[Isi Nama Anggota 2]* | *[Isi NIM]* | *[Isi Bagian Tugas]* | — |
| 3 | *[Isi Nama Anggota 3]* | *[Isi NIM]* | *[Isi Bagian Tugas]* | — |
| 4 | *[Isi Nama Anggota 4]* | *[Isi NIM]* | *[Isi Bagian Tugas]* | — |
| 5 | *[Isi Nama Anggota 5]* | *[Isi NIM]* | Automated Feature Test (Auth & Role) + Dokumentasi Repo (`tests/Feature/AuthAndRoleTest.php`, `README.md`) | `test/auth-role-dan-docs` |

---

## Teknologi

- **Backend:** PHP 8.2+, Laravel 12
- **Database:** MySQL / MariaDB (dev), SQLite in-memory (testing)
- **Frontend:** Blade Templates, Tailwind CSS, Vite
- **Testing:** PHPUnit 11
