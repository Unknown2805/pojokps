<!-- MODAL: MULAI BILLING MANUAL -->
<div id="modalStartBilling" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 flex items-center justify-center hidden">
    <div class="glass-card p-6 rounded-3xl max-w-md w-full space-y-4">
        <div class="flex justify-between items-center border-b border-slate-200/60 pb-3">
            <h3 class="font-bold text-slate-900 text-sm">Mulai Sesi Billing Baru</h3>
            <button onclick="document.getElementById('modalStartBilling').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">✕</button>
        </div>
        <form method="POST" action="index.php" onsubmit="handleAjaxFormSubmit(event)" class="space-y-3 text-xs">
            <input type="hidden" name="action" value="start_billing">
            
            <!-- Pilih Booking (Opsional Dropdown Kode Booking) -->
            <div>
                <label class="block text-slate-600 mb-1 font-bold">Pilih Reservasi Booking (Opsional)</label>
                <select name="booking_id" id="start_booking_id" class="w-full px-3 py-2 rounded-xl bg-white/80 border border-slate-300 text-slate-800">
                    <option value="">-- Tanpa Booking (Walk-in Direct) --</option>
                    <?php 
                    $pendingBookings = $pdo->query("SELECT b.*, u.kode_unit FROM booking b JOIN unit_konsol u ON b.unit_id = u.id WHERE b.status_booking = 'Menunggu' ORDER BY b.id DESC")->fetchAll();
                    foreach ($pendingBookings as $pb): 
                    ?>
                        <option value="<?= $pb['id'] ?>">
                            [<?= htmlspecialchars($pb['kode_booking']) ?>] <?= htmlspecialchars($pb['member_nama']) ?> (<?= htmlspecialchars($pb['kode_unit']) ?> - <?= $pb['durasi'] ?> Jam)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Pilih Unit Konsol -->
            <div>
                <label class="block text-slate-600 mb-1 font-bold">Pilih Unit Konsol</label>
                <select name="unit_id" id="start_unit_id" class="w-full px-3 py-2 rounded-xl bg-white/80 border border-slate-300 text-slate-800" required>
                    <option value="">-- Pilih Unit Konsol --</option>
                    <?php foreach ($units as $u): ?>
                        <?php if ($u['status'] === 'Tersedia'): ?>
                            <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['kode_unit']) ?> (<?= $u['jenis_konsol'] ?> - Rp <?= number_format($u['tarif_per_jam'], 0, ',', '.') ?>/jam)</option>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Mode Penyewaan -->
            <div>
                <label class="block text-slate-600 mb-1 font-bold">Mode Penyewaan</label>
                <select name="mode_sewa" class="w-full px-3 py-2 rounded-xl bg-white/80 border border-slate-300 text-slate-800">
                    <option value="Prabayar">Prabayar</option>
                    <option value="Pascabayar">Pascabayar (Loss)</option>
                </select>
            </div>

            <button type="submit" class="w-full py-3 rounded-2xl gradient-blue-indigo font-bold text-white shadow-lg shadow-indigo-500/20">
                Jalankan Sesi Billing
            </button>
        </form>
    </div>
</div>

<!-- MODAL: EDIT BILLING -->
<div id="modalEditBilling" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 flex items-center justify-center hidden">
    <div class="glass-card p-6 rounded-3xl max-w-md w-full space-y-4">
        <div class="flex justify-between items-center border-b border-slate-200/60 pb-3">
            <h3 class="font-bold text-slate-900 text-sm">Edit Sesi Billing</h3>
            <button onclick="document.getElementById('modalEditBilling').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">✕</button>
        </div>
        <form method="POST" action="index.php" onsubmit="handleAjaxFormSubmit(event)" class="space-y-3 text-xs">
            <input type="hidden" name="action" value="edit_billing">
            <input type="hidden" name="transaksi_id" id="edit_tx_id">
            <div>
                <label class="block text-slate-600 mb-1 font-bold">Mode Penyewaan</label>
                <select name="mode_sewa" id="edit_tx_mode" class="w-full px-3 py-2 rounded-xl bg-white/80 border border-slate-300 text-slate-800">
                    <option value="Prabayar">Prabayar</option>
                    <option value="Pascabayar">Pascabayar</option>
                </select>
            </div>
            <div>
                <label class="block text-slate-600 mb-1 font-bold">Total Biaya (Rp)</label>
                <input type="number" name="total_biaya" id="edit_tx_biaya" step="500" class="w-full px-3 py-2 rounded-xl bg-white/80 border border-slate-300 text-slate-800" required>
            </div>
            <div>
                <label class="block text-slate-600 mb-1 font-bold">Status Pembayaran</label>
                <select name="status_pembayaran" id="edit_tx_status" class="w-full px-3 py-2 rounded-xl bg-white/80 border border-slate-300 text-slate-800">
                    <option value="Belum Lunas">Belum Lunas</option>
                    <option value="Lunas">Lunas</option>
                </select>
            </div>
            <button type="submit" class="w-full py-3 rounded-2xl gradient-blue-indigo font-bold text-white shadow">
                Simpan Perubahan Billing
            </button>
        </form>
    </div>
</div>

