// =========================================================================
// STATE APLIKASI JACO BRANCH OPERATIONS (Frontend Prototype sesuai FigCraft)
// =========================================================================
const ROLES = {
    admin_cabang:   { key: 'admin_cabang',   name: 'Jeca Admin',     label: 'Admin Cabang',   initials: 'JA', username: 'admin.cabang' },
    sales_cabang:   { key: 'sales_cabang',   name: 'Sari Wulandari', label: 'Sales Cabang',   initials: 'SW', username: 'test.sales' },
    gudang_cabang:  { key: 'gudang_cabang',  name: 'Joko Pratama',   label: 'Petugas Gudang', initials: 'JP', username: 'test.gudang' },
    manajer_cabang: { key: 'manajer_cabang', name: 'Andi Manajer',   label: 'Manajer Cabang', initials: 'AM', username: 'test.manajer' },
    admin_pusat:    { key: 'admin_pusat',    name: 'Admin Pusat',    label: 'Kantor Pusat',   initials: 'AP', username: 'test.pusat' },
};

const state = {
    authenticated: false,
    currentPage: 'login',
    role: ROLES.admin_cabang,
    cabangId: 1,
    cabangName: 'Cabang Jambi',
    masterTab: 'katalog',
    stokTab: 'saldo',
    penjualanTab: 'buat',
    kasTab: 'buku',
    laporanSub: 'penjualan',
    pusatOnline: true,
    retryQueue: [],
    appliedPromo: null,
    cart: [],

    cabangs: [
        { id: 1,  nama: 'Showroom Jambi Kota',         jenis: 'Showroom', alamat: 'Jl. Sultan Thaha No. 15, Kota Jambi', kota: 'Cabang Jambi' },
        { id: 2,  nama: 'Showroom Jambi Mayang',       jenis: 'Showroom', alamat: 'Jl. Orang Kayo Hitam No. 22, Kota Jambi', kota: 'Cabang Jambi' },
        { id: 3,  nama: 'Showroom Jambi Simpang Rimbo',jenis: 'Showroom', alamat: 'Jl. Lingkar Barat No. 5, Kota Jambi', kota: 'Cabang Jambi' },
        { id: 4,  nama: 'Kantor Cabang Jambi',         jenis: 'Kantor',   alamat: 'Jl. Prof. Dr. Sri Soedewi No. 9, Kota Jambi', kota: 'Cabang Jambi' },
        { id: 5,  nama: 'Gudang Cabang Jambi',         jenis: 'Gudang',   alamat: 'Jl. Lingkar Selatan No. 40, Kota Jambi', kota: 'Cabang Jambi' },
        { id: 6,  nama: 'Showroom Palembang',          jenis: 'Showroom', alamat: 'Jl. Jend. Sudirman No. 88, Palembang', kota: 'Cabang Palembang' },
        { id: 10, nama: 'Showroom Pekanbaru',          jenis: 'Showroom', alamat: 'Jl. Tuanku Tambusai No. 19, Pekanbaru', kota: 'Cabang Pekanbaru' },
        { id: 13, nama: 'Showroom Medan',              jenis: 'Showroom', alamat: 'Jl. Gatot Subroto No. 22, Medan', kota: 'Cabang Medan' },
        { id: 25, nama: 'Showroom Jakarta',            jenis: 'Showroom', alamat: 'Jl. Fatmawati Raya No. 34, Jakarta', kota: 'Cabang Jakarta' },
        { id: 28, nama: 'Showroom Bandung',            jenis: 'Showroom', alamat: 'Jl. Soekarno-Hatta No. 37, Bandung', kota: 'Cabang Bandung' },
    ],

    produks: [
        { id: 1, kode: 'PRD-001', nama: 'Kursi Pijat Relaksasi',   kategori: 'Terapi',       harga: 8500000, garansi: 24 },
        { id: 2, kode: 'PRD-002', nama: 'Treadmill Elektrik Lipat',  kategori: 'Kebugaran',    harga: 4200000, garansi: 12 },
        { id: 3, kode: 'PRD-003', nama: 'Sepeda Statis Magnetik',    kategori: 'Kebugaran',    harga: 1950000, garansi: 12 },
        { id: 4, kode: 'PRD-004', nama: 'Alat Terapi Infrared',      kategori: 'Terapi',       harga: 1250000, garansi: 12 },
        { id: 5, kode: 'PRD-005', nama: 'Tensimeter Digital',        kategori: 'Kesehatan',    harga: 450000,  garansi: 12 },
        { id: 6, kode: 'PRD-006', nama: 'Air Purifier Rumah',        kategori: 'Rumah Tangga', harga: 2300000, garansi: 24 },
        { id: 7, kode: 'PRD-007', nama: 'Matras Kesehatan Magnetik', kategori: 'Terapi',       harga: 5800000, garansi: 24 },
    ],

    promos: [
        { kode: 'HEMAT10',   deskripsi: 'Diskon 10% semua produk',                  jenis: 'persen',  nilai: 10,     periode: '1 Nov 2026 – 30 Nov 2026',  sisa: '10 hari lagi', status: 'Aktif' },
        { kode: 'NOV250',    deskripsi: 'Potongan Rp 250.000 min. belanja Rp 1,5 jt',jenis: 'nominal', nilai: 250000, periode: '1 Nov 2026 – 30 Nov 2026',  sisa: '10 hari lagi', status: 'Aktif' },
        { kode: 'PIJAT15',   deskripsi: 'Diskon 15% kursi pijat & matras terapi',   jenis: 'persen',  nilai: 15,     periode: '10 Nov 2026 – 10 Des 2026', sisa: '20 hari lagi', status: 'Aktif' },
        { kode: 'PRM092026', deskripsi: 'Promo Gajian Nasional (Periode 1)',        jenis: 'persen',  nilai: 9,      periode: '1 Nov 2026 – 31 Des 2026',  sisa: '41 hari lagi', status: 'Aktif' },
    ],

    pelanggans: [
        { id: 1, nama: 'Budi Santoso',    alamat: 'Jl. Kenanga No. 12, Kota Jambi',            hp: '0812-7000-1101' },
        { id: 2, nama: 'Siti Rahmawati',  alamat: 'Perum Villa Indah Blok B5, Kota Jambi',     hp: '0813-7000-2202' },
        { id: 3, nama: 'Hendra Gunawan',  alamat: 'Jl. Gajah Mada No. 8, Kota Jambi',          hp: '0821-7000-3303' },
        { id: 4, nama: 'Dewi Lestari',    alamat: 'Jl. Veteran No. 30, Kota Jambi',            hp: '0852-7000-4404' },
        { id: 5, nama: 'Agus Salim',      alamat: 'Jl. Sultan Thaha No. 21, Kota Jambi',       hp: '0857-7000-5505' },
        { id: 6, nama: 'Maya Putri',      alamat: 'Jl. Orang Kayo Hitam No. 4, Kota Jambi',    hp: '0878-7000-6606' },
        { id: 7, nama: 'Toko Maju',       alamat: 'Jl. Jend. Sudirman No. 44, Kota Jambi',     hp: '0811-7000-7707' },
        { id: 8, nama: 'CV Sejahtera',    alamat: 'Jl. Gatot Subroto No. 19, Kota Jambi',      hp: '0812-7000-8808' },
    ],

    stoks: [
        { produkId: 1, kode: 'PRD-001', nama: 'Kursi Pijat Relaksasi',   stok: 6,  min: 3, updated: '19 Nov 2026' },
        { produkId: 2, kode: 'PRD-002', nama: 'Treadmill Elektrik Lipat',  stok: 4,  min: 4, updated: '20 Nov 2026' },
        { produkId: 3, kode: 'PRD-003', nama: 'Sepeda Statis Magnetik',    stok: 9,  min: 3, updated: '20 Nov 2026' },
        { produkId: 4, kode: 'PRD-004', nama: 'Alat Terapi Infrared',      stok: 20, min: 5, updated: '19 Nov 2026' },
        { produkId: 5, kode: 'PRD-005', nama: 'Tensimeter Digital',        stok: 30, min: 4, updated: '19 Nov 2026' },
        { produkId: 6, kode: 'PRD-006', nama: 'Air Purifier Rumah',        stok: 0,  min: 3, updated: '20 Nov 2026' },
        { produkId: 7, kode: 'PRD-007', nama: 'Matras Kesehatan Magnetik', stok: 8,  min: 3, updated: '19 Nov 2026' },
    ],

    antarcabangStok: {
        1: [ { id: 1, cabang: 'Cabang Jambi', stok: 6, self: true }, { id: 2, cabang: 'Cabang Palembang', stok: 2 }, { id: 3, cabang: 'Cabang Pekanbaru', stok: 3 }, { id: 4, cabang: 'Cabang Jakarta', stok: 10 }, { id: 5, cabang: 'Cabang Bandung', stok: 4 } ],
        2: [ { id: 1, cabang: 'Cabang Jambi', stok: 4, self: true }, { id: 2, cabang: 'Cabang Palembang', stok: 6 }, { id: 3, cabang: 'Cabang Pekanbaru', stok: 2 }, { id: 4, cabang: 'Cabang Jakarta', stok: 12 }, { id: 5, cabang: 'Cabang Bandung', stok: 5 } ],
        3: [ { id: 1, cabang: 'Cabang Jambi', stok: 9, self: true }, { id: 2, cabang: 'Cabang Palembang', stok: 5 }, { id: 3, cabang: 'Cabang Pekanbaru', stok: 0 }, { id: 4, cabang: 'Cabang Jakarta', stok: 8 },  { id: 5, cabang: 'Cabang Bandung', stok: 6 } ],
        6: [ { id: 1, cabang: 'Cabang Jambi', stok: 0, self: true }, { id: 2, cabang: 'Cabang Palembang', stok: 4 }, { id: 3, cabang: 'Cabang Pekanbaru', stok: 7 }, { id: 4, cabang: 'Cabang Jakarta', stok: 14 }, { id: 5, cabang: 'Cabang Bandung', stok: 9 } ],
    },

    kirimans: [
        { noDok: 'KRM-0261', produkId: 7, kode: 'PRD-007', nama: 'Matras Kesehatan Magnetik', jumlah: 6,  tgl: '20 Nov 2026', status: 'Menunggu konfirmasi' },
        { noDok: 'KRM-0262', produkId: 6, kode: 'PRD-006', nama: 'Air Purifier Rumah',        jumlah: 5,  tgl: '20 Nov 2026', status: 'Menunggu konfirmasi' },
        { noDok: 'KRM-0263', produkId: 1, kode: 'PRD-001', nama: 'Kursi Pijat Relaksasi',     jumlah: 2,  tgl: '20 Nov 2026', status: 'Menunggu konfirmasi' },
        { noDok: 'KRM-0258', produkId: 5, kode: 'PRD-005', nama: 'Tensimeter Digital',        jumlah: 10, tgl: '19 Nov 2026', status: 'Diterima' },
    ],

    mutasis: [
        { waktu: '20 Nov 2026 10:20', jenis: 'Masuk',  produk: 'Tensimeter Digital',        jumlah: '+10', sumber: 'KRM-0258',      oleh: 'Joko Pratama' },
        { waktu: '20 Nov 2026 09:45', jenis: 'Keluar', produk: 'Sepeda Statis Magnetik',    jumlah: '-1',  sumber: 'INV-2026-0017', oleh: 'Sari Wulandari' },
        { waktu: '20 Nov 2026 09:45', jenis: 'Keluar', produk: 'Treadmill Elektrik Lipat',  jumlah: '-1',  sumber: 'INV-2026-0017', oleh: 'Sari Wulandari' },
        { waktu: '19 Nov 2026 15:10', jenis: 'Keluar', produk: 'Alat Terapi Infrared',      jumlah: '-1',  sumber: 'INV-2026-0016', oleh: 'Sari Wulandari' },
        { waktu: '19 Nov 2026 11:30', jenis: 'Masuk',  produk: 'Matras Kesehatan Magnetik', jumlah: '+12', sumber: 'KRM-0250',      oleh: 'Joko Pratama' },
    ],

    fakturs: [
        {
            no: 'INV-2026-0018', cabang: 'Cabang Jambi', pelanggan: 'Hendra Gunawan', tanggal: '20 Nov 2026',
            total: 900000, dibayar: 0, status: 'Belum dibayar', cekPusat: '—',
            po: 'PO-2026-0018', items: [{ nama: 'Tensimeter Digital', qty: 2, harga: 450000 }], riwayatBayar: []
        },
        {
            no: 'INV-2026-0017', cabang: 'Cabang Jambi', pelanggan: 'Siti Rahmawati', tanggal: '20 Nov 2026',
            total: 6150000, dibayar: 6150000, status: 'Lunas', cekPusat: 'Belum dicek pusat',
            po: 'PO-2026-0017', items: [{ nama: 'Treadmill Elektrik Lipat', qty: 1, harga: 4200000 }, { nama: 'Sepeda Statis Magnetik', qty: 1, harga: 1950000 }],
            riwayatBayar: [{ tgl: '20 Nov 2026', metode: 'Transfer', jumlah: 6150000, ref: 'TRF-20261120-01' }]
        },
        {
            no: 'INV-2026-0016', cabang: 'Cabang Jambi', pelanggan: 'Budi Santoso', tanggal: '19 Nov 2026',
            total: 1250000, dibayar: 1250000, status: 'Lunas', cekPusat: 'Sudah dicek pusat',
            po: 'PO-2026-0016', items: [{ nama: 'Alat Terapi Infrared', qty: 1, harga: 1250000 }],
            riwayatBayar: [{ tgl: '19 Nov 2026', metode: 'Tunai', jumlah: 1250000, ref: 'TUNAI-SHOWROOM' }]
        },
    ],

    recentDashTxs: [
        { no: 'INV-2026-0018', pelanggan: 'Toko Maju',    tanggal: '20 Nov 2026', total: 2500000, status: 'Lunas' },
        { no: 'INV-2026-0017', pelanggan: 'CV Sejahtera', tanggal: '20 Nov 2026', total: 1750000, status: 'Menunggu verifikasi' },
    ],

    activities: [
        { icon: '✓', bg: '#ECFDF5', color: '#15976A', title: 'Transaksi penjualan berhasil', sub: 'Faktur INV-2026-0018 · 10:42', val: '+ Rp 2.500.000', valColor: '#334155' },
        { icon: '↓', bg: '#EFF6FF', color: '#2563EB', title: 'Penerimaan stok dari pusat',   sub: 'Kiriman KRM-0261 · 09:30',     val: '+ 120 item',     valColor: '#334155' },
        { icon: '↗', bg: '#FFF7ED', color: '#D97706', title: 'Laporan harian dikirim',       sub: 'Integrasi pusat · 08:15',      val: 'Berhasil',       valColor: '#15976A' },
        { icon: '+', bg: '#FEF3C7', color: '#B45309', title: 'Pelanggan baru ditambahkan',   sub: 'Toko Maju · Kemarin',          val: 'Data baru',      valColor: '#334155' },
    ],

    kasList: [
        { tanggal: '20 Nov 2026', kode: 'KAS-0005', ket: 'Setoran ke kantor pusat',           jenis: 'Setoran',    jumlah: -2000000 },
        { tanggal: '20 Nov 2026', kode: 'KAS-0004', ket: 'Pembelian perlengkapan operasional', jenis: 'Kas keluar', jumlah: -150000 },
        { tanggal: '20 Nov 2026', kode: 'KAS-0002', ket: 'Pembayaran faktur INV-2026-0017',   jenis: 'Kas masuk',  jumlah: 6150000 },
        { tanggal: '19 Nov 2026', kode: 'KAS-0003', ket: 'Biaya kebersihan showroom',         jenis: 'Kas keluar', jumlah: -85000 },
    ],

    laporanSentStatus: {
        penjualan: 'Belum dikirim',
        stok: 'Belum dikirim',
        kas_masuk: 'Belum dikirim',
        kas_keluar: 'Belum dikirim',
    },

    integrasiLogs: [
        { waktu: '10:15', endpoint: 'A4', ket: 'Sinkronisasi produk dari pusat', status: 200 },
        { waktu: '10:15', endpoint: 'A5', ket: 'Sinkronisasi promo dari pusat',  status: 200 },
    ],

    pusatLaporanCabangs: [
        { cabang: 'Cabang Jambi',     diterima: 0, total: 4 },
        { cabang: 'Cabang Palembang', diterima: 4, total: 4 },
        { cabang: 'Cabang Pekanbaru', diterima: 4, total: 4 },
    ],

    pusatExtraPayments: [
        { no: 'INV-PLG-0042', cabang: 'Cabang Palembang', jumlah: 4200000, status: 'Belum dicek' },
    ],
};

