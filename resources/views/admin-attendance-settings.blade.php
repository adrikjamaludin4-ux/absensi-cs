<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Jam Absensi | Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 text-slate-800 antialiased">
<div class="min-h-screen md:flex">

    <!-- SIDEBAR -->
    <aside class="flex w-full flex-col bg-blue-900 text-white md:min-h-screen md:w-64 md:shrink-0">
        <div class="flex items-center gap-3 border-b border-blue-800 px-6 py-6">
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-500 text-2xl text-white font-bold">
                🏢
            </div>
            <div>
                <h1 class="text-lg font-bold">Presensi CS</h1>
                <p class="text-xs text-blue-200">Presensi Cleaning Service • Monitoring</p>
            </div>
        </div>

        <nav class="flex flex-wrap gap-2 p-4 md:flex-1 md:flex-col">
            <p class="hidden px-3 pb-2 pt-3 text-xs font-semibold uppercase tracking-widest text-blue-300 md:block">
                Menu Administrator
            </p>

            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-blue-100 transition hover:bg-blue-800">
                <span>▦</span> Dashboard & Rekap
            </a>

            <a href="{{ route('admin.tasks.index') }}"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-blue-100 transition hover:bg-blue-800">
                <span>📋</span> Manajemen Penugasan
            </a>

            <a href="{{ route('dashboard') }}#monitoring"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-blue-100 transition hover:bg-blue-800">
                <span>◷</span> Data Presensi CS
            </a>

            <a href="{{ route('dashboard') }}#pengajuan-izin"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-blue-100 transition hover:bg-blue-800">
                <span>📝</span> Data Izin / Sakit
            </a>

            <a href="{{ route('admin.cs-accounts.index') }}"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-blue-100 transition hover:bg-blue-800">
                <span>👥</span> Manajemen Akun CS
            </a>

            <a href="{{ route('admin.attendance-settings.edit') }}"
               class="flex items-center gap-3 rounded-xl bg-blue-800 px-4 py-3 font-semibold text-white shadow-sm">
                <span>⏰</span> Pengaturan Jam Absensi
            </a>

            <a href="{{ route('profile.edit') }}"
               class="block rounded-xl px-4 py-3 text-blue-100 transition hover:bg-blue-800">
                <span>👤</span> Profil Saya
            </a>

            <div class="mt-auto hidden rounded-2xl border border-blue-800 bg-blue-950 p-4 md:block">
                <p class="text-sm font-semibold">Jam Operasional Dinamis</p>
                <p class="mt-1 text-xs leading-5 text-blue-300">
                    Atur jam mulai dan batas akhir presensi masuk serta pulang secara presisi.
                </p>
                <div class="mt-3 flex items-center gap-2 text-xs text-emerald-400">
                    <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Sistem Aktif
                </div>
            </div>
        </nav>
    </aside>

    <!-- KONTEN UTAMA -->
    <div class="min-w-0 flex-1">

        <!-- HEADER -->
        <header class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 bg-white px-5 py-5 md:px-8">
            <div>
                <p class="text-sm text-slate-500">Sistem Informasi Presensi & Monitoring CS</p>
                <h2 class="mt-1 text-xl font-bold text-slate-800 md:text-2xl">
                    Pengaturan Jam Absensi
                </h2>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('profile.edit') }}"
                   class="flex items-center gap-3 rounded-xl p-2 transition hover:bg-slate-50">
                    <div class="hidden text-right sm:block">
                        <p class="text-sm font-semibold">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-500">Administrator</p>
                    </div>
                    <div class="flex h-11 w-11 items-center justify-center rounded-full bg-orange-100 font-bold uppercase text-orange-600">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="rounded-xl bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-200">
                        Keluar
                    </button>
                </form>
            </div>
        </header>

        <!-- MAIN CONTENT -->
        <main class="mx-auto max-w-3xl p-5 md:p-8 space-y-6">

            @if(session('success'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-800">
                    <p class="font-semibold">Terjadi kesalahan validasi:</p>
                    <ul class="mt-1 list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="border-b border-slate-200 pb-4">
                    <h3 class="text-lg font-bold text-slate-800">Konfigurasi Waktu Presensi (WIB)</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Perubahan jam dan menit akan langsung diterapkan pada dashboard dan halaman presensi Cleaning Service.
                    </p>
                </div>

                <form method="POST" action="{{ route('admin.attendance-settings.update') }}" class="mt-6 space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Sesi Presensi Masuk -->
                    <div class="rounded-xl border border-blue-100 bg-blue-50/50 p-5">
                        <h4 class="text-sm font-bold uppercase tracking-wider text-blue-900">Sesi Presensi Masuk</h4>
                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="jam_masuk_mulai" class="block text-sm font-semibold text-slate-700">
                                    Jam Mulai Presensi Masuk
                                </label>
                                <input type="time"
                                       id="jam_masuk_mulai"
                                       name="jam_masuk_mulai"
                                       value="{{ old('jam_masuk_mulai', substr($setting->jam_masuk_mulai, 0, 5)) }}"
                                       required
                                       class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                            </div>

                            <div>
                                <label for="jam_masuk_selesai" class="block text-sm font-semibold text-slate-700">
                                    Jam Batas Akhir Presensi Masuk
                                </label>
                                <input type="time"
                                       id="jam_masuk_selesai"
                                       name="jam_masuk_selesai"
                                       value="{{ old('jam_masuk_selesai', substr($setting->jam_masuk_selesai, 0, 5)) }}"
                                       required
                                       class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                            </div>
                        </div>
                    </div>

                    <!-- Sesi Presensi Pulang -->
                    <div class="rounded-xl border border-orange-100 bg-orange-50/50 p-5">
                        <h4 class="text-sm font-bold uppercase tracking-wider text-orange-900">Sesi Presensi Pulang</h4>
                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="jam_pulang_mulai" class="block text-sm font-semibold text-slate-700">
                                    Jam Mulai Presensi Pulang
                                </label>
                                <input type="time"
                                       id="jam_pulang_mulai"
                                       name="jam_pulang_mulai"
                                       value="{{ old('jam_pulang_mulai', substr($setting->jam_pulang_mulai, 0, 5)) }}"
                                       required
                                       class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-200">
                            </div>

                            <div>
                                <label for="jam_pulang_selesai" class="block text-sm font-semibold text-slate-700">
                                    Jam Batas Akhir Presensi Pulang
                                </label>
                                <input type="time"
                                       id="jam_pulang_selesai"
                                       name="jam_pulang_selesai"
                                       value="{{ old('jam_pulang_selesai', substr($setting->jam_pulang_selesai, 0, 5)) }}"
                                       required
                                       class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-200">
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit"
                                class="rounded-xl bg-blue-900 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">
                            Simpan Pengaturan Jam
                        </button>
                    </div>
                </form>
            </div>

        </main>
    </div>
</div>
</body>
</html>