<!-- MODAL: TAMBAH UNIT KONSOL -->
<div id="modalAddUnit" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 flex items-center justify-center hidden">
    <div class="glass-card p-6 rounded-3xl max-w-md w-full space-y-4">
        <div class="flex justify-between items-center border-b border-slate-200/60 pb-3">
            <h3 class="font-bold text-slate-900 text-sm">Tambah Unit Konsol Baru</h3>
            <button onclick="document.getElementById('modalAddUnit').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">✕</button>
        </div>
        <form method="POST" action="index.php" onsubmit="handleAjaxFormSubmit(event)" class="space-y-3 text-xs">
            <input type="hidden" name="action" value="add_unit">
            <div>
                <label class="block text-slate-600 mb-1 font-bold">Kode Unit (e.g. TV-07)</label>
                <input type="text" name="kode_unit" placeholder="TV-07 (VIP)" class="w-full px-3 py-2 rounded-xl bg-white/80 border border-slate-300 text-slate-800" required>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-slate-600 mb-1 font-bold">Jenis Konsol</label>
                    <select name="jenis_konsol" class="w-full px-3 py-2 rounded-xl bg-white/80 border border-slate-300 text-slate-800">
                        <option value="PS5">PS5</option>
                        <option value="PS4">PS4</option>
                        <option value="PS3">PS3</option>
                    </select>
                </div>
                <div>
                    <label class="block text-slate-600 mb-1 font-bold">Tarif / Jam (Rp)</label>
                    <input type="number" name="tarif_per_jam" value="15000" step="1000" class="w-full px-3 py-2 rounded-xl bg-white/80 border border-slate-300 text-slate-800" required>
                </div>
            </div>
            <div>
                <label class="block text-slate-600 mb-1 font-bold">Status Unit</label>
                <select name="status" class="w-full px-3 py-2 rounded-xl bg-white/80 border border-slate-300 text-slate-800">
                    <option value="Tersedia">Tersedia</option>
                    <option value="Maintenance">Maintenance</option>
                </select>
            </div>
            <div>
                <label class="block text-slate-600 mb-1 font-bold">Daftar Game</label>
                <input type="text" name="daftar_game" placeholder="FC 24, PES 2024, TEKKEN 8" class="w-full px-3 py-2 rounded-xl bg-white/80 border border-slate-300 text-slate-800">
            </div>
            <button type="submit" class="w-full py-3 rounded-2xl bg-slate-900 text-white font-bold shadow">
                Simpan Unit Baru
            </button>
        </form>
    </div>
</div>

<!-- MODAL: EDIT UNIT KONSOL -->
<div id="modalEditUnit" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 flex items-center justify-center hidden">
    <div class="glass-card p-6 rounded-3xl max-w-md w-full space-y-4">
        <div class="flex justify-between items-center border-b border-slate-200/60 pb-3">
            <h3 class="font-bold text-slate-900 text-sm">Edit Unit Konsol</h3>
            <button onclick="document.getElementById('modalEditUnit').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">✕</button>
        </div>
        <form method="POST" action="index.php" onsubmit="handleAjaxFormSubmit(event)" class="space-y-3 text-xs">
            <input type="hidden" name="action" value="edit_unit">
            <input type="hidden" name="unit_id" id="edit_unit_id">
            <div>
                <label class="block text-slate-600 mb-1 font-bold">Kode Unit</label>
                <input type="text" name="kode_unit" id="edit_unit_kode" class="w-full px-3 py-2 rounded-xl bg-white/80 border border-slate-300 text-slate-800" required>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-slate-600 mb-1 font-bold">Jenis Konsol</label>
                    <select name="jenis_konsol" id="edit_unit_jenis" class="w-full px-3 py-2 rounded-xl bg-white/80 border border-slate-300 text-slate-800">
                        <option value="PS5">PS5</option>
                        <option value="PS4">PS4</option>
                        <option value="PS3">PS3</option>
                    </select>
                </div>
                <div>
                    <label class="block text-slate-600 mb-1 font-bold">Tarif / Jam (Rp)</label>
                    <input type="number" name="tarif_per_jam" id="edit_unit_tarif" step="1000" class="w-full px-3 py-2 rounded-xl bg-white/80 border border-slate-300 text-slate-800" required>
                </div>
            </div>
            <div>
                <label class="block text-slate-600 mb-1 font-bold">Status Unit</label>
                <select name="status" id="edit_unit_status" class="w-full px-3 py-2 rounded-xl bg-white/80 border border-slate-300 text-slate-800">
                    <option value="Tersedia">Tersedia</option>
                    <option value="Digunakan">Digunakan</option>
                    <option value="Maintenance">Maintenance</option>
                </select>
            </div>
            <div>
                <label class="block text-slate-600 mb-1 font-bold">Daftar Game</label>
                <input type="text" name="daftar_game" id="edit_unit_game" class="w-full px-3 py-2 rounded-xl bg-white/80 border border-slate-300 text-slate-800">
            </div>
            <button type="submit" class="w-full py-3 rounded-2xl gradient-blue-indigo text-white font-bold shadow">
                Perbarui Unit
            </button>
        </form>
    </div>
</div>
