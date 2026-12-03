<!-- TOP 4 CARDS ROW -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
    <div class="glass-card p-5 rounded-3xl relative space-y-3">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-2xl bg-indigo-500/10 border border-indigo-400/20 flex items-center justify-center text-indigo-600">
                    <i data-lucide="wallet" class="w-5 h-5"></i>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-slate-600">Total Omset</h4>
                    <p class="text-[10px] text-slate-400">Tahunan</p>
                </div>
            </div>
            <span class="w-7 h-7 rounded-full bg-slate-200/50 flex items-center justify-center text-[10px] font-bold text-slate-600">12m</span>
        </div>
        <div class="text-2xl font-black text-slate-900">Rp <?= number_format($totalRevenue, 0, ',', '.') ?></div>
    </div>

    <div class="glass-card p-5 rounded-3xl relative space-y-3 gradient-blue-indigo text-white shadow-xl shadow-indigo-500/20">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-2xl bg-white/20 flex items-center justify-center text-white">
                    <i data-lucide="gamepad-2" class="w-5 h-5"></i>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-white">Unit Aktif</h4>
                    <p class="text-[10px] text-cyan-100">Sesi Berjalan</p>
                </div>
            </div>
            <span class="w-7 h-7 rounded-full bg-white/20 flex items-center justify-center text-[10px] font-bold text-white">Live</span>
        </div>
        <div class="text-2xl font-black text-white"><?= $activeConsoleCount ?> / <?= count($units) ?> TV</div>
    </div>

    <div class="glass-card p-5 rounded-3xl relative space-y-3">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-2xl bg-cyan-500/10 border border-cyan-400/20 flex items-center justify-center text-cyan-600">
                    <i data-lucide="pie-chart" class="w-5 h-5"></i>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-slate-600">Okupansi</h4>
                    <p class="text-[10px] text-slate-400">Kapasitas</p>
                </div>
            </div>
            <span class="w-7 h-7 rounded-full bg-slate-200/50 flex items-center justify-center text-[10px] font-bold text-slate-600"><?= $occupancyRate ?>%</span>
        </div>
        <div class="text-2xl font-black text-slate-900"><?= $occupancyRate ?>%</div>
    </div>

    <div class="glass-card p-5 rounded-3xl relative space-y-3 bg-gradient-to-br from-pink-500 to-purple-600 text-white shadow-xl shadow-pink-500/20">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-2xl bg-white/20 flex items-center justify-center text-white">
                    <i data-lucide="cpu" class="w-5 h-5"></i>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-white">Akurasi C4.5</h4>
                    <p class="text-[10px] text-pink-100">Decision Tree</p>
                </div>
            </div>
            <span class="w-7 h-7 rounded-full bg-white/20 flex items-center justify-center text-[10px] font-bold text-white">ML</span>
        </div>
        <div class="text-2xl font-black text-white">92.4%</div>
    </div>
</div>

<!-- MAIN ANALYTICS CHART & MONITORING SECTION -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 glass-card p-6 rounded-3xl space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                    <i data-lucide="line-chart" class="w-5 h-5 text-indigo-600"></i> Analytics Trend (Bulanan dalam 1 Setahun)
                </h3>
                <p class="text-xs text-slate-500">Perbandingan Omset Penjualan (Rp) & Total Pengunjung POJOK PS</p>
            </div>
            <div class="flex gap-2">
                <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-indigo-500/10 text-indigo-700 border border-indigo-500/20">
                    ● Omset (Rp)
                </span>
                <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-pink-500/10 text-pink-700 border border-pink-500/20">
                    ● Total Pengunjung
                </span>
            </div>
        </div>

        <div class="w-full h-72 relative">
            <canvas id="monthlyAnalyticsChart" 
                    data-revenue='<?= json_encode(array_values($monthlyRevenue)) ?>' 
                    data-visitors='<?= json_encode(array_values($monthlyVisitors)) ?>'></canvas>
        </div>
    </div>

    <div class="glass-card p-6 rounded-3xl space-y-5">
        <h3 class="text-base font-bold text-slate-900">Unit Konsol Live Status</h3>
        
        <div class="space-y-3">
            <?php foreach (array_slice($units, 0, 4) as $u): ?>
                <div class="glass-pill p-3.5 rounded-2xl flex justify-between items-center">
                    <div>
                        <h4 class="text-xs font-bold text-slate-900"><?= htmlspecialchars($u['kode_unit']) ?></h4>
                        <p class="text-[10px] text-slate-500"><?= $u['jenis_konsol'] ?> • Rp <?= number_format($u['tarif_per_jam'], 0, ',', '.') ?>/jam</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold <?= $u['status'] === 'Tersedia' ? 'bg-emerald-500/10 text-emerald-700 border border-emerald-500/30' : ($u['status'] === 'Digunakan' ? 'bg-indigo-500/10 text-indigo-700 border border-indigo-500/30' : 'bg-rose-500/10 text-rose-700') ?>">
                        <?= $u['status'] ?>
                    </span>
                </div>
            <?php endforeach; ?>
        </div>

        <a href="index.php?page=billing" onclick="loadPage('billing', event)" class="block w-full py-3 text-center rounded-2xl gradient-blue-indigo font-bold text-xs text-white shadow-lg shadow-indigo-500/20">
            Kelola Billing Console →
        </a>
    </div>
</div>
