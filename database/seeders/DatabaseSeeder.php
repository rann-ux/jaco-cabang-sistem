<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. 5 Cabang Antar Provinsi
        $cabangs = [
            1 => ['nama_cabang' => 'Cabang Jambi',     'jenis' => 'showroom', 'alamat' => 'Jl. Sultan Thaha No. 15, Kota Jambi'],
            2 => ['nama_cabang' => 'Cabang Palembang', 'jenis' => 'showroom', 'alamat' => 'Jl. Jend. Sudirman No. 88, Palembang'],
            3 => ['nama_cabang' => 'Cabang Pekanbaru', 'jenis' => 'showroom', 'alamat' => 'Jl. Tuanku Tambusai No. 45, Pekanbaru'],
            4 => ['nama_cabang' => 'Cabang Jakarta',   'jenis' => 'showroom', 'alamat' => 'Jl. Jend. Gatot Subroto Kav. 21, Jakarta'],
            5 => ['nama_cabang' => 'Cabang Bandung',   'jenis' => 'showroom', 'alamat' => 'Jl. Asia Afrika No. 65, Bandung'],
        ];
        foreach ($cabangs as $id => $c) {
            DB::table('cabang')->updateOrInsert(['id_cabang' => $id], $c);
        }

        // 2. Karyawan (5 Peran Aktor SIMPUL + perwakilan cabang provinsi)
        $karyawans = [
            1 => ['id_cabang' => 1, 'nama' => 'Admin Jambi',     'peran' => 'admin_cabang',   'status' => 'aktif'],
            2 => ['id_cabang' => 1, 'nama' => 'Sari Wulandari',  'peran' => 'sales_cabang',   'status' => 'aktif'],
            3 => ['id_cabang' => 1, 'nama' => 'Joko Pratama',    'peran' => 'gudang_cabang',  'status' => 'aktif'],
            4 => ['id_cabang' => 1, 'nama' => 'Manajer Jambi',   'peran' => 'manajer_cabang', 'status' => 'aktif'],
            5 => ['id_cabang' => 1, 'nama' => 'Admin Pusat',     'peran' => 'admin_pusat',    'status' => 'aktif'],
            6 => ['id_cabang' => 2, 'nama' => 'Admin Palembang', 'peran' => 'admin_cabang',   'status' => 'aktif'],
            7 => ['id_cabang' => 3, 'nama' => 'Admin Pekanbaru', 'peran' => 'admin_cabang',   'status' => 'aktif'],
            8 => ['id_cabang' => 4, 'nama' => 'Admin Jakarta',   'peran' => 'admin_cabang',   'status' => 'aktif'],
            9 => ['id_cabang' => 5, 'nama' => 'Admin Bandung',   'peran' => 'admin_cabang',   'status' => 'aktif'],
        ];
        foreach ($karyawans as $id => $k) {
            DB::table('karyawan')->updateOrInsert(['id_karyawan' => $id], $k);
        }

        // 3. Pelanggan
        $pelanggans = [
            1 => ['nama' => 'Budi Santoso',    'alamat' => 'Jl. Kenanga No. 12, Kota Jambi',        'no_hp' => '0812-7000-1101'],
            2 => ['nama' => 'Siti Rahmawati',  'alamat' => 'Perum Villa Indah Blok B5, Kota Jambi', 'no_hp' => '0813-7000-2202'],
            3 => ['nama' => 'Hendra Gunawan',  'alamat' => 'Jl. Gajah Mada No. 8, Kota Jambi',      'no_hp' => '0821-7000-3303'],
            4 => ['nama' => 'Dewi Lestari',    'alamat' => 'Jl. Veteran No. 30, Kota Jambi',        'no_hp' => '0852-7000-4404'],
            5 => ['nama' => 'Agus Salim',      'alamat' => 'Jl. Sultan Thaha No. 21, Kota Jambi',   'no_hp' => '0857-7000-5505'],
            6 => ['nama' => 'Maya Putri',      'alamat' => 'Jl. Orang Kayo Hitam No. 4, Kota Jambi','no_hp' => '0878-7000-6606'],
        ];
        foreach ($pelanggans as $id => $p) {
            DB::table('pelanggan')->updateOrInsert(['id_pelanggan' => $id], $p);
        }

        // 4. Produk Katalog (ID 1..7)
        $produks = [
            1 => ['kode_produk' => 'PRD-001', 'nama_produk' => 'Kursi Pijat Relaksasi',     'kategori' => 'Terapi',       'harga' => 8500000, 'masa_garansi' => 24],
            2 => ['kode_produk' => 'PRD-002', 'nama_produk' => 'Treadmill Elektrik Lipat',  'kategori' => 'Kebugaran',    'harga' => 4200000, 'masa_garansi' => 12],
            3 => ['kode_produk' => 'PRD-003', 'nama_produk' => 'Sepeda Statis Magnetik',    'kategori' => 'Kebugaran',    'harga' => 1950000, 'masa_garansi' => 12],
            4 => ['kode_produk' => 'PRD-004', 'nama_produk' => 'Alat Terapi Infrared',      'kategori' => 'Terapi',       'harga' => 1250000, 'masa_garansi' => 12],
            5 => ['kode_produk' => 'PRD-005', 'nama_produk' => 'Tensimeter Digital',        'kategori' => 'Kesehatan',    'harga' => 450000,  'masa_garansi' => 12],
            6 => ['kode_produk' => 'PRD-006', 'nama_produk' => 'Air Purifier Rumah',        'kategori' => 'Rumah Tangga', 'harga' => 2300000, 'masa_garansi' => 24],
            7 => ['kode_produk' => 'PRD-007', 'nama_produk' => 'Matras Kesehatan Magnetik', 'kategori' => 'Terapi',       'harga' => 3100000, 'masa_garansi' => 18],
        ];
        foreach ($produks as $id => $pr) {
            DB::table('produk')->updateOrInsert(['id_produk' => $id], $pr);
        }

        // 5. Promo Aktif
        $promos = [
            [
                'kode_promo' => 'HEMAT10',
                'deskripsi' => 'Diskon 10% semua produk',
                'jenis_potongan' => 'persen',
                'nilai' => 10,
                'tgl_mulai' => now()->subDays(10)->toDateString(),
                'tgl_selesai' => now()->addDays(30)->toDateString(),
                'status' => 'aktif',
            ],
            [
                'kode_promo' => 'POTONG250',
                'deskripsi' => 'Potongan langsung Rp 250.000',
                'jenis_potongan' => 'nominal',
                'nilai' => 250000,
                'tgl_mulai' => now()->subDays(10)->toDateString(),
                'tgl_selesai' => now()->addDays(30)->toDateString(),
                'status' => 'aktif',
            ],
            [
                'kode_promo' => 'TERAPI15',
                'deskripsi' => 'Diskon spesial 15% alat terapi',
                'jenis_potongan' => 'persen',
                'nilai' => 15,
                'tgl_mulai' => now()->subDays(5)->toDateString(),
                'tgl_selesai' => now()->addDays(25)->toDateString(),
                'status' => 'aktif',
            ],
        ];
        foreach ($promos as $pm) {
            DB::table('promo')->updateOrInsert(['kode_promo' => $pm['kode_promo']], $pm);
        }

        // 6. Stok Awal per Cabang & Produk
        $stokAwalCabang1 = [
            1 => ['jumlah' => 6,  'batas_minimum' => 3],
            2 => ['jumlah' => 4,  'batas_minimum' => 4],
            3 => ['jumlah' => 9,  'batas_minimum' => 3],
            4 => ['jumlah' => 20, 'batas_minimum' => 5],
            5 => ['jumlah' => 30, 'batas_minimum' => 6],
            6 => ['jumlah' => 2,  'batas_minimum' => 3],
            7 => ['jumlah' => 5,  'batas_minimum' => 3],
        ];

        foreach ($cabangs as $idCabang => $_) {
            foreach ($produks as $idProduk => $__) {
                $qty = $idCabang === 1
                    ? $stokAwalCabang1[$idProduk]['jumlah']
                    : (($idCabang + $idProduk) % 8) + 2;
                $min = $idCabang === 1
                    ? $stokAwalCabang1[$idProduk]['batas_minimum']
                    : 3;

                DB::table('stok')->updateOrInsert(
                    ['id_cabang' => $idCabang, 'id_produk' => $idProduk],
                    ['jumlah' => $qty, 'batas_minimum' => $min, 'tgl_update' => now()]
                );
            }
        }

        // 7. Data demo pelanggan anonim
        $this->call(DemoAnonimSeeder::class);
    }
}
