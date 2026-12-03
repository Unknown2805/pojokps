<!-- SIDEBAR LIGHT GLASSMORPHISM (65% Opacity + Blur) -->
<aside class="w-64 sidebar-glass flex flex-col justify-between shrink-0 z-30">
    <div>
        <!-- Brand Header -->
        <div class="p-6 flex items-center gap-3 border-b border-slate-200/60">
            <div class="w-10 h-10 rounded-2xl bg-indigo-600 flex items-center justify-center font-black text-white text-lg shadow-lg shadow-indigo-500/30">
                PS
            </div>
            <div>
                <h1 class="font-extrabold text-lg text-slate-900 tracking-wide">PapsCordi</h1>
                <p class="text-[10px] text-indigo-600 font-mono tracking-widest uppercase font-bold">POJOK PS System</p>
            </div>
        </div>

        <!-- Navigation List -->
        <nav class="p-4 space-y-2" id="sidebarNav">
            <a href="index.php?page=dashboard" onclick="loadPage('dashboard', event)" class="nav-link flex items-center gap-3.5 px-4 py-3 rounded-2xl text-xs font-bold transition-all <?= $currentPage === 'dashboard' ? 'gradient-blue-indigo text-white shadow-lg shadow-indigo-500/30' : 'text-slate-600 hover:bg-white/60' ?>">
                <i data-lucide="layout-grid" class="w-4 h-4"></i> Dashboard Admin
            </a>
            <a href="index.php?page=billing" onclick="loadPage('billing', event)" class="nav-link flex items-center gap-3.5 px-4 py-3 rounded-2xl text-xs font-bold transition-all <?= $currentPage === 'billing' ? 'gradient-blue-indigo text-white shadow-lg shadow-indigo-500/30' : 'text-slate-600 hover:bg-white/60' ?>">
                <i data-lucide="clock" class="w-4 h-4"></i> Billing & CRUD Unit
            </a>
            <a href="index.php?page=booking" onclick="loadPage('booking', event)" class="nav-link flex items-center gap-3.5 px-4 py-3 rounded-2xl text-xs font-bold transition-all <?= $currentPage === 'booking' ? 'gradient-blue-indigo text-white shadow-lg shadow-indigo-500/30' : 'text-slate-600 hover:bg-white/60' ?>">
                <i data-lucide="calendar" class="w-4 h-4"></i> Reservasi Booking
            </a>
            <a href="index.php?page=datamining" onclick="loadPage('datamining', event)" class="nav-link flex items-center gap-3.5 px-4 py-3 rounded-2xl text-xs font-bold transition-all <?= $currentPage === 'datamining' ? 'gradient-blue-indigo text-white shadow-lg shadow-indigo-500/30' : 'text-slate-600 hover:bg-white/60' ?>">
                <i data-lucide="git-merge" class="w-4 h-4"></i> Decision Tree ML
            </a>
            <a href="index.php?page=laporan" onclick="loadPage('laporan', event)" class="nav-link flex items-center gap-3.5 px-4 py-3 rounded-2xl text-xs font-bold transition-all <?= $currentPage === 'laporan' ? 'gradient-blue-indigo text-white shadow-lg shadow-indigo-500/30' : 'text-slate-600 hover:bg-white/60' ?>">
                <i data-lucide="bar-chart-3" class="w-4 h-4"></i> Laporan & Shift End
            </a>
        </nav>
    </div>

    <!-- Role Switcher & User Profile Box -->
    <div class="p-4 border-t border-slate-200/60 space-y-3">
        <div class="glass-pill p-3 rounded-2xl text-[11px] space-y-1.5">
            <p class="text-slate-500 font-bold">Switch Role RBAC:</p>
            <div class="grid grid-cols-3 gap-1">
                <?php foreach (['Admin', 'Kasir', 'Member'] as $r): ?>
                    <button data-role="<?= $r ?>" onclick="switchRoleAjax('<?= $r ?>', event)" 
                            class="role-btn py-1.5 text-center rounded-xl font-bold transition-all text-xs <?= $user['peran'] === $r ? 'bg-indigo-600 text-white shadow-md shadow-indigo-500/30 cursor-default' : 'bg-white text-slate-700 hover:bg-indigo-600 hover:text-white shadow-sm border border-slate-200/80 cursor-pointer' ?>">
                        <?= $r ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="flex items-center justify-between p-2">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-indigo-500 to-cyan-500 flex items-center justify-center font-bold text-xs text-white shadow">
                    <?= substr($user['nama'], 0, 2) ?>
                </div>
                <div>
                    <p class="text-xs font-bold leading-none text-slate-800" id="userProfileBadge"><?= htmlspecialchars($user['nama']) ?></p>
                    <span class="text-[10px] text-indigo-600 font-bold" id="userRoleBadge"><?= $user['peran'] ?></span>
                </div>
            </div>
            <a href="index.php?action=logout" class="p-2 text-rose-500 hover:bg-rose-500/10 rounded-xl transition">
                <i data-lucide="log-out" class="w-4 h-4"></i>
            </a>
        </div>
    </div>
</aside>
