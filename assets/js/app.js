let activePage = new URLSearchParams(window.location.search).get('page') || 'dashboard';

function showToast(message, type = 'success') {
    const container = document.getElementById('toastContainer');
    if (!container) return;
    const toast = document.createElement('div');
    const isSuccess = type === 'success';
    toast.className = `p-4 rounded-2xl border ${isSuccess ? 'bg-emerald-500/90 border-emerald-400 text-white' : 'bg-rose-500/90 border-rose-400 text-white'} shadow-xl text-xs font-bold flex items-center gap-2 transform transition-all duration-300 translate-y-2 opacity-0`;
    toast.innerHTML = `<i data-lucide="${isSuccess ? 'check-circle' : 'alert-circle'}" class="w-4 h-4"></i> ${message}`;
    container.appendChild(toast);
    if (window.lucide) lucide.createIcons();

    setTimeout(() => {
        toast.classList.remove('translate-y-2', 'opacity-0');
    }, 10);

    setTimeout(() => {
        toast.classList.add('opacity-0', 'translate-y-2');
        setTimeout(() => toast.remove(), 300);
    }, 3500);
}

function loadPage(pageName, event = null) {
    if (event) event.preventDefault();
    activePage = pageName;

    // Update active nav styling
    document.querySelectorAll('#sidebarNav a').forEach(a => {
        if (a.getAttribute('href').includes('page=' + pageName)) {
            a.className = 'nav-link flex items-center gap-3.5 px-4 py-3 rounded-2xl text-xs font-bold transition-all gradient-blue-indigo text-white shadow-lg shadow-indigo-500/30';
        } else {
            a.className = 'nav-link flex items-center gap-3.5 px-4 py-3 rounded-2xl text-xs font-bold transition-all text-slate-600 hover:bg-white/60';
        }
    });

    fetch(`index.php?page=${pageName}&ajax_page=1`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.text())
    .then(html => {
        const mainEl = document.getElementById('mainContent');
        if (mainEl) mainEl.innerHTML = html;
        if (window.lucide) lucide.createIcons();
        const savedTheme = localStorage.getItem('pojok_ps_theme') || 'light';
        applyTheme(savedTheme);

        if (pageName === 'dashboard' && typeof initChartJS === 'function') {
            initChartJS();
        }
        if (typeof updateTimers === 'function') {
            updateTimers();
        }
    })
    .catch(err => console.error('SPA Page Load Error:', err));
}

function updateRoleButtons(activeRole) {
    const roles = ['Admin', 'Kasir', 'Member'];
    roles.forEach(role => {
        const btn = document.querySelector(`button[data-role="${role}"]`);
        if (btn) {
            if (role === activeRole) {
                btn.className = 'role-btn py-1.5 text-center rounded-xl font-bold transition-all text-xs bg-indigo-600 text-white shadow-md shadow-indigo-500/30 cursor-default';
            } else {
                btn.className = 'role-btn py-1.5 text-center rounded-xl font-bold transition-all text-xs bg-white text-slate-700 hover:bg-indigo-600 hover:text-white shadow-sm border border-slate-200/80 cursor-pointer';
            }
        }
    });
}

function switchRoleAjax(role, event) {
    if (event) {
        event.preventDefault();
        if (event.currentTarget) event.currentTarget.blur();
    }
    fetch(`index.php?action=switch_role&role=${role}&ajax=1`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            if (data.user) {
                const nameEl = document.getElementById('userProfileBadge');
                const roleEl = document.getElementById('userRoleBadge');
                if (nameEl) nameEl.textContent = data.user.nama;
                if (roleEl) roleEl.textContent = data.user.peran;
                updateRoleButtons(data.user.peran);
            }
            loadPage(activePage);
        }
    });
}

function handleAjaxFormSubmit(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    formData.append('ajax', '1');

    fetch(form.getAttribute('action') || 'index.php', {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            // Hide modals if open
            document.querySelectorAll('[id^="modal"]').forEach(m => m.classList.add('hidden'));
            loadPage(activePage);
        } else {
            showToast(data.message, 'error');
        }
    })
    .catch(err => {
        console.error(err);
        showToast('Terjadi kesalahan koneksi', 'error');
    });
}

// Theme Switcher Handler
function applyTheme(theme) {
    const themeIcon = document.getElementById('themeIcon');
    const themeLabel = document.getElementById('themeLabel');
    
    if (theme === 'dark') {
        document.body.classList.add('dark-mode');
        if (themeIcon) themeIcon.setAttribute('data-lucide', 'sun');
        if (themeLabel) themeLabel.textContent = 'Light Mode';
    } else {
        document.body.classList.remove('dark-mode');
        if (themeIcon) themeIcon.setAttribute('data-lucide', 'moon');
        if (themeLabel) themeLabel.textContent = 'Dark Mode';
    }
    if (window.lucide) lucide.createIcons();
}

function toggleTheme() {
    const isDark = document.body.classList.contains('dark-mode');
    const newTheme = isDark ? 'light' : 'dark';
    localStorage.setItem('pojok_ps_theme', newTheme);
    applyTheme(newTheme);
}

document.addEventListener('DOMContentLoaded', () => {
    if (window.lucide) lucide.createIcons();
    const savedTheme = localStorage.getItem('pojok_ps_theme') || 'light';
    applyTheme(savedTheme);
    loadPage(activePage);
});

// Modal Helpers for CRUD
function openEditUnitModal(unit) {
    document.getElementById('edit_unit_id').value = unit.id;
    document.getElementById('edit_unit_kode').value = unit.kode_unit;
    document.getElementById('edit_unit_jenis').value = unit.jenis_konsol;
    document.getElementById('edit_unit_tarif').value = unit.tarif_per_jam;
    document.getElementById('edit_unit_status').value = unit.status;
    document.getElementById('edit_unit_game').value = unit.daftar_game || '';
    document.getElementById('modalEditUnit').classList.remove('hidden');
}

function openEditBillingModal(tx) {
    document.getElementById('edit_tx_id').value = tx.id;
    document.getElementById('edit_tx_mode').value = tx.mode_sewa;
    document.getElementById('edit_tx_biaya').value = tx.total_biaya || 0;
    document.getElementById('edit_tx_status').value = tx.status_pembayaran;
    document.getElementById('modalEditBilling').classList.remove('hidden');
}
