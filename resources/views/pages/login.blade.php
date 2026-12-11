@extends('layouts.simpul')

@section('title', 'Masuk — SIMPUL')

@section('content')
<div class="login-shell">
    <div class="login-hero">
        <div class="login-beam"></div>
        <div class="login-ring-outer"></div>
        <div class="login-ring-inner"></div>

        <div style="position:relative; z-index:2;">
            <img src="{{ asset('images/simpul-logo.png') }}" alt="SIMPUL" style="height:48px; width:auto; object-fit:contain;">
        </div>

        <div style="position:relative; z-index:2; max-width:440px;">
            <div class="login-eyebrow">BRANCH OPERATIONS PLATFORM</div>
            <h1 class="login-title">Operasional cabang,<br>lebih terintegrasi</h1>
            <p class="login-desc">
                Satu sistem untuk mengelola penjualan, persediaan, kas, dan pelaporan seluruh cabang SIMPUL.
            </p>

            <ul class="login-checks">
                <li>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Data operasional terpusat</span>
                </li>
                <li>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Pemantauan stok antarcabang</span>
                </li>
                <li>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Laporan harian otomatis</span>
                </li>
            </ul>
        </div>

        <div style="position:relative; z-index:2; font-size:11.5px; color:rgba(255,248,240,0.65);">
            © {{ date('Y') }} SIMPUL · Sistem Informasi Operasional Cabang
        </div>
    </div>

    <div class="login-form-pane">
        <div class="login-box">
            <div style="font-size:11px; font-weight:700; letter-spacing:0.12em; color:#C81E1E; text-transform:uppercase; margin-bottom:6px;">
                SELAMAT DATANG
            </div>
            <h2 class="font-heading" style="font-size:26px; font-weight:800; color:#18181B; margin-bottom:6px; letter-spacing:-0.02em;">
                Masuk ke akun Anda
            </h2>
            <p style="font-size:13px; color:#71717A; margin-bottom:24px; line-height:1.5;">
                Gunakan akun perusahaan untuk mengakses sistem operasional cabang.
            </p>

            @if(session('error'))
                <div style="background:#FEF2F2; border:1px solid #FECACA; color:#991B1B; padding:10px 14px; border-radius:8px; font-size:12.5px; font-weight:500; margin-bottom:16px;">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('sukses'))
                <div style="background:#ECFDF5; border:1px solid #A7F3D0; color:#047857; padding:10px 14px; border-radius:8px; font-size:12.5px; font-weight:500; margin-bottom:16px;">
                    {{ session('sukses') }}
                </div>
            @endif

            @if($errors->any())
                <div style="background:#FEF2F2; border:1px solid #FECACA; color:#991B1B; padding:10px 14px; border-radius:8px; font-size:12.5px; font-weight:500; margin-bottom:16px;">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div style="margin-bottom:16px;">
                    <label for="username" style="display:block; font-size:12.5px; font-weight:600; color:#27272A; margin-bottom:6px;">
                        Email / Username
                    </label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="Masukkan nama pengguna" class="input" style="width:100%; height:42px; background:#F8F9FA;" required autofocus>
                </div>

                <div style="margin-bottom:22px;">
                    <label for="password" style="display:block; font-size:12.5px; font-weight:600; color:#27272A; margin-bottom:6px;">
                        Password
                    </label>
                    <div style="position:relative;">
                        <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" class="input" style="width:100%; height:42px; padding-right:64px; background:#F8F9FA;" required>
                        <button type="button" onclick="const p=document.getElementById('password'); const isPwd=p.type==='password'; p.type=isPwd?'text':'password'; this.textContent=isPwd?'Sembunyi':'Lihat';" style="position:absolute; right:14px; top:50%; transform:translateY(-50%); font-size:12px; font-weight:600; color:#71717A;">
                            Lihat
                        </button>
                    </div>
                </div>

                <button type="submit" style="width:100%; height:44px; background:#1D63ED; color:#FFFFFF; border-radius:8px; font-size:13.5px; font-weight:600; display:flex; align-items:center; justify-content:center; gap:8px;">
                    <span>Masuk ke Dashboard</span>
                    <span>&rarr;</span>
                </button>
            </form>

            <div style="margin-top:22px; text-align:center; font-size:11.5px; color:#A1A1AA;">
                Koneksi aman &middot; Akses khusus pengguna terdaftar
            </div>
        </div>
    </div>
</div>
@endsection
