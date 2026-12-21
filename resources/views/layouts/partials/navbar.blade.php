<header class="sticky top-0 z-20 flex items-center justify-between gap-4 border-b border-slate-200 bg-white px-4 py-4 shadow-sm sm:px-6 lg:px-8">
    <div class="flex items-center gap-3 min-w-0">
        <button type="button"
                onclick="openSidebar()"
                class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-100 lg:hidden"
                aria-label="Buka menu">
            ☰
        </button>
        <div class="min-w-0">
            <p class="truncate text-xs text-slate-500">@yield('page_subtitle', 'Sistem Informasi Presensi & Monitoring CS')</p>
            <h2 class="truncate text-lg font-bold text-slate-800 sm:text-xl">@yield('page_title', 'Dashboard')</h2>
        </div>
    </div>

    <div class="flex shrink-0 items-center gap-3">
        <a href="{{ route('profile.edit') }}"
           class="flex items-center gap-3 rounded-xl p-1.5 transition hover:bg-slate-50">
            <div class="hidden text-right sm:block">
                <p class="max-w-[160px] truncate text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</p>
                <p class="text-xs text-slate-500">
                    {{ auth()->user()->role === 'admin' ? 'Administrator' : (auth()->user()->role === 'satpam' ? 'Satpam' : 'Cleaning Service') }}
                </p>
            </div>
            @if(auth()->user()->foto)
                <img src="{{ asset('storage/' . auth()->user()->foto) }}"
                     alt="{{ auth()->user()->name }}"
                     class="h-10 w-10 shrink-0 rounded-full object-cover border border-slate-200">
            @else
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-orange-100 font-bold uppercase text-orange-600">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            @endif
        </a>

        <form method="POST" action="{{ route('logout') }}" class="shrink-0">
            @csrf
            <button type="submit"
                class="whitespace-nowrap rounded-xl bg-slate-100 px-3.5 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-200">
                Keluar
            </button>
        </form>
    </div>
</header>
