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
            ['produks', 'chk_produk_harga_nonneg', 'harga >= 0'],
            ['promos', 'chk_promo_nilai_nonneg', 'nilai >= 0'],
            ['stoks', 'chk_stok_jumlah_nonneg', 'jumlah >= 0'],
            ['stoks', 'chk_stok_batas_nonneg', 'batas_minimum >= 0'],
            ['mutasi_stoks', 'chk_mutasi_jumlah_pos', 'jumlah > 0'],
            ['penerimaan_barangs', 'chk_penerimaan_jumlah_pos', 'jumlah > 0'],
            ['detail_fakturs', 'chk_detail_jumlah_pos', 'jumlah > 0'],
            ['pembayarans', 'chk_pembayaran_jumlah_pos', 'jumlah > 0'],
            ['kas_transaksis', 'chk_kas_jumlah_pos', 'jumlah > 0'],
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