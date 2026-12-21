@extends('layouts.app')

@section('title', 'Dashboard Admin | Rekap Presensi & Penugasan Cleaning Service')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Sistem Informasi Presensi & Monitoring CS')
@section('content')


        <main class="mx-auto max-w-7xl space-y-7 p-5 md:p-8">

            <!-- FILTER TANGGAL & CETAK -->
            <section class="flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-white p-5 border border-slate-200 shadow-sm">
                <div>
                    <h3 class="text-base font-bold text-slate-800">Filter Data Presensi & Penugasan</h3>
                    <p class="text-xs text-slate-500">Menampilkan rekaman tanggal: <strong class="text-blue-900">{{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('l, d F Y') }}</strong></p>
                </div>

                <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-center gap-3">
                    <div class="flex items-center gap-2">
                        <label for="date" class="text-xs font-semibold text-slate-600">Pilih Tanggal:</label>
                        <input type="date" id="date" name="date" value="{{ $selectedDate }}"
                            class="rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <button type="submit"
                        class="rounded-xl bg-blue-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-900 shadow">
                        🔍 Tampilkan
                    </button>

                    <a href="{{ route('dashboard') }}"
                        class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                        Hari Ini
                    </a>

                    <a href="{{ route('admin.tasks.index') }}"
                        class="rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-950 shadow">
                        📋 Kelola Penugasan
                    </a>

                    <button type="button" onclick="window.print()"
                        class="rounded-xl bg-orange-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-orange-600 shadow">
                        🖨️ Cetak Rekap
                    </button>
                </form>
            </section>

            <!-- STATISTIK REAL-TIME (PRESENSI & TUGAS) -->
            <section>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">

                    <!-- Total CS -->
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-100 text-lg text-blue-700 font-bold">
                                👥
                            </div>
                            <span class="text-[10px] font-bold uppercase text-slate-400">TOTAL CS</span>
                        </div>
                        <p class="mt-3 text-[11px] text-slate-500 font-semibold uppercase">Petugas Terdaftar</p>
                        <div class="mt-1 flex items-end justify-between">
                            <h4 class="text-2xl font-bold text-slate-800">{{ $totalCs }}</h4>
                            <span class="text-xs font-medium text-blue-700">Orang</span>
                        </div>
                    </div>

                    <!-- Hadir (Masuk) -->
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100 text-lg text-emerald-700 font-bold">
                                🌅
                            </div>
                            <span class="text-[10px] font-bold uppercase text-emerald-600">MASUK</span>
                        </div>
                        <p class="mt-3 text-[11px] text-slate-500 font-semibold uppercase">Presensi Masuk</p>
                        <div class="mt-1 flex items-end justify-between">
                            <h4 class="text-2xl font-bold text-emerald-600">{{ $hadirCount }}</h4>
                            <span class="text-xs font-medium text-emerald-600">
                                {{ $totalCs > 0 ? round(($hadirCount / $totalCs) * 100) : 0 }}%
                            </span>
                        </div>
                    </div>

                    <!-- Selesai Pulang -->
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-100 text-lg text-indigo-700 font-bold">
                                🌇
                            </div>
                            <span class="text-[10px] font-bold uppercase text-indigo-600">PULANG</span>
                        </div>
                        <p class="mt-3 text-[11px] text-slate-500 font-semibold uppercase">Presensi Pulang</p>
                        <div class="mt-1 flex items-end justify-between">
                            <h4 class="text-2xl font-bold text-indigo-700">{{ $pulangCount }}</h4>
                            <span class="text-xs font-medium text-indigo-700">Petugas</span>
                        </div>
                    </div>

                    <!-- Izin / Sakit -->
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-100 text-lg text-purple-700 font-bold">
                                📝
                            </div>
                            <span class="text-[10px] font-bold uppercase text-purple-600">IZIN / SAKIT</span>
                        </div>
                        <p class="mt-3 text-[11px] text-slate-500 font-semibold uppercase">Ketidakhadiran</p>
                        <div class="mt-1 flex items-end justify-between">
                            <h4 class="text-2xl font-bold text-purple-700">{{ $izinCount }}</h4>
                            <span class="text-xs font-medium text-purple-700">Petugas</span>
                        </div>
                    </div>

                    <!-- Belum Hadir -->
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-100 text-lg text-amber-700 font-bold">
                                ⚠️
                            </div>
                            <span class="text-[10px] font-bold uppercase text-amber-700">BELUM MASUK</span>
                        </div>
                        <p class="mt-3 text-[11px] text-slate-500 font-semibold uppercase">Belum Absen</p>
                        <div class="mt-1 flex items-end justify-between">
                            <h4 class="text-2xl font-bold text-amber-700">{{ $belumHadirCount }}</h4>
                            <span class="text-xs font-medium text-amber-700">Petugas</span>
                        </div>
                    </div>

                    <!-- Tugas Selesai Hari Ini -->
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-teal-100 text-lg text-teal-700 font-bold">
                                📋
                            </div>
                            <span class="text-[10px] font-bold uppercase text-teal-600">TUGAS SELESAI</span>
                        </div>
                        <p class="mt-3 text-[11px] text-slate-500 font-semibold uppercase">Laporan Pengecekan</p>
                        <div class="mt-1 flex items-end justify-between">
                            <h4 class="text-2xl font-bold text-teal-700">{{ $completedTasksCount }}</h4>
                            <span class="text-xs font-medium text-teal-700">Laporan</span>
                        </div>
                    </div>

                </div>
            </section>

            <!-- TABEL MONITORING REKAP PRESENSI & PROGRES TUGAS REAL-TIME -->
            <section id="monitoring" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 p-5 md:p-6">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">Rekap Kehadiran & Progres Penugasan Cleaning Service</h3>
                        <p class="mt-1 text-xs text-slate-500">
                            Sinkronisasi status presensi (WIB), validasi foto selfie, koordinat GPS, serta progres tugas harian.
                        </p>
                    </div>
                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-800">
                        ● Sinkronisasi Real-time
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[950px] text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-600 border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Nama Petugas CS</th>
                                <th class="px-6 py-4 font-semibold">Tanggal</th>
                                <th class="px-6 py-4 font-semibold">Jam Masuk</th>
                                <th class="px-6 py-4 font-semibold">Jam Pulang</th>
                                <th class="px-6 py-4 font-semibold">Foto Selfie</th>
                                <th class="px-6 py-4 font-semibold">Status Kehadiran</th>
                                <th class="px-6 py-4 font-semibold text-center">Progres Tugas Hari Ini</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($rekapPetugas as $item)
                                @php
                                    $user = $item['user'];
                                    $att = $item['attendance'];
                                    $leave = $item['leave'];
                                    $tasksCompleted = $item['tasks_completed'];
                                    $totalTasks = $item['total_tasks'];
                                @endphp
                                <tr class="transition hover:bg-blue-50/40">
                                    <!-- Nama Petugas -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-orange-100 font-bold text-orange-700">
                                                {{ strtoupper(substr($user->name, 0, 2)) }}
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-800">{{ $user->name }}</p>
                                                <p class="text-xs text-slate-400">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Tanggal -->
                                    <td class="px-6 py-4 text-slate-600 whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('d M Y') }}
                                    </td>

                                    <!-- Jam Masuk -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if ($leave)
                                            <span class="rounded-full bg-purple-50 px-2.5 py-1 text-xs font-bold text-purple-700">
                                                {{ $leave->kategori }}
                                            </span>
                                        @elseif ($att && $att->clock_in)
                                            <div class="flex items-center gap-1.5 text-emerald-700 font-bold font-mono">
                                                <span>🌅</span> {{ $att->clock_in }} WIB
                                            </div>
                                        @else
                                            <span class="text-xs text-slate-400 italic">Belum absen</span>
                                        @endif
                                    </td>

                                    <!-- Jam Pulang -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if ($leave)
                                            <span class="text-xs text-purple-600 italic">Tidak bertugas</span>
                                        @elseif ($att && $att->clock_out)
                                            <div class="flex items-center gap-1.5 text-blue-700 font-bold font-mono">
                                                <span>🌇</span> {{ $att->clock_out }} WIB
                                            </div>
                                        @else
                                            <span class="text-xs text-slate-400 italic">Belum absen</span>
                                        @endif
                                    </td>

                                    <!-- Foto Selfie -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            @if ($leave && $leave->lampiran_url)
                                                <button type="button" onclick="showPhotoModal('{{ $leave->lampiran_url }}', 'Surat/Bukti {{ $leave->kategori }} - {{ $user->name }}')"
                                                    class="rounded-lg bg-purple-50 px-2.5 py-1 text-xs font-bold text-purple-700 hover:bg-purple-100 border border-purple-200">
                                                    📄 Surat Bukti
                                                </button>
                                            @endif

                                            @if ($att && $att->foto_masuk_url)
                                                <button type="button" onclick="showPhotoModal('{{ $att->foto_masuk_url }}', 'Foto Selfie Masuk - {{ $user->name }}')"
                                                    class="group relative inline-block">
                                                    <img src="{{ $att->foto_masuk_url }}" alt="Foto Masuk"
                                                        class="h-9 w-9 rounded-lg object-cover border border-emerald-300 shadow-sm transition group-hover:scale-110">
                                                    <span class="absolute -bottom-1 -right-1 rounded bg-emerald-600 px-1 text-[8px] font-bold text-white">In</span>
                                                </button>
                                            @endif

                                            @if ($att && $att->foto_pulang_url)
                                                <button type="button" onclick="showPhotoModal('{{ $att->foto_pulang_url }}', 'Foto Selfie Pulang - {{ $user->name }}')"
                                                    class="group relative inline-block">
                                                    <img src="{{ $att->foto_pulang_url }}" alt="Foto Pulang"
                                                        class="h-9 w-9 rounded-lg object-cover border border-blue-300 shadow-sm transition group-hover:scale-110">
                                                    <span class="absolute -bottom-1 -right-1 rounded bg-blue-600 px-1 text-[8px] font-bold text-white">Out</span>
                                                </button>
                                            @endif

                                            @if ((!$att || (!$att->foto_masuk_url && !$att->foto_pulang_url)) && (!$leave || !$leave->lampiran_url))
                                                <span class="text-xs text-slate-400 italic">-</span>
                                            @endif
                                        </div>
                                    </td>

                                    <!-- Status Kehadiran -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if ($leave)
                                            <span class="rounded-full bg-purple-100 px-3 py-1 text-xs font-bold text-purple-800">
                                                📝 {{ $leave->kategori }}
                                            </span>
                                        @elseif ($att && $att->clock_out)
                                            <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-bold text-blue-800">
                                                ✓ Selesai Pulang
                                            </span>
                                        @elseif ($att && $att->clock_in)
                                            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-800">
                                                ✓ Hadir (Bertugas)
                                            </span>
                                        @else
                                            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-800">
                                                ! Belum Hadir
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Progres Tugas Hari Ini -->
                                    <td class="px-6 py-4 text-center whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <span class="rounded-xl px-3 py-1 text-xs font-bold
                                                {{ $tasksCompleted > 0 ? 'bg-teal-100 text-teal-800' : 'bg-slate-100 text-slate-600' }}">
                                                {{ $tasksCompleted }} Tugas Selesai
                                            </span>
                                            <a href="#rekap-tugas" class="text-xs text-blue-700 hover:underline">
                                                Lihat Foto ↗
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-10 text-center text-slate-400">
                                        Tidak ditemukan petugas Cleaning Service yang terdaftar di sistem.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- REKAPITULASI PENUGASAN & BUKTI FOTO PENGERJAAN RUANGAN -->
            <div id="photoModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/75 p-4" onclick="closePhotoModal()">
    <div class="relative max-w-lg w-full bg-white rounded-2xl overflow-hidden shadow-2xl" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-200">
            <h4 id="photoModalTitle" class="font-bold text-slate-800 text-sm">Preview Lampiran</h4>
            <button type="button" onclick="closePhotoModal()" class="text-slate-400 hover:text-slate-600 text-xl font-bold">×</button>
        </div>
        <div class="p-4 bg-slate-900 flex items-center justify-center">
            <img id="photoModalImg" src="" alt="Lampiran" class="max-h-[70vh] w-auto rounded-lg object-contain">
        </div>
        <div class="p-3 text-right bg-slate-50 border-t border-slate-200">
            <button type="button" onclick="closePhotoModal()" class="rounded-xl bg-slate-200 px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-300">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
    function showPhotoModal(url, title) {
        document.getElementById('photoModalImg').src = url;
        document.getElementById('photoModalTitle').textContent = title || 'Preview Lampiran';
        document.getElementById('photoModal').classList.remove('hidden');
    }

    function closePhotoModal() {
        document.getElementById('photoModal').classList.add('hidden');
    }
</script>


@endsection
