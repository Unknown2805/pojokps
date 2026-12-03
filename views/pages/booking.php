<div class="space-y-8">
    <h2 class="text-xl font-bold text-slate-900">Reservasi & Booking Online</h2>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="glass-card p-6 rounded-3xl space-y-4">
            <h3 class="font-bold text-sm text-slate-900">Form Booking Baru</h3>
            <form method="POST" action="index.php" onsubmit="handleAjaxFormSubmit(event)" class="space-y-3">
                <input type="hidden" name="action" value="create_booking">
                <div>
                    <label class="block text-xs text-slate-600 mb-1 font-bold">Nama Pemesan</label>
                    <input type="text" name="nama" required class="w-full px-3 py-2 rounded-xl bg-white/80 border border-slate-300 text-xs text-slate-800">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs text-slate-600 mb-1 font-bold">No HP</label>
                        <input type="text" name="no_hp" required class="w-full px-3 py-2 rounded-xl bg-white/80 border border-slate-300 text-xs text-slate-800">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-600 mb-1 font-bold">Unit</label>
                        <select name="unit_id" class="w-full px-3 py-2 rounded-xl bg-white/80 border border-slate-300 text-xs text-slate-800">
                            <?php foreach ($units as $u): ?>
                                <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['kode_unit']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="block text-xs text-slate-600 mb-1 font-bold">Tanggal</label>
                        <input type="date" name="tanggal" required value="<?= date('Y-m-d') ?>" class="w-full px-2 py-2 rounded-xl bg-white/80 border border-slate-300 text-xs text-slate-800">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-600 mb-1 font-bold">Jam</label>
                        <input type="time" name="jam_mulai" required value="<?= date('H:i') ?>" class="w-full px-2 py-2 rounded-xl bg-white/80 border border-slate-300 text-xs text-slate-800">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-600 mb-1 font-bold">Durasi (j)</label>
                        <input type="number" name="durasi" min="1" max="12" value="2" class="w-full px-2 py-2 rounded-xl bg-white/80 border border-slate-300 text-xs text-slate-800">
                    </div>
                </div>
                <button type="submit" class="w-full py-3 rounded-2xl gradient-blue-indigo font-bold text-xs text-white shadow">
                    Simpan Booking
                </button>
            </form>
        </div>

        <div class="lg:col-span-2 glass-card p-6 rounded-3xl space-y-4">
            <h3 class="font-bold text-sm text-slate-900">Daftar Reservasi Booking</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-700">
                    <thead class="bg-slate-200/50 uppercase text-[10px] text-slate-600 font-bold">
                        <tr>
                            <th class="p-3">Kode / Pemesan</th>
                            <th class="p-3">Unit</th>
                            <th class="p-3">Waktu</th>
                            <th class="p-3">Status</th>
                            <th class="p-3 text-right">Aksi Billing</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/60 font-medium">
                        <?php foreach ($bookings as $b): ?>
                            <tr>
                                <td class="p-3">
                                    <div class="font-bold text-indigo-600"><?= htmlspecialchars($b['kode_booking']) ?></div>
                                    <div class="text-[10px] text-slate-500"><?= htmlspecialchars($b['member_nama']) ?> (<?= htmlspecialchars($b['member_hp']) ?>)</div>
                                </td>
                                <td class="p-3 font-semibold"><?= htmlspecialchars($b['kode_unit']) ?></td>
                                <td class="p-3 text-[11px]"><?= htmlspecialchars($b['tanggal']) ?> @ <?= htmlspecialchars($b['jam_mulai']) ?> (<?= htmlspecialchars($b['durasi']) ?>j)</td>
                                <td class="p-3">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-indigo-500/15 text-indigo-700">
                                        <?= htmlspecialchars($b['status_booking']) ?>
                                    </span>
                                </td>
                                <td class="p-3 text-right">
                                    <?php if ($b['status_booking'] === 'Menunggu' && in_array($user['peran'], ['Admin', 'Kasir'])): ?>
                                        <form method="POST" action="index.php" onsubmit="handleAjaxFormSubmit(event)">
                                            <input type="hidden" name="action" value="start_billing">
                                            <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                                            <input type="hidden" name="unit_id" value="<?= $b['unit_id'] ?>">
                                            <input type="hidden" name="mode_sewa" value="Prabayar">
                                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-[10px] shadow">
                                                Mulai Billing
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
</div>
