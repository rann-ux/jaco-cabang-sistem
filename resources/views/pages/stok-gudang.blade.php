@extends('layouts.jaco')

@section('content')
<section id="page-stok">
    <div>
        <h1 class="page-h1">Stok &amp; Gudang Cabang</h1>
        <p class="page-sub">Pemantauan saldo stok gudang, konfirmasi kiriman barang dari pusat, pengecekan antarcabang, dan riwayat mutasi.</p>
    </div>

    <div class="kpi-grid-3">
        <div class="kpi-card">
            <div class="kpi-label">Total Saldo Stok Cabang</div>
            <div class="kpi-val">{{ number_format($totalStok, 0, ',', '.') }} <span style="font-size:12px; font-weight:500; color:#71717A;">unit</span></div>
            <div class="kpi-foot">{{ $stoks->count() }} SKU terdaftar di cabang ini</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Stok Mencapai Batas Minimum</div>
            <div class="kpi-val" style="color: {{ $stokMinimumCount > 0 ? '#B91C1C' : '#15976A' }};">{{ $stokMinimumCount }} <span style="font-size:12px; font-weight:500; color:#71717A;">produk</span></div>
            <div class="kpi-foot">Perlu permintaan restok ke pusat</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Kiriman Pusat Menunggu Konfirmasi</div>
            <div class="kpi-val" style="color: #B45309;">{{ $menungguCount }} <span style="font-size:12px; font-weight:500; color:#71717A;">dokumen</span></div>
            <div class="kpi-foot">Klik tab Kiriman Pusat untuk menerima</div>
        </div>
    </div>

    <div class="tab-bar">
        <a href="{{ url('/stok?tab=saldo') }}" class="tab-btn {{ $tab === 'saldo' ? 'active' : '' }}" style="text-decoration:none;">Saldo Stok Cabang</a>
        <a href="{{ url('/stok?tab=kiriman') }}" class="tab-btn {{ $tab === 'kiriman' ? 'active' : '' }}" style="text-decoration:none;">Kiriman dari Pusat</a>
        <a href="{{ url('/stok?tab=antarcabang') }}" class="tab-btn {{ $tab === 'antarcabang' ? 'active' : '' }}" style="text-decoration:none;">Cek Stok Antarcabang</a>
        <a href="{{ url('/stok?tab=mutasi') }}" class="tab-btn {{ $tab === 'mutasi' ? 'active' : '' }}" style="text-decoration:none;">Riwayat Mutasi Stok</a>
    </div>

    @if($tab === 'saldo')
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Saldo Persediaan Barang Cabang</div>
                <div class="card-sub">Data langsung dari tabel <code>stoks</code> di MySQL</div>
            </div>
        </div>
        <div class="table-wrap">
            <table class="jaco-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Produk</th>
                        <th>Stok Tersedia</th>
                        <th>Batas Minimum</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stoks as $s)
                    <tr>
                        <td><strong>{{ $s->produk->kode_produk ?? '-' }}</strong></td>
                        <td>{{ $s->produk->nama_produk ?? '-' }}</td>
                        <td><strong>{{ $s->jumlah }}</strong> {{ $s->produk->satuan ?? 'unit' }}</td>
                        <td>{{ $s->batas_minimum }}</td>
                        <td>
                            @if($s->jumlah <= 0)
                                <span class="badge badge-red">Habis</span>
                            @elseif($s->jumlah <= $s->batas_minimum)
                                <span class="badge badge-amber">Minimum</span>
                            @else
                                <span class="badge badge-green">Aman</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @elseif($tab === 'kiriman')
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Daftar Pengiriman Barang dari Kantor Pusat</div>
                <div class="card-sub">Konfirmasi penerimaan akan menambah stok cabang dan mencatat mutasi masuk di MySQL</div>
            </div>
        </div>
        <div class="table-wrap">
            <table class="jaco-table">
                <thead>
                    <tr>
                        <th>No. Dokumen</th>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Tanggal Kirim</th>
                        <th>Status / Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kirimanPusat as $k)
                    <tr>
                        <td><strong>{{ $k['no_dokumen_pusat'] }}</strong></td>
                        <td>{{ $k['kode_produk'] }} — {{ $k['nama_produk'] }}</td>
                        <td><strong>+{{ $k['jumlah'] }} unit</strong></td>
                        <td>{{ $k['tanggal_kirim'] }}</td>
                        <td>
                            @if($k['sudah_diterima'])
                                <span class="badge badge-green">&#10003; Sudah Diterima</span>
                            @else
                                <form action="{{ url('/stok/terima') }}" method="POST" style="display:inline;">
                                    @csrf
                                    <input type="hidden" name="no_dokumen_pusat" value="{{ $k['no_dokumen_pusat'] }}">
                                    <input type="hidden" name="id_produk" value="{{ $k['id_produk'] }}">
                                    <input type="hidden" name="jumlah" value="{{ $k['jumlah'] }}">
                                    <button type="submit" class="btn btn-success btn-sm">Konfirmasi Terima</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @elseif($tab === 'antarcabang')
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Ketersediaan Stok Antarcabang</div>
                <div class="card-sub">Pilih produk untuk melihat saldo stok pada seluruh cabang</div>
            </div>
            <form method="GET" action="{{ url('/stok') }}" style="display:flex; gap:8px; align-items:center;">
                <input type="hidden" name="tab" value="antarcabang">
                <select name="id_produk" class="select" onchange="this.form.submit()">
                    @foreach($produks as $p)
                        <option value="{{ $p->id_produk }}" {{ $selectedProdukId == $p->id_produk ? 'selected' : '' }}>
                            {{ $p->kode_produk }} — {{ $p->nama_produk }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
        <div class="table-wrap">
            <table class="jaco-table">
                <thead>
                    <tr>
                        <th>ID Cabang</th>
                        <th>Nama Cabang</th>
                        <th>Produk</th>
                        <th>Stok Tersedia</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stokAntarCabang as $ac)
                    <tr>
                        <td>#{{ $ac['id_cabang'] }}</td>
                        <td><strong>{{ $ac['nama_cabang'] }}</strong></td>
                        <td>{{ $selectedProduk->nama_produk ?? '-' }}</td>
                        <td><span class="badge {{ $ac['jumlah'] > 0 ? 'badge-green' : 'badge-red' }}">{{ $ac['jumlah'] }} unit</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Riwayat Mutasi Stok (30 Terakhir)</div>
                <div class="card-sub">Jejak audit barang masuk dan keluar pada tabel <code>mutasi_stoks</code></div>
            </div>
        </div>
        <div class="table-wrap">
            <table class="jaco-table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Produk</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Referensi Dokumen</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mutasis as $m)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($m->tanggal)->format('d M Y H:i') }}</td>
                        <td>{{ $m->stok->produk->nama_produk ?? '-' }}</td>
                        <td>
                            @if($m->jenis === 'masuk')
                                <span class="badge badge-green">Masuk</span>
                            @else
                                <span class="badge badge-amber">Keluar</span>
                            @endif
                        </td>
                        <td><strong>{{ $m->jenis === 'masuk' ? '+' : '-' }}{{ $m->jumlah }}</strong></td>
                        <td>{{ $m->referensi_dokumen }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="text-align:center; color:#71717A;">Belum ada riwayat mutasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif
</section>
@endsection