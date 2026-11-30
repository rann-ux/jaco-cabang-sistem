$sidebarContent = @'
{{-- Sidebar Cabang & Sidebar Simulasi Pusat --}}
<aside id="appSidebar" class="sidebar" aria-label="Navigasi Utama">
    <svg class="sidebar-motif-top" viewBox="0 0 114 122" fill="none">
        <path d="M24 0C42 46 72 78 114 96V0H24Z" fill="#981820" opacity="0.65"/>
        <path d="M52 0C68 36 90 60 114 74V0H52Z" fill="#B52328" opacity="0.7"/>
        <path d="M76 0C88 24 100 42 114 52V0H76Z" fill="#D95D38" opacity="0.45"/>
    </svg>
    <svg class="sidebar-motif-bot" viewBox="0 0 82 43" fill="none">
        <path d="M0 43C28 32 58 18 82 0V43H0Z" fill="#A8282D" opacity="0.75"/>
        <path d="M36 43C54 34 69 24 82 14V22C69 31 55 38 42 43H36Z" fill="#F4CF58" opacity="0.9"/>
    </svg>

    <div class="sidebar-inner">
        {{-- Brand Logo Simpul --}}
        <div class="sidebar-brand">
            <img src="{{ asset('images/simpul-logo.png') }}" alt="Logo Simpul" style="max-width: 150px; max-height: 48px; width: auto; height: auto; object-fit: contain;">
        </div>

        {{-- Environment Pill --}}
        <div class="env-pill">
            <div style="display:flex; align-items:center; gap:9px;">
                <span class="env-dot" id="sidebarEnvDot"></span>
                <span id="sidebarEnvText">{{ request()->is('pusat*', 'pantau-pusat*') ? 'Lingkungan Pusat' : 'Lingkungan Cabang' }}</span>
            </div>
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#FFF8F0" stroke-width="2" style="opacity:0.85;"><polyline points="6 9 12 15 18 9"/></svg>
        </div>

        @if(request()->is('pusat*', 'pantau-pusat*'))
            {{-- MENU PUSAT --}}
            <div id="sidebarPusatNav">
                <div class="nav-section-label"><span>MENU PUSAT</span></div>
                <nav class="nav-list">
                    <a href="{{ url('/pusat') }}" class="nav-item active" style="text-decoration:none;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 22 12 12 22 2 12 12 2"/><circle cx="12" cy="12" r="2.5"/></svg>
                        <span>Pantau Cabang</span>
                    </a>
                    <a href="{{ url('/') }}" class="nav-item" style="text-decoration:none;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                        <span>Aplikasi Cabang</span>
                    </a>
                </nav>
            </div>
        @else
            {{-- MENU CABANG --}}
            <div id="sidebarBranchNav">
                <div class="nav-section-label"><span>MENU UTAMA</span></div>
                <nav class="nav-list">
                    <a href="{{ url('/') }}" class="nav-item {{ request()->is('/', 'dashboard') ? 'active' : '' }}" style="text-decoration:none;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ url('/master') }}" class="nav-item {{ request()->is('master*', 'produk-promo-pelanggan*') ? 'active' : '' }}" style="text-decoration:none;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/><line x1="9" y1="4" x2="9" y2="20"/></svg>
                        <span>Produk, Promo &amp;<br>Pelanggan</span>
                    </a>
                    <a href="{{ url('/stok') }}" class="nav-item {{ request()->is('stok*', 'stok-gudang*') ? 'active' : '' }}" style="text-decoration:none;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
                        <span>Stok &amp; Gudang</span>
                    </a>
                    <a href="{{ url('/penjualan') }}" class="nav-item {{ request()->is('penjualan*', 'penjualan-faktur*') ? 'active' : '' }}" style="text-decoration:none;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="13" y2="17"/></svg>
                        <span>Penjualan &amp; Faktur</span>
                    </a>
                </nav>

                <div class="nav-section-label"><span>KEUANGAN &amp; INTEGRASI</span><span class="nav-section-line"></span></div>
                <nav class="nav-list">
                    <a href="{{ url('/keuangan') }}" class="nav-item {{ request()->is('keuangan*', 'kas-laporan*') ? 'active' : '' }}" style="text-decoration:none;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                        <span>Buku Kas &amp; Laporan</span>
                    </a>
                    <a href="{{ url('/integrasi') }}" class="nav-item {{ request()->is('integrasi*', 'integrasi-pusat*') ? 'active' : '' }}" style="text-decoration:none;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 22 12 12 22 2 12 12 2"/><circle cx="12" cy="12" r="2.5"/></svg>
                        <span>Integrasi Pusat</span>
                    </a>
                </nav>
            </div>
        @endif
    </div>

    <div class="sidebar-inner">
        <div id="sidebarHelpCard" class="help-card">
            <svg viewBox="0 0 96 121" fill="none" style="position:absolute; right:0; bottom:0; width:80px; height:100px; pointer-events:none;">
                <path d="M96 10C55 32 30 74 20 121H96V10Z" fill="#AD3236" opacity="0.55"/>
                <path d="M96 72C78 88 64 104 52 121H68C77 108 86 96 96 86V72Z" fill="#E6AA47" opacity="0.88"/>
            </svg>
            <div class="help-badge">?</div>
            <div style="position:relative; z-index:1; font-size: 11.5px; font-weight: 700; color: #FFF8F0; margin-bottom: 4px;">Butuh bantuan?</div>
            <div style="position:relative; z-index:1; font-size: 10.5px; color: #F0DCDC; line-height: 1.45; margin-bottom: 9px;">
                Hubungi administrator sistem jika mengalami kendala.
            </div>
            <div style="position:relative; z-index:1; display:flex; align-items:center; justify-content:space-between; gap:6px; flex-wrap:wrap;">
                <button type="button" onclick="openHelpModal()" style="font-size: 10.5px; color: #F0B84C; font-weight: 600;">
                    Pusat bantuan &#8599;
                </button>
                <a href="{{ url('/pusat') }}" style="font-size: 10px; color: #F0DCDC; text-decoration: underline;" title="Buka Simulasi Portal Pusat (Admin Pusat)">
                    Portal Pusat &rarr;
                </a>
            </div>
        </div>

        <div class="sidebar-user">
            <div style="display: flex; align-items: center; gap: 10px; min-width: 0;">
                <div class="avatar-circle" id="sidebarAvatar">{{ $userInitials ?? 'JA' }}</div>
                <div style="min-width: 0;">
                    <div id="sidebarUserName" style="font-size: 12px; font-weight: 700; color: #FFF8F0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $userName ?? 'Jeca Admin' }}</div>
                    <div id="sidebarUserRole" style="font-size: 10.5px; color: #F0DCDC; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $userRole ?? 'Admin Cabang' }}</div>
                </div>
            </div>
            <button type="button" onclick="toggleUserMenu()" title="Menu Akun & Role" style="color: #FFF8F0; padding: 6px; border-radius: 6px;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><circle cx="5" cy="12" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="19" cy="12" r="2"/></svg>
            </button>

            <div id="sidebarUserMenu" class="hidden" style="position: absolute; left: 0; right: 0; bottom: 52px; background: #681014; border: 1px solid rgba(255,248,240,0.22); border-radius: 10px; padding: 6px; box-shadow: 0 12px 32px rgba(0,0,0,0.4); z-index: 70;">
                <div style="font-size: 9.5px; font-weight: 700; color: #F5D96A; padding: 4px 8px; text-transform: uppercase; letter-spacing: 0.05em;">Simulasi Peran (RBAC)</div>
                <button type="button" class="dropdown-item" style="color:#FFF8F0;" onclick="switchRole('admin_cabang')"><span>Admin Cabang</span><span style="font-size:10px;color:#F0DCDC;">test.admin</span></button>
                <button type="button" class="dropdown-item" style="color:#FFF8F0;" onclick="switchRole('sales_cabang')"><span>Sales Cabang</span><span style="font-size:10px;color:#F0DCDC;">test.sales</span></button>
                <button type="button" class="dropdown-item" style="color:#FFF8F0;" onclick="switchRole('gudang_cabang')"><span>Petugas Gudang</span><span style="font-size:10px;color:#F0DCDC;">test.gudang</span></button>
                <button type="button" class="dropdown-item" style="color:#FFF8F0;" onclick="switchRole('manajer_cabang')"><span>Manajer Cabang</span><span style="font-size:10px;color:#F0DCDC;">test.manajer</span></button>
                <a href="{{ url('/pusat') }}" class="dropdown-item" style="color:#FFF8F0; text-decoration:none;"><span>Admin Pusat</span><span style="font-size:10px;color:#F0DCDC;">test.pusat</span></a>
                <div style="height: 1px; background: rgba(255,248,240,0.16); margin: 4px 0;"></div>
                <a href="{{ url('/login') }}" class="dropdown-item" style="color:#FFE06B; font-weight: 600; text-decoration:none;">
                    <span>Keluar dari akun</span>
                    <span>&#9099;</span>
                </a>
            </div>
        </div>
    </div>
</aside>