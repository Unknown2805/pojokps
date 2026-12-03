<?php
$predictedClass = $_SESSION['predicted_class'] ?? $predictedClass ?? null;
unset($_SESSION['predicted_class']);
?>
<div class="space-y-8">
    <h2 class="text-xl font-bold text-slate-900">Decision Tree C4.5 ML Engine</h2>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="glass-card p-6 rounded-3xl space-y-4">
            <h3 class="font-bold text-sm text-slate-900">Struktur Pohon Keputusan C4.5</h3>
            <div class="p-4 rounded-2xl bg-slate-900 font-mono text-xs overflow-x-auto space-y-2 text-indigo-300 shadow-inner">
                <?php
                renderTreeHtml($modelTree);
                ?>
            </div>
        </div>

        <div class="glass-card p-6 rounded-3xl space-y-4">
            <h3 class="font-bold text-sm text-slate-900">Simulator Prediksi Risiko Booking</h3>
            <form method="POST" action="index.php?page=datamining" onsubmit="handleAjaxFormSubmit(event)" class="space-y-3 text-xs">
                <input type="hidden" name="action" value="predict_booking_status">
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-slate-600 mb-1 font-bold">Konsol</label>
                        <select name="p_jenis_konsol" class="w-full px-3 py-2 rounded-xl bg-white/80 border border-slate-300 text-slate-800">
                            <option value="PS5">PlayStation 5</option>
                            <option value="PS4">PlayStation 4</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-slate-600 mb-1 font-bold">Hari</label>
                        <select name="p_hari_booking" class="w-full px-3 py-2 rounded-xl bg-white/80 border border-slate-300 text-slate-800">
                            <option value="Weekend">Weekend</option>
                            <option value="Weekday">Weekday</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-slate-600 mb-1 font-bold">Jam Waktu</label>
                        <select name="p_jam_bin" class="w-full px-3 py-2 rounded-xl bg-white/80 border border-slate-300 text-slate-800">
                            <option value="Malam">Malam</option>
                            <option value="Siang">Siang</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-slate-600 mb-1 font-bold">Durasi</label>
                        <select name="p_durasi_bin" class="w-full px-3 py-2 rounded-xl bg-white/80 border border-slate-300 text-slate-800">
                            <option value="Panjang">Panjang (>4 Jam)</option>
                            <option value="Singkat">Singkat (1-2 Jam)</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-slate-600 mb-1 font-bold">Metode Pembayaran</label>
                        <select name="p_metode_pembayaran" class="w-full px-3 py-2 rounded-xl bg-white/80 border border-slate-300 text-slate-800">
                            <option value="QRIS">QRIS</option>
                            <option value="Transfer">Transfer</option>
                            <option value="Tunai">Tunai</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-slate-600 mb-1 font-bold">Status Keanggotaan</label>
                        <select name="p_status_keanggotaan" class="w-full px-3 py-2 rounded-xl bg-white/80 border border-slate-300 text-slate-800">
                            <option value="Member">Member</option>
                            <option value="non-Member">non-Member</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="w-full py-3 rounded-2xl gradient-magenta-pink font-bold text-white shadow">
                    Jalankan Inferensi ML
                </button>
            </form>

            <?php if ($predictedClass): ?>
                <div class="p-4 rounded-2xl bg-white/80 border border-pink-500/30 text-center shadow-sm">
                    <span class="text-xs text-slate-500 font-bold">Hasil Prediksi Status:</span>
                    <div class="text-2xl font-black text-pink-600 mt-1"><?= htmlspecialchars($predictedClass) ?></div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
