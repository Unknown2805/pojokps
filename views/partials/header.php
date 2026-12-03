<!-- Top Header Glass Pill -->
<header class="flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-black text-slate-900 tracking-wide">PapsCordi Light Analytics</h2>
        <p class="text-xs text-slate-500 font-medium">POJOK PS Management System & Real-Time CRUD Engine</p>
    </div>
    <div class="flex items-center gap-4">
        <!-- Theme Switcher Button -->
        <button onclick="toggleTheme()" class="glass-pill px-4 py-2 rounded-2xl flex items-center gap-2 shadow-sm text-xs font-bold hover:scale-105 transition cursor-pointer">
            <i id="themeIcon" data-lucide="moon" class="w-4 h-4 text-indigo-600"></i>
            <span id="themeLabel" class="text-slate-700">Dark Mode</span>
        </button>

        <div class="glass-pill px-4 py-2 rounded-2xl flex items-center gap-3 shadow-sm">
            <span class="w-2.5 h-2.5 rounded-full bg-indigo-600 animate-ping"></span>
            <span class="text-xs text-slate-700 font-mono font-bold"><?= date('D, d M Y') ?></span>
        </div>
    </div>
</header>
