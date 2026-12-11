<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = [
            'cabangs' => 'cabang',
            'karyawans' => 'karyawan',
            'pelanggans' => 'pelanggan',
            'produks' => 'produk',
            'promos' => 'promo',
            'stoks' => 'stok',
            'mutasi_stoks' => 'mutasi_stok',
            'penerimaan_barangs' => 'penerimaan_barang',
            'fakturs' => 'faktur',
            'detail_fakturs' => 'detail_faktur',
            'po_pengantarans' => 'po_pengantaran',
            'pembayarans' => 'pembayaran',
            'kas_transaksis' => 'kas_transaksi',
            'laporan_harians' => 'laporan_harian',
        ];

        foreach ($tables as $plural => $singular) {
            if (Schema::hasTable($plural) && !Schema::hasTable($singular)) {
                Schema::rename($plural, $singular);
            }
        }
    }

    public function down(): void
    {
        $tables = [
            'cabang' => 'cabangs',
            'karyawan' => 'karyawans',
            'pelanggan' => 'pelanggans',
            'produk' => 'produks',
            'promo' => 'promos',
            'stok' => 'stoks',
            'mutasi_stok' => 'mutasi_stoks',
            'penerimaan_barang' => 'penerimaan_barangs',
            'faktur' => 'fakturs',
            'detail_faktur' => 'detail_fakturs',
            'po_pengantaran' => 'po_pengantarans',
            'pembayaran' => 'pembayarans',
            'kas_transaksi' => 'kas_transaksis',
            'laporan_harian' => 'laporan_harians',
        ];

        foreach ($tables as $singular => $plural) {
            if (Schema::hasTable($singular) && !Schema::hasTable($plural)) {
                Schema::rename($singular, $plural);
            }
        }
    }
};