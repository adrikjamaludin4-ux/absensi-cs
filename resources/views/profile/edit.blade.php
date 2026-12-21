
@extends('layouts.app')

@section('title', 'Profil Saya | Presensi Cleaning Service')
@section('page_title', 'Profil Saya')
@section('page_subtitle', 'Kelola informasi akun Anda')

@section('content')
<div class="p-5 md:p-8 space-y-6">

            <!-- Kartu informasi akun -->
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="bg-blue-900 p-6 text-white">
                    <div class="flex flex-wrap items-center gap-4">
                        @if(auth()->user()->foto)
                            <img src="{{ asset('storage/' . auth()->user()->foto) }}"
                                 alt="{{ auth()->user()->name }}"
                                 class="h-16 w-16 rounded-2xl object-cover border-2 border-orange-400">
                        @else
                            <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-orange-400 text-2xl font-bold text-blue-950">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @endif
                        <div>
                            <h3 class="text-xl font-bold">{{ auth()->user()->name }}</h3>
                            <span class="mt-2 inline-block rounded-full bg-white/15 px-3 py-1 text-xs font-semibold">
                                {{ strtoupper(auth()->user()->role) }}
                            </span>
                        </div>
                    </div>
                </div>

                @php
                    $ttlParts = [];
                    if (auth()->user()->tempat_lahir) {
                        $ttlParts[] = auth()->user()->tempat_lahir;
                    }
                    if (auth()->user()->tanggal_lahir) {
                        $ttlParts[] = auth()->user()->tanggal_lahir->locale('id')->translatedFormat('d F Y');
                    }
                    $ttlDisplay = count($ttlParts) > 0 ? implode(', ', $ttlParts) : '-';
                @endphp

                <div class="grid gap-4 p-6 sm:grid-cols-2">
                    <div>
                        <p class="text-sm text-slate-500">Nama Pengguna</p>
                        <p class="mt-1 font-semibold">{{ auth()->user()->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Peran Akun</p>
                        <p class="mt-1 font-semibold">{{ strtoupper(auth()->user()->role) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Tempat, Tanggal Lahir</p>
                        <p class="mt-1 font-semibold">{{ $ttlDisplay }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">Nomor WhatsApp</p>
                        <p class="mt-1 font-semibold">{{ auth()->user()->no_whatsapp ?: '-' }}</p>
                    </div>
                </div>
            </section>

            <!-- Form edit profil -->
            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="border-b border-slate-200 pb-4">
                    <h3 class="text-lg font-bold text-slate-800">Informasi Profil</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Perbarui foto profil, nama pengguna, tempat & tanggal lahir, serta nomor WhatsApp Anda.
                    </p>
                </div>

                <div class="mt-6 max-w-2xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </section>

        </div>
@endsection
