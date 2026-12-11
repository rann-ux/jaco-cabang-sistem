@php
    $curRole = $roleKey ?? session('role_key', 'admin_cabang');
    $isPusat = $curRole === 'admin_pusat' || request()->is('pusat*') || request()->is('pantau-pusat*');
@endphp
<aside class="sidebar" id="appSidebar">
    <svg class="sidebar-motif-top" viewBox="0 0 114 122" fill="none" xmlns="http://www.w3.org/2000/svg">
        <circle cx="96" cy="24" r="78" stroke="rgba(255,248,240,0.08)" stroke-width="1.5"/>
        <circle cx="96" cy="24" r="52" stroke="rgba(255,248,240,0.08)" stroke-width="1.5"/>
    </svg>
    <svg class="sidebar-motif-bot" viewBox="0 0 82 43" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0 43C18 18 48 6 82 6V43H0Z" fill="rgba(255,213,89,0.12)"/>
    </svg>

    <div class="sidebar-inner">
        <div class="sidebar-brand">
            @if(file_exists(public_path('images/simpul-logo.png')))
                <img src="{{ asset('images/simpul-logo.png') }}" alt="SIMPUL">
            @else
                <div style="text-align:center;">
                    <div class="sidebar-brand-title">simpul</div>
                    <div class="sidebar-brand-sub">Satu simpul yang mengikat seluruh cabang</div>
                </div>
            @endif
        </div>

        @if($isPusat)
            <div class="env-pill" style="justify-content:flex-start; margin-bottom:22px;">
                <span class="env-dot"></span>
                <span style="font-weight:600;">Kantor Pusat SIMPUL</span>
            </div>

            <div class="nav-section-label">
                <span>MENU PUSAT</span>
                <span class="nav-section-line"></span>
            </div>
            <nav class="nav-list">
                <a href="{{ url('/pusat') }}" class="nav-item active" style="text-decoration:none;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 22 12 12 22 2 12 12 2"/><circle cx="12" cy="12" r="3"/></svg>
                    <span>Pantau Cabang</span>
                </a>
            </nav>
        @else
            <div class="env-pill" style="justify-content:flex-start; margin-bottom:18px;">
                <span class="env-dot"></span>
                <span style="font-weight:600;">Lingkungan Cabang</span>
            </div>

            <div class="nav-section-label">
                <span>MENU UTAMA</span>
                <span class="nav-section-line"></span>
            </div>
            <nav class="nav-list">
                <a href="{{ url('/dashboard') }}" class="nav-item {{ request()->is('/') || request()->is('dashboard*') ? 'active' : '' }}" style="text-decoration:none;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ url('/master') }}" class="nav-item {{ request()->is('master*') || request()->is('produk-promo-pelanggan*') ? 'active' : '' }}" style="text-decoration:none;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="3" width="16" height="18" rx="2"/><line x1="8" y1="8" x2="16" y2="8"/><line x1="8" y1="12" x2="16" y2="12"/><line x1="8" y1="16" x2="13" y2="16"/></svg>
                    <span>{{ $curRole === 'gudang_cabang' ? 'Katalog Produk & Promo' : 'Produk, Promo & Pelanggan' }}</span>
                </a>

                <a href="{{ url('/stok') }}" class="nav-item {{ request()->is('stok*') ? 'active' : '' }}" style="text-decoration:none;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                    <span>Stok &amp; Gudang</span>
                </a>

                @if(in_array($curRole, ['admin_cabang', 'sales_cabang', 'manajer_cabang'], true))
                <a href="{{ url('/penjualan') }}" class="nav-item {{ request()->is('penjualan*') ? 'active' : '' }}" style="text-decoration:none;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="16" y2="17"/></svg>
                    <span>Penjualan &amp; Faktur</span>
                </a>
                @endif
            </nav>

            @if(in_array($curRole, ['admin_cabang', 'manajer_cabang'], true))
            <div class="nav-section-label">
                <span>KEUANGAN &amp; INTEGRASI</span>
                <span class="nav-section-line"></span>
            </div>
            <nav class="nav-list">
                <a href="{{ url('/keuangan') }}" class="nav-item {{ request()->is('keuangan*') || request()->is('kas-laporan*') ? 'active' : '' }}" style="text-decoration:none;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                    <span>Buku Kas &amp; Laporan</span>
                </a>

                @if($curRole === 'admin_cabang')
                <a href="{{ url('/integrasi') }}" class="nav-item {{ request()->is('integrasi*') ? 'active' : '' }}" style="text-decoration:none;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 22 12 12 22 2 12 12 2"/><circle cx="12" cy="12" r="3"/></svg>
                    <span>Integrasi Pusat</span>
                </a>
                @endif
            </nav>
            @endif
        @endif
    </div>

        <div class="sidebar-inner">
        <div class="help-card">
            <div class="help-badge">?</div>
            <div style="font-size:12.5px; font-weight:700; color:#FFF8F0; margin-bottom:4px;">Butuh bantuan?</div>
            <div style="font-size:11px; color:#F0DCDC; line-height:1.45; margin-bottom:10px;">
                Hubungi administrator sistem jika mengalami kendala.
            </div>
            <button type="button" onclick="openHelpModal()" style="width:100%; padding:7px 10px; border-radius:8px; background:rgba(255,248,240,0.14); border:1px solid rgba(255,248,240,0.22); color:#FFF8F0; font-size:11.5px; font-weight:600; text-align:center;">
                Pusat bantuan
            </button>
        </div>

        <div class="sidebar-user">
            <div style="display:flex; align-items:center; gap:9px; min-width:0;">
                <div class="avatar-circle">{{ $userInitials ?? 'AC' }}</div>
                <div style="min-width:0;">
                    <div style="font-size:11.5px; font-weight:700; color:#FFF8F0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                        {{ $userName ?? session('user_name', 'Admin Cabang') }}
                    </div>
                    <div style="font-size:10px; color:#F0DCDC;">
                        {{ $userRole ?? session('user_role', 'Admin Cabang') }}
                    </div>
                </div>
            </div>
            <form action="{{ url('/logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" title="Keluar" style="color:#FFF8F0; opacity:0.9; padding:4px 8px; font-size:11px; font-weight:600; background:rgba(255,255,255,0.12); border-radius:6px; cursor:pointer;">Keluar</button>
            </form>
        </div>
    </div>
</aside>


