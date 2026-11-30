@extends('layouts.jaco')

@section('content')
<section id="page-pantau-pusat">
    <div>
        <h1 class="page-h1">Portal Kantor Pusat (Simulasi M-07)</h1>
        <p class="page-sub">Pemantauan laporan harian cabang, verifikasi pembayaran masuk, dan pengiriman stok ke cabang.</p>
    </div>

    <div class="card" style="padding: 20px 22px;">
        <div class="card-title" style="margin-bottom: 4px;">Kirim Stok Barang ke Cabang</div>
        <div class="card-sub" style="margin-bottom: 14px;">Dokumen kiriman baru akan muncul pada tab Kiriman Pusat di halaman Stok &amp; Gudang cabang.</div>
        <form action="{{ url('/pusat/kirim-barang') }}" method="POST" style="display: grid; grid-template-columns: 1fr 1.5fr 1fr auto; gap: 12px; align-items: end;">
            @csrf
            <div>
                <label style="display:block; font-size:11.5px; font-weight:600; margin-bottom:5px;">Cabang Tujuan</label>
                <select name="id_cabang" class="select" style="width:100%;" required>
                    @foreach($cabangs as $c)
                        <option value="{{ $c->id_cabang }}">{{ $c->nama_cabang }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="display:block; font-size:11.5px; font-weight:600; margin-bottom:5px;">Produk</label>
                <select name="id_produk" class="select" style="width:100%;" required>
                    @foreach($produks as $p)
                        <option value="{{ $p->id_produk }}">{{ $p->kode_produk }} — {{ $p->nama_produk }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="display:block; font-size:11.5px; font-weight:600; margin-bottom:5px;">Jumlah Kirim</label>
                <input type="number" name="jumlah" class="input" style="width:100%;" min="1" value="5" required>
            </div>
            <button type="submit" class="btn btn-primary">+ Buat Dokumen Kiriman</button>
        </form>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Verifikasi Pembayaran Cabang (Endpoint A8 / A9)</div>
                <div class="card-sub">Daftar pembayaran yang telah diverifikasi sales cabang</div>
            </div>
        </div>
        <div class="table-wrap">
            <table class="jaco-table">
                <thead>
                    <tr>
                        <th>No. Faktur</th>
                        <th>Cabang</th>
                        <th>Metode</th>
                        <th>Nominal</th>
                        <th>Status Cek Pusat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pembayarans as $pb)
                    <tr>
                        <td><strong>{{ $pb->faktur->no_faktur ?? '-' }}</strong></td>
                        <td>{{ $pb->faktur->cabang->nama_cabang ?? '-' }}</td>
                        <td>{{ strtoupper($pb->metode) }}</td>
                        <td><strong>Rp {{ number_format($pb->jumlah, 0, ',', '.') }}</strong></td>
                        <td>
                            @if($pb->status_cek_pusat)
                                <span class="badge badge-green">&#10003; Sudah Dicek Pusat</span>
                            @else
                                <form action="{{ url('/pusat/cek-pembayaran/' . $pb->id_bayar) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-sm">Tandai Sudah Dicek</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="text-align:center; color:#71717A;">Belum ada pembayaran masuk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection