<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mutasi_stok', function (Blueprint $table) {
            $table->index(['id_stok', 'tanggal'], 'idx_mutasi_stok_tanggal');
        });

        Schema::table('pembayaran', function (Blueprint $table) {
            $table->index(['status_cek_pusat', 'tanggal'], 'idx_pembayaran_cek_pusat');
        });
    }

    public function down(): void
    {
        Schema::table('mutasi_stok', function (Blueprint $table) {
            $table->dropIndex('idx_mutasi_stok_tanggal');
        });

        Schema::table('pembayaran', function (Blueprint $table) {
            $table->dropIndex('idx_pembayaran_cek_pusat');
        });
    }
};