// =========================================================================
// HELPERS
// =========================================================================
function rp(num) {
    const abs = Math.abs(Math.round(num));
    return 'Rp ' + abs.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function showToast(msg) {
    const container = document.getElementById('toastContainer');
    const el = document.createElement('div');
    el.className = 'jaco-toast';
    el.textContent = msg;
    container.appendChild(el);
    setTimeout(() => {
        el.style.opacity = '0';
        el.style.transition = 'opacity 0.25s';
        setTimeout(() => el.remove(), 250);
    }, 3200);
}

function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
function closeModal(id) { document.getElementById(id).classList.add('hidden'); }
function openHelpModal() { openModal('modalBantuan'); }
function openLogoutModal() {
    document.getElementById('sidebarUserMenu').classList.add('hidden');
    openModal('modalLogout');
}

function toggleMobileSidebar() {
    document.getElementById('appSidebar').classList.toggle('open');
}

function toggleUserMenu() {
    document.getElementById('sidebarUserMenu').classList.toggle('hidden');
}

function toggleCabangMenu() {
    document.getElementById('headerCabangMenu').classList.toggle('hidden');
}

document.addEventListener('click', (e) => {
    if (!e.target.closest('#headerCabangWrap')) {
        document.getElementById('headerCabangMenu')?.classList.add('hidden');
    }
    if (!e.target.closest('.sidebar-user') && !e.target.closest('[onclick="toggleUserMenu()"]')) {
        document.getElementById('sidebarUserMenu')?.classList.add('hidden');
    }
});

// =========================================================================
// AUTH & ROLE SWITCHING
// =========================================================================
function togglePasswordVisibility() {
    const inp = document.getElementById('loginPassword');
    const btn = document.getElementById('togglePwdBtn');
    if (inp.type === 'password') { inp.type = 'text'; btn.textContent = 'Sembunyi'; }
    else { inp.type = 'password'; btn.textContent = 'Lihat'; }
}

function fillDemoAccount(username) {
    document.getElementById('loginUsername').value = username;
}

function resolveRoleFromUsername(u) {
    u = (u || '').toLowerCase();
    if (u.includes('sales')) return ROLES.sales_cabang;
    if (u.includes('gudang')) return ROLES.gudang_cabang;
    if (u.includes('manajer')) return ROLES.manajer_cabang;
    if (u.includes('pusat')) return ROLES.admin_pusat;
    return ROLES.admin_cabang;
}

function handleLoginSubmit(e) {
    e.preventDefault();
    const username = document.getElementById('loginUsername').value.trim();
    state.role = resolveRoleFromUsername(username);
    state.authenticated = true;
    applyRoleUI();
    document.getElementById('page-login').classList.add('hidden');
    document.getElementById('appShell').classList.remove('hidden');
    if (state.role.key === 'admin_pusat') {
        navigateTo('pantau-pusat');
    } else {
        navigateTo('dashboard');
    }
    showToast(`200 . Masuk sebagai ${state.role.name} (${state.role.label})`);
}

function handleSsoLogin() {
    const username = document.getElementById('loginUsername').value.trim();
    state.role = resolveRoleFromUsername(username);
    state.authenticated = true;
    applyRoleUI();
    document.getElementById('page-login').classList.add('hidden');
    document.getElementById('appShell').classList.remove('hidden');
    navigateTo(state.role.key === 'admin_pusat' ? 'pantau-pusat' : 'dashboard');
    showToast(`Keycloak SSO aktif · Role: ${state.role.key}`);
}

function switchRole(roleKey) {
    state.role = ROLES[roleKey] || ROLES.admin_cabang;
    document.getElementById('sidebarUserMenu').classList.add('hidden');
    applyRoleUI();
    if (roleKey === 'admin_pusat') {
        navigateTo('pantau-pusat');
    } else if (state.currentPage === 'pantau-pusat') {
        navigateTo('dashboard');
    } else {
        renderAll();
    }
    showToast(`Role aktif diubah ke ${state.role.label} (${state.role.username})`);
}

function applyRoleUI() {
    document.getElementById('sidebarAvatar').textContent = state.role.initials;
    document.getElementById('sidebarUserName').textContent = state.role.name;
    document.getElementById('sidebarUserRole').textContent = state.role.label;
    document.getElementById('headerAvatar').textContent = state.role.initials;
    document.getElementById('headerUserName').textContent = state.role.name;
    document.getElementById('headerUserRole').textContent = state.role.label;
    document.getElementById('dashWelcomeSub').textContent =
        `Selamat datang kembali, ${state.role.name.split(' ')[0]}. Berikut ringkasan operasional ${state.cabangName} hari ini.`;

    // RBAC UI Guards (sesuai P13/P14)
    const btnTambahPel = document.getElementById('btnTambahPelanggan');
    if (btnTambahPel) {
        btnTambahPel.style.display = (state.role.key === 'admin_cabang') ? 'inline-flex' : 'none';
    }
    const btnCatatKas = document.getElementById('btnCatatKas');
    if (btnCatatKas) {
        btnCatatKas.style.display = (state.role.key === 'admin_cabang') ? 'inline-flex' : 'none';
    }
    const btnKirim4 = document.getElementById('btnKirim4Laporan');
    if (btnKirim4) {
        btnKirim4.style.display = (state.role.key === 'admin_cabang') ? 'inline-flex' : 'none';
    }
}

function confirmLogout() {
    closeModal('modalLogout');
    state.authenticated = false;
    document.getElementById('appShell').classList.add('hidden');
    document.getElementById('page-login').classList.remove('hidden');
    showToast('Sesi berakhir. Silakan masuk kembali.');
}

// =========================================================================
// NAVIGATION & CABANG SWITCHER
// =========================================================================
const PAGE_META = {
    dashboard:     { root: 'JACO', page: 'Dashboard' },
    master:        { root: 'JACO', page: 'Produk, Promo & Pelanggan' },
    stok:          { root: 'JACO', page: 'Stok & Gudang' },
    penjualan:     { root: 'JACO', page: 'Penjualan & Faktur' },
    kas:           { root: 'JACO', page: 'Buku Kas & Laporan' },
    integrasi:     { root: 'JACO', page: 'Integrasi Pusat' },
    'pantau-pusat':{ root: 'Sistem Pusat Tiruan', page: 'Pantau Cabang' },
};

function navigateTo(pageId, subTab) {
    state.currentPage = pageId;
    document.getElementById('appSidebar').classList.remove('open');

    // Hide all page sections inside main
    ['dashboard', 'master', 'stok', 'penjualan', 'kas', 'integrasi', 'pantau-pusat'].forEach(id => {
        document.getElementById('page-' + id).classList.toggle('hidden', id !== pageId);
    });

    // Sidebar Branch vs Pusat Mode (FigCraft 5285 vs 9674)
    const isPusat = pageId === 'pantau-pusat';
    document.getElementById('sidebarBranchNav').classList.toggle('hidden', isPusat);
    document.getElementById('sidebarPusatNav').classList.toggle('hidden', !isPusat);
    document.getElementById('sidebarHelpCard').classList.toggle('hidden', isPusat);
    document.getElementById('headerCabangWrap').classList.toggle('hidden', isPusat);
    const brandSub = document.getElementById('sidebarBrandSub');
    if (brandSub) brandSub.textContent = isPusat ? 'Sistem Pusat · Simulasi' : 'Branch Operations';
    document.getElementById('sidebarEnvText').textContent = isPusat ? 'Simulasi sistem eksternal' : 'Lingkungan Cabang';

    // Active Nav Highlight
    document.querySelectorAll('.nav-item[data-nav]').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.nav === pageId);
    });

    // Header Breadcrumb
    const meta = PAGE_META[pageId] || PAGE_META.dashboard;
    document.getElementById('headerBreadcrumbRoot').textContent = meta.root;
    document.getElementById('headerBreadcrumbPage').textContent = meta.page;

    if (subTab) {
        if (pageId === 'master') switchMasterTab(subTab);
        if (pageId === 'stok') switchStokTab(subTab);
        if (pageId === 'penjualan') switchPenjualanTab(subTab);
        if (pageId === 'kas') switchKasTab(subTab);
    }
    renderAll();
}

