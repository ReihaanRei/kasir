<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Update ENUM role in users table to include 'admin_cabang'
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'kasir', 'owner', 'admin_cabang') NOT NULL DEFAULT 'kasir'");
        }

        // 2. Create request_stoks table
        Schema::create('request_stoks', function (Blueprint $table) {
            $table->id();
            $table->string('kode_request')->unique();
            $table->foreignId('cabang_id')->constrained('cabangs')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('status', ['menunggu', 'dikonfirmasi', 'dikirim', 'selesai', 'dibatalkan'])->default('menunggu');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        // 3. Create request_stok_details table
        Schema::create('request_stok_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('request_stok_id')->constrained('request_stoks')->onDelete('cascade');
            $table->foreignId('produk_produksi_id')->constrained('produk_produksis')->onDelete('cascade');
            $table->double('jumlah_diminta')->default(0);
            $table->double('jumlah_disetujui')->default(0);
            $table->timestamps();
        });

        // 4. Create request_stok_histories table
        Schema::create('request_stok_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('request_stok_id')->constrained('request_stoks')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('aksi');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('request_stok_histories');
        Schema::dropIfExists('request_stok_details');
        Schema::dropIfExists('request_stoks');
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'kasir', 'owner') NOT NULL DEFAULT 'kasir'");
    }
};
