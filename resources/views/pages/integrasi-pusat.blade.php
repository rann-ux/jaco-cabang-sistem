@extends('layouts.simpul')

@section('content')
<section id="page-integrasi">
    <div>
        <h1 class="page-h1">Integrasi Pusat</h1>
        <p class="page-sub">Pantau koneksi, sinkronisasi data referensi, dan pertukaran data dengan kantor pusat.</p>
    </div>

    <div class="kpi-grid-3" style="margin-top:18px;">
        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Status Koneksi</span>
                <span class="kpi-icon" style="background:{{ $pusatOnline ? '#ECFDF5' : '#FEE2E2' }}; color:{{ $pusatOnline ? '#15976A' : '#B91C1C' }};">&#9679;</span>
            </div>
            <div class="kpi-val" style="color:{{ $pusatOnline ? '#15976A' : '#B91C1C' }};">{{ $pusatOnline ? 'Terhubung' : 'Terputus' }}</div>
            <div class="kpi-foot">HTTPS &middot; JSON &middot; token layanan</div>
        </div>

        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Antrean Kirim Ulang</span>
                <span class="kpi-icon" style="background:#EFF6FF; color:#2563EB;">&#8635;</span>
            </div>
            <div class="kpi-val">{{ $pusatOnline ? '0' : '1' }} <span style="font-size:12px; font-weight:500; color:#71717A;">data</span></div>
            <div class="kpi-foot">Terkirim otomatis saat pulih</div>
        </div>

        <div class="kpi-card">
            <div class="kpi-top">
                <span class="kpi-label">Sinkron Produk &amp; Promo</span>
                <span class="kpi-icon" style="background:#FEF3C7; color:#B45309;">&#10003;</span>
            </div>
            <div class="kpi-val">{{ $logs[0]['waktu'] ?? now()->format('H:i') }}</div>
            <div class="kpi-foot">Data referensi dari pusat</div>
        </div>
    </div>

    <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:18px; flex-wrap:wrap;">
        <div style="display:flex; align-items:center; gap:8px; font-size:12.5px; font-weight:600; color:{{ $pusatOnline ? '#047857' : '#B91C1C' }};">
            <span style="width:8px; height:8px; border-radius:99px; background:{{ $pusatOnline ? '#10B981' : '#EF4444' }};"></span>
            <span>{{ $pusatOnline ? 'Koneksi pusat tersedia' : 'Simulasi koneksi terputus aktif' }}</span>
        </div>
        <form action="{{ url('/integrasi/toggle') }}" method="POST" style="margin:0;">
            @csrf
            <button type="submit" class="btn {{ $pusatOnline ? 'btn-danger' : 'btn-success' }}">
                {{ $pusatOnline ? 'Simulasikan koneksi putus' : 'Pulihkan koneksi pusat' }}
            </button>
        </form>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Endpoint Integrasi Cabang</div>
                <div class="card-sub">Seluruh pertukaran data dilakukan melalui layanan terenkripsi HTTPS, JSON, dan token layanan.</div>
            </div>
        </div>
        <div class="table-wrap">
            <table class="simpul-table">
                <thead>
                    <tr>
                        <th>Layanan</th>
                        <th>Endpoint</th>
                        <th>Arah</th>
                        <th>Fungsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Katalog Produk</strong></td>
                        <td><code>GET /api/v1/pusat/produk</code></td>
                        <td>Pusat &rarr; Cabang</td>
                        <td>Ambil produk dan harga terbaru</td>
                        <td>
                            <form action="{{ url('/integrasi/sync/produk') }}" method="POST" style="margin:0;">
                                @csrf
                                <button type="submit" class="btn btn-outline btn-sm">Sinkronkan</button>
                            </form>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Daftar Promo</strong></td>
                        <td><code>GET /api/v1/pusat/promo</code></td>
                        <td>Pusat &rarr; Cabang</td>
                        <td>Ambil kode promo aktif</td>
                        <td>
                            <form action="{{ url('/integrasi/sync/promo') }}" method="POST" style="margin:0;">
                                @csrf
                                <button type="submit" class="btn btn-outline btn-sm">Sinkronkan</button>
                            </form>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card" style="margin-top:16px;">
        <div class="card-header">
            <div>
                <div class="card-title">Log Aktivitas Integrasi</div>
                <div class="card-sub">Enam aktivitas sinkronisasi terakhir.</div>
            </div>
        </div>
        <div class="table-wrap">
            <table class="simpul-table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Layanan</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $lg)
                    <tr>
                        <td>{{ $lg['waktu'] }}</td>
                        <td><strong>{{ $lg['endpoint'] }}</strong></td>
                        <td>{{ $lg['keterangan'] }}</td>
                        <td><span class="badge badge-green">{{ $lg['status'] }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
