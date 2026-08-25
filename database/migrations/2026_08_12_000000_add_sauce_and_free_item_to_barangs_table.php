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
        Schema::table('barangs', function (Blueprint $table) {
            $table->foreignId('saus_id')->nullable()->constrained('produk_produksis')->onDelete('set null')->after('total_pcs');
            $table->double('gramasi_saus')->default(0)->after('saus_id');
            $table->double('total_gramasi_saus')->default(0)->after('gramasi_saus');
            $table->json('allowed_saus_ids')->nullable()->after('total_gramasi_saus');
            $table->foreignId('free_item_id')->nullable()->constrained('produk_produksis')->onDelete('set null')->after('allowed_saus_ids');
            $table->integer('free_item_qty')->default(0)->after('free_item_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->dropForeign(['saus_id']);
            $table->dropForeign(['free_item_id']);
            $table->dropColumn([
                'saus_id',
                'gramasi_saus',
                'total_gramasi_saus',
                'allowed_saus_ids',
                'free_item_id',
                'free_item_qty',
            ]);
        });
    }
};