function exitPusatToCabang() {
    if (state.role.key === 'admin_pusat') {
        state.role = ROLES.admin_cabang;
        applyRoleUI();
    }
    navigateTo('dashboard');
}

function selectCabang(id, nama) {
    state.cabangId = id;
    state.cabangName = nama;
    document.getElementById('headerCabangLabel').textContent = nama;
    document.getElementById('fakturCabangInput').value = nama;
    document.getElementById('ringkasanSub').textContent = `Faktur baru · ${nama}`;
    document.getElementById('kasCabangSub').textContent = `Kas masuk, kas keluar, dan setoran ${nama}.`;
    document.getElementById('dashWelcomeSub').textContent =
        `Selamat datang kembali, ${state.role.name.split(' ')[0]}. Berikut ringkasan operasional ${nama} hari ini.`;

    document.querySelectorAll('#headerCabangMenu .dropdown-item').forEach(btn => {
        btn.classList.toggle('active-item', btn.textContent.trim() === nama);
    });
    document.getElementById('headerCabangMenu').classList.add('hidden');
    renderAll();
    showToast(`Konteks cabang aktif: ${nama}`);
}

// =========================================================================
// TAB SWITCHERS
// =========================================================================
function switchMasterTab(tab) {
    state.masterTab = tab;
    document.querySelectorAll('[data-master-tab]').forEach(b => b.classList.toggle('active', b.dataset.masterTab === tab));
    ['katalog', 'promo', 'pelanggan', 'cabang'].forEach(t => {
        document.getElementById('master-tab-' + t).classList.toggle('hidden', t !== tab);
    });
}

function switchStokTab(tab) {
    state.stokTab = tab;
    document.querySelectorAll('[data-stok-tab]').forEach(b => b.classList.toggle('active', b.dataset.stokTab === tab));
    ['saldo', 'antarcabang', 'kiriman', 'mutasi'].forEach(t => {
        document.getElementById('stok-tab-' + t).classList.toggle('hidden', t !== tab);
    });
}

function switchPenjualanTab(tab) {
    state.penjualanTab = tab;
    document.querySelectorAll('[data-penjualan-tab]').forEach(b => b.classList.toggle('active', b.dataset.penjualanTab === tab));
    ['buat', 'faktur'].forEach(t => {
        document.getElementById('penjualan-tab-' + t).classList.toggle('hidden', t !== tab);
    });
}

function switchKasTab(tab) {
    state.kasTab = tab;
    document.querySelectorAll('[data-kas-tab]').forEach(b => b.classList.toggle('active', b.dataset.kasTab === tab));
    ['buku', 'laporan', 'kirim'].forEach(t => {
        document.getElementById('kas-tab-' + t).classList.toggle('hidden', t !== tab);
    });
}

function switchLaporanSub(sub) {
    state.laporanSub = sub;
    document.querySelectorAll('[data-lap-sub]').forEach(b => b.classList.toggle('active', b.dataset.lapSub === sub));
    renderLaporanSub();
}

// =========================================================================
// RENDERERS
// =========================================================================
function renderAll() {
    renderDashboard();
    renderProdukTable();
    renderPromoTable();
    renderPelangganTable();
    renderCabangTable();
    renderStokTable();
    renderStokAntarcabangSelect();
    renderStokAntarcabangTable();
    renderKirimanTable();
    renderMutasiTable();
    renderFakturSelects();
    renderCart();
    renderFakturTable();
    renderKasSummaryAndTable();
    renderLaporanSub();
    renderKirimPusatTable();
    renderIntegrasiPage();
    renderPantauPusat();
}

