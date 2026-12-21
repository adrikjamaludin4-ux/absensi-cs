@extends('layouts.app')

@section('title', 'Data Izin / Sakit | Admin')
@section('page_title', 'Data Izin / Sakit')
@section('page_subtitle', 'Monitoring Pengajuan Ketidakhadiran Petugas Cleaning Service')

@section('content')
<div class="p-5 md:p-8 space-y-6">

    <!-- Filter Kategori -->
    <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div>
            <h3 class="text-base font-bold text-slate-800">Daftar Pengajuan Ketidakhadiran</h3>
            <p class="text-xs text-slate-500">Filter berdasarkan kategori izin, sakit, atau keperluan mendesak.</p>
        </div>

        <form method="GET" action="{{ route('admin.leave-requests.index') }}" class="flex flex-wrap items-center gap-3">
            <select name="kategori"
                    class="rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                <option value="">Semua Kategori</option>
                <option value="Izin" {{ $kategori === 'Izin' ? 'selected' : '' }}>Izin</option>
                <option value="Sakit" {{ $kategori === 'Sakit' ? 'selected' : '' }}>Sakit</option>
                <option value="Mendesak" {{ $kategori === 'Mendesak' ? 'selected' : '' }}>Mendesak</option>
            </select>
            <button type="submit"
                    class="rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-800">
                Filter
            </button>
        </form>
    </div>

    <!-- Tabel Data Izin / Sakit -->
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-4">No</th>
                        <th class="px-5 py-4">Nama Petugas</th>
                        <th class="px-5 py-4">Tanggal Izin</th>
                        <th class="px-5 py-4">Kategori</th>
                        <th class="px-5 py-4">Alasan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($leaveRequests as $index => $leave)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4 text-slate-500">{{ $leaveRequests->firstItem() + $index }}</td>
                            <td class="px-5 py-4 font-semibold text-slate-800">{{ $leave->user?->name ?? '-' }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ \Carbon\Carbon::parse($leave->date)->format('d M Y') }}</td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">
                                    {{ $leave->kategori }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-slate-600">{{ $leave->alasan }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">
                                Belum ada data pengajuan izin / sakit.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($leaveRequests->hasPages())
            <div class="border-t border-slate-200 px-5 py-4">
                {{ $leaveRequests->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
