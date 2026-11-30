@extends('layouts.jaco')

@section('content')
<section id="page-penjualan">
    <div>
        <h1 class="page-h1">Penjualan &amp; Faktur Cabang</h1>
        <p class="page-sub">Pembuatan faktur penjualan atomik (otomatis potong stok &amp; buat PO pengantaran) serta pencatatan pembayaran.</p>
    </div>

        @if(session('error'))
    <div style="background:#FEF2F2; border:1px solid #FECACA; color:#991B1B; padding:14px 18px; border-radius:10px; margin-bottom:18px; font-weight:600; display:flex; align-items:center; justify-content:space-between;">
        <span>&#9888; Transaksi Ditolak (HTTP 409 Conflict): {{ session('error') }}</span>
        <span class="badge badge-red">HTTP 409</span>
    </div>
    @endif
    <div class="tab-bar">
        <a href="{{ url('/penjualan?tab=buat') }}" class="tab-btn {{ $tab === 'buat' ? 'active' : '' }}" style="text-decoration:none;">+ Buat Faktur Baru</a>
        <a href="{{ url('/penjualan?tab=daftar') }}" class="tab-btn {{ $tab === 'daftar' ? 'active' : '' }}" style="text-decoration:none;">Daftar Faktur &amp; Pembayaran ({{ $fakturs->count() }})</a>
    </div>

    @if($tab === 'buat')
    <div class="card" style="padding: 22px 24px;">
        <div class="card-title" style="margin-bottom: 4px;">Formulir Pembuatan Faktur Penjualan</div>
        <div class="card-sub" style="margin-bottom: 18px;">Transaksi berjalan secara atomik di MySQL: stok cabang otomatis berkurang dan PO pengantaran diterbitkan.</div>

        <form action="{{ url('/penjualan/faktur') }}" method="POST">
            @csrf
            <div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; margin-bottom: 18px;">
                <div>
                    <label style="display:block; font-size:12px; font-weight:600; margin-bottom:6px;">Pelanggan</label>
                    <select name="id_pelanggan" class="select" style="width:100%;" required>
                        @foreach($pelanggans as $pel)
                            <option value="{{ $pel->id_pelanggan }}">{{ $pel->nama }} ({{ $pel->no_hp }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display:block; font-size:12px; font-weight:600; margin-bottom:6px;">Skema Pembayaran</label>
                    <select name="skema_pembayaran" class="select" style="width:100%;" required>
                        <option value="sekali_bayar">Sekali Bayar (Lunas Penuh)</option>
                        <option value="cicilan">Cicilan / Bertahap</option>
                    </select>
                </div>
                <div>
                    <label style="display:block; font-size:12px; font-weight:600; margin-bottom:6px;">Kode Promo (Opsional)</label>
                    <select name="kode_promo" class="select" style="width:100%;">
                        <option value="">-- Tanpa Promo --</option>
                        @foreach($promos as $pr)
                            <option value="{{ $pr->kode_promo }}">{{ $pr->kode_promo }} — {{ $pr->nama_promo }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="background:#F8F9FA; border:1px solid #E4E4E7; border-radius:10px; padding:16px; margin-bottom:18px;">
                <div style="font-weight:700; font-size:12.5px; margin-bottom:12px;">Item Produk Pesanan</div>
                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 14px;">
                    <div>
                        <label style="display:block; font-size:11.5px; font-weight:600; margin-bottom:5px;">Pilih Produk (Tampil Saldo Stok Cabang)</label>
                        <select name="items[0][id_produk]" class="select" style="width:100%;" required>
                            @foreach($stoks as $s)
                                <option value="{{ $s->id_produk }}">
                                    {{ $s->produk->kode_produk ?? '' }} — {{ $s->produk->nama_produk ?? '' }} (Rp {{ number_format($s->produk->harga ?? 0, 0, ',', '.') }} | Stok: {{ $s->jumlah }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label style="display:block; font-size:11.5px; font-weight:600; margin-bottom:5px;">Kuantitas</label>
                        <input type="number" name="items[0][jumlah]" class="input" style="width:100%;" min="1" value="1" required>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Faktur &amp; Potong Stok</button>
        </form>
    </div>
    @else
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Daftar Faktur Penjualan Cabang</div>
                <div class="card-sub">Catat pembayaran untuk menambah Kas Masuk otomatis</div>
            </div>
        </div>
        <div class="table-wrap">
            <table class="jaco-table">
                <thead>
                    <tr>
                        <th>No. Faktur</th>
                        <th>Pelanggan</th>
                        <th>Skema</th>
                        <th>Total Tagihan</th>
                        <th>Sudah Dibayar</th>
                        <th>Status</th>
                        <th>Catat Pembayaran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fakturs as $f)
                    @php
                        $dibayar = $f->pembayarans->sum('jumlah');
                        $sisa = max(0, $f->total - $dibayar);
                    @endphp
                    <tr>
                        <td><strong>{{ $f->no_faktur }}</strong></td>
                        <td>{{ $f->pelanggan->nama ?? '-' }}</td>
                        <td>{{ $f->skema_pembayaran === 'cicilan' ? 'Cicilan' : 'Sekali Bayar' }}</td>
                        <td><strong>Rp {{ number_format($f->total, 0, ',', '.') }}</strong></td>
                        <td>Rp {{ number_format($dibayar, 0, ',', '.') }}</td>
                        <td>
                            @if($f->status === 'lunas')
                                <span class="badge badge-green">Lunas</span>
                            @elseif($f->status === 'dibayar_sebagian')
                                <span class="badge badge-amber">Sebagian</span>
                            @else
                                <span class="badge badge-red">Belum Dibayar</span>
                            @endif
                        </td>
                        <td>
                            @if($sisa > 0)
                            <form action="{{ url('/penjualan/pembayaran') }}" method="POST" style="display:flex; gap:6px; align-items:center;">
                                @csrf
                                <input type="hidden" name="id_faktur" value="{{ $f->id_faktur }}">
                                <select name="metode" class="select" style="height:30px; font-size:11.5px;">
                                    <option value="tunai">Tunai</option>
                                    <option value="transfer">Transfer</option>
                                    <option value="debit">Debit</option>
                                </select>
                                <input type="number" name="jumlah" class="input" style="height:30px; width:115px; font-size:11.5px;" value="{{ (int)$sisa }}" min="1" max="{{ (int)$sisa }}" required>
                                <button type="submit" class="btn btn-success btn-sm">Bayar</button>
                            </form>
                            @else
                                <span style="color:#15976A; font-weight:600; font-size:12px;">&#10003; Terverifikasi</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" style="text-align:center; color:#71717A;">Belum ada faktur penjualan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif
</section>
@endsection