function renderDashboard() {
    const totalStok = state.stoks.reduce((s, x) => s + x.stok, 0);
    document.getElementById('kpiStokTersedia').textContent = totalStok.toLocaleString('id-ID');

    document.getElementById('dashActivityList').innerHTML = state.activities.slice(0, 4).map(a => `
        <div style="display:flex; align-items:center; justify-content:space-between; gap:12px;">
            <div style="display:flex; align-items:center; gap:11px; min-width:0;">
                <div style="width:30px; height:30px; border-radius:8px; background:${a.bg}; color:${a.color}; font-weight:700; font-size:13px; display:inline-flex; align-items:center; justify-content:center; flex-shrink:0;">${a.icon}</div>
                <div style="min-width:0;">
                    <div style="font-size:12px; font-weight:600; color:#18181B; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${a.title}</div>
                    <div style="font-size:10.5px; color:#A1A1AA;">${a.sub}</div>
                </div>
            </div>
            <div style="font-size:11.5px; font-weight:700; color:${a.valColor}; white-space:nowrap;">${a.val}</div>
        </div>
    `).join('');

    document.getElementById('dashRecentTxBody').innerHTML = state.recentDashTxs.map(t => `
        <tr>
            <td><strong style="color:#2563EB;">${t.no}</strong></td>
            <td>${t.pelanggan}</td>
            <td style="color:#71717A;">${t.tanggal}</td>
            <td><strong>${rp(t.total)}</strong></td>
            <td><span class="badge ${t.status === 'Lunas' ? 'badge-green' : 'badge-amber'}">${t.status}</span></td>
            <td><button type="button" onclick="navigateTo('penjualan','faktur')" style="color:#71717A; font-weight:700;">&bull;&bull;&bull;</button></td>
        </tr>
    `).join('');
}

function renderDashboardChart() {
    const r = document.getElementById('dashChartRange').value;
    const line = document.getElementById('dashChartLine');
    const area = document.getElementById('dashChartArea');
    const total = document.getElementById('dashChartTotal');
    if (r === '14') {
        line.setAttribute('d', 'M 42,110 L 125,94 L 208,76 L 291,82 L 374,52 L 457,41 L 540,26');
        area.setAttribute('d', 'M 42,110 L 125,94 L 208,76 L 291,82 L 374,52 L 457,41 L 540,26 L 540,126 L 42,126 Z');
        total.textContent = 'Rp 128,6 jt';
    } else {
        line.setAttribute('d', 'M 42,102 L 125,84 L 208,92 L 291,64 L 374,73 L 457,49 L 540,36');
        area.setAttribute('d', 'M 42,102 L 125,84 L 208,92 L 291,64 L 374,73 L 457,49 L 540,36 L 540,126 L 42,126 Z');
        total.textContent = 'Rp 68,4 jt';
    }
}

function renderProdukTable() {
    const q = (document.getElementById('searchProduk')?.value || '').toLowerCase();
    const kat = document.getElementById('filterKategoriProduk')?.value || '';
    const list = state.produks.filter(p =>
        (!kat || p.kategori === kat) &&
        (p.kode.toLowerCase().includes(q) || p.nama.toLowerCase().includes(q))
    );
    document.getElementById('produkCountLabel').textContent = `${list.length} produk`;
    document.getElementById('produkFooterInfo').textContent = `Menampilkan 1–${list.length} dari ${state.produks.length} data`;
    document.getElementById('produkTableBody').innerHTML = list.map(p => `
        <tr>
            <td style="color:#2563EB; font-weight:600;">${p.kode}</td>
            <td><strong>${p.nama}</strong></td>
            <td style="color:#52525B;">${p.kategori}</td>
            <td><strong>${rp(p.harga)}</strong></td>
            <td style="color:#52525B;">${p.garansi} bulan</td>
        </tr>
    `).join('') || `<tr><td colspan="5" style="text-align:center; color:#71717A;">Produk tidak ditemukan.</td></tr>`;
}

function renderPromoTable() {
    const q = (document.getElementById('searchPromo')?.value || '').toLowerCase();
    const jenis = document.getElementById('filterJenisPromo')?.value || '';
    const list = state.promos.filter(p =>
        (!jenis || p.jenis === jenis) &&
        (p.kode.toLowerCase().includes(q) || p.deskripsi.toLowerCase().includes(q))
    );
    document.getElementById('promoCountLabel').textContent = `${list.length} promo aktif`;
    document.getElementById('promoTableBody').innerHTML = list.map(p => `
        <tr>
            <td style="color:#2563EB; font-weight:600;">${p.kode}</td>
            <td><strong>${p.deskripsi}</strong></td>
            <td><strong>${p.jenis === 'persen' ? p.nilai + '%' : rp(p.nilai)}</strong></td>
            <td style="color:#52525B;">${p.periode}</td>
            <td style="color:#52525B;">${p.sisa}</td>
            <td><span class="badge badge-green">${p.status}</span></td>
        </tr>
    `).join('') || `<tr><td colspan="6" style="text-align:center; color:#71717A;">Promo tidak ditemukan.</td></tr>`;
}

function renderPelangganTable() {
    const q = (document.getElementById('searchPelanggan')?.value || '').toLowerCase();
    const list = state.pelanggans.filter(p =>
        p.nama.toLowerCase().includes(q) || p.alamat.toLowerCase().includes(q) || p.hp.toLowerCase().includes(q)
    );
    document.getElementById('pelangganCountLabel').textContent = `${list.length} pelanggan`;
    document.getElementById('pelangganTableBody').innerHTML = list.map(p => `
        <tr>
            <td style="color:#52525B;">${p.id}</td>
            <td><strong>${p.nama}</strong></td>
            <td style="color:#52525B;">${p.alamat}</td>
            <td style="color:#52525B;">${p.hp}</td>
        </tr>
    `).join('') || `<tr><td colspan="4" style="text-align:center; color:#71717A;">Pelanggan tidak ditemukan.</td></tr>`;
}

function renderCabangTable() {
    const q = (document.getElementById('searchCabang')?.value || '').toLowerCase();
    const list = state.cabangs.filter(c =>
        c.nama.toLowerCase().includes(q) || c.alamat.toLowerCase().includes(q) || c.jenis.toLowerCase().includes(q)
    );
    document.getElementById('cabangCountLabel').textContent = `${list.length} lokasi`;
    document.getElementById('cabangTableBody').innerHTML = list.map(c => `
        <tr>
            <td style="color:#52525B;">${c.id}</td>
            <td><strong>${c.nama}</strong></td>
            <td style="color:#52525B;">${c.jenis}</td>
            <td style="color:#52525B;">${c.alamat}</td>
        </tr>
    `).join('');
}

function getStokStatus(s) {
    if (s.stok <= 0) return { label: 'Habis', cls: 'badge-red' };
    if (s.stok <= s.min) return { label: 'Stok minimum', cls: 'badge-amber' };
    return { label: 'Aman', cls: 'badge-green' };
}

function renderStokTable() {
    const q = (document.getElementById('searchStok')?.value || '').toLowerCase();
    const stFilter = document.getElementById('filterStokStatus')?.value || '';

    const totalUnit = state.stoks.reduce((sum, x) => sum + x.stok, 0);
    const minCount = state.stoks.filter(x => x.stok <= x.min).length;
    const waitCount = state.kirimans.filter(k => k.status === 'Menunggu konfirmasi').length;
    document.getElementById('stokKpiTotal').textContent = totalUnit;
    document.getElementById('stokKpiTotalProd').textContent = `${state.stoks.length} produk`;
    document.getElementById('stokKpiMin').textContent = minCount;
    document.getElementById('stokKpiKiriman').textContent = waitCount;

    const list = state.stoks.filter(s => {
        const st = getStokStatus(s).label;
        return (!stFilter || st === stFilter) &&
               (s.kode.toLowerCase().includes(q) || s.nama.toLowerCase().includes(q));
    });
    document.getElementById('stokCountLabel').textContent = `${list.length} produk`;
    document.getElementById('stokTableBody').innerHTML = list.map(s => {
        const badge = getStokStatus(s);
        return `
            <tr>
                <td style="color:#2563EB; font-weight:600;">${s.kode}</td>
                <td><strong>${s.nama}</strong></td>
                <td><strong>${s.stok}</strong></td>
                <td style="color:#52525B;">${s.min}</td>
                <td style="color:#52525B;">${s.updated}</td>
                <td><span class="badge ${badge.cls}">${badge.label}</span></td>
                <td><button type="button" class="btn btn-outline btn-sm" onclick="cekStokCabang(${s.produkId})">Cek Cabang</button></td>
            </tr>
        `;
    }).join('');
}

function cekStokCabang(produkId) {
    const sel = document.getElementById('selectStokAntarcabangProduk');
    if (sel) sel.value = String(produkId);
    switchStokTab('antarcabang');
    renderStokAntarcabangTable();
}

function renderStokAntarcabangSelect() {
    const sel = document.getElementById('selectStokAntarcabangProduk');
    if (!sel) return;
    const prev = sel.value || '1';
    sel.innerHTML = state.produks.map(p => `<option value="${p.id}">${p.kode} · ${p.nama}</option>`).join('');
    sel.value = prev;
}

function renderStokAntarcabangTable() {
    const prodId = Number(document.getElementById('selectStokAntarcabangProduk')?.value || 1);
    const prod = state.produks.find(p => p.id === prodId) || state.produks[0];
    const localStok = state.stoks.find(s => s.produkId === prodId)?.stok ?? 0;
    document.getElementById('antarcabangProdName').textContent = prod.nama;

    const rows = state.antarcabangStok[prodId] || [
        { id: 1, cabang: state.cabangName, stok: localStok, self: true },
        { id: 2, cabang: 'Cabang Palembang', stok: 5 },
        { id: 3, cabang: 'Cabang Pekanbaru', stok: 4 },
        { id: 4, cabang: 'Cabang Jakarta',   stok: 11 },
        { id: 5, cabang: 'Cabang Bandung',   stok: 6 },
    ];
    rows[0].stok = localStok;
    rows[0].cabang = state.cabangName;

    document.getElementById('antarcabangFooterInfo').textContent = `Menampilkan ${rows.length} cabang`;
    document.getElementById('antarcabangTableBody').innerHTML = rows.map(r => `
        <tr style="${r.self ? 'background:#FAFAFB;' : ''}">
            <td><strong>${r.cabang}</strong> ${r.self ? '<span style="color:#71717A; font-weight:400;">(cabang Anda)</span>' : ''}</td>
            <td style="color:#52525B;">${r.id}</td>
            <td><strong>${r.stok} unit</strong></td>
            <td><span class="badge ${r.stok > 0 ? 'badge-green' : 'badge-red'}">${r.stok > 0 ? 'Tersedia' : 'Habis'}</span></td>
        </tr>
    `).join('');
}

