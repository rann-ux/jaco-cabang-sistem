@extends('layouts.jaco')

@section('content')
<section id="page-dashboard">
    <div>
        <h1 class="page-h1">Dashboard Cabang</h1>
        <p class="page-sub">Selamat datang kembali, {{ $userName }}. Berikut ringkasan operasional {{ $activeCabang->nama_cabang ?? 'Cabang' }} hari ini.</p>
    </div>

    <div class="kpi-grid-4">
        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Penjualan Hari Ini</span>
                <span class="kpi-icon" style="background: #ECFDF5; color: #16A34A;">&#8599;</span>
            </div>
            <div class="kpi-val">Rp {{ number_format($penjualanHariIni, 0, ',', '.') }}</div>
            <div class="kpi-foot"><span style="color:#15976A; font-weight:600;">Transaksi aktual</span> <span style="color:#A1A1AA;">hari ini</span></div>
        </div>

        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Stok Tersedia</span>
                <span class="kpi-icon" style="background: #FEF3C7; color: #B45309;">&#9635;</span>
            </div>
            <div class="kpi-val">{{ number_format($stokTersedia, 0, ',', '.') }} <span style="font-size: 11px; font-weight: 500; color: #71717A;">unit</span></div>
            <div class="kpi-foot">{{ $kategoriCount }} kategori produk</div>
        </div>

        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Kas Masuk</span>
                <span class="kpi-icon" style="background: #ECFDF5; color: #15976A;">+</span>
            </div>
            <div class="kpi-val">Rp {{ number_format($kasMasuk, 0, ',', '.') }}</div>
            <div class="kpi-foot">Hari ini</div>
        </div>

        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Kas Keluar &amp; Setoran</span>
                <span class="kpi-icon" style="background: #FFF7ED; color: #D97706;">&minus;</span>
            </div>
            <div class="kpi-val">Rp {{ number_format($kasKeluar, 0, ',', '.') }}</div>
            <div class="kpi-foot">Hari ini</div>
        </div>
    </div>

    <div class="dash-mid-grid">
        <div class="card" style="padding: 20px 22px;">
            <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; margin-bottom: 12px;">
                <div>
                    <div class="card-title">Tren Penjualan 7 Hari Terakhir</div>
                    <div class="card-sub">Rekapitulasi penjualan harian cabang</div>
                </div>
                <strong style="color: #15976A; font-size: 14px;">Rp {{ number_format($total7Hari, 0, ',', '.') }}</strong>
            </div>
            <div class="table-wrap">
                <table class="jaco-table">
                    <thead>
                        <tr>
                            <th>Hari</th>
                            <th>Tanggal</th>
                            <th>Total Penjualan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tren7Hari as $t)
                        <tr>
                            <td><strong>{{ $t['hari'] }}</strong></td>
                            <td>{{ $t['tanggal'] }}</td>
                            <td>Rp {{ number_format($t['total'], 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card" style="padding: 20px 22px;">
            <div style="display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 16px;">
                <div>
                    <div class="card-title">Aktivitas Terbaru</div>
                    <div class="card-sub">Log aktivitas operasional cabang</div>
                </div>
                <a href="{{ url('/penjualan?tab=daftar') }}" style="font-size: 11.5px; font-weight: 600; color: #2563EB; text-decoration: none;">Lihat semua &rarr;</a>
            </div>
            <div style="display: flex; flex-direction: column; gap: 14px;">
                @forelse($aktivitas as $akt)
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; padding-bottom: 10px; border-bottom: 1px solid #F1F1F4;">
                    <div>
                        <div style="font-weight: 600; color: #18181B; font-size: 12.5px;">{{ $akt['judul'] }}</div>
                        <div style="font-size: 11px; color: #71717A; margin-top: 2px;">{{ $akt['sub'] }}</div>
                    </div>
                    <span class="badge badge-green">{{ $akt['nilai'] }}</span>
                </div>
                @empty
                <div style="color: #71717A; font-size: 12px;">Belum ada aktivitas tercatat.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Transaksi Penjualan Terbaru</div>
                <div class="card-sub">5 faktur terakhir pada cabang ini</div>
            </div>
            <a href="{{ url('/penjualan?tab=buat') }}" class="btn btn-primary btn-sm" style="text-decoration:none;">+ Buat Faktur</a>
        </div>
        <div class="table-wrap">
            <table class="jaco-table">
                <thead>
                    <tr>
                        <th>No. Faktur</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status Pembayaran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fakturs as $f)
                    <tr>
                        <td><strong>{{ $f->no_faktur }}</strong></td>
                        <td>{{ $f->pelanggan->nama ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($f->tanggal)->format('d M Y H:i') }}</td>
                        <td>Rp {{ number_format($f->total, 0, ',', '.') }}</td>
                        <td>
                            @if($f->status === 'lunas')
                                <span class="badge badge-green">Lunas</span>
                            @elseif($f->status === 'dibayar_sebagian')
                                <span class="badge badge-amber">Dibayar Sebagian</span>
                            @else
                                <span class="badge badge-red">Belum Dibayar</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="text-align:center; color:#71717A;">Belum ada transaksi penjualan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection