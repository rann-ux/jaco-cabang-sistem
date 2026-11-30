@extends('layouts.jaco')

@section('content')
<section id="page-master">
    <div>
        <h1 class="page-h1">Produk, Promo &amp; Pelanggan</h1>
        <p class="page-sub">Data induk produk dan promo tersinkronisasi dari kantor pusat, serta pengelolaan pelanggan cabang.</p>
    </div>

    <div class="tab-bar">
        <a href="{{ url('/master?tab=produk') }}" class="tab-btn {{ $tab === 'produk' ? 'active' : '' }}" style="text-decoration:none;">Katalog Produk ({{ $produks->count() }})</a>
        <a href="{{ url('/master?tab=promo') }}" class="tab-btn {{ $tab === 'promo' ? 'active' : '' }}" style="text-decoration:none;">Promo Aktif ({{ $promos->count() }})</a>
        <a href="{{ url('/master?tab=pelanggan') }}" class="tab-btn {{ $tab === 'pelanggan' ? 'active' : '' }}" style="text-decoration:none;">Data Pelanggan ({{ $pelanggans->count() }})</a>
        <a href="{{ url('/master?tab=cabang') }}" class="tab-btn {{ $tab === 'cabang' ? 'active' : '' }}" style="text-decoration:none;">Jaringan Cabang ({{ $cabangs->count() }})</a>
    </div>

    @if($tab === 'produk')
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Daftar Produk (Read-Only dari Pusat)</div>
                <div class="card-sub">Harga dan spesifikasi dikelola terpusat oleh PT Jaco Nusantara Mandiri</div>
            </div>
        </div>
        <div class="table-wrap">
            <table class="jaco-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Satuan</th>
                        <th>Harga Satuan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($produks as $p)
                    <tr>
                        <td><strong>{{ $p->kode_produk }}</strong></td>
                        <td>{{ $p->nama_produk }}</td>
                        <td><span class="badge badge-gray">{{ $p->kategori }}</span></td>
                        <td>{{ $p->satuan }}</td>
                        <td><strong>Rp {{ number_format($p->harga, 0, ',', '.') }}</strong></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @elseif($tab === 'promo')
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Daftar Promo Aktif</div>
                <div class="card-sub">Kode promo yang dapat diterapkan saat pembuatan faktur penjualan</div>
            </div>
        </div>
        <div class="table-wrap">
            <table class="jaco-table">
                <thead>
                    <tr>
                        <th>Kode Promo</th>
                        <th>Nama Promo</th>
                        <th>Jenis Potongan</th>
                        <th>Nilai</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($promos as $pr)
                    <tr>
                        <td><strong>{{ $pr->kode_promo }}</strong></td>
                        <td>{{ $pr->nama_promo }}</td>
                        <td>{{ ucfirst($pr->jenis_potongan) }}</td>
                        <td>{{ $pr->jenis_potongan === 'persen' ? $pr->nilai . '%' : 'Rp ' . number_format($pr->nilai, 0, ',', '.') }}</td>
                        <td><span class="badge badge-green">Aktif</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="text-align:center; color:#71717A;">Tidak ada promo aktif.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @elseif($tab === 'pelanggan')
    <div class="card" style="padding: 20px 22px;">
        <div class="card-title" style="margin-bottom: 4px;">Tambah Pelanggan Baru</div>
        <div class="card-sub" style="margin-bottom: 16px;">Data pelanggan baru akan langsung tersimpan ke tabel <code>pelanggans</code> di MySQL.</div>
        <form action="{{ url('/master/pelanggan') }}" method="POST" style="display: grid; grid-template-columns: 1fr 1.5fr 1fr auto; gap: 12px; align-items: end;">
            @csrf
            <div>
                <label style="display:block; font-size:11.5px; font-weight:600; margin-bottom:5px;">Nama Pelanggan</label>
                <input type="text" name="nama" class="input" style="width:100%;" placeholder="Contoh: Toko Sehat Sentosa" required>
            </div>
            <div>
                <label style="display:block; font-size:11.5px; font-weight:600; margin-bottom:5px;">Alamat Lengkap</label>
                <input type="text" name="alamat" class="input" style="width:100%;" placeholder="Jl. Sudirman No. 45" required>
            </div>
            <div>
                <label style="display:block; font-size:11.5px; font-weight:600; margin-bottom:5px;">Nomor HP / Telepon</label>
                <input type="text" name="no_hp" class="input" style="width:100%;" placeholder="081234567890" required>
            </div>
            <button type="submit" class="btn btn-primary">+ Simpan Pelanggan</button>
        </form>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Daftar Pelanggan Terdaftar ({{ $pelanggans->count() }} Pelanggan)</div>
                <div class="card-sub">Data aktual dari database MySQL</div>
            </div>
        </div>
        <div class="table-wrap">
            <table class="jaco-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Pelanggan</th>
                        <th>Alamat</th>
                        <th>No. HP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pelanggans as $pel)
                    <tr>
                        <td>#{{ $pel->id_pelanggan }}</td>
                        <td><strong>{{ $pel->nama }}</strong></td>
                        <td>{{ $pel->alamat }}</td>
                        <td>{{ $pel->no_hp }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align:center; color:#71717A;">Belum ada data pelanggan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Daftar Cabang Operasional</div>
                <div class="card-sub">Jaringan cabang PT Jaco Nusantara Mandiri</div>
            </div>
        </div>
        <div class="table-wrap">
            <table class="jaco-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Kode Cabang</th>
                        <th>Nama Cabang</th>
                        <th>Alamat</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cabangs as $c)
                    <tr>
                        <td>{{ $c->id_cabang }}</td>
                        <td><strong>{{ $c->kode_cabang ?? 'CBG-' . $c->id_cabang }}</strong></td>
                        <td>{{ $c->nama_cabang }}</td>
                        <td>{{ $c->alamat ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</section>
@endsection