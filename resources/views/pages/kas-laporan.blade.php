@extends('layouts.jaco')

@section('content')
<section id="page-kas">
    <div>
        <h1 class="page-h1">Buku Kas &amp; Laporan Harian</h1>
        <p class="page-sub">Pencatatan mutasi kas cabang dan pengiriman 4 laporan harian ke kantor pusat.</p>
    </div>

    <div class="kpi-grid-4">
        <div class="kpi-card">
            <div class="kpi-label">Kas Masuk Hari Ini</div>
            <div class="kpi-val" style="color:#15976A;">Rp {{ number_format($kasMasukHariIni, 0, ',', '.') }}</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Kas Keluar Operasional</div>
            <div class="kpi-val" style="color:#D97706;">Rp {{ number_format($kasKeluarHariIni, 0, ',', '.') }}</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Setoran ke Pusat</div>
            <div class="kpi-val">Rp {{ number_format($setoranHariIni, 0, ',', '.') }}</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Saldo Kas Bersih Hari Ini</div>
            <div class="kpi-val" style="color:#2563EB;">Rp {{ number_format($saldoKasHariIni, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="tab-bar">
        <a href="{{ url('/keuangan?tab=kas') }}" class="tab-btn {{ $tab === 'kas' ? 'active' : '' }}" style="text-decoration:none;">Buku Kas Cabang</a>
        <a href="{{ url('/keuangan?tab=kirim') }}" class="tab-btn {{ $tab === 'kirim' ? 'active' : '' }}" style="text-decoration:none;">Kirim 4 Laporan Harian ke Pusat</a>
    </div>

    @if($tab === 'kas')
    <div class="card" style="padding: 20px 22px;">
        <div class="card-title" style="margin-bottom: 4px;">Catat Pengeluaran / Setoran Kas</div>
        <div class="card-sub" style="margin-bottom: 14px;">Kas masuk terbentuk otomatis dari pembayaran faktur; gunakan form ini untuk kas keluar atau setoran.</div>
        <form action="{{ url('/keuangan/kas') }}" method="POST" style="display: grid; grid-template-columns: 1fr 1fr 2fr auto; gap: 12px; align-items: end;">
            @csrf
            <div>
                <label style="display:block; font-size:11.5px; font-weight:600; margin-bottom:5px;">Jenis Transaksi</label>
                <select name="jenis" class="select" style="width:100%;" required>
                    <option value="keluar">Kas Keluar (Operasional)</option>
                    <option value="setoran">Setoran Kas ke Pusat</option>
                </select>
            </div>
            <div>
                <label style="display:block; font-size:11.5px; font-weight:600; margin-bottom:5px;">Nominal (Rp)</label>
                <input type="number" name="jumlah" class="input" style="width:100%;" min="1000" placeholder="50000" required>
            </div>
            <div>
                <label style="display:block; font-size:11.5px; font-weight:600; margin-bottom:5px;">Keterangan</label>
                <input type="text" name="keterangan" class="input" style="width:100%;" placeholder="Contoh: Biaya pengiriman & ATK cabang" required>
            </div>
            <button type="submit" class="btn btn-primary">+ Simpan Kas</button>
        </form>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Riwayat Mutasi Buku Kas Cabang</div>
                <div class="card-sub">Data aktual dari tabel <code>kas_transaksis</code></div>
            </div>
        </div>
        <div class="table-wrap">
            <table class="jaco-table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Jenis</th>
                        <th>Nominal</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kasList as $ks)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($ks->tanggal)->format('d M Y H:i') }}</td>
                        <td>
                            @if($ks->jenis === 'masuk')
                                <span class="badge badge-green">Kas Masuk</span>
                            @elseif($ks->jenis === 'setoran')
                                <span class="badge badge-gray">Setoran</span>
                            @else
                                <span class="badge badge-amber">Kas Keluar</span>
                            @endif
                        </td>
                        <td><strong>Rp {{ number_format($ks->jumlah, 0, ',', '.') }}</strong></td>
                        <td>{{ $ks->keterangan }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align:center; color:#71717A;">Belum ada transaksi kas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Rekap &amp; Pengiriman 4 Laporan Harian ({{ now()->format('d M Y') }})</div>
                <div class="card-sub">Klik tombol kirim untuk menyusun keempat laporan dan mencatat status <code>terkirim</code> di MySQL</div>
            </div>
            <form action="{{ url('/keuangan/kirim-pusat') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary">Buat &amp; Kirim 4 Laporan ke Pusat</button>
            </form>
        </div>
        <div class="table-wrap">
            <table class="jaco-table">
                <thead>
                    <tr>
                        <th>Jenis Laporan Harian</th>
                        <th>Ringkasan Data Hari Ini</th>
                        <th>Status Pengiriman</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $daftarLap = [
                            ['key' => 'penjualan', 'nama' => '1. Laporan Penjualan Harian', 'ringkasan' => $lapPenjualan->count() . ' faktur tercatat'],
                            ['key' => 'stok', 'nama' => '2. Laporan Stok Barang Cabang', 'ringkasan' => $lapStok->sum('jumlah') . ' total unit tersedia'],
                            ['key' => 'kas_masuk', 'nama' => '3. Laporan Kas Masuk Harian', 'ringkasan' => 'Rp ' . number_format($kasMasukHariIni, 0, ',', '.')],
                            ['key' => 'kas_keluar', 'nama' => '4. Laporan Kas Keluar & Setoran', 'ringkasan' => 'Rp ' . number_format($kasKeluarHariIni + $setoranHariIni, 0, ',', '.')],
                        ];
                    @endphp
                    @foreach($daftarLap as $dl)
                    <tr>
                        <td><strong>{{ $dl['nama'] }}</strong></td>
                        <td>{{ $dl['ringkasan'] }}</td>
                        <td>
                            @if(($statusLaporan[$dl['key']] ?? '') === 'terkirim')
                                <span class="badge badge-green">&#10003; Terkirim ke Pusat</span>
                            @else
                                <span class="badge badge-amber">Belum Dikirim</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</section>
@endsection
