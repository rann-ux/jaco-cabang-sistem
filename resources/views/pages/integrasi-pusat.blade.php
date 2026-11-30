@extends('layouts.jaco')

@section('content')
<section id="page-integrasi">
    <div>
        <h1 class="page-h1">Integrasi &amp; Sinkronisasi Pusat</h1>
        <p class="page-sub">Pengujian konektivitas API antara cabang dan kantor pusat serta simulasi ketahanan luring.</p>
    </div>

    <div class="card" style="padding: 20px 22px; display:flex; align-items:center; justify-content:space-between; gap:16px; flex-wrap:wrap;">
        <div>
            <div class="card-title">Status Koneksi Kantor Pusat:
                @if($pusatOnline)
                    <span class="badge badge-green">ONLINE (Terhubung)</span>
                @else
                    <span class="badge badge-red">OFFLINE (Simulasi Terputus)</span>
                @endif
            </div>
            <div class="card-sub" style="margin-top:4px;">Gunakan tombol di samping untuk menguji mode offline (M-05) atau menyinkronkan data induk.</div>
        </div>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <form action="{{ url('/integrasi/sync/produk') }}" method="POST">@csrf<button type="submit" class="btn btn-outline">Sync Produk (A4)</button></form>
            <form action="{{ url('/integrasi/sync/promo') }}" method="POST">@csrf<button type="submit" class="btn btn-outline">Sync Promo (A5)</button></form>
            <form action="{{ url('/integrasi/toggle') }}" method="POST">@csrf<button type="submit" class="btn {{ $pusatOnline ? 'btn-danger' : 'btn-success' }}">{{ $pusatOnline ? 'Simulasikan Koneksi Putus' : 'Pulihkan Koneksi Pusat' }}</button></form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Log Pertukaran Data API</div>
                <div class="card-sub">Catatan aktivitas sinkronisasi terakhir</div>
            </div>
        </div>
        <div class="table-wrap">
            <table class="jaco-table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Endpoint</th>
                        <th>Keterangan</th>
                        <th>Status HTTP</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $lg)
                    <tr>
                        <td>{{ $lg['waktu'] }}</td>
                        <td><strong>{{ $lg['endpoint'] }}</strong></td>
                        <td>{{ $lg['keterangan'] }}</td>
                        <td><span class="badge badge-green">{{ $lg['status'] }} OK</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection