<div class="flex items-center justify-between border-b border-blue-800 px-6 py-5 shrink-0">
    <div class="flex items-center gap-3 min-w-0">
        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-orange-500 text-xl font-bold text-white">
            🏢
        </div>
        <div class="min-w-0">
            <h1 class="truncate text-base font-bold tracking-wide text-white">Presensi CS</h1>
            <p class="truncate text-xs text-blue-200">Panel Administrator</p>
        </div>
    </div>
    <button type="button" onclick="closeSidebar()" class="lg:hidden rounded-lg p-1.5 text-blue-200 hover:bg-blue-800 hover:text-white" aria-label="Tutup menu">
        ✕
    </button>
</div>

<nav class="flex-1 space-y-1.5 overflow-y-auto px-4 py-5">
    <p class="px-3 pb-2 text-xs font-semibold uppercase tracking-widest text-blue-300">
        Menu Administrator
    </p>

    <a href="{{ route('dashboard') }}"
       class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition {{ request()->routeIs('dashboard') ? 'bg-orange-500 font-semibold text-white shadow-sm' : 'text-blue-100 hover:bg-blue-800' }}">
        <span class="shrink-0">▦</span>
        <span class="truncate">Dashboard</span>
    </a>

    <a href="{{ route('admin.tasks.index') }}"
       class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition {{ request()->routeIs('admin.tasks.*') ? 'bg-orange-500 font-semibold text-white shadow-sm' : 'text-blue-100 hover:bg-blue-800' }}">
        <span class="shrink-0">📋</span>
        <span class="truncate">Manajemen Penugasan</span>
    </a>

    <a href="{{ route('admin.task-reports.index') }}"
       class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition {{ request()->routeIs('admin.task-reports.*') ? 'bg-orange-500 font-semibold text-white shadow-sm' : 'text-blue-100 hover:bg-blue-800' }}">
        <span class="shrink-0">📸</span>
        <span class="truncate">Laporan Bukti Tugas</span>
    </a>

    <a href="{{ route('admin.leave-requests.index') }}"
       class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition {{ request()->routeIs('admin.leave-requests.*') ? 'bg-orange-500 font-semibold text-white shadow-sm' : 'text-blue-100 hover:bg-blue-800' }}">
        <span class="shrink-0">📝</span>
        <span class="truncate">Data Izin / Sakit</span>
    </a>

    <a href="{{ route('admin.cs-accounts.index') }}"
       class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition {{ request()->routeIs('admin.cs-accounts.*') ? 'bg-orange-500 font-semibold text-white shadow-sm' : 'text-blue-100 hover:bg-blue-800' }}">
        <span class="shrink-0">👥</span>
        <span class="truncate">Manajemen Akun CS</span>
    </a>

    <a href="{{ route('admin.attendance-settings.edit') }}"
       class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition {{ request()->routeIs('admin.attendance-settings.*') ? 'bg-orange-500 font-semibold text-white shadow-sm' : 'text-blue-100 hover:bg-blue-800' }}">
        <span class="shrink-0">⏰</span>
        <span class="truncate">Pengaturan Jam Absensi</span>
    </a>

    <a href="{{ route('profile.edit') }}"
       class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition {{ request()->routeIs('profile.edit') ? 'bg-orange-500 font-semibold text-white shadow-sm' : 'text-blue-100 hover:bg-blue-800' }}">
        <span class="shrink-0">👤</span>
        <span class="truncate">Profil Saya</span>
    </a>
</nav>

<div class="shrink-0 p-4">
    <div class="rounded-2xl border border-blue-800 bg-blue-950 p-4">
        <p class="text-xs font-semibold text-blue-200">Waktu Server (WIB)</p>
        <p class="mt-1 text-sm font-bold text-white" data-server-clock>{{ now('Asia/Jakarta')->format('H:i:s') }} WIB</p>
        <div class="mt-2 flex items-center gap-2 text-xs text-emerald-400">
            <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
            Sistem Aktif
        </div>
    </div>
</div>