function renderKirimanTable() {
    const q = (document.getElementById('searchKiriman')?.value || '').toLowerCase();
    const st = document.getElementById('filterKirimanStatus')?.value || '';
    const list = state.kirimans.filter(k =>
        (!st || k.status === st) &&
        (k.noDok.toLowerCase().includes(q) || k.nama.toLowerCase().includes(q) || k.kode.toLowerCase().includes(q))
    );
    const wait = state.kirimans.filter(k => k.status === 'Menunggu konfirmasi').length;
    document.getElementById('kirimanWaitLabel').textContent = `${wait} menunggu`;

    document.getElementById('kirimanTableBody').innerHTML = list.map(k => `
        <tr>
            <td style="color:#2563EB; font-weight:600;">${k.noDok}</td>
            <td>
                <div><strong>${k.nama}</strong></div>
                <div style="font-size:11px; color:#71717A;">${k.kode}</div>
            </td>
            <td><strong>${k.jumlah} unit</strong></td>
            <td style="color:#52525B;">${k.tgl}</td>
            <td><span class="badge ${k.status === 'Diterima' ? 'badge-green' : 'badge-amber'}">${k.status}</span></td>
            <td>
                ${k.status === 'Menunggu konfirmasi'
                    ? `<button type="button" class="btn btn-success btn-sm" onclick="konfirmasiKiriman('${k.noDok}')">Konfirmasi Terima</button>`
                    : `<span style="color:#71717A;">&mdash;</span>`
                }
            </td>
        </tr>
    `).join('');
}

function konfirmasiKiriman(noDok) {
    if (state.role.key === 'sales_cabang') {
        showToast('403 Forbidden: Sales tidak berhak konfirmasi penerimaan gudang.');
        return;
    }
    const k = state.kirimans.find(x => x.noDok === noDok);
    if (!k || k.status === 'Diterima') return;
    k.status = 'Diterima';

    const st = state.stoks.find(x => x.produkId === k.produkId);
    if (st) {
        st.stok += k.jumlah;
        st.updated = '20 Nov 2026';
    }
    state.mutasis.unshift({
        waktu: '20 Nov 2026 ' + new Date().toTimeString().slice(0, 5),
        jenis: 'Masuk',
        produk: k.nama,
        jumlah: '+' + k.jumlah,
        sumber: k.noDok,
        oleh: state.role.name,
    });
    renderAll();
    showToast(`201 . ${k.noDok} dikonfirmasi: stok tercatat`);
}

function renderMutasiTable() {
    const q = (document.getElementById('searchMutasi')?.value || '').toLowerCase();
    const j = document.getElementById('filterMutasiJenis')?.value || '';
    const list = state.mutasis.filter(m =>
        (!j || m.jenis === j) &&
        (m.produk.toLowerCase().includes(q) || m.sumber.toLowerCase().includes(q))
    );
    document.getElementById('mutasiCountLabel').textContent = `${list.length} mutasi`;
    document.getElementById('mutasiFooterInfo').textContent = `Menampilkan 1–${list.length} dari ${list.length} data`;
    document.getElementById('mutasiTableBody').innerHTML = list.map(m => `
        <tr>
            <td style="color:#52525B;">${m.waktu}</td>
            <td><span class="badge ${m.jenis === 'Masuk' ? 'badge-green' : 'badge-amber'}">${m.jenis}</span></td>
            <td><strong>${m.produk}</strong></td>
            <td><strong>${m.jumlah}</strong></td>
            <td style="color:#52525B;">${m.sumber}</td>
            <td style="color:#52525B;">${m.oleh}</td>
        </tr>
    `).join('');
}

// =========================================================================
// PENJUALAN & FAKTUR
// =========================================================================
function renderFakturSelects() {
    const pelSel = document.getElementById('fakturPelangganSelect');
    if (pelSel) {
        const cur = pelSel.value;
        pelSel.innerHTML = `<option value="">Pilih Pelanggan</option>` +
            state.pelanggans.map(p => `<option value="${p.id}">${p.nama}</option>`).join('');
        if (cur) pelSel.value = cur;
    }

    const prodSel = document.getElementById('fakturAddProdukSelect');
    if (prodSel) {
        prodSel.innerHTML = `<option value="">+ Tambah produk...</option>` +
            state.produks.map(p => {
                const s = state.stoks.find(x => x.produkId === p.id)?.stok ?? 0;
                return `<option value="${p.id}">${p.kode} · ${p.nama} (Stok: ${s} · ${rp(p.harga)})</option>`;
            }).join('');
    }
}

function addProdukToCart(prodIdStr) {
    if (!prodIdStr) return;
    const prodId = Number(prodIdStr);
    const prod = state.produks.find(p => p.id === prodId);
    const stokItem = state.stoks.find(s => s.produkId === prodId);
    const available = stokItem ? stokItem.stok : 0;

    if (available <= 0) {
        showToast(`409 Conflict: Stok ${prod.nama} habis (0). Cek tab Stok Cabang Lain!`);
        document.getElementById('fakturAddProdukSelect').value = '';
        return;
    }

    const existing = state.cart.find(c => c.produkId === prodId);
    if (existing) {
        if (existing.qty + 1 > available) {
            showToast(`409 Conflict: Qty melebihi stok tersedia (${available}).`);
        } else {
            existing.qty += 1;
        }
    } else {
        state.cart.push({ produkId: prod.id, nama: prod.nama, stok: available, qty: 1, harga: prod.harga });
    }
    document.getElementById('fakturAddProdukSelect').value = '';
    renderCart();
}

function updateCartQty(prodId, delta) {
    const item = state.cart.find(c => c.produkId === prodId);
    if (!item) return;
    const next = item.qty + delta;
    if (next <= 0) {
        state.cart = state.cart.filter(c => c.produkId !== prodId);
    } else if (next > item.stok) {
        showToast(`409 Conflict: Stok ${item.nama} hanya tersisa ${item.stok} unit.`);
        return;
    } else {
        item.qty = next;
    }
    renderCart();
}

function applyPromoCode() {
    const code = (document.getElementById('fakturPromoInput').value || '').trim().toUpperCase();
    if (!code) {
        state.appliedPromo = null;
        renderCart();
        return;
    }
    const promo = state.promos.find(p => p.kode.toUpperCase() === code && p.status === 'Aktif');
    if (!promo) {
        showToast(`422: Kode promo "${code}" tidak ditemukan atau tidak aktif.`);
        return;
    }
    state.appliedPromo = promo;
    renderCart();
    showToast(`Promo ${promo.kode} diterapkan (${promo.deskripsi})`);
}

function renderCart() {
    const body = document.getElementById('fakturCartBody');
    if (!body) return;
    if (state.cart.length === 0) {
        body.innerHTML = `<tr><td colspan="6" style="color: #71717A; font-size: 12px; padding: 18px;">Belum ada produk. Pilih produk di atas.</td></tr>`;
    } else {
        body.innerHTML = state.cart.map(item => `
            <tr>
                <td><strong>${item.nama}</strong></td>
                <td style="color:#52525B;">${item.stok}</td>
                <td>
                    <div style="display:inline-flex; align-items:center; gap:6px;">
                        <button type="button" class="btn btn-outline btn-sm" style="width:24px; height:24px; padding:0;" onclick="updateCartQty(${item.produkId}, -1)">&minus;</button>
                        <strong style="min-width:18px; text-align:center;">${item.qty}</strong>
                        <button type="button" class="btn btn-outline btn-sm" style="width:24px; height:24px; padding:0;" onclick="updateCartQty(${item.produkId}, 1)">+</button>
                    </div>
                </td>
                <td>${rp(item.harga)}</td>
                <td><strong>${rp(item.harga * item.qty)}</strong></td>
                <td><button type="button" onclick="updateCartQty(${item.produkId}, -999)" style="color:#B91C1C; font-weight:700;">&times;</button></td>
            </tr>
        `).join('');
    }

    const totalQty = state.cart.reduce((s, c) => s + c.qty, 0);
    const subtotal = state.cart.reduce((s, c) => s + c.harga * c.qty, 0);
    let diskon = 0;
    if (state.appliedPromo && subtotal > 0) {
        diskon = state.appliedPromo.jenis === 'persen'
            ? Math.round(subtotal * (state.appliedPromo.nilai / 100))
            : Math.min(subtotal, state.appliedPromo.nilai);
    }
    const total = Math.max(0, subtotal - diskon);

    document.getElementById('ringkasanQty').textContent = `${totalQty} item`;
    document.getElementById('ringkasanSubtotal').textContent = rp(subtotal);
    document.getElementById('ringkasanDiskon').textContent = diskon > 0 ? '− ' + rp(diskon) : 'Rp 0';
    document.getElementById('ringkasanTotal').textContent = rp(total);
}

function resetFakturForm() {
    state.cart = [];
    state.appliedPromo = null;
    document.getElementById('fakturPelangganSelect').value = '';
    document.getElementById('fakturPromoInput').value = '';
    renderCart();
}

