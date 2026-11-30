<?php

namespace Tests\Feature;

use App\Http\Middleware\KeycloakAuth;
use Closure;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase as BaseTestCase;

class IntegrasiLanjutanTest extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('produks', function (Blueprint $table) {
            $table->increments('id_produk');
            $table->string('kode_produk', 30)->unique();
            $table->string('nama_produk', 150);
            $table->string('kategori', 50);
            $table->decimal('harga', 15, 2);
            $table->integer('masa_garansi')->default(0);
        });

        Schema::create('promos', function (Blueprint $table) {
            $table->increments('id_promo');
            $table->string('kode_promo', 30)->unique();
            $table->string('deskripsi', 255);
            $table->string('jenis_potongan', 20);
            $table->decimal('nilai', 15, 2);
            $table->date('tgl_mulai');
            $table->date('tgl_selesai');
            $table->string('status', 20)->default('aktif');
        });

        Schema::create('cabangs', function (Blueprint $table) {
            $table->increments('id_cabang');
            $table->string('nama_cabang', 100);
            $table->string('jenis', 20);
            $table->text('alamat');
        });

        Schema::create('pelanggans', function (Blueprint $table) {
            $table->increments('id_pelanggan');
            $table->string('nama', 100);
            $table->text('alamat');
            $table->string('no_hp', 20);
        });

        Schema::create('karyawans', function (Blueprint $table) {
            $table->increments('id_karyawan');
            $table->string('keycloak_id', 36)->nullable()->unique();
            $table->unsignedInteger('id_cabang');
            $table->string('nama', 100);
            $table->string('peran', 30);
            $table->string('status', 20)->default('aktif');
        });

        Schema::create('stoks', function (Blueprint $table) {
            $table->increments('id_stok');
            $table->unsignedInteger('id_cabang');
            $table->unsignedInteger('id_produk');
            $table->integer('jumlah')->default(0);
            $table->integer('batas_minimum')->default(0);
            $table->dateTime('tgl_update')->useCurrent();
            $table->unique(['id_cabang', 'id_produk']);
        });

        Schema::create('penerimaan_barangs', function (Blueprint $table) {
            $table->increments('id_penerimaan');
            $table->unsignedInteger('id_cabang');
            $table->unsignedInteger('id_produk');
            $table->unsignedInteger('id_karyawan');
            $table->integer('jumlah');
            $table->dateTime('tanggal')->useCurrent();
            $table->string('no_dokumen_pusat', 30);
            $table->unique(['no_dokumen_pusat', 'id_cabang', 'id_produk']);
        });

        Schema::create('mutasi_stoks', function (Blueprint $table) {
            $table->increments('id_mutasi');
            $table->unsignedInteger('id_stok');
            $table->unsignedInteger('id_karyawan');
            $table->string('jenis', 20);
            $table->integer('jumlah');
            $table->dateTime('tanggal')->useCurrent();
            $table->string('referensi_dokumen', 50)->nullable();
        });

        Schema::create('fakturs', function (Blueprint $table) {
            $table->increments('id_faktur');
            $table->string('no_faktur', 30)->unique();
            $table->unsignedInteger('id_cabang');
            $table->unsignedInteger('id_pelanggan');
            $table->unsignedInteger('id_karyawan');
            $table->unsignedInteger('id_promo')->nullable();
            $table->dateTime('tanggal')->useCurrent();
            $table->decimal('total', 15, 2)->default(0);
            $table->string('skema_pembayaran', 20)->default('sekali_bayar');
            $table->string('status', 20)->default('belum_dibayar');
            $table->index(['id_cabang', 'tanggal']);
        });

        Schema::create('detail_fakturs', function (Blueprint $table) {
            $table->increments('id_detail');
            $table->unsignedInteger('id_faktur');
            $table->unsignedInteger('id_produk');
            $table->integer('jumlah');
            $table->decimal('harga_satuan', 15, 2);
            $table->decimal('subtotal', 15, 2);
        });

        Schema::create('po_pengantarans', function (Blueprint $table) {
            $table->increments('id_po');
            $table->unsignedInteger('id_faktur')->unique();
            $table->date('tanggal');
            $table->string('status', 20)->default('baru');
        });

        Schema::create('pembayarans', function (Blueprint $table) {
            $table->increments('id_bayar');
            $table->unsignedInteger('id_faktur');
            $table->string('metode', 20);
            $table->decimal('jumlah', 15, 2);
            $table->dateTime('tanggal')->useCurrent();
            $table->boolean('status_verifikasi_sales')->default(false);
            $table->boolean('status_cek_pusat')->default(false);
            $table->dateTime('tgl_cek_pusat')->nullable();
        });

        Schema::create('kas_transaksis', function (Blueprint $table) {
            $table->increments('id_kas');
            $table->unsignedInteger('id_cabang');
            $table->unsignedInteger('id_karyawan');
            $table->unsignedInteger('id_faktur')->nullable();
            $table->dateTime('tanggal')->useCurrent();
            $table->string('jenis', 20);
            $table->decimal('jumlah', 15, 2);
            $table->string('keterangan', 255)->nullable();
            $table->index(['id_cabang', 'tanggal']);
        });

        Schema::create('laporan_harians', function (Blueprint $table) {
            $table->increments('id_laporan');
            $table->unsignedInteger('id_cabang');
            $table->unsignedInteger('id_karyawan');
            $table->date('tanggal');
            $table->string('jenis_laporan');
            $table->string('status_kirim', 20)->default('belum_kirim');
            $table->dateTime('tgl_kirim')->nullable();
            $table->unique(
                ['id_cabang', 'tanggal', 'jenis_laporan'],
                'laporan_harians_id_cabang_tanggal_jenis_laporan_unique'
            );
        });

        $this->setKeycloakRoles(['admin_pusat']);
    }

    private function setKeycloakRoles(
        array $roles,
        ?int $idKaryawan = null,
        ?int $idCabang = null
    ): void {
        $this->app->instance(
            KeycloakAuth::class,
            new class($roles, $idKaryawan, $idCabang) extends KeycloakAuth {
                public function __construct(
                    private array $roles,
                    private ?int $idKaryawan,
                    private ?int $idCabang
                ) {
                }

                public function handle(Request $request, Closure $next)
                {
                    $request->attributes->set('keycloak_roles', $this->roles);

                    if ($this->idKaryawan !== null) {
                        $request->attributes->set('id_karyawan', $this->idKaryawan);
                    }

                    if ($this->idCabang !== null) {
                        $request->attributes->set('id_cabang', $this->idCabang);
                    }

                    return $next($request);
                }
            }
        );
    }

    public function test_b4_and_a8_stok_saldo_dan_antarcabang(): void
    {
        $idCabang = DB::table('cabangs')->insertGetId([
            'nama_cabang' => 'Gudang Uji Jambi',
            'jenis' => 'gudang',
            'alamat' => 'Jambi',
        ], 'id_cabang');

        $idProduk = DB::table('produks')->insertGetId([
            'kode_produk' => 'PRD-UJI-01',
            'nama_produk' => 'Kursi Pijat',
            'kategori' => 'Terapi',
            'harga' => 5000000,
            'masa_garansi' => 12,
        ], 'id_produk');

        DB::table('stoks')->insert([
            'id_cabang' => $idCabang,
            'id_produk' => $idProduk,
            'jumlah' => 2,
            'batas_minimum' => 5,
            'tgl_update' => '2026-11-28 10:00:00',
        ]);

        $this->setKeycloakRoles(['sales_cabang'], null, $idCabang);

        // B4: Cek saldo stok & status peringatan minimum
        $this->getJson('/api/v1/stok?id_produk=' . $idProduk)
            ->assertOk()
            ->assertJsonPath('data.0.peringatan_minimum', true);

        // B4: Produk tidak ditemukan -> 404
        $this->getJson('/api/v1/stok?id_produk=999999')
            ->assertNotFound();

        // A8: Cek stok antarcabang via M7
        Http::fake([
            '*/api/v1/stok-antarcabang*' => Http::response([
                'success' => true,
                'data' => [
                    ['id_cabang' => 6, 'nama_cabang' => 'Gudang Palembang', 'id_produk' => $idProduk, 'jumlah' => 15],
                ],
            ], 200),
        ]);

        $this->getJson('/api/v1/stok-antarcabang?id_produk=' . $idProduk)
            ->assertOk()
            ->assertJsonPath('data.0.nama_cabang', 'Gudang Palembang');
    }

    public function test_b14_b15_a4_a5_master_produk_dan_promo(): void
    {
        Http::fake([
            '*/api/v1/produk' => Http::response([
                'success' => true,
                'data' => [
                    ['kode_produk' => 'PRD-NEW', 'nama_produk' => 'Treadmill Pro', 'kategori' => 'Kebugaran', 'harga' => 4500000, 'masa_garansi' => 12],
                ],
            ], 200),
            '*/api/v1/promo' => Http::response([
                'success' => true,
                'data' => [
                    [
                        'kode_promo' => 'PROMO2026',
                        'deskripsi' => 'Diskon 10%',
                        'jenis_potongan' => 'persen',
                        'nilai' => 10,
                        'tgl_mulai' => now()->subDay()->toDateString(),
                        'tgl_selesai' => now()->addDay()->toDateString(),
                        'status' => 'aktif',
                    ],
                ],
            ], 200),
        ]);

        $this->setKeycloakRoles(['admin_cabang']);

        // A4: Tarik produk dari pusat
        $this->postJson('/api/v1/sinkronisasi/tarik-produk')
            ->assertOk()
            ->assertJsonPath('data.created', 1);

        // A5: Tarik promo dari pusat
        $this->postJson('/api/v1/sinkronisasi/tarik-promo')
            ->assertOk()
            ->assertJsonPath('data.created', 1);

        // Masukkan 1 promo kadaluarsa untuk memastikan B15 memfilternya
        DB::table('promos')->insert([
            'kode_promo' => 'EXPIRED',
            'deskripsi' => 'Lama',
            'jenis_potongan' => 'nominal',
            'nilai' => 50000,
            'tgl_mulai' => '2020-01-01',
            'tgl_selesai' => '2020-01-10',
            'status' => 'aktif',
        ]);

        $this->setKeycloakRoles(['sales_cabang']);

        // B14: Baca produk
        $this->getJson('/api/v1/produk')
            ->assertOk()
            ->assertJsonFragment(['kode_produk' => 'PRD-NEW']);

        // B15: Baca promo aktif
        $this->getJson('/api/v1/promo')
            ->assertOk()
            ->assertJsonFragment(['kode_promo' => 'PROMO2026'])
            ->assertJsonMissing(['kode_promo' => 'EXPIRED']);
    }

    public function test_a6_ambil_pengiriman_barang_pusat(): void
    {
        $idCabang = DB::table('cabangs')->insertGetId([
            'nama_cabang' => 'Gudang Jambi',
            'jenis' => 'gudang',
            'alamat' => 'Jambi',
        ], 'id_cabang');

        $idKaryawan = DB::table('karyawans')->insertGetId([
            'id_cabang' => $idCabang,
            'nama' => 'Budi Gudang',
            'peran' => 'gudang_cabang',
            'status' => 'aktif',
        ], 'id_karyawan');

        Http::fake([
            '*/api/v1/pengiriman-barang*' => Http::response([
                'success' => true,
                'data' => [
                    ['no_dokumen_pusat' => 'KRM-2026-99', 'id_cabang' => $idCabang, 'jumlah' => 5],
                ],
            ], 200),
        ]);

        $this->setKeycloakRoles(['gudang_cabang'], $idKaryawan, $idCabang);

        $this->getJson('/api/v1/pengiriman-pusat?id_cabang=' . $idCabang)
            ->assertOk()
            ->assertJsonPath('data.0.no_dokumen_pusat', 'KRM-2026-99');

        // Role sales ditolak (403)
        $this->setKeycloakRoles(['sales_cabang'], null, $idCabang);

        $this->getJson('/api/v1/pengiriman-pusat?id_cabang=' . $idCabang)
            ->assertForbidden();
    }

    public function test_a3_kas_masuk_otomatis_terkirim_dan_tetap_aman_jika_pusat_gagal(): void
    {
        $idCabang = DB::table('cabangs')->insertGetId([
            'nama_cabang' => 'Showroom Jambi',
            'jenis' => 'showroom',
            'alamat' => 'Jambi',
        ], 'id_cabang');

        $idKaryawan = DB::table('karyawans')->insertGetId([
            'id_cabang' => $idCabang,
            'nama' => 'Sari Sales',
            'peran' => 'sales_cabang',
            'status' => 'aktif',
        ], 'id_karyawan');

        $idPelanggan = DB::table('pelanggans')->insertGetId([
            'nama' => 'Andi',
            'alamat' => 'Jambi',
            'no_hp' => '08123456789',
        ], 'id_pelanggan');

        $idFaktur = DB::table('fakturs')->insertGetId([
            'no_faktur' => 'INV-TEST-001',
            'id_cabang' => $idCabang,
            'id_pelanggan' => $idPelanggan,
            'id_karyawan' => $idKaryawan,
            'tanggal' => '2026-11-28 10:00:00',
            'total' => 500000,
            'skema_pembayaran' => 'sekali_bayar',
            'status' => 'belum_dibayar',
        ], 'id_faktur');

        $idPembayaran = DB::table('pembayarans')->insertGetId([
            'id_faktur' => $idFaktur,
            'metode' => 'tunai',
            'jumlah' => 500000,
            'tanggal' => '2026-11-28 10:30:00',
            'status_verifikasi_sales' => false,
            'status_cek_pusat' => false,
            'tgl_cek_pusat' => null,
        ], 'id_bayar');

        // Simulasikan pusat sedang error HTTP 500
        Http::fake([
            '*/api/v1/kas' => Http::response(['success' => false, 'message' => 'Server Error'], 500),
        ]);

        $this->setKeycloakRoles(['sales_cabang'], $idKaryawan, $idCabang);

        $this->patchJson("/api/v1/pembayaran/{$idPembayaran}/verifikasi-sales")
            ->assertOk()
            ->assertJsonPath('sinkronisasi_pusat.status', 'tertunda');

        $this->assertDatabaseHas('kas_transaksis', [
            'id_faktur' => $idFaktur,
            'jenis' => 'masuk',
            'jumlah' => 500000,
        ]);
    }
}