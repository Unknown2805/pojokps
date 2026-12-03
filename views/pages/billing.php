<div class="space-y-8">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Billing & Real-Time Timer Engine</h2>
            <p class="text-xs text-slate-500">Manajemen Sesi Billing Aktif & CRUD Unit Konsol</p>
        </div>
        <?php if (in_array($user['peran'], ['Admin', 'Kasir'])): ?>
            <div class="flex gap-2">
                <button onclick="document.getElementById('modalStartBilling').classList.remove('hidden')" class="px-4 py-2.5 rounded-2xl gradient-blue-indigo text-white font-bold text-xs flex items-center gap-2 shadow-lg shadow-indigo-500/20">
                    <i data-lucide="play" class="w-4 h-4"></i> Mulai Billing Manual
                </button>
                <?php if ($user['peran'] === 'Admin'): ?>
                    <button onclick="document.getElementById('modalAddUnit').classList.remove('hidden')" class="px-4 py-2.5 rounded-2xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs flex items-center gap-2 shadow">
                        <i data-lucide="plus" class="w-4 h-4"></i> Tambah Unit Konsol
                    </button>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- ACTIVE BILLING TIMERS GRID -->
    <div class="space-y-4">
        <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
            <i data-lucide="clock" class="w-4 h-4 text-indigo-600"></i> Sesi Billing Aktif
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php if (empty($activeBilling)): ?>
                <div class="md:col-span-3 glass-card p-10 text-center rounded-3xl space-y-3">
                    <i data-lucide="timer-off" class="w-10 h-10 text-slate-400 mx-auto"></i>
                    <p class="text-xs text-slate-500 font-medium">Tidak ada sesi rental yang sedang berjalan saat ini.</p>
                </div>
            <?php else: ?>
                <?php foreach ($activeBilling as $tx): ?>
                    <div class="glass-card p-6 rounded-3xl space-y-4 border-t-4 border-t-indigo-600 relative">
                        <div class="flex justify-between items-center">
                            <h3 class="font-bold text-lg text-slate-900"><?= htmlspecialchars($tx['kode_unit']) ?></h3>
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-indigo-500/10 text-indigo-700 border border-indigo-500/20">
                                <?= $tx['mode_sewa'] ?>
                            </span>
                        </div>

                        <div class="text-center py-5 rounded-2xl bg-white/70 border border-slate-200/80 shadow-inner">
                            <div class="text-3xl font-mono font-black text-indigo-600 tracking-wider timer-ticker"
                                 data-start="<?= strtotime($tx['waktu_mulai']) ?>"
                                 data-jeda="<?= $tx['waktu_jeda_detik'] ?>"
                                 data-isjeda="<?= $tx['status_jeda'] ?>"
                                 data-jedastart="<?= $tx['waktu_mulai_jeda'] ? strtotime($tx['waktu_mulai_jeda']) : 0 ?>">
                                00:00:00
                            </div>
                            <p class="text-[10px] text-slate-500 mt-1">Tarif: Rp <?= number_format($tx['tarif_per_jam'], 0, ',', '.') ?>/jam</p>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <form method="POST" action="index.php" onsubmit="handleAjaxFormSubmit(event)">
                                <input type="hidden" name="action" value="toggle_pause_billing">
                                <input type="hidden" name="transaksi_id" value="<?= $tx['id'] ?>">
                                <button type="submit" class="w-full py-2.5 rounded-xl bg-amber-500/15 hover:bg-amber-500/25 text-amber-700 font-bold text-xs border border-amber-500/30">
                                    <?= $tx['status_jeda'] ? 'Resume' : 'Pause' ?>
                                </button>
                            </form>

                            <form method="POST" action="index.php" onsubmit="handleAjaxFormSubmit(event)">
                                <input type="hidden" name="action" value="stop_billing">
                                <input type="hidden" name="transaksi_id" value="<?= $tx['id'] ?>">
                                <button type="submit" onclick="return confirm('Stop dan Selesaikan Sesi Billing?')" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow">
                                    Stop & Struk
                                </button>
                            </form>
                        </div>

                        <?php if (in_array($user['peran'], ['Admin', 'Kasir'])): ?>
                            <div class="flex justify-between items-center pt-2 border-t border-slate-200/60 text-[11px]">
                                <button onclick="openEditBillingModal(<?= htmlspecialchars(json_encode($tx)) ?>)" class="text-indigo-600 font-bold hover:underline">
                                    Edit Billing
                                </button>
                                <form method="POST" action="index.php" onsubmit="handleAjaxFormSubmit(event)">
                                    <input type="hidden" name="action" value="delete_billing">
                                    <input type="hidden" name="transaksi_id" value="<?= $tx['id'] ?>">
                                    <button type="submit" onclick="return confirm('Hapus/Batal Sesi Billing Ini?')" class="text-rose-600 font-bold hover:underline">
                                        Batal / Hapus
                                    </button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- CRUD UNIT KONSOL MANAGEMENT TABLE -->
    <div class="glass-card p-6 rounded-3xl space-y-4">
        <div class="flex justify-between items-center">
            <h3 class="font-bold text-sm text-slate-900 flex items-center gap-2">
                <i data-lucide="tv" class="w-4 h-4 text-indigo-600"></i> Daftar & CRUD Unit Konsol PlayStation
            </h3>
        </div>

        <div class="overflow-x-auto rounded-2xl">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-200/65 uppercase text-[10px] text-slate-600 font-bold backdrop-blur-md">
                    <tr>
                        <th class="p-3">Kode Unit</th>
                        <th class="p-3">Konsol</th>
                        <th class="p-3">Tarif / Jam</th>
                        <th class="p-3">Daftar Game</th>
                        <th class="p-3">Status</th>
                        <th class="p-3 text-right">Aksi CRUD</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/60 font-medium">
                    <?php foreach ($units as $u): ?>
                        <tr>
                            <td class="p-3 font-bold text-slate-900"><?= htmlspecialchars($u['kode_unit']) ?></td>
                            <td class="p-3"><span class="px-2 py-0.5 rounded bg-indigo-500/10 text-indigo-700 font-bold text-[10px]"><?= $u['jenis_konsol'] ?></span></td>
                            <td class="p-3 font-semibold">Rp <?= number_format($u['tarif_per_jam'], 0, ',', '.') ?></td>
                            <td class="p-3 text-slate-500 max-w-xs truncate"><?= htmlspecialchars($u['daftar_game']) ?></td>
                            <td class="p-3">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold <?= $u['status'] === 'Tersedia' ? 'bg-emerald-500/15 text-emerald-800' : ($u['status'] === 'Digunakan' ? 'bg-indigo-500/15 text-indigo-800' : 'bg-rose-500/15 text-rose-800') ?>">
                                    <?= $u['status'] ?>
                                </span>
                            </td>
                            <td class="p-3 text-right space-x-2">
                                <button onclick="openEditUnitModal(<?= htmlspecialchars(json_encode($u)) ?>)" class="p-1.5 rounded-lg bg-indigo-500/10 text-indigo-600 hover:bg-indigo-500/20">
                                    <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                </button>
                                <?php if ($user['peran'] === 'Admin'): ?>
                                    <form method="POST" action="index.php" class="inline" onsubmit="handleAjaxFormSubmit(event)">
                                        <input type="hidden" name="action" value="delete_unit">
                                        <input type="hidden" name="unit_id" value="<?= $u['id'] ?>">
                                        <button type="submit" onclick="return confirm('Hapus Unit Konsol ini?')" class="p-1.5 rounded-lg bg-rose-500/10 text-rose-600 hover:bg-rose-500/20">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