function submitFaktur() {
    const pelId = Number(document.getElementById('fakturPelangganSelect').value);
    if (!pelId) {
        showToast('Pilih pelanggan terlebih dahulu sebelum membuat faktur.');
        return;
    }
    if (state.cart.length === 0) {
        showToast('Tambahkan minimal 1 produk ke keranjang faktur.');
        return;
    }
    const pel = state.pelanggans.find(p => p.id === pelId);
    const subtotal = state.cart.reduce((s, c) => s + c.harga * c.qty, 0);
    let diskon = 0;
    if (state.appliedPromo) {
        diskon = state.appliedPromo.jenis === 'persen'
            ? Math.round(subtotal * (state.appliedPromo.nilai / 100))
            : Math.min(subtotal, state.appliedPromo.nilai);
    }
    const total = Math.max(0, subtotal - diskon);
    const nextNum = 19 + state.fakturs.length - 3;
    const noFaktur = `INV-2026-00${nextNum}`;
    const noPo = `PO-2026-00${nextNum}`;

    // Potong stok & catat mutasi keluar otomatis (B1, B5)
    state.cart.forEach(item => {
        const st = state.stoks.find(s => s.produkId === item.produkId);
        if (st) { st.stok = Math.max(0, st.stok - item.qty); st.updated = '20 Nov 2026'; }
        state.mutasis.unshift({
            waktu: '20 Nov 2026 ' + new Date().toTimeString().slice(0, 5),
            jenis: 'Keluar',
            produk: item.nama,
            jumlah: '-' + item.qty,
            sumber: noFaktur,
            oleh: state.role.name,
        });
    });

    state.fakturs.unshift({
        no: noFaktur,
        cabang: state.cabangName,
        pelanggan: pel.nama,
        tanggal: '20 Nov 2026',
        total,
        dibayar: 0,
        status: 'Belum dibayar',
        cekPusat: '—',
        po: noPo,
        items: state.cart.map(c => ({ nama: c.nama, qty: c.qty, harga: c.harga })),
        riwayatBayar: [],
    });

    state.recentDashTxs.unshift({ no: noFaktur, pelanggan: pel.nama, tanggal: '20 Nov 2026', total, status: 'Menunggu verifikasi' });
    state.activities.unshift({ icon: '✓', bg: '#ECFDF5', color: '#15976A', title: 'Faktur & PO otomatis dibuat', sub: `${noFaktur} · ${pel.nama}`, val: rp(total), valColor: '#18181B' });

    resetFakturForm();
    switchPenjualanTab('faktur');
    renderAll();
    showToast(`201 . ${noFaktur} & ${noPo} tersimpan; stok terpotong otomatis.`);
}

function renderFakturTable() {
    const q = (document.getElementById('searchFaktur')?.value || '').toLowerCase();
    const st = document.getElementById('filterFakturStatus')?.value || '';
    const list = state.fakturs.filter(f =>
        (!st || f.status === st) &&
        (f.no.toLowerCase().includes(q) || f.pelanggan.toLowerCase().includes(q))
    );
    document.getElementById('fakturCountLabel').textContent = `${list.length} faktur`;

    document.getElementById('fakturTableBody').innerHTML = list.map(f => {
        const stCls = f.status === 'Lunas' ? 'badge-green' : 'badge-amber';
        const cekHtml = f.cekPusat === 'Sudah dicek pusat'
            ? `<span class="badge badge-green">Sudah dicek pusat</span>`
            : (f.cekPusat === 'Belum dicek pusat' ? `<span class="badge badge-amber">Belum dicek pusat</span>` : `<span style="color:#71717A;">&mdash;</span>`);
        return `
            <tr>
                <td style="color:#2563EB; font-weight:600;">${f.no}</td>
                <td><strong>${f.pelanggan}</strong></td>
                <td style="color:#52525B;">${f.tanggal}</td>
                <td><strong>${rp(f.total)}</strong></td>
                <td style="color:#52525B;">${rp(f.dibayar)}</td>
                <td><span class="badge ${stCls}">${f.status}</span></td>
                <td>${cekHtml}</td>
                <td>
                    <div style="display:flex; gap:6px;">
                        ${f.status !== 'Lunas' ? `<button type="button" class="btn btn-success btn-sm" onclick="openBayarModal('${f.no}')">Bayar</button>` : ''}
                        <button type="button" class="btn btn-outline btn-sm" onclick="openDetailFaktur('${f.no}')">Detail</button>
                    </div>
                </td>
            </tr>
        `;
    }).join('');
}

function openBayarModal(noFaktur) {
    const f = state.fakturs.find(x => x.no === noFaktur);
    if (!f) return;
    const sisa = Math.max(0, f.total - f.dibayar);
    document.getElementById('bayarFakturNo').value = f.no;
    document.getElementById('bayarFakturSub').textContent = `${f.no} · Cicilan diperbolehkan; otomatis membentuk Kas Masuk (B3, B9).`;
    document.getElementById('bayarSisaLabel').textContent = rp(sisa);
    document.getElementById('bayarPelangganLabel').textContent = f.pelanggan;
    document.getElementById('bayarNominal').value = sisa;
    document.getElementById('bayarNominal').max = sisa;
    openModal('modalBayar');
}

function submitPembayaran(e) {
    e.preventDefault();
    const noFaktur = document.getElementById('bayarFakturNo').value;
    const metode = document.getElementById('bayarMetode').value;
    const nominal = Number(document.getElementById('bayarNominal').value);
    const bukti = document.getElementById('bayarBukti').value.trim() || 'BUKTI-SHOWROOM';

    const f = state.fakturs.find(x => x.no === noFaktur);
    if (!f || nominal <= 0) return;

    f.dibayar = Math.min(f.total, f.dibayar + nominal);
    f.status = f.dibayar >= f.total ? 'Lunas' : 'Cicilan';
    if (f.cekPusat === '—') f.cekPusat = 'Belum dicek pusat';
    f.riwayatBayar.push({ tgl: '20 Nov 2026', metode, jumlah: nominal, ref: bukti });

    // Otomatis bentuk Kas Masuk (B9)
    const nextKas = 'KAS-' + String(state.kasList.length + 10).padStart(4, '0');
    state.kasList.unshift({
        tanggal: '20 Nov 2026',
        kode: nextKas,
        ket: `Pembayaran faktur ${f.no} (${metode})`,
        jenis: 'Kas masuk',
        jumlah: nominal,
    });

    closeModal('modalBayar');
    renderAll();
    showToast(`201 . Pembayaran ${rp(nominal)} untuk ${f.no} tercatat & masuk Buku Kas.`);
}

function openDetailFaktur(noFaktur) {
    const f = state.fakturs.find(x => x.no === noFaktur);
    if (!f) return;
    document.getElementById('detailFakturTitle').textContent = `Detail ${f.no}`;
    document.getElementById('detailFakturMeta').textContent = `${f.pelanggan} · ${f.cabang} · Draf PO Pengantaran: ${f.po}`;
    document.getElementById('detailFakturBody').innerHTML = `
        <div style="display:grid; grid-template-columns: repeat(3, 1fr); gap:10px; margin-bottom:16px; background:#F8F9FA; border:1px solid #E4E4E7; border-radius:9px; padding:12px;">
            <div><div style="font-size:11px; color:#71717A;">Total Faktur</div><strong>${rp(f.total)}</strong></div>
            <div><div style="font-size:11px; color:#71717A;">Total Dibayar</div><strong>${rp(f.dibayar)}</strong></div>
            <div><div style="font-size:11px; color:#71717A;">Cek Pusat</div><strong>${f.cekPusat}</strong></div>
        </div>
        <div style="font-size:12px; font-weight:700; margin-bottom:8px;">Item Produk (DetailFaktur)</div>
        <table class="jaco-table" style="border:1px solid #F1F1F4; border-radius:8px; margin-bottom:16px;">
            <thead><tr><th>Produk</th><th>Qty</th><th>Harga Satuan</th><th>Subtotal</th></tr></thead>
            <tbody>
                ${f.items.map(it => `<tr><td>${it.nama}</td><td>${it.qty}</td><td>${rp(it.harga)}</td><td><strong>${rp(it.qty * it.harga)}</strong></td></tr>`).join('')}
            </tbody>
        </table>
        <div style="font-size:12px; font-weight:700; margin-bottom:8px;">Riwayat Pembayaran</div>
        ${f.riwayatBayar.length
            ? `<ul style="font-size:12px; color:#52525B; padding-left:16px;">${f.riwayatBayar.map(r => `<li>${r.tgl} — <strong>${rp(r.jumlah)}</strong> (${r.metode}, ref: ${r.ref})</li>`).join('')}</ul>`
            : `<div style="font-size:12px; color:#71717A;">Belum ada pembayaran tercatat.</div>`
        }
    `;
    openModal('modalDetailFaktur');
}

// =========================================================================
// PELANGGAN & KAS & LAPORAN HARIAN
// =========================================================================
function openAddPelangganModal() {
    if (state.role.key !== 'admin_cabang') {
        showToast('403 Forbidden: Hanya Admin Cabang yang dapat menambah pelanggan.');
        return;
    }
    openModal('modalPelanggan');
}

function submitPelanggan(e) {
    e.preventDefault();
    const nama = document.getElementById('inputPelNama').value.trim();
    const alamat = document.getElementById('inputPelAlamat').value.trim();
    const hp = document.getElementById('inputPelHp').value.trim();
    const nextId = state.pelanggans.reduce((m, p) => Math.max(m, p.id), 0) + 1;
    state.pelanggans.unshift({ id: nextId, nama, alamat, hp });
    document.getElementById('inputPelNama').value = '';
    document.getElementById('inputPelAlamat').value = '';
    document.getElementById('inputPelHp').value = '';
    closeModal('modalPelanggan');
    renderAll();
    showToast(`201 . Pelanggan "${nama}" berhasil disimpan.`);
}

