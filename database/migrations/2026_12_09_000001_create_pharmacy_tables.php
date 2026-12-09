<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kategori', 100)->unique();
            $table->string('slug', 120)->unique();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pemasok', 20)->unique();
            $table->string('nama_pemasok', 150);
            $table->string('kontak_person', 100)->nullable();
            $table->string('telepon', 30)->nullable();
            $table->text('alamat')->nullable();
            $table->timestamps();
        });

        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->string('kode_obat', 30)->unique();
            $table->string('nama_obat', 150)->index();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->string('jenis_obat', 30)->default('bebas')->index();
            $table->string('satuan', 30)->default('Strip');
            $table->unsignedBigInteger('harga_beli')->default(0);
            $table->unsignedBigInteger('harga_jual');
            $table->unsignedInteger('stok')->default(0)->index();
            $table->unsignedInteger('stok_minimum')->default(10);
            $table->date('tanggal_kedaluwarsa')->index();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi', 30)->unique();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('nama_pembeli', 100)->default('Umum');
            $table->unsignedBigInteger('total_harga')->default(0);
            $table->unsignedBigInteger('jumlah_bayar')->default(0);
            $table->unsignedBigInteger('kembalian')->default(0);
            $table->string('status', 20)->default('selesai')->index();
            $table->text('catatan')->nullable();
            $table->dateTime('tanggal_transaksi')->index();
            $table->dateTime('cancelled_at')->nullable();
            $table->timestamps();
        });

        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained('sales')->cascadeOnDelete();
            $table->foreignId('medicine_id')->constrained('medicines')->restrictOnDelete();
            $table->unsignedInteger('jumlah');
            $table->unsignedBigInteger('harga_satuan');
            $table->unsignedBigInteger('subtotal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_items');
        Schema::dropIfExists('sales');
        Schema::dropIfExists('medicines');
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('categories');
    }
};
