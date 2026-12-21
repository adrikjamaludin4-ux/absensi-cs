@extends('layouts.app')

@section('title', 'Pengaturan Jam Absensi | Admin')
@section('page_title', 'Pengaturan Jam Absensi')
@section('page_subtitle', 'Sistem Informasi Presensi & Monitoring CS')

@section('content')
        <!-- MAIN CONTENT -->
        <div class="mx-auto max-w-3xl p-5 md:p-8 space-y-6">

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

        </div>
@endsection