function renderKasSummaryAndTable() {
    const masuk = state.kasList.filter(k => k.jenis === 'Kas masuk' && k.tanggal === '20 Nov 2026').reduce((s, k) => s + k.jumlah, 0);
    const keluar = state.kasList.filter(k => k.jenis === 'Kas keluar' && k.tanggal === '20 Nov 2026').reduce((s, k) => s + Math.abs(k.jumlah), 0);
    const setoran = state.kasList.filter(k => k.jenis === 'Setoran' && k.tanggal === '20 Nov 2026').reduce((s, k) => s + Math.abs(k.jumlah), 0);
    const saldo = masuk - keluar - setoran;

    document.getElementById('kasSummaryMasuk').textContent = rp(masuk);
    document.getElementById('kasSummaryKeluar').textContent = rp(keluar);
    document.getElementById('kasSummarySetoran').textContent = `Setoran: ${rp(setoran)}`;
    document.getElementById('kasSummarySaldo').textContent = rp(saldo);

    const q = (document.getElementById('searchKas')?.value || '').toLowerCase();
    const jf = document.getElementById('filterKasJenis')?.value || '';
    const list = state.kasList.filter(k =>
        (!jf || k.jenis === jf) &&
        (k.ket.toLowerCase().includes(q) || k.kode.toLowerCase().includes(q))
    );
    document.getElementById('kasCountLabel').textContent = `${list.length} transaksi`;
    document.getElementById('kasTableBody').innerHTML = list.map(k => {
        const cls = k.jenis === 'Kas masuk' ? 'badge-green' : (k.jenis === 'Kas keluar' ? 'badge-red' : 'badge-amber');
        const amtColor = k.jumlah >= 0 ? '#047857' : '#B91C1C';
        const prefix = k.jumlah >= 0 ? '+ ' : '− ';
        return `
            <tr>
                <td style="color:#52525B;">${k.tanggal}</td>
                <td style="color:#3F3F46; font-weight:600;">${k.kode}</td>
                <td><strong>${k.ket}</strong></td>
                <td><span class="badge ${cls}">${k.jenis}</span></td>
                <td><strong style="color:${amtColor};">${prefix}${rp(k.jumlah)}</strong></td>
            </tr>
        `;
    }).join('');
}

function submitKas(e) {
    e.preventDefault();
    const type = document.getElementById('kasJenisInput').value;
    const ket = document.getElementById('kasKetInput').value.trim();
    const jumlah = Number(document.getElementById('kasJumlahInput').value);
    const mapLabel = { kas_masuk: 'Kas masuk', kas_keluar: 'Kas keluar', setoran: 'Setoran' };
    const signed = type === 'kas_masuk' ? jumlah : -jumlah;
    const kode = 'KAS-' + String(state.kasList.length + 10).padStart(4, '0');
    state.kasList.unshift({ tanggal: '20 Nov 2026', kode, ket, jenis: mapLabel[type], jumlah: signed });
    document.getElementById('kasKetInput').value = '';
    document.getElementById('kasJumlahInput').value = '';
    closeModal('modalCatatKas');
    renderAll();
    showToast(`201 . Transaksi kas ${kode} tercatat.`);
}

function renderLaporanSub() {
    const sub = state.laporanSub;
    const titleEl = document.getElementById('lapSubTitle');
    const tbl = document.getElementById('lapTable');
    const footer = document.getElementById('lapFooter');
    if (!tbl) return;

    if (sub === 'penjualan') {
        titleEl.textContent = 'Laporan Penjualan';
        const rows = state.fakturs.filter(f => f.tanggal === '20 Nov 2026');
        const tot = rows.reduce((s, r) => s + r.total, 0);
        tbl.innerHTML = `
            <thead><tr><th>No. Faktur</th><th>Pelanggan</th><th>Total</th><th>Status</th></tr></thead>
            <tbody>${rows.map(r => `<tr><td style="color:#52525B; font-weight:600;">${r.no}</td><td><strong>${r.pelanggan}</strong></td><td>${rp(r.total)}</td><td><span class="badge ${r.status==='Lunas'?'badge-green':'badge-amber'}">${r.status}</span></td></tr>`).join('')}</tbody>
        `;
        footer.innerHTML = `<span>${rows.length} faktur hari ini</span><strong style="color:#18181B;">Total penjualan: ${rp(tot)}</strong>`;
    } else if (sub === 'stok') {
        titleEl.textContent = 'Laporan Stok Barang';
        tbl.innerHTML = `
            <thead><tr><th>Produk</th><th>Saldo</th><th>Batas Minimum</th><th>Status</th></tr></thead>
            <tbody>${state.stoks.map(s => { const b = getStokStatus(s); return `<tr><td><strong>${s.nama}</strong></td><td><strong>${s.stok}</strong></td><td style="color:#52525B;">${s.min}</td><td><span class="badge ${b.cls}">${b.label}</span></td></tr>`; }).join('')}</tbody>
        `;
        footer.innerHTML = `<span>${state.stoks.length} item produk</span><strong style="color:#18181B;">Total unit: ${state.stoks.reduce((a,b)=>a+b.stok,0)} unit</strong>`;
    } else if (sub === 'kas_masuk') {
        titleEl.textContent = 'Laporan Kas Masuk';
        const rows = state.kasList.filter(k => k.jenis === 'Kas masuk');
        tbl.innerHTML = `
            <thead><tr><th>Tanggal</th><th>Kode</th><th>Keterangan</th><th>Jenis</th><th>Jumlah</th></tr></thead>
            <tbody>${rows.map(r => `<tr><td>${r.tanggal}</td><td><strong>${r.kode}</strong></td><td>${r.ket}</td><td><span class="badge badge-green">Kas Masuk</span></td><td><strong>+ ${rp(r.jumlah)}</strong></td></tr>`).join('')}</tbody>
        `;
        footer.innerHTML = `<span>${rows.length} transaksi kas masuk</span><strong style="color:#18181B;">Total: ${rp(rows.reduce((s,r)=>s+r.jumlah,0))}</strong>`;
    } else {
        titleEl.textContent = 'Laporan Kas Keluar';
        const rows = state.kasList.filter(k => k.jenis !== 'Kas masuk');
        tbl.innerHTML = `
            <thead><tr><th>Tanggal</th><th>Kode</th><th>Keterangan</th><th>Jenis</th><th>Jumlah</th></tr></thead>
            <tbody>${rows.map(r => `<tr><td>${r.tanggal}</td><td><strong>${r.kode}</strong></td><td>${r.ket}</td><td><span class="badge ${r.jenis==='Setoran'?'badge-amber':'badge-red'}">${r.jenis}</span></td><td><strong>&minus; ${rp(r.jumlah)}</strong></td></tr>`).join('')}</tbody>
        `;
        footer.innerHTML = `<span>${rows.length} transaksi keluar/setoran</span><strong style="color:#18181B;">Total: ${rp(rows.reduce((s,r)=>s+Math.abs(r.jumlah),0))}</strong>`;
    }
}

function renderKirimPusatTable() {
    const totJual = state.fakturs.filter(f => f.tanggal === '20 Nov 2026').reduce((s, f) => s + f.total, 0);
    const totStok = state.stoks.reduce((s, x) => s + x.stok, 0);
    const totMasuk = state.kasList.filter(k => k.jenis === 'Kas masuk' && k.tanggal === '20 Nov 2026').reduce((s, k) => s + k.jumlah, 0);
    const totKeluar = state.kasList.filter(k => k.jenis !== 'Kas masuk' && k.tanggal === '20 Nov 2026').reduce((s, k) => s + Math.abs(k.jumlah), 0);

    const rows = [
        { key: 'penjualan',  label: 'Laporan Penjualan',                   isi: rp(totJual) },
        { key: 'stok',       label: 'Laporan Stok Barang',                 isi: `${totStok} unit` },
        { key: 'kas_masuk',  label: 'Laporan Kas Masuk',                   isi: rp(totMasuk) },
        { key: 'kas_keluar', label: 'Laporan Kas Keluar (termasuk setoran)',isi: rp(totKeluar) },
    ];
    document.getElementById('kirimRetryInfo').textContent = `Antrean kirim ulang: ${state.retryQueue.length} data`;
    document.getElementById('kirimPusatTableBody').innerHTML = rows.map(r => {
        const st = state.laporanSentStatus[r.key];
        const cls = st === 'Terkirim' ? 'badge-green' : (st === 'Antrean kirim ulang' ? 'badge-red' : 'badge-amber');
        return `
            <tr>
                <td><strong>${r.label}</strong></td>
                <td style="color:#52525B;">${r.isi}</td>
                <td style="color:#52525B;">A1</td>
                <td><span class="badge ${cls}">${st}</span></td>
            </tr>
        `;
    }).join('');
}

function kirimEmpatLaporan() {
    const now = new Date().toTimeString().slice(0, 5);
    if (!state.pusatOnline) {
        ['penjualan', 'stok', 'kas_masuk', 'kas_keluar'].forEach(k => {
            state.laporanSentStatus[k] = 'Antrean kirim ulang';
            if (!state.retryQueue.includes(k)) state.retryQueue.push(k);
        });
        state.integrasiLogs.unshift({ waktu: now, endpoint: 'A1', ket: 'Koneksi pusat terputus · masuk antrean retry', status: 503 });
        renderAll();
        showToast('503 . Koneksi pusat terputus. 4 laporan disimpan di antrean kirim ulang.');
        return;
    }
    ['penjualan', 'stok', 'kas_masuk', 'kas_keluar'].forEach(k => state.laporanSentStatus[k] = 'Terkirim');
    state.retryQueue = [];
    const cRow = state.pusatLaporanCabangs.find(c => c.cabang === state.cabangName);
    if (cRow) cRow.diterima = 4;
    state.integrasiLogs.unshift({ waktu: now, endpoint: 'A1', ket: `Kirim 4 laporan harian ${state.cabangName}`, status: 200 });
    renderAll();
    showToast('200 . 4 laporan harian berhasil dikirim ke kantor pusat (A1).');
}

