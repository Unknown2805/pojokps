<div class="space-y-8">
    <h2 class="text-xl font-bold text-slate-900">Laporan Finance & Shift End</h2>

    <div class="glass-card p-6 rounded-3xl space-y-4">
        <h3 class="font-bold text-sm text-slate-900">Transaksi Lunas Terakhir</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-200/50 uppercase text-[10px] text-slate-600 font-bold">
                    <tr>
                        <th class="p-3">ID</th>
                        <th class="p-3">Unit</th>
                        <th class="p-3">Total Biaya</th>
                        <th class="p-3">Kasir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/60 font-medium">
                    <?php
                    $completedTx = $pdo->query("SELECT t.*, u.kode_unit FROM transaksi t JOIN unit_konsol u ON t.unit_id = u.id WHERE t.status_pembayaran = 'Lunas' ORDER BY t.id DESC LIMIT 10")->fetchAll();
                    foreach ($completedTx as $t):
                    ?>
                        <tr>
                            <td class="p-3 font-mono font-bold text-indigo-600">#TX-<?= sprintf('%04d', $t['id']) ?></td>
                            <td class="p-3"><?= htmlspecialchars($t['kode_unit']) ?></td>
                            <td class="p-3 font-bold text-slate-900">Rp <?= number_format($t['total_biaya'], 0, ',', '.') ?></td>
                            <td class="p-3 text-slate-500"><?= htmlspecialchars($t['kasir_nama']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
