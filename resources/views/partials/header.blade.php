{{-- Top Header Bar (56px, breadcrumb, cabang switcher, profil) --}}
<header class="topbar">
    <div style="display: flex; align-items: center; gap: 12px; min-width: 0;">
        <button type="button" class="mobile-menu-btn" onclick="toggleMobileSidebar()" aria-label="Buka menu">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
        <div style="display: flex; align-items: center; gap: 8px; font-size: 12.5px; min-width: 0;">
            <span id="headerBreadcrumbRoot" style="color: #71717A;">JACO</span>
            <span style="color: #D4D4D8; font-weight: 700;">/</span>
            <span id="headerBreadcrumbPage" style="color: #18181B; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Dashboard</span>
        </div>
    </div>

    <div style="display: flex; align-items: center; gap: 18px;">
        {{-- Cabang Dropdown Switcher (FigCraft 9927) --}}
        <div id="headerCabangWrap" class="dropdown-wrap">
            <button type="button" id="headerCabangBtn" onclick="toggleCabangMenu()"
                style="height: 32px; background: #FFFFFF; border: 1px solid #E4E4E7; border-radius: 8px; padding: 0 12px; display: inline-flex; align-items: center; gap: 8px; font-size: 11.5px; font-weight: 500; color: #27272A;">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#52525B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M12 2v3m0 14v3M2 12h3m14 0h3"/></svg>
                <span id="headerCabangLabel">Cabang Jambi</span>
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#71717A" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div id="headerCabangMenu" class="dropdown-menu hidden">
                <button type="button" class="dropdown-item active-item" onclick="selectCabang(1, 'Cabang Jambi')">Cabang Jambi</button>
                <button type="button" class="dropdown-item" onclick="selectCabang(4, 'Cabang Palembang')">Cabang Palembang</button>
                <button type="button" class="dropdown-item" onclick="selectCabang(10, 'Cabang Pekanbaru')">Cabang Pekanbaru</button>
                <button type="button" class="dropdown-item" onclick="selectCabang(13, 'Cabang Medan')">Cabang Medan</button>
                <button type="button" class="dropdown-item" onclick="selectCabang(25, 'Cabang Jakarta')">Cabang Jakarta</button>
                <button type="button" class="dropdown-item" onclick="selectCabang(28, 'Cabang Bandung')">Cabang Bandung</button>
            </div>
        </div>

        {{-- Profile Pill --}}
        <div style="display: flex; align-items: center; gap: 10px; cursor: pointer;" onclick="toggleUserMenu()">
            <div class="avatar-circle" id="headerAvatar">JA</div>
            <div style="line-height: 1.25;">
                <div id="headerUserName" style="font-size: 11.5px; font-weight: 700; color: #18181B;">Jeca Admin</div>
                <div id="headerUserRole" style="font-size: 10.5px; color: #71717A;">Admin Cabang</div>
            </div>
        </div>
    </div>
</header>