// =========================================================================
// INTEGRASI PUSAT & PANTAU PUSAT
// =========================================================================
function renderIntegrasiPage() {
    const badge = document.getElementById('integrasiStatusBadge');
    const connEl = document.getElementById('intKpiConn');
    const toggleBtn = document.getElementById('btnTogglePutus');
    document.getElementById('intKpiQueue').textContent = state.retryQueue.length;

    if (state.pusatOnline) {
        badge.className = 'badge badge-green';
        badge.style.borderColor = '#BBF7D0';
        badge.innerHTML = `<span style="width:7px;height:7px;border-radius:9999px;background:#16A34A;display:inline-block;"></span><span>Koneksi pusat tersedia</span>`;
        connEl.textContent = 'Terhubung';
        connEl.style.color = '#18181B';
        toggleBtn.textContent = 'Simulasikan koneksi putus';
    } else {
        badge.className = 'badge badge-red';
        badge.style.borderColor = '#FECACA';
        badge.innerHTML = `<span style="width:7px;height:7px;border-radius:9999px;background:#DC2626;display:inline-block;"></span><span>Koneksi pusat terputus</span>`;
        connEl.textContent = 'Terputus';
        connEl.style.color = '#B91C1C';
        toggleBtn.textContent = 'Pulihkan koneksi pusat';
    }

    document.getElementById('integrasiLogBody').innerHTML = state.integrasiLogs.slice(0, 6).map(l => `
        <tr>
            <td style="color:#52525B;">${l.waktu}</td>
            <td><strong style="color:${l.endpoint === 'A1' ? '#3F3F46' : '#2563EB'};">${l.endpoint}</strong></td>
            <td><strong>${l.ket}</strong></td>
            <td><span class="badge ${l.status < 400 ? 'badge-green' : 'badge-red'}">${l.status}</span></td>
        </tr>
    `).join('');
}

function toggleSimulasiPutus() {
    state.pusatOnline = !state.pusatOnline;
    const now = new Date().toTimeString().slice(0, 5);
    if (state.pusatOnline && state.retryQueue.length > 0) {
        ['penjualan', 'stok', 'kas_masuk', 'kas_keluar'].forEach(k => state.laporanSentStatus[k] = 'Terkirim');
        state.retryQueue = [];
        const cRow = state.pusatLaporanCabangs.find(c => c.cabang === state.cabangName);
        if (cRow) cRow.diterima = 4;
        state.integrasiLogs.unshift({ waktu: now, endpoint: 'A1', ket: 'Koneksi pulih · antrean retry terkirim otomatis', status: 200 });
        showToast('200 . Koneksi pulih & antrean kirim ulang terkirim otomatis.');
    } else {
        showToast(state.pusatOnline ? 'Koneksi ke kantor pusat pulih.' : 'Simulasi: Koneksi ke kantor pusat terputus (mode retry aktif).');
    }
    renderAll();
}

function syncFromPusat(ep) {
    const now = new Date().toTimeString().slice(0, 5);
    if (!state.pusatOnline) {
        state.integrasiLogs.unshift({ waktu: now, endpoint: ep, ket: `Gagal sinkronisasi ${ep} (koneksi terputus)`, status: 503 });
        renderIntegrasiPage();
        showToast(`503 . Koneksi terputus — gunakan salinan data lokal cabang.`);
        return;
    }
    document.getElementById('intKpiSyncTime').textContent = now;
    document.getElementById('syncTime' + ep).textContent = `Hari ini ${now}`;
    state.integrasiLogs.unshift({
        waktu: now,
        endpoint: ep,
        ket: ep === 'A4' ? 'Sinkronisasi produk dari pusat' : 'Sinkronisasi promo dari pusat',
        status: 200
    });
    renderIntegrasiPage();
    showToast(`200 . Sinkronisasi ${ep} berhasil diperbarui.`);
}

function renderPantauPusat() {
    const prodSel = document.getElementById('pusatKirimProduk');
    if (prodSel && prodSel.options.length === 0) {
        prodSel.innerHTML = state.produks.map(p => `<option value="${p.id}">${p.nama}</option>`).join('');
    }

    const pays = [
        ...state.fakturs.filter(f => f.dibayar > 0).map(f => ({
            no: f.no, cabang: f.cabang, jumlah: f.dibayar,
            status: f.cekPusat === 'Sudah dicek pusat' ? 'Sudah dicek' : 'Belum dicek',
            isLocal: true
        })),
        ...state.pusatExtraPayments.map(p => ({ ...p, isLocal: false }))
    ];
    document.getElementById('pusatPayCount').textContent = `${pays.length} pembayaran`;
    document.getElementById('pusatVerifikasiBody').innerHTML = pays.map(p => `
        <tr>
            <td style="color:#2563EB; font-weight:600;">${p.no}</td>
            <td><strong>${p.cabang}</strong></td>
            <td><strong>${rp(p.jumlah)}</strong></td>
            <td><span class="badge ${p.status === 'Sudah dicek' ? 'badge-green' : 'badge-amber'}">${p.status}</span></td>
            <td>
                ${p.status === 'Belum dicek'
                    ? `<button type="button" class="btn btn-outline btn-sm" onclick="tandaiDicekPusat('${p.no}', ${p.isLocal})">Tandai Dicek</button>`
                    : `<span style="color:#71717A;">&mdash;</span>`
                }
            </td>
        </tr>
    `).join('');

    document.getElementById('pusatLaporanBody').innerHTML = state.pusatLaporanCabangs.map(c => `
        <tr>
            <td><strong>${c.cabang}</strong></td>
            <td style="color:#52525B;">${c.diterima} / ${c.total} laporan</td>
            <td><span class="badge ${c.diterima === c.total ? 'badge-green' : 'badge-amber'}">${c.diterima === c.total ? 'Lengkap' : 'Belum lengkap'}</span></td>
        </tr>
    `).join('');
}

function tandaiDicekPusat(noFaktur, isLocal) {
    if (isLocal) {
        const f = state.fakturs.find(x => x.no === noFaktur);
        if (f) f.cekPusat = 'Sudah dicek pusat';
    } else {
        const p = state.pusatExtraPayments.find(x => x.no === noFaktur);
        if (p) p.status = 'Sudah dicek';
    }
    renderAll();
    showToast(`200 . Pembayaran ${noFaktur} ditandai "Sudah dicek" (A9).`);
}

function submitPusatKirimBarang(e) {
    e.preventDefault();
    const cabang = document.getElementById('pusatKirimCabang').value;
    const prodId = Number(document.getElementById('pusatKirimProduk').value);
    const qty = Number(document.getElementById('pusatKirimQty').value);
    const prod = state.produks.find(p => p.id === prodId);
    const noDok = 'KRM-' + String(264 + state.kirimans.length).padStart(4, '0');

    state.kirimans.unshift({
        noDok, produkId: prod.id, kode: prod.kode, nama: prod.nama,
        jumlah: qty, tgl: '20 Nov 2026', status: 'Menunggu konfirmasi'
    });
    document.getElementById('pusatKirimLog').textContent = `Kiriman ${noDok} (${prod.nama} · ${qty} unit) ke ${cabang} telah dibuat (A6).`;
    renderAll();
    showToast(`201 . Kiriman ${noDok} dikirim ke ${cabang} (menunggu konfirmasi gudang).`);
}

// Init
document.addEventListener('DOMContentLoaded', () => {
    applyRoleUI();
    renderAll();
});

// Expose handlers globally for inline event attributes (compatible with Vite ESM & direct script)
if (typeof window !== 'undefined') {
    Object.assign(window, {
        rp,
        showToast,
        openModal,
        closeModal,
        openHelpModal,
        openLogoutModal,
        toggleMobileSidebar,
        toggleUserMenu,
        toggleCabangMenu,
        togglePasswordVisibility,
        fillDemoAccount,
        resolveRoleFromUsername,
        handleLoginSubmit,
        handleSsoLogin,
        switchRole,
        applyRoleUI,
        confirmLogout,
        navigateTo,
        exitPusatToCabang,
        selectCabang,
        switchMasterTab,
        switchStokTab,
        switchPenjualanTab,
        switchKasTab,
        switchLaporanSub,
        renderAll,
        renderDashboard,
        renderDashboardChart,
        renderProdukTable,
        renderPromoTable,
        renderPelangganTable,
        renderCabangTable,
        getStokStatus,
        renderStokTable,
        cekStokCabang,
        renderStokAntarcabangSelect,
        renderStokAntarcabangTable,
        renderKirimanTable,
        konfirmasiKiriman,
        renderMutasiTable,
        renderFakturSelects,
        addProdukToCart,
        updateCartQty,
        applyPromoCode,
        renderCart,
        resetFakturForm,
        submitFaktur,
        renderFakturTable,
        openBayarModal,
        submitPembayaran,
        openDetailFaktur,
        openAddPelangganModal,
        submitPelanggan,
        renderKasSummaryAndTable,
        submitKas,
        renderLaporanSub,
        renderKirimPusatTable,
        kirimEmpatLaporan,
        renderIntegrasiPage,
        toggleSimulasiPutus,
        syncFromPusat,
        renderPantauPusat,
        tandaiDicekPusat,
        submitPusatKirimBarang
    });
}
