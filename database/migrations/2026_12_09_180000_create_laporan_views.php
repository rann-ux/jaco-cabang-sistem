<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            CREATE OR REPLACE VIEW v_laporan_penjualan AS
            SELECT f.id_cabang, c.nama_cabang, CAST(f.tanggal AS DATE) AS tanggal,
                   COUNT(*) AS jumlah_faktur, SUM(f.total) AS total_penjualan,
                   SUM(CASE WHEN f.status = 'lunas' THEN 1 ELSE 0 END) AS faktur_lunas
            FROM faktur f
            JOIN cabang c ON c.id_cabang = f.id_cabang
            GROUP BY f.id_cabang, c.nama_cabang, CAST(f.tanggal AS DATE)
        ");

        DB::statement("
            CREATE OR REPLACE VIEW v_laporan_stok AS
            SELECT s.id_cabang, c.nama_cabang, p.kode_produk, p.nama_produk,
                   s.jumlah, s.batas_minimum,
                   CASE WHEN s.jumlah = 0 THEN 'habis'
                        WHEN s.jumlah <= s.batas_minimum THEN 'minimum'
                        ELSE 'aman' END AS status_stok,
                   s.tgl_update
            FROM stok s
            JOIN cabang c ON c.id_cabang = s.id_cabang
            JOIN produk p ON p.id_produk = s.id_produk
        ");

        DB::statement("
            CREATE OR REPLACE VIEW v_laporan_kas_masuk AS
            SELECT k.id_cabang, c.nama_cabang, CAST(k.tanggal AS DATE) AS tanggal,
                   COUNT(*) AS jumlah_transaksi, SUM(k.jumlah) AS total_kas_masuk
            FROM kas_transaksi k
            JOIN cabang c ON c.id_cabang = k.id_cabang
            WHERE k.jenis = 'masuk'
            GROUP BY k.id_cabang, c.nama_cabang, CAST(k.tanggal AS DATE)
        ");

        DB::statement("
            CREATE OR REPLACE VIEW v_laporan_kas_keluar AS
            SELECT k.id_cabang, c.nama_cabang, CAST(k.tanggal AS DATE) AS tanggal,
                   SUM(CASE WHEN k.jenis = 'keluar' THEN k.jumlah ELSE 0 END) AS kas_keluar_operasional,
                   SUM(CASE WHEN k.jenis = 'setoran' THEN k.jumlah ELSE 0 END) AS setoran_ke_pusat,
                   SUM(k.jumlah) AS total_kas_keluar
            FROM kas_transaksi k
            JOIN cabang c ON c.id_cabang = k.id_cabang
            WHERE k.jenis IN ('keluar', 'setoran')
            GROUP BY k.id_cabang, c.nama_cabang, CAST(k.tanggal AS DATE)
        ");

        DB::statement("
            CREATE OR REPLACE VIEW v_rekap_mingguan AS
            SELECT x.id_cabang, YEARWEEK(x.tgl, 1) AS tahun_minggu,
                   MIN(CAST(x.tgl AS DATE) - INTERVAL WEEKDAY(x.tgl) DAY) AS awal_minggu,
                   SUM(x.faktur) AS jumlah_faktur, SUM(x.penjualan) AS total_penjualan,
                   SUM(x.kas_masuk) AS total_kas_masuk, SUM(x.kas_keluar) AS total_kas_keluar
            FROM (
                SELECT id_cabang, tanggal AS tgl, 1 AS faktur, total AS penjualan, 0 AS kas_masuk, 0 AS kas_keluar FROM faktur
                UNION ALL
                SELECT id_cabang, tanggal, 0, 0,
                       CASE WHEN jenis = 'masuk' THEN jumlah ELSE 0 END,
                       CASE WHEN jenis IN ('keluar', 'setoran') THEN jumlah ELSE 0 END
                FROM kas_transaksi
            ) x
            GROUP BY x.id_cabang, YEARWEEK(x.tgl, 1)
        ");
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS v_rekap_mingguan, v_laporan_kas_keluar, v_laporan_kas_masuk, v_laporan_stok, v_laporan_penjualan');
    }
};
