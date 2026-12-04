@php
    $isPusat = request()->is('pusat*') || request()->is('pantau-pusat*');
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
                <img src="{{ asset('images/simpul-logo.png') }}" alt="SIMPUL JACO">
            @else
                <div style="text-align:center;">
                    <div class="sidebar-brand-title">simpul</div>
                    <div class="sidebar-brand-sub">Satu simpul yang mengikat seluruh cabang</div>
                </div>
            @endif
        </div>

        @if($isPusat)
            {{-- MODE PUSAT (Sesuai Hi-Fi Halaman Pantau Kantor Pusat) --}}
            <div class="env-pill" style="justify-content:flex-start; margin-bottom:22px;">
                <span class="env-dot"></span>
                <span style="font-weight:600;">Simulasi sistem eksternal</span>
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

                <a href="{{ url('/dashboard') }}" class="nav-item" style="text-decoration:none;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                    <span>Aplikasi Cabang</span>
                </a>
            </nav>
        @else
            {{-- MODE CABANG --}}
            <div style="position:relative; margin-bottom:18px;">
                <button type="button" onclick="var m=document.getElementById('envSwitchMenu'); m.style.display=(m.style.display==='none'?'block':'none');" class="env-pill" style="width:100%; margin-bottom:0; cursor:pointer;">
                    <div style="display:flex; align-items:center; gap:8px;">
                        <span class="env-dot"></span>
                        <span style="font-weight:600;">Lingkungan Cabang</span>
                    </div>
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                </button>
                <div id="envSwitchMenu" style="display:none; position:absolute; left:0; right:0; top:calc(100% + 6px); background:#FFFFFF; border:1px solid #E4E4E7; border-radius:10px; box-shadow:0 10px 24px rgba(0,0,0,0.18); padding:5px; z-index:50;">
                    <a href="{{ url('/dashboard') }}" style="display:flex; align-items:center; gap:8px; padding:8px 10px; border-radius:7px; font-size:12px; font-weight:600; background:#EFF6FF; color:#2563EB; text-decoration:none;">
                        <span style="width:7px; height:7px; border-radius:99px; background:#43D887;"></span> Lingkungan Cabang
                    </a>
                    <a href="{{ url('/pusat') }}" style="display:flex; align-items:center; gap:8px; padding:8px 10px; border-radius:7px; font-size:12px; font-weight:600; color:#18181B; text-decoration:none;">
                        <span style="width:7px; height:7px; border-radius:99px; background:#F59E0B;"></span> Sistem Pusat Tiruan
                    </a>
                </div>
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
                    <span>Produk, Promo &amp; Pelanggan</span>
                </a>

                <a href="{{ url('/stok') }}" class="nav-item {{ request()->is('stok*') ? 'active' : '' }}" style="text-decoration:none;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                    <span>Stok &amp; Gudang</span>
                </a>

                <a href="{{ url('/penjualan') }}" class="nav-item {{ request()->is('penjualan*') ? 'active' : '' }}" style="text-decoration:none;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="16" y2="17"/></svg>
                    <span>Penjualan &amp; Faktur</span>
                </a>
            </nav>

            <div class="nav-section-label">
                <span>KEUANGAN &amp; INTEGRASI</span>
                <span class="nav-section-line"></span>
            </div>
            <nav class="nav-list">
                <a href="{{ url('/keuangan') }}" class="nav-item {{ request()->is('keuangan*') || request()->is('kas-laporan*') ? 'active' : '' }}" style="text-decoration:none;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                    <span>Buku Kas &amp; Laporan</span>
                </a>

                <a href="{{ url('/integrasi') }}" class="nav-item {{ request()->is('integrasi*') ? 'active' : '' }}" style="text-decoration:none;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 22 12 12 22 2 12 12 2"/><circle cx="12" cy="12" r="3"/></svg>
                    <span>Integrasi Pusat</span>
                </a>
            </nav>
        @endif
    </div>

    <div class="sidebar-inner">
        @if(!$isPusat)
            <div class="help-card">
                <div class="help-badge">?</div>
                <div style="font-size:12px; font-weight:700; color:#FFF8F0; margin-bottom:4px;">Butuh bantuan?</div>
                <div style="font-size:10.5px; color:#F0DCDC; line-height:1.4; margin-bottom:10px;">Hubungi administrator sistem jika mengalami kendala.</div>
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <a href="{{ url('/integrasi') }}" style="font-size:10.5px; font-weight:600; color:#F5D96A; text-decoration:none;">Pusat bantuan &#8599;</a>
                    <a href="{{ url('/pusat') }}" style="font-size:10.5px; font-weight:600; color:#FFE06B; text-decoration:none;">Portal Pusat &rarr;</a>
                </div>
            </div>
        @endif

        <div class="sidebar-user">
            <div style="display:flex; align-items:center; gap:9px; min-width:0;">
                <div class="avatar-circle">{{ $isPusat ? 'AP' : 'JA' }}</div>
                <div style="min-width:0;">
                    <div style="font-size:11.5px; font-weight:700; color:#FFF8F0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                        {{ $isPusat ? 'Admin Pusat' : session('user_name', 'Jeca Admin') }}
                    </div>
                    <div style="font-size:10px; color:#F0DCDC;">
                        {{ $isPusat ? 'Kantor Pusat' : session('user_role', 'Admin Cabang') }}
                    </div>
                </div>
            </div>
            <form action="{{ url('/logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" title="Keluar" style="color:#FFF8F0; opacity:0.85; padding:4px;">&#8943;</button>
            </form>
        </div>
    </div>
</aside>