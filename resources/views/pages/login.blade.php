@extends('layouts.jaco')

@section('content')
{{-- Layar 1: Login SSO (sesuai FigCraft 5230) --}}
<section id="page-login" class="login-shell">
    {{-- Panel Kiri: Hero Gradien Crimson JACO (Page 412 #415 & Laporan P13) --}}
    <div class="login-hero">
        <div class="login-beam"></div>
        <div class="login-ring-outer"></div>
        <div class="login-ring-inner"></div>

        <div style="position: relative; z-index: 2; display: flex; align-items: center;">
            <img src="{{ asset('images/simpul-logo.png') }}" alt="Logo Simpul" style="width: 240px; max-width: 100%; height: 84px; object-fit: contain; object-position: left center;">
        </div>

        <div style="position: relative; z-index: 2; max-width: 470px; margin: auto 0;">
            <h1 class="login-title">Operasional cabang,<br>lebih terintegrasi</h1>
            <div class="login-eyebrow">BRANCH OPERATIONS PLATFORM</div>
            <p class="login-desc">
                Satu sistem untuk mengelola penjualan, persediaan, kas, dan pelaporan seluruh cabang PT Jaco Nusantara Mandiri.
            </p>
            <ul class="login-checks">
                <li>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Data operasional terpusat</span>
                </li>
                <li>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Pemantauan stok antarcabang</span>
                </li>
                <li>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Laporan harian otomatis</span>
                </li>
            </ul>
        </div>

        <div style="position: relative; z-index: 2; height: 1px;"></div>
    </div>

    {{-- Panel Kanan: Form Login --}}
    <div class="login-form-pane font-inter">
        <div class="login-box">
            <div style="font-size: 10.5px; font-weight: 700; letter-spacing: 0.08em; color: #B91C1C; text-transform: uppercase; margin-bottom: 8px;">
                SELAMAT DATANG
            </div>
            <h2 style="font-size: 27px; font-weight: 700; color: #18181B; letter-spacing: -0.02em; margin-bottom: 8px;">
                Masuk ke akun Anda
            </h2>
            <p style="font-size: 12.5px; color: #71717A; margin-bottom: 24px;">
                Gunakan akun perusahaan untuk mengakses sistem operasional cabang.
            </p>

            <form onsubmit="handleLoginSubmit(event)" style="display: flex; flex-direction: column; gap: 16px;">
                <div>
                    <label for="loginUsername" style="display: block; font-size: 11.5px; font-weight: 600; color: #27272A; margin-bottom: 7px;">
                        Email / Username
                    </label>
                    <input id="loginUsername" type="text" value="admin.cabang"
                        style="width: 100%; height: 42px; background: #FAFAFA; border: 1px solid #E4E4E7; border-radius: 8px; padding: 0 14px; font-size: 12.5px; color: #18181B; outline: none;"
                        placeholder="test.admin / test.sales / test.gudang / test.pusat" required>
                </div>

                <div>
                    <label for="loginPassword" style="display: block; font-size: 11.5px; font-weight: 600; color: #27272A; margin-bottom: 7px;">
                        Password
                    </label>
                    <div style="position: relative;">
                        <input id="loginPassword" type="password" value="jaco2026"
                            style="width: 100%; height: 42px; background: #FAFAFA; border: 1px solid #E4E4E7; border-radius: 8px; padding: 0 54px 0 14px; font-size: 12.5px; color: #18181B; outline: none;"
                            required>
                        <button type="button" id="togglePwdBtn" onclick="togglePasswordVisibility()"
                            style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); font-size: 11px; font-weight: 600; color: #52525B;">
                            Lihat
                        </button>
                    </div>
                </div>

                <button type="submit"
                    style="width: 100%; height: 43px; background: #2563EB; color: #FFFFFF; border-radius: 8px; font-size: 12.5px; font-weight: 600; display: inline-flex; align-items: center; justify-content: center; gap: 8px; margin-top: 4px; transition: background 0.15s;"
                    onmouseover="this.style.background='#1D4ED8'" onmouseout="this.style.background='#2563EB'">
                    <span>Masuk ke Dashboard</span>
                    <span>&rarr;</span>
                </button>
            </form>

            {{-- Divider ATAU --}}
            <div style="display: flex; align-items: center; gap: 12px; margin: 18px 0;">
                <div style="flex: 1; height: 1px; background: #E4E4E7;"></div>
                <span style="font-size: 9.5px; font-weight: 600; color: #A1A1AA; letter-spacing: 0.05em;">ATAU</span>
                <div style="flex: 1; height: 1px; background: #E4E4E7;"></div>
            </div>

            {{-- SSO Button --}}
            <button type="button" onclick="handleSsoLogin()"
                style="width: 100%; height: 41px; background: #FFFFFF; border: 1px solid #E4E4E7; border-radius: 8px; font-size: 12px; font-weight: 600; color: #27272A; display: inline-flex; align-items: center; justify-content: center; gap: 8px;"
                onmouseover="this.style.background='#FAFAFA'" onmouseout="this.style.background='#FFFFFF'">
                <span>&#9672;</span>
                <span>Masuk dengan SSO Perusahaan</span>
            </button>

            {{-- Quick Akun Uji Pills (untuk demo cepat 5 role Keycloak) --}}
            <div style="margin-top: 16px; display: flex; flex-wrap: wrap; justify-content: center; gap: 6px;">
                <button type="button" onclick="fillDemoAccount('admin.cabang')" class="badge badge-gray" style="cursor:pointer;">test.admin</button>
                <button type="button" onclick="fillDemoAccount('test.sales')" class="badge badge-gray" style="cursor:pointer;">test.sales</button>
                <button type="button" onclick="fillDemoAccount('test.gudang')" class="badge badge-gray" style="cursor:pointer;">test.gudang</button>
                <button type="button" onclick="fillDemoAccount('test.manajer')" class="badge badge-gray" style="cursor:pointer;">test.manajer</button>
                <button type="button" onclick="fillDemoAccount('test.pusat')" class="badge badge-gray" style="cursor:pointer;">test.pusat</button>
            </div>

            <div style="text-align: center; margin-top: 16px; font-size: 10.5px; color: #71717A;">
                &#9831; Koneksi aman &middot; Akses khusus pengguna terdaftar
            </div>
        </div>
    </div>
</section>

@endsection