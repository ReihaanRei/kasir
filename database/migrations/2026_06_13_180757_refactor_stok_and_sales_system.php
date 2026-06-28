<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Drop existing tables that reference barang_id for stock
        Schema::dropIfExists('stoks');
        Schema::dropIfExists('stok_histories');

        // 2. Create produk_produksis table
        Schema::create('produk_produksis', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->foreignId('kategori_id')->nullable()->constrained('kategoris')->cascadeOnDelete();
            $table->timestamps();
        });

        // 3. Create stoks table referencing produk_produksi_id
        Schema::create('stoks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produk_produksi_id')->constrained('produk_produksis')->cascadeOnDelete();
            $table->foreignId('cabang_id')->constrained('cabangs')->cascadeOnDelete();
            $table->integer('stok')->default(0);
            $table->timestamps();
        });

        // 4. Create stok_histories table referencing produk_produksi_id
        Schema::create('stok_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produk_produksi_id')->constrained('produk_produksis')->cascadeOnDelete();
            $table->foreignId('cabang_id')->constrained('cabangs')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('aksi', ['masuk', 'keluar', 'set']);
            $table->integer('jumlah');
            $table->integer('stok_sebelum');
            $table->integer('stok_sesudah');
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });

        // 5. Create reseps table (recipes linking menus to production items)
        Schema::create('reseps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barang_id')->constrained('barangs')->cascadeOnDelete();
            $table->foreignId('produk_produksi_id')->constrained('produk_produksis')->cascadeOnDelete();
            $table->integer('jumlah');
            $table->timestamps();
        });

        // 6. Create detail_transaksi_komposisis table (actual base item consumption per sale)
        Schema::create('detail_transaksi_komposisis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('detail_transaksi_id')->constrained('detail_transaksis')->cascadeOnDelete();
            $table->foreignId('produk_produksi_id')->constrained('produk_produksis')->cascadeOnDelete();
            $table->integer('jumlah');
            $table->timestamps();
        });

        // 7. Add columns to barangs table for mix menus
        Schema::table('barangs', function (Blueprint $table) {
            $table->boolean('is_mix')->default(false);
            $table->integer('total_pcs')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->dropColumn(['is_mix', 'total_pcs']);
        });

        Schema::dropIfExists('detail_transaksi_komposisis');
        Schema::dropIfExists('reseps');
        Schema::dropIfExists('stok_histories');
        Schema::dropIfExists('stoks');
        Schema::dropIfExists('produk_produksis');

        // Recreate original stoks table
        Schema::create('stoks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barang_id')->constrained('barangs')->cascadeOnDelete();
            $table->foreignId('cabang_id')->constrained('cabangs')->cascadeOnDelete();
            $table->integer('stok')->default(0);
            $table->timestamps();
        });

        // Recreate original stok_histories table
        Schema::create('stok_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barang_id')->constrained('barangs')->cascadeOnDelete();
            $table->foreignId('cabang_id')->constrained('cabangs')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('aksi', ['masuk', 'keluar', 'set']);
            $table->integer('jumlah');
            $table->integer('stok_sebelum');
            $table->integer('stok_sesudah');
            $table->timestamps();
        });
    }
};
