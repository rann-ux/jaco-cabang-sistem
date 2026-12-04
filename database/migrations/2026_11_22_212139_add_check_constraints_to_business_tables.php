<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        $constraints = [
            ['produk', 'chk_produk_harga_nonneg', 'harga >= 0'],
            ['promo', 'chk_promo_nilai_nonneg', 'nilai >= 0'],
            ['stok', 'chk_stok_jumlah_nonneg', 'jumlah >= 0'],
            ['stok', 'chk_stok_batas_nonneg', 'batas_minimum >= 0'],
            ['mutasi_stok', 'chk_mutasi_jumlah_pos', 'jumlah > 0'],
            ['penerimaan_barang', 'chk_penerimaan_jumlah_pos', 'jumlah > 0'],
            ['detail_faktur', 'chk_detail_jumlah_pos', 'jumlah > 0'],
            ['pembayaran', 'chk_pembayaran_jumlah_pos', 'jumlah > 0'],
            ['kas_transaksi', 'chk_kas_jumlah_pos', 'jumlah > 0'],
        ];

        foreach ($constraints as [$table, $name, $expr]) {
            $exists = DB::selectOne(
                "SELECT CONSTRAINT_NAME FROM information_schema.TABLE_CONSTRAINTS 
                 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND CONSTRAINT_NAME = ?",
                [$table, $name]
            );

            if (!$exists) {
                DB::statement("ALTER TABLE {$table} ADD CONSTRAINT {$name} CHECK ({$expr})");
            }
        }
    }

    public function down(): void
    {
        //
    }
};