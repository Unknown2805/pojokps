<!-- FLASH NOTIFICATION ALERTS -->
<?php if (!empty($_SESSION['flash_success'])): ?>
    <div class="p-4 rounded-2xl bg-emerald-500/20 border border-emerald-500/40 text-emerald-800 text-xs font-bold flex items-center gap-2 shadow-sm mb-4">
        <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600"></i> <?= htmlspecialchars($_SESSION['flash_success']) ?>
    </div>
    <?php unset($_SESSION['flash_success']); ?>
<?php endif; ?>

<?php if (!empty($_SESSION['flash_error'])): ?>
    <div class="p-4 rounded-2xl bg-rose-500/20 border border-rose-500/40 text-rose-800 text-xs font-bold flex items-center gap-2 shadow-sm mb-4">
        <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600"></i> <?= htmlspecialchars($_SESSION['flash_error']) ?>
    </div>
    <?php unset($_SESSION['flash_error']); ?>
<?php endif; ?>

<!-- Dynamic Toast Container -->
<div id="toastContainer" class="fixed bottom-6 right-6 z-50 flex flex-col gap-2"></div>
