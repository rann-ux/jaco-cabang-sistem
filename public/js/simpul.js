// =========================================================================
// HELPER UI RINGAN SIMPUL — SIMPUL
// =========================================================================

function showToast(msg) {
    const container = document.getElementById('toastContainer');
    if (!container) return;
    const el = document.createElement('div');
    el.className = 'simpul-toast';
    el.textContent = msg;
    container.appendChild(el);
    setTimeout(() => {
        el.style.opacity = '0';
        el.style.transition = 'opacity 0.25s';
        setTimeout(() => el.remove(), 250);
    }, 3200);
}

function openModal(id) {
    const el = document.getElementById(id);
    if (el) el.classList.remove('hidden');
}

function closeModal(id) {
    const el = document.getElementById(id);
    if (el) el.classList.add('hidden');
}

function openHelpModal() {
    openModal('modalBantuan');
}

function toggleMobileSidebar() {
    const sb = document.getElementById('appSidebar');
    if (sb) sb.classList.toggle('open');
}

function toggleUserMenu() {
    const menu = document.getElementById('sidebarUserMenu');
    if (menu) menu.classList.toggle('hidden');
}

document.addEventListener('click', (e) => {
    if (!e.target.closest('.sidebar-user') && !e.target.closest('[onclick="toggleUserMenu()"]')) {
        document.getElementById('sidebarUserMenu')?.classList.add('hidden');
    }
});

if (typeof window !== 'undefined') {
    Object.assign(window, {
        showToast,
        openModal,
        closeModal,
        openHelpModal,
        toggleMobileSidebar,
        toggleUserMenu,
    });
}
