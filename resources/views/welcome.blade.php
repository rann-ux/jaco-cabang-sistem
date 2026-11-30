@extends('layouts.jaco')

@section('title', 'JACO Branch Operations — Sistem Informasi Operasional Cabang')

@section('content')
    {{-- Layar 1: Login SSO --}}
    @include('pages.login')

    {{-- Shell Aplikasi Utama (Cabang & Simulasi Pusat) --}}
    <div id="appShell" class="app-shell hidden">
        @include('partials.sidebar')

        <div class="main-col">
            @include('partials.header')

            <main class="content-wrap">
                @include('pages.dashboard')
                @include('pages.produk-promo-pelanggan')
                @include('pages.stok-gudang')
                @include('pages.penjualan-faktur')
                @include('pages.kas-laporan')
                @include('pages.integrasi-pusat')
                @include('pages.pantau-pusat')
            </main>
        </div>
    </div>

    @include('partials.modals')
@endsection
