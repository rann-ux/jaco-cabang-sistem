<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Data demo pelanggan yang sudah dianonimkan (seluruh cabang).
 * - Nama  : kode urut (Pelanggan 0001, ...)
 * - Alamat: hanya sampai kota/wilayah cabang
 * - No HP : nomor acak turunan hash SHA-256 + garam (tidak dapat ditelusuri balik)
 * Aman dijalankan berulang kali (updateOrInsert), karena start-railway.sh menjalankan db:seed setiap deploy.
 * Garam: isi DEMO_ANON_SALT di environment; jika kosong dipakai APP_KEY.
 */
class DemoAnonimSeeder extends Seeder
{
    private const JUMLAH = 30;

    public function run(): void
    {
        $garam = (string) (env('DEMO_ANON_SALT') ?: config('app.key'));
        $wilayah = ['Jambi', 'Palembang', 'Pekanbaru', 'Jakarta', 'Bandung'];

        for ($i = 1; $i <= self::JUMLAH; $i++) {
            $hash = hash('sha256', $garam . $i);
            $noHp = '08' . str_pad((string) (hexdec(substr($hash, 0, 7)) % 1000000000), 9, '0', STR_PAD_LEFT);

            DB::table('pelanggan')->updateOrInsert(
                ['nama' => sprintf('Pelanggan %04d', $i)],
                [
                    'alamat' => 'Wilayah ' . $wilayah[($i - 1) % count($wilayah)],
                    'no_hp'  => $noHp,
                ]
            );
        }
    }
}
