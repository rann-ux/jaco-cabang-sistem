@extends('layouts.jaco')

@section('content')
<section id="page-pantau-pusat">
    {{-- Header Halaman & Badge Simulasi Sistem Eksternal --}}
    <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:16px; flex-wrap:wrap; margin-bottom:20px;">
        <div>
            <h1 class="page-h1">Halaman Pantau Kantor Pusat</h1>
            <p class="page-sub" style="margin-bottom:0 !important;">Memantau transaksi, laporan harian, dan pengiriman barang seluruh cabang.</p>
        </div>
        <div style="display:inline-flex; align-items:center; gap:8px; background:#ECFDF5; border:1px solid #A7F3D0; color:#047857; padding:7px 14px; border-radius:9px; font-size:12px; font-weight:600;">
            <span style="width:7px; height:7px; border-radius:99px; background:#10B981;"></span>
            <span>Simulasi sistem eksternal</span>
        </div>
    </div>

    {{-- Kartu Atas: Verifikasi Transaksi & Pembayaran Cabang --}}
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Verifikasi Transaksi &amp; Pembayaran Cabang</div>
                <div class="card-sub">Pembayaran yang diterima dari cabang (A2). Tandai dicek untuk memperbarui status di cabang (A9).</div>
            </div>
            <span style="font-size:12px; color:#71717A; font-weight:500;">{{ $pembayarans->count() }} pembayaran</span>
        </div>
        <div class="table-wrap">
            <table class="jaco-table">
                <thead>
                    <tr>
                        <th>Faktur</th>
                        <th>Cabang</th>
                        <th>Jumlah Bayar</th>
                        <th>Status Cek</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pembayarans as $pb)
                    <tr>
                        <td><strong style="color:#2563EB;">{{ $pb->faktur->no_faktur ?? '-' }}</strong></td>
                        <td><strong>{{ $pb->faktur->cabang->nama_cabang ?? '-' }}</strong></td>
                        <td><strong>Rp {{ number_format($pb->jumlah, 0, ',', '.') }}</strong></td>
                        <td>
                            @if($pb->status_cek_pusat)
                                <span class="badge badge-green">Sudah dicek</span>
                            @else
                                <span class="badge badge-amber">Belum dicek</span>
                            @endif
                        </td>
                        <td>
                            @if($pb->status_cek_pusat)
                                <span style="color:#A1A1AA;">&mdash;</span>
                            @else
                                <form action="{{ url('/pusat/cek-pembayaran/' . $pb->id_bayar) }}" method="POST" style="margin:0;">
                                    @csrf
                                    <button type="submit" class="btn btn-outline btn-sm">Tandai Dicek</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="text-align:center; color:#71717A;">Belum ada pembayaran masuk dari cabang.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- 2 Kartu Bawah Berdampingan: Laporan Harian Cabang & Kirim Barang ke Cabang --}}
    <div class="pantau-bot-grid">
        {{-- Kartu Kiri: Laporan Harian Cabang --}}
        <div class="card">
            <div class="card-header">
                <div>
                    <div class="card-title">Laporan Harian Cabang</div>
                    <div class="card-sub">Empat laporan diterima lewat A1.</div>
                </div>
            </div>
            <div class="table-wrap">
                <table class="jaco-table">
                    <thead>
                        <tr>
                            <th>Cabang</th>
                            <th>Diterima</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($cabangs as $cb)
                        @php
                            $jmlLap = \Illuminate\Support\Facades\Schema::hasTable('laporan_harians')
                                ? \Illuminate\Support\Facades\DB::table('laporan_harians')
                                    ->where('id_cabang', $cb->id_cabang)
                                    ->whereDate('tanggal', now()->toDateString())
                                    ->where('status_kirim', 'terkirim')
                                    ->count()
                                : 0;
                            $jmlLap = min($jmlLap, 4);
                        @endphp
                        <tr>
                            <td><strong>{{ $cb->nama_cabang }}</strong></td>
                            <td style="color:#52525B;">{{ $jmlLap }} / 4 laporan</td>
                            <td>
                                @if($jmlLap >= 4)
                                    <span class="badge badge-green">Lengkap</span>
                                @else
                                    <span class="badge badge-amber">Belum lengkap</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" style="text-align:center; color:#71717A;">Belum ada data cabang.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Kartu Kanan: Kirim Barang ke Cabang --}}
        <div class="card" style="padding: 20px 22px;">
            <div class="card-title" style="margin-bottom: 4px;">Kirim Barang ke Cabang</div>
            <div class="card-sub" style="margin-bottom: 16px;">Dikonfirmasi gudang cabang (A6 &rarr; A7).</div>

            <form action="{{ url('/pusat/kirim-barang') }}" method="POST">
                @csrf
                <div style="display:grid; grid-template-columns: 1fr 1.2fr 0.65fr; gap:10px; margin-bottom:14px;">
                    <div>
                        <label style="display:block; font-size:11.5px; font-weight:600; color:#27272A; margin-bottom:5px;">Cabang</label>
                        <select name="id_cabang" class="select" style="width:100%;" required>
                            @foreach($cabangs as $c)
                                <option value="{{ $c->id_cabang }}">{{ $c->nama_cabang }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label style="display:block; font-size:11.5px; font-weight:600; color:#27272A; margin-bottom:5px;">Produk</label>
                        <select name="id_produk" class="select" style="width:100%;" required>
                            @foreach($produks as $p)
                                <option value="{{ $p->id_produk }}">{{ $p->nama_produk }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label style="display:block; font-size:11.5px; font-weight:600; color:#27272A; margin-bottom:5px;">Jumlah</label>
                        <input type="number" name="jumlah" class="input" style="width:100%;" min="1" value="5" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="background:#2563EB; border-color:#2563EB; font-weight:600;">
                    + Kirim Barang
                </button>
            </form>

            <div style="margin-top:14px; font-size:11.5px; color:#71717A;">
                @if(session('sukses'))
                    <span style="color:#047857; font-weight:600;">&#10003; {{ session('sukses') }}</span>
                @else
                    Belum ada kiriman baru dibuat dari sesi halaman ini.
                @endif
            </div>
        </div>
    </div>
</section>
@endsection