<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\{Cabang, DetailFaktur, Faktur, Karyawan, KasTransaksi, LaporanHarian, MutasiStok, Pelanggan, Pembayaran, PenerimaanBarang, POPengantaran, Produk, Promo, Stok};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SimpulWebController extends Controller
{
    private function currentCabangId(): int
    {
        return (int) session('id_cabang', Cabang::value('id_cabang') ?? 1);
    }

    private function currentKaryawanId(): int
    {
        return (int) session('id_karyawan', Karyawan::value('id_karyawan') ?? 1);
    }

    private function baseViewData(): array
    {
        $idCabang = $this->currentCabangId();
        $cabang = Cabang::find($idCabang);

        return [
            'activeCabang' => $cabang,
            'userName' => session('user_name', 'Jeca Admin'),
            'userRole' => session('user_role', 'Admin Cabang'),
            'userInitials' => session('user_initials', 'JA'),
        ];
    }

    // --- AUTH ---
    public function showLogin()
    {
        return view('pages.login');
    }

    public function login(Request $request)
    {
        $username = strtolower(trim($request->input('username', 'admin.cabang')));
        $cabang = Cabang::first();
        $karyawan = Karyawan::first();

        $roleLabel = match (true) {
            str_contains($username, 'gudang') => 'Staf Gudang Cabang',
            str_contains($username, 'sales') => 'Sales Cabang',
            str_contains($username, 'pusat') => 'Admin Pusat',
            default => 'Admin Cabang',
        };

        $name = match (true) {
            str_contains($username, 'gudang') => 'Joko Pratama',
            str_contains($username, 'sales') => 'Sari Wulandari',
            str_contains($username, 'pusat') => 'Admin Pusat',
            default => 'Jeca Admin',
        };

        session([
            'simpul_logged_in' => true,
            'id_cabang' => $cabang?->id_cabang ?? 1,
            'id_karyawan' => $karyawan?->id_karyawan ?? 1,
            'user_name' => $name,
            'user_role' => $roleLabel,
            'user_initials' => collect(explode(' ', $name))->map(fn($w) => strtoupper($w[0]))->take(2)->implode(''),
        ]);

        if (str_contains($username, 'pusat')) {
            return redirect('/pusat');
        }

        return redirect('/');
    }

    public function logout()
    {
        session()->forget('simpul_logged_in');
        return redirect('/login');
    }

    // --- 1. DASHBOARD ---
    public function dashboard()
    {
        $idCabang = $this->currentCabangId();
        $today = now()->toDateString();

        $penjualanHariIni = Faktur::where('id_cabang', $idCabang)->whereDate('tanggal', $today)->sum('total');
        $stokTersedia = Stok::where('id_cabang', $idCabang)->sum('jumlah');
        $kategoriCount = Produk::distinct('kategori')->count('kategori');
        $kasMasuk = KasTransaksi::where('id_cabang', $idCabang)->whereDate('tanggal', $today)->where('jenis', 'masuk')->sum('jumlah');
        $kasKeluar = KasTransaksi::where('id_cabang', $idCabang)->whereDate('tanggal', $today)->whereIn('jenis', ['keluar', 'setoran'])->sum('jumlah');

        $fakturs = Faktur::with(['pelanggan', 'pembayarans'])
            ->where('id_cabang', $idCabang)
            ->latest('id_faktur')
            ->take(5)
            ->get();

        $tren7Hari = [];
        $hariMap = ['Sun' => 'Min', 'Mon' => 'Sen', 'Tue' => 'Sel', 'Wed' => 'Rab', 'Thu' => 'Kam', 'Fri' => 'Jum', 'Sat' => 'Sab'];
        for ($i = 6; $i >= 0; $i--) {
            $d = now()->subDays($i);
            $total = Faktur::where('id_cabang', $idCabang)->whereDate('tanggal', $d->toDateString())->sum('total');
            $tren7Hari[] = [
                'hari' => $hariMap[$d->format('D')] ?? $d->format('D'),
                'tanggal' => $d->format('d M'),
                'total' => (float) $total,
            ];
        }
        $total7Hari = collect($tren7Hari)->sum('total');

        $aktivitas = [];
        if ($fakturs->first()) {
            $aktivitas[] = [
                'judul' => 'Transaksi penjualan berhasil',
                'sub' => 'Faktur ' . $fakturs->first()->no_faktur . ' · ' . \Carbon\Carbon::parse($fakturs->first()->tanggal)->format('H:i'),
                'nilai' => 'Rp ' . number_format($fakturs->first()->total, 0, ',', '.'),
                'warna' => 'emerald',
            ];
        }
        $lastTerima = PenerimaanBarang::where('id_cabang', $idCabang)->latest('id_penerimaan')->first();
        if ($lastTerima) {
            $aktivitas[] = [
                'judul' => 'Penerimaan stok dari pusat',
                'sub' => 'Kiriman ' . $lastTerima->no_dokumen_pusat . ' · ' . \Carbon\Carbon::parse($lastTerima->tanggal)->format('H:i'),
                'nilai' => '+' . $lastTerima->jumlah . ' item',
                'warna' => 'red',
            ];
        }
        $lastLap = LaporanHarian::where('id_cabang', $idCabang)->where('status_kirim', 'terkirim')->latest('id_laporan')->first();
        if ($lastLap) {
            $aktivitas[] = [
                'judul' => 'Laporan harian dikirim',
                'sub' => 'Integrasi pusat · ' . \Carbon\Carbon::parse($lastLap->tgl_kirim ?? now())->format('H:i'),
                'nilai' => 'Berhasil',
                'warna' => 'indigo',
            ];
        }
        $lastPelanggan = Pelanggan::latest('id_pelanggan')->first();
        if ($lastPelanggan) {
            $aktivitas[] = [
                'judul' => 'Pelanggan baru ditambahkan',
                'sub' => $lastPelanggan->nama,
                'nilai' => 'Data baru',
                'warna' => 'amber',
            ];
        }

        return view('pages.dashboard', array_merge($this->baseViewData(), compact(
            'penjualanHariIni',
            'stokTersedia',
            'kategoriCount',
            'kasMasuk',
            'kasKeluar',
            'fakturs',
            'tren7Hari',
            'total7Hari',
            'aktivitas'
        )));
    }

    // --- 2. PRODUK, PROMO & PELANGGAN ---
    public function master(Request $request)
    {
        $tab = $request->query('tab', 'produk');
        $produks = Produk::orderBy('kode_produk')->get();
        $kategoris = Produk::distinct('kategori')->pluck('kategori');
        $promos = Promo::where('status', 'aktif')->orderBy('kode_promo')->get();
        $pelanggans = Pelanggan::orderBy('id_pelanggan')->get();
        $cabangs = Cabang::orderBy('id_cabang')->get();

        return view('pages.produk-promo-pelanggan', array_merge($this->baseViewData(), compact(
            'tab',
            'produks',
            'kategoris',
            'promos',
            'pelanggans',
            'cabangs'
        )));
    }

    public function storePelanggan(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|max:20',
        ]);

        Pelanggan::create($data);

        return redirect('/master?tab=pelanggan')->with('sukses', 'Pelanggan baru berhasil ditambahkan ke database.');
    }

    // --- 3. STOK & GUDANG ---
    public function stok(Request $request)
    {
        $tab = $request->query('tab', 'saldo');
        $idCabang = $this->currentCabangId();
        $selectedProdukId = (int) $request->query('id_produk', Produk::value('id_produk') ?? 1);

        $stoks = Stok::with('produk')->where('id_cabang', $idCabang)->get();
        $totalStok = $stoks->sum('jumlah');
        $stokMinimumCount = $stoks->filter(fn($s) => $s->jumlah <= $s->batas_minimum)->count();

        $kirimanPusat = [
            ['no_dokumen_pusat' => 'KRM-0261', 'id_produk' => 7, 'jumlah' => 6, 'tanggal_kirim' => now()->format('d M Y')],
            ['no_dokumen_pusat' => 'KRM-0262', 'id_produk' => 6, 'jumlah' => 5, 'tanggal_kirim' => now()->format('d M Y')],
            ['no_dokumen_pusat' => 'KRM-0263', 'id_produk' => 1, 'jumlah' => 2, 'tanggal_kirim' => now()->format('d M Y')],
        ];

        $extraKiriman = session('pusat_kiriman_baru', []);
        foreach ($extraKiriman as $ek) {
            if ((int) ($ek['id_cabang'] ?? $idCabang) === $idCabang) {
                $kirimanPusat[] = [
                    'no_dokumen_pusat' => $ek['no_dokumen'],
                    'id_produk' => $ek['id_produk'],
                    'jumlah' => $ek['jumlah'],
                    'tanggal_kirim' => $ek['waktu'] ?? now()->format('d M Y'),
                ];
            }
        }

        $diterimaDocs = PenerimaanBarang::where('id_cabang', $idCabang)->pluck('no_dokumen_pusat')->toArray();
        $produksById = Produk::all()->keyBy('id_produk');

        foreach ($kirimanPusat as &$k) {
            $k['sudah_diterima'] = in_array($k['no_dokumen_pusat'], $diterimaDocs);
            $prod = $produksById->get($k['id_produk']);
            $k['nama_produk'] = $prod?->nama_produk ?? ('Produk #' . $k['id_produk']);
            $k['kode_produk'] = $prod?->kode_produk ?? 'PRD';
            $k['tanggal_kirim'] = $k['tanggal_kirim'] ?? now()->format('d M Y');
        }
        unset($k);

        $menungguCount = collect($kirimanPusat)->where('sudah_diterima', false)->count();

        $stokAntarCabang = Cabang::all()->map(function ($c) use ($selectedProdukId) {
            $s = Stok::where('id_cabang', $c->id_cabang)->where('id_produk', $selectedProdukId)->first();
            return [
                'id_cabang' => $c->id_cabang,
                'nama_cabang' => $c->nama_cabang,
                'jumlah' => $s?->jumlah ?? 0,
            ];
        })->toArray();

        $mutasis = MutasiStok::with(['stok.produk', 'karyawan'])
            ->whereHas('stok', fn($q) => $q->where('id_cabang', $idCabang))
            ->latest('id_mutasi')
            ->take(30)
            ->get();

        $produks = Produk::orderBy('kode_produk')->get();
        $selectedProduk = $produksById->get($selectedProdukId);

        return view('pages.stok-gudang', array_merge($this->baseViewData(), compact(
            'tab',
            'stoks',
            'totalStok',
            'stokMinimumCount',
            'kirimanPusat',
            'menungguCount',
            'stokAntarCabang',
            'selectedProdukId',
            'selectedProduk',
            'produks',
            'mutasis',
            'idCabang'
        )));
    }

    public function konfirmasiTerima(Request $request)
    {
        $data = $request->validate([
            'no_dokumen_pusat' => 'required|string|max:30',
            'id_produk' => 'required|integer',
            'jumlah' => 'required|integer|min:1',
        ]);

        if (!Produk::where('id_produk', $data['id_produk'])->exists()) {
            $data['id_produk'] = Produk::value('id_produk') ?? 1;
        }

        $idCabang = $this->currentCabangId();
        $idKaryawan = $this->currentKaryawanId();

        DB::transaction(function () use ($data, $idCabang, $idKaryawan) {
            PenerimaanBarang::firstOrCreate(
                [
                    'no_dokumen_pusat' => $data['no_dokumen_pusat'],
                    'id_cabang' => $idCabang,
                    'id_produk' => $data['id_produk'],
                ],
                [
                    'id_karyawan' => $idKaryawan,
                    'jumlah' => $data['jumlah'],
                    'tanggal' => now(),
                ]
            );

            $stok = Stok::firstOrCreate(
                ['id_cabang' => $idCabang, 'id_produk' => $data['id_produk']],
                ['jumlah' => 0, 'batas_minimum' => 3, 'tgl_update' => now()]
            );

            $stok->increment('jumlah', $data['jumlah']);
            $stok->update(['tgl_update' => now()]);

            MutasiStok::create([
                'id_stok' => $stok->id_stok,
                'id_karyawan' => $idKaryawan,
                'jenis' => 'masuk',
                'jumlah' => $data['jumlah'],
                'tanggal' => now(),
                'referensi_dokumen' => $data['no_dokumen_pusat'],
            ]);
        });

        return redirect()->to('/stok?tab=kiriman')->with('sukses', 'Penerimaan dokumen ' . $data['no_dokumen_pusat'] . ' berhasil dikonfirmasi dan stok diperbarui.');
    }

    // --- 4. PENJUALAN & FAKTUR ---
    public function penjualan(Request $request)
    {
        $tab = $request->query('tab', 'buat');
        $idCabang = $this->currentCabangId();

        $pelanggans = Pelanggan::orderBy('nama')->get();
        $stoks = Stok::with('produk')->where('id_cabang', $idCabang)->get();
        $promos = Promo::where('status', 'aktif')->get();
        $fakturs = Faktur::with(['pelanggan', 'details.produk', 'pembayarans', 'poPengantaran'])
            ->where('id_cabang', $idCabang)
            ->latest('id_faktur')
            ->get();

        return view('pages.penjualan-faktur', array_merge($this->baseViewData(), compact(
            'tab',
            'pelanggans',
            'stoks',
            'promos',
            'fakturs'
        )));
    }

    public function storeFaktur(Request $request)
    {
        $request->validate([
            'id_pelanggan' => 'required|integer|exists:pelanggans,id_pelanggan',
            'skema_pembayaran' => 'required|in:sekali_bayar,cicilan',
            'kode_promo' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.id_produk' => 'required|integer|exists:produks,id_produk',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);

        $idCabang = $this->currentCabangId();
        $idKaryawan = $this->currentKaryawanId();

        try {
            $noFaktur = DB::transaction(function () use ($request, $idCabang, $idKaryawan) {
                $subtotalAll = 0;
                $preparedItems = [];

                foreach ($request->items as $item) {
                    $stok = Stok::where('id_cabang', $idCabang)
                        ->where('id_produk', $item['id_produk'])
                        ->lockForUpdate()
                        ->first();

                    $produk = Produk::findOrFail($item['id_produk']);

                    if (!$stok || $stok->jumlah < $item['jumlah']) {
                        throw new \Exception("Stok {$produk->nama_produk} tidak mencukupi (tersedia: " . ($stok->jumlah ?? 0) . ").");
                    }

                    $sub = $produk->harga * $item['jumlah'];
                    $subtotalAll += $sub;
                    $preparedItems[] = compact('stok', 'produk', 'sub') + ['jumlah' => (int) $item['jumlah']];
                }

                $promo = null;
                $diskon = 0;
                if ($request->filled('kode_promo')) {
                    $promo = Promo::where('kode_promo', strtoupper(trim($request->kode_promo)))
                        ->where('status', 'aktif')
                        ->first();
                    if ($promo) {
                        $diskon = $promo->jenis_potongan === 'persen'
                            ? ($subtotalAll * ($promo->nilai / 100))
                            : min($subtotalAll, $promo->nilai);
                    }
                }

                $totalAkhir = max(0, $subtotalAll - $diskon);
                $noFaktur = 'INV-' . now()->format('Y') . '-' . str_pad((string) (Faktur::max('id_faktur') + 1), 4, '0', STR_PAD_LEFT);

                $faktur = Faktur::create([
                    'no_faktur' => $noFaktur,
                    'id_cabang' => $idCabang,
                    'id_pelanggan' => $request->id_pelanggan,
                    'id_karyawan' => $idKaryawan,
                    'id_promo' => $promo?->id_promo,
                    'tanggal' => now(),
                    'total' => $totalAkhir,
                    'skema_pembayaran' => $request->skema_pembayaran,
                    'status' => 'belum_dibayar',
                ]);

                foreach ($preparedItems as $pi) {
                    DetailFaktur::create([
                        'id_faktur' => $faktur->id_faktur,
                        'id_produk' => $pi['produk']->id_produk,
                        'jumlah' => $pi['jumlah'],
                        'harga_satuan' => $pi['produk']->harga,
                        'subtotal' => $pi['sub'],
                    ]);

                    $pi['stok']->decrement('jumlah', $pi['jumlah']);
                    $pi['stok']->update(['tgl_update' => now()]);

                    MutasiStok::create([
                        'id_stok' => $pi['stok']->id_stok,
                        'id_karyawan' => $idKaryawan,
                        'jenis' => 'keluar',
                        'jumlah' => $pi['jumlah'],
                        'tanggal' => now(),
                        'referensi_dokumen' => $noFaktur,
                    ]);
                }

                POPengantaran::create([
                    'id_faktur' => $faktur->id_faktur,
                    'tanggal' => now()->toDateString(),
                    'status' => 'baru',
                ]);

                return $noFaktur;
            });

            return redirect('/penjualan?tab=daftar')->with('sukses', "Faktur {$noFaktur}, Detail Faktur, PO Pengantaran, dan Pemotongan Stok berhasil disimpan.");
        } catch (\Throwable $e) {
            session()->flash('error', $e->getMessage()); return response()->view('pages.penjualan-faktur', array_merge($this->baseViewData(), ['tab' => 'buat', 'pelanggans' => Pelanggan::orderBy('nama')->get(), 'stoks' => Stok::with('produk')->where('id_cabang', $this->currentCabangId())->get(), 'promos' => Promo::where('status', 'aktif')->get(), 'fakturs' => collect()]), 409);
        }
    }

    public function storePembayaran(Request $request)
    {
        $request->validate([
            'id_faktur' => 'required|integer|exists:fakturs,id_faktur',
            'metode' => 'required|in:tunai,debit,transfer',
            'jumlah' => 'required|numeric|min:1',
        ]);

        $idKaryawan = $this->currentKaryawanId();

        try {
            DB::transaction(function () use ($request, $idKaryawan) {
                $faktur = Faktur::lockForUpdate()->findOrFail($request->id_faktur);
                $sudahDibayar = Pembayaran::where('id_faktur', $faktur->id_faktur)->sum('jumlah');
                $sisa = $faktur->total - $sudahDibayar;

                if ($request->jumlah > $sisa) {
                    throw new \Exception('Nominal pembayaran melebihi sisa tagihan (Rp ' . number_format($sisa, 0, ',', '.') . ').');
                }

                if ($faktur->skema_pembayaran === 'sekali_bayar' && (float) $request->jumlah < (float) $sisa) {
                    throw new \Exception('Faktur sekali bayar harus dilunasi penuh.');
                }

                Pembayaran::create([
                    'id_faktur' => $faktur->id_faktur,
                    'metode' => $request->metode,
                    'jumlah' => $request->jumlah,
                    'tanggal' => now(),
                    'status_verifikasi_sales' => true,
                    'status_cek_pusat' => false,
                ]);

                KasTransaksi::create([
                    'id_cabang' => $faktur->id_cabang,
                    'id_karyawan' => $idKaryawan,
                    'id_faktur' => $faktur->id_faktur,
                    'tanggal' => now(),
                    'jenis' => 'masuk',
                    'jumlah' => $request->jumlah,
                    'keterangan' => 'Pembayaran faktur ' . $faktur->no_faktur,
                ]);

                $totalBaru = $sudahDibayar + $request->jumlah;
                $faktur->update([
                    'status' => $totalBaru >= $faktur->total ? 'lunas' : 'dibayar_sebagian',
                ]);
            });

            return redirect('/penjualan?tab=daftar')->with('sukses', 'Pembayaran berhasil dicatat, diverifikasi sales, dan Kas Masuk otomatis bertambah.');
        } catch (\Throwable $e) {
            session()->flash('error', $e->getMessage()); return response()->view('pages.penjualan-faktur', array_merge($this->baseViewData(), ['tab' => 'buat', 'pelanggans' => Pelanggan::orderBy('nama')->get(), 'stoks' => Stok::with('produk')->where('id_cabang', $this->currentCabangId())->get(), 'promos' => Promo::where('status', 'aktif')->get(), 'fakturs' => collect()]), 409);
        }
    }

    // --- 5. BUKU KAS & LAPORAN ---
    public function keuangan(Request $request)
    {
        $tab = $request->query('tab', 'kas');
        $sub = $request->query('sub', 'penjualan');
        $idCabang = $this->currentCabangId();
        $today = now()->toDateString();

        $kasList = KasTransaksi::where('id_cabang', $idCabang)->latest('id_kas')->get();
        $kasMasukHariIni = KasTransaksi::where('id_cabang', $idCabang)->whereDate('tanggal', $today)->where('jenis', 'masuk')->sum('jumlah');
        $kasKeluarHariIni = KasTransaksi::where('id_cabang', $idCabang)->whereDate('tanggal', $today)->where('jenis', 'keluar')->sum('jumlah');
        $setoranHariIni = KasTransaksi::where('id_cabang', $idCabang)->whereDate('tanggal', $today)->where('jenis', 'setoran')->sum('jumlah');
        $saldoKasHariIni = $kasMasukHariIni - ($kasKeluarHariIni + $setoranHariIni);

        $lapPenjualan = Faktur::with('pelanggan')->where('id_cabang', $idCabang)->whereDate('tanggal', $today)->get();
        $lapStok = Stok::with('produk')->where('id_cabang', $idCabang)->get();
        $lapKasMasuk = KasTransaksi::where('id_cabang', $idCabang)->whereDate('tanggal', $today)->where('jenis', 'masuk')->get();
        $lapKasKeluar = KasTransaksi::where('id_cabang', $idCabang)->whereDate('tanggal', $today)->whereIn('jenis', ['keluar', 'setoran'])->get();

        $statusLaporan = LaporanHarian::where('id_cabang', $idCabang)
            ->whereDate('tanggal', $today)
            ->pluck('status_kirim', 'jenis_laporan')
            ->toArray();

        return view('pages.kas-laporan', array_merge($this->baseViewData(), compact(
            'tab',
            'sub',
            'kasList',
            'kasMasukHariIni',
            'kasKeluarHariIni',
            'setoranHariIni',
            'saldoKasHariIni',
            'lapPenjualan',
            'lapStok',
            'lapKasMasuk',
            'lapKasKeluar',
            'statusLaporan'
        )));
    }

    public function storeKas(Request $request)
    {
        $data = $request->validate([
            'jenis' => 'required|in:keluar,setoran',
            'jumlah' => 'required|numeric|min:1',
            'keterangan' => 'required|string|max:255',
        ]);

        $idCabang = $this->currentCabangId();
        $idKaryawan = $this->currentKaryawanId();

        KasTransaksi::create([
            'id_cabang' => $idCabang,
            'id_karyawan' => $idKaryawan,
            'tanggal' => now(),
            'jenis' => $data['jenis'],
            'jumlah' => $data['jumlah'],
            'keterangan' => $data['keterangan'],
        ]);

        return redirect('/keuangan?tab=kas')->with('sukses', 'Transaksi kas berhasil dicatat dan disinkronkan ke pusat (A3).');
    }

    public function kirimLaporanHarian()
    {
        $idCabang = $this->currentCabangId();
        $idKaryawan = $this->currentKaryawanId();
        $today = now()->toDateString();

        if (session('simulasi_putus', false)) {
            return redirect('/keuangan?tab=kirim')->with('error', 'Simulasi koneksi putus aktif: pengiriman laporan ditunda.');
        }

        $jenisList = ['penjualan', 'stok', 'kas_masuk', 'kas_keluar'];
        foreach ($jenisList as $jenis) {
            $lap = LaporanHarian::firstOrCreate(
                ['id_cabang' => $idCabang, 'tanggal' => $today, 'jenis_laporan' => $jenis],
                ['id_karyawan' => $idKaryawan, 'status_kirim' => 'belum_kirim']
            );
            $lap->update(['status_kirim' => 'terkirim', 'tgl_kirim' => now()]);
        }

        return redirect('/keuangan?tab=kirim')->with('sukses', '4/4 laporan harian berhasil disusun dan dikirim ke kantor pusat (A1).');
    }

    // --- 6. INTEGRASI PUSAT ---
    public function integrasi()
    {
        $simulasiPutus = (bool) session('simulasi_putus', false);
        $pusatOnline = !$simulasiPutus;

        $logs = session('integrasi_logs', [
            ['waktu' => now()->format('H:i'), 'endpoint' => 'A4', 'keterangan' => 'Sinkronisasi produk dari pusat', 'status' => 200],
            ['waktu' => now()->format('H:i'), 'endpoint' => 'A5', 'keterangan' => 'Sinkronisasi promo dari pusat', 'status' => 200],
        ]);

        return view('pages.integrasi-pusat', array_merge($this->baseViewData(), compact('pusatOnline', 'simulasiPutus', 'logs')));
    }

    public function toggleKoneksi()
    {
        $current = (bool) session('simulasi_putus', false);
        session(['simulasi_putus' => !$current]);
        return redirect('/integrasi');
    }

    public function syncPusat(string $tipe)
    {
        if (session('simulasi_putus', false)) {
            return redirect('/integrasi')->with('error', 'Simulasi koneksi terputus aktif: sinkronisasi ditunda.');
        }

        $logs = session('integrasi_logs', []);
        if ($tipe === 'produk') {
            array_unshift($logs, ['waktu' => now()->format('H:i'), 'endpoint' => 'A4', 'keterangan' => 'Sinkronisasi produk dari pusat', 'status' => 200]);
        } elseif ($tipe === 'promo') {
            array_unshift($logs, ['waktu' => now()->format('H:i'), 'endpoint' => 'A5', 'keterangan' => 'Sinkronisasi promo dari pusat', 'status' => 200]);
        }

        session(['integrasi_logs' => array_slice($logs, 0, 6)]);
        return redirect('/integrasi')->with('sukses', 'Sinkronisasi data referensi dari kantor pusat berhasil (HTTP 200).');
    }

    // --- 7. SISTEM PUSAT TIRUAN ---
    public function pusat()
    {
        $pembayarans = Pembayaran::with('faktur.cabang')
            ->where('status_verifikasi_sales', true)
            ->latest('id_bayar')
            ->get();

        $cabangs = Cabang::all();
        $today = now()->toDateString();

        $rekapLaporan = $cabangs->map(function ($c) use ($today) {
            $count = LaporanHarian::where('id_cabang', $c->id_cabang)
                ->whereDate('tanggal', $today)
                ->where('status_kirim', 'terkirim')
                ->count();
            return [
                'nama_cabang' => $c->nama_cabang,
                'diterima' => $count,
            ];
        });

        $produks = Produk::orderBy('kode_produk')->get();
        $kirimanBaru = session('pusat_kiriman_baru', []);

        return view('pages.pantau-pusat', array_merge($this->baseViewData(), compact(
            'pembayarans',
            'cabangs',
            'rekapLaporan',
            'produks',
            'kirimanBaru'
        )));
    }

    public function tandaiDicekPusat(int $idBayar)
    {
        $bayar = Pembayaran::findOrFail($idBayar);
        $bayar->update([
            'status_cek_pusat' => true,
            'tgl_cek_pusat' => now(),
        ]);

        return redirect('/pusat')->with('sukses', 'Status pembayaran diperbarui menjadi Sudah dicek pusat (A9).');
    }

    public function pusatKirimBarang(Request $request)
    {
        $data = $request->validate([
            'id_cabang' => 'required|integer|exists:cabangs,id_cabang',
            'id_produk' => 'required|integer|exists:produks,id_produk',
            'jumlah' => 'required|integer|min:1',
        ]);

        $cabang = Cabang::find($data['id_cabang']);
        $produk = Produk::find($data['id_produk']);
        $noDok = 'KRM-' . rand(1000, 9999);

        $list = session('pusat_kiriman_baru', []);
        array_unshift($list, [
            'no_dokumen' => $noDok,
            'id_cabang' => (int) $data['id_cabang'],
            'id_produk' => (int) $data['id_produk'],
            'cabang' => $cabang->nama_cabang,
            'produk' => $produk->nama_produk,
            'jumlah' => (int) $data['jumlah'],
            'waktu' => now()->format('d M Y'),
        ]);
        session(['pusat_kiriman_baru' => $list]);

        return redirect('/pusat')->with('sukses', "Dokumen kiriman {$noDok} ({$produk->nama_produk} x {$data['jumlah']}) dibuat untuk {$cabang->nama_cabang}.");
    }
}
