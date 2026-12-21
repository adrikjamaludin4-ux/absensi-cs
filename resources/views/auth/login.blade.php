<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Presensi Cleaning Service</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-950 via-blue-900 to-blue-800 text-slate-800 antialiased flex items-center justify-center p-4 sm:p-6 lg:p-10">

    <div class="w-full max-w-5xl overflow-hidden rounded-3xl bg-white shadow-2xl grid lg:grid-cols-12">

        <!-- PANEL KIRI / HERO (Desktop & Tablet) -->
        <section class="relative hidden lg:flex lg:col-span-6 flex-col justify-between bg-gradient-to-br from-blue-900 via-blue-800 to-blue-950 p-10 text-white overflow-hidden">
            <div class="absolute -right-16 -top-16 h-64 w-64 rounded-full bg-orange-500/20 blur-2xl"></div>
            <div class="absolute -bottom-20 -left-16 h-72 w-72 rounded-full bg-amber-400/15 blur-2xl"></div>

            <!-- Brand -->
            <div class="relative z-10 flex items-center gap-3.5">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-orange-500 text-2xl font-bold text-white shadow-lg">
                    🧹
                </div>
                <div>
                    <h1 class="text-lg font-extrabold tracking-wide">Presensi Cleaning Service</h1>
                    <p class="text-xs text-blue-200">Sistem Informasi Absensi & Monitoring</p>
                </div>
            </div>

            <!-- Ilustrasi & Headline -->
            <div class="relative z-10 my-auto py-6">
                <div class="mb-6 flex justify-center">
                    <img src="{{ asset('images/ilustrasi-presensi.svg') }}"
                         alt="Ilustrasi Presensi Cleaning Service"
                         class="w-full max-w-sm rounded-2xl bg-blue-950/40 p-3 border border-blue-700/50 shadow-xl">
                </div>

                <h2 class="text-3xl font-extrabold leading-tight">
                    Kerja Bersih, <span class="text-amber-400">Presensi Tertib.</span>
                </h2>
                <p class="mt-3 text-sm leading-6 text-blue-100">
                    Catat kehadiran harian, pantau jadwal kebersihan, dan laporkan hasil tugas Cleaning Service dengan cepat dan akurat.
                </p>
            </div>

            <p class="relative z-10 text-xs text-blue-300">
                © 2026 Presensi Cleaning Service
            </p>
        </section>

        <!-- PANEL KANAN / FORM LOGIN (Mobile-First) -->
        <main class="lg:col-span-6 flex flex-col justify-center p-6 sm:p-10 lg:p-12 bg-white">

            <!-- Header Mobile -->
            <div class="mb-6 flex items-center gap-3 lg:hidden">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-orange-500 text-xl text-white shadow-sm">
                    🧹
                </div>
                <div>
                    <h1 class="text-base font-extrabold text-blue-900">Presensi Cleaning Service</h1>
                    <p class="text-xs text-slate-500">Sistem Informasi Absensi</p>
                </div>
            </div>

            <div class="mb-6">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-800">
                    ● Portal Masuk Petugas
                </span>
                <h2 class="mt-3 text-2xl font-extrabold text-blue-950 sm:text-3xl">Selamat Datang!</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Pilih peran Anda, lalu masukkan nama pengguna dan kata sandi.
                </p>
            </div>

            @if (session('error'))
                <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <p class="font-bold">Akses Tidak Diizinkan</p>
                    <p class="mt-0.5 text-xs leading-5">{{ session('error') }}</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <p class="font-bold">Gagal Masuk</p>
                    <ul class="mt-1 list-disc list-inside text-xs space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="role" id="roleInput" value="{{ old('role', 'cs') }}">

                <!-- Pemilih Peran -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">
                        Masuk Sebagai
                    </label>
                    <div class="grid grid-cols-2 gap-3">
                        <button type="button"
                                onclick="selectRole('cs')"
                                id="btnRoleCs"
                                class="flex items-center justify-center gap-2 rounded-xl border-2 px-4 py-3 text-sm font-bold transition">
                            <span>🧹</span> Cleaning Service
                        </button>
                        <button type="button"
                                onclick="selectRole('admin')"
                                id="btnRoleAdmin"
                                class="flex items-center justify-center gap-2 rounded-xl border-2 px-4 py-3 text-sm font-bold transition">
                            <span>🛡️</span> Administrator
                        </button>
                    </div>
                </div>

                <!-- Nama Pengguna -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700">Nama Pengguna</label>
                    <input id="name"
                           type="text"
                           name="name"
                           value="{{ old('name') }}"
                           required
                           autofocus
                           placeholder="Masukkan nama pengguna Anda"
                           class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-800 transition focus:border-blue-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-200">
                </div>

                <!-- Sandi -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700">Kata Sandi</label>
                    <input id="password"
                           type="password"
                           name="password"
                           required
                           placeholder="Masukkan kata sandi"
                           class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-800 transition focus:border-blue-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-200">
                </div>

                <!-- Tombol Submit -->
                <button type="submit"
                        class="w-full rounded-xl bg-orange-500 px-5 py-3.5 text-sm font-bold text-white shadow-md transition hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-300">
                    Masuk ke Sistem →
                </button>
            </form>

            <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-900">
                <span class="font-bold">Tips Keamanan:</span> Gunakan akun sesuai peran Anda dan jangan bagikan kata sandi kepada orang lain.
            </div>
        </main>
    </div>

<script>
    function selectRole(role) {
        document.getElementById('roleInput').value = role;

        const btnCs = document.getElementById('btnRoleCs');
        const btnAdmin = document.getElementById('btnRoleAdmin');

        const activeClasses = ['border-blue-700', 'bg-blue-50', 'text-blue-900'];
        const inactiveClasses = ['border-slate-200', 'bg-white', 'text-slate-600', 'hover:bg-slate-50'];

        if (role === 'cs') {
            btnCs.classList.add(...activeClasses);
            btnCs.classList.remove(...inactiveClasses);
            btnAdmin.classList.add(...inactiveClasses);
            btnAdmin.classList.remove(...activeClasses);
        } else {
            btnAdmin.classList.add(...activeClasses);
            btnAdmin.classList.remove(...inactiveClasses);
            btnCs.classList.add(...inactiveClasses);
            btnCs.classList.remove(...activeClasses);
        }
    }

    selectRole(document.getElementById('roleInput').value || 'cs');
</script>
</body>
</html>
