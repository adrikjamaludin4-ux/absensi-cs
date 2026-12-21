@extends('layouts.app')

@section('title', 'Manajemen Akun CS | Admin')
@section('page_title', 'Manajemen Akun Cleaning Service')
@section('page_subtitle', 'Sistem Informasi Presensi & Monitoring CS')

@section('content')
        <!-- MAIN CONTENT -->
        <div class="p-5 md:p-8 space-y-6">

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

            <!-- TOOLBAR: PENCARIAN & TOMBOL TAMBAH -->
            <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <form method="GET" action="{{ route('admin.cs-accounts.index') }}" class="flex flex-1 flex-wrap items-center gap-3 max-w-xl">
                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           placeholder="Cari nama, no. WhatsApp, atau tempat lahir..."
                           class="w-full sm:w-80 rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                    <button type="submit"
                            class="rounded-xl bg-blue-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800">
                        Cari
                    </button>
                    @if($search !== '')
                        <a href="{{ route('admin.cs-accounts.index') }}"
                           class="rounded-xl bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-200">
                            Reset
                        </a>
                    @endif
                </form>

                <button type="button"
                        onclick="openCreateModal()"
                        class="rounded-xl bg-orange-500 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-orange-600">
                    + Tambah Akun CS Baru
                </button>
            </div>

            <!-- TABEL DAFTAR AKUN CS -->
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-5 py-4">No</th>
                                <th class="px-5 py-4">Petugas CS</th>
                                <th class="px-5 py-4">Tempat, Tanggal Lahir</th>
                                <th class="px-5 py-4">Nomor WhatsApp</th>
                                <th class="px-5 py-4">Status Akun</th>
                                <th class="px-5 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($accounts as $index => $account)
                                @php
                                    $ttlParts = [];
                                    if ($account->tempat_lahir) {
                                        $ttlParts[] = $account->tempat_lahir;
                                    }
                                    if ($account->tanggal_lahir) {
                                        $ttlParts[] = $account->tanggal_lahir->locale('id')->translatedFormat('d F Y');
                                    }
                                    $ttlDisplay = count($ttlParts) > 0 ? implode(', ', $ttlParts) : '-';
                                @endphp
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-5 py-4 text-slate-500">
                                        {{ $accounts->firstItem() + $index }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            @if($account->foto)
                                                <img src="{{ asset('storage/' . $account->foto) }}"
                                                     alt="{{ $account->name }}"
                                                     class="h-10 w-10 rounded-full object-cover border border-slate-200">
                                            @else
                                                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-orange-100 font-bold uppercase text-orange-600">
                                                    {{ strtoupper(substr($account->name, 0, 1)) }}
                                                </div>
                                            @endif
                                            <span class="font-semibold text-slate-800">{{ $account->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-slate-600">
                                        {{ $ttlDisplay }}
                                    </td>
                                    <td class="px-5 py-4 text-slate-600">
                                        {{ $account->no_whatsapp ?: '-' }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex items-center rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                                            Aktif
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <button type="button"
                                                    onclick="openEditModal({{ $account->id }}, @js($account->name), @js($account->tempat_lahir ?? ''), @js($account->tanggal_lahir?->format('Y-m-d') ?? ''), @js($account->no_whatsapp ?? ''))"
                                                    class="rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700 transition hover:bg-blue-100">
                                                Edit
                                            </button>

                                            <form method="POST"
                                                  action="{{ route('admin.cs-accounts.destroy', $account) }}"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun CS ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="rounded-lg bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-100">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-10 text-center text-slate-500">
                                        Belum ada akun Cleaning Service yang ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($accounts->hasPages())
                    <div class="border-t border-slate-200 px-5 py-4">
                        {{ $accounts->links() }}
                    </div>
                @endif
            </div>

        </div>

<!-- MODAL TAMBAH AKUN CS -->
<div id="createModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
        <div class="flex items-center justify-between border-b border-slate-200 pb-4">
            <h3 class="text-lg font-bold text-slate-800">Tambah Akun CS Baru</h3>
            <button type="button" onclick="closeCreateModal()" class="text-slate-400 hover:text-slate-600 text-xl">&times;</button>
        </div>

        <form method="POST" action="{{ route('admin.cs-accounts.store') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-700">Foto Profil (Opsional)</label>
                <input type="file" name="foto" accept="image/jpeg,image/png,image/jpg"
                       class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-blue-700">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700">Nama Pengguna</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>

            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-semibold text-slate-700">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}" placeholder="Contoh: Ponorogo"
                           class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}"
                           class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700">Nomor WhatsApp</label>
                <input type="text" name="no_whatsapp" value="{{ old('no_whatsapp') }}" placeholder="Contoh: 081234567890"
                       class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700">Password</label>
                <input type="password" name="password" required minlength="6"
                       class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required minlength="6"
                       class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" onclick="closeCreateModal()"
                        class="rounded-xl bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-200">
                    Batal
                </button>
                <button type="submit"
                        class="rounded-xl bg-orange-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-orange-600">
                    Simpan Akun
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT AKUN CS -->
<div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
        <div class="flex items-center justify-between border-b border-slate-200 pb-4">
            <h3 class="text-lg font-bold text-slate-800">Edit Akun CS</h3>
            <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600 text-xl">&times;</button>
        </div>

        <form id="editForm" method="POST" action="" enctype="multipart/form-data" class="mt-5 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-semibold text-slate-700">Foto Profil Baru (Opsional)</label>
                <input type="file" name="foto" accept="image/jpeg,image/png,image/jpg"
                       class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-blue-700">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700">Nama Pengguna</label>
                <input type="text" id="editName" name="name" required
                       class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>

            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-semibold text-slate-700">Tempat Lahir</label>
                    <input type="text" id="editTempatLahir" name="tempat_lahir" placeholder="Contoh: Ponorogo"
                           class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700">Tanggal Lahir</label>
                    <input type="date" id="editTanggalLahir" name="tanggal_lahir"
                           class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700">Nomor WhatsApp</label>
                <input type="text" id="editNoWhatsapp" name="no_whatsapp" placeholder="Contoh: 081234567890"
                       class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700">Password Baru (Opsional)</label>
                <input type="password" name="password" minlength="6" placeholder="Kosongkan jika tidak ingin mengganti"
                       class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" minlength="6" placeholder="Ulangi password baru"
                       class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" onclick="closeEditModal()"
                        class="rounded-xl bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-200">
                    Batal
                </button>
                <button type="submit"
                        class="rounded-xl bg-blue-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">
                    Perbarui Akun
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openCreateModal() {
        const modal = document.getElementById('createModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeCreateModal() {
        const modal = document.getElementById('createModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openEditModal(id, name, tempatLahir, tanggalLahir, noWhatsapp) {
        document.getElementById('editForm').action = `/admin/akun-cs/${id}`;
        document.getElementById('editName').value = name;
        document.getElementById('editTempatLahir').value = tempatLahir;
        document.getElementById('editTanggalLahir').value = tanggalLahir;
        document.getElementById('editNoWhatsapp').value = noWhatsapp;

        const modal = document.getElementById('editModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditModal() {
        const modal = document.getElementById('editModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush
@endsection
