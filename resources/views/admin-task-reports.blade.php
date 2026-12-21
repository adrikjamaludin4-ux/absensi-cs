@extends('layouts.app')

@section('title', 'Laporan Bukti Tugas | Admin')
@section('page_title', 'Laporan Bukti Tugas')
@section('page_subtitle', 'Galeri & Verifikasi Bukti Pengerjaan Fasilitas CS')

@section('content')
<div class="p-5 md:p-8 space-y-6">

    <!-- Filter Tanggal -->
    <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div>
            <h3 class="text-base font-bold text-slate-800">Filter Tanggal Laporan</h3>
            <p class="text-xs text-slate-500">Menampilkan bukti pengerjaan tugas pada tanggal terpilih.</p>
        </div>

        <form method="GET" action="{{ route('admin.task-reports.index') }}" class="flex flex-wrap items-center gap-3">
            <input type="date"
                   name="date"
                   value="{{ $selectedDate }}"
                   class="rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
            <button type="submit"
                    class="rounded-xl bg-blue-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-800">
                Tampilkan
            </button>
        </form>
    </div>

    <!-- Galeri Bukti Tugas -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        @if($taskSubmissions->isEmpty())
            <div class="py-12 text-center text-sm text-slate-500">
                Belum ada laporan bukti tugas pada tanggal {{ \Carbon\Carbon::parse($selectedDate)->format('d M Y') }}.
            </div>
        @else
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($taskSubmissions as $sub)
                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-50 flex flex-col">
                        @if($sub->photo_path)
                            <button type="button"
                                    onclick="showPhotoModal('{{ asset('storage/' . $sub->photo_path) }}', @js($sub->task?->title ?? 'Bukti Tugas'))"
                                    class="group relative block h-48 w-full overflow-hidden bg-slate-200">
                                <img src="{{ asset('storage/' . $sub->photo_path) }}"
                                     alt="Bukti Tugas"
                                     class="h-full w-full object-cover transition duration-200 group-hover:scale-105">
                            </button>
                        @endif
                        <div class="p-4 flex-1 flex flex-col justify-between space-y-2">
                            <div>
                                <p class="text-sm font-bold text-slate-800">{{ $sub->task?->title ?? 'Tugas Rutin' }}</p>
                                <p class="mt-1 text-xs text-slate-500">
                                    Petugas: <span class="font-semibold text-slate-700">{{ $sub->user?->name ?? '-' }}</span>
                                </p>
                                @if($sub->notes)
                                    <p class="mt-2 text-xs text-slate-600">{{ $sub->notes }}</p>
                                @endif
                            </div>
                            <p class="text-[11px] font-medium text-slate-400">
                                {{ $sub->created_at?->format('d M Y, H:i') }} WIB
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($taskSubmissions->hasPages())
                <div class="mt-6 border-t border-slate-200 pt-4">
                    {{ $taskSubmissions->links() }}
                </div>
            @endif
        @endif
    </div>

</div>

<!-- Modal Preview Foto -->
<div id="photoModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 p-4" onclick="closePhotoModal()">
    <div class="max-w-2xl w-full overflow-hidden rounded-2xl bg-white shadow-2xl" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between border-b border-slate-200 px-5 py-3">
            <h4 id="photoModalTitle" class="text-sm font-bold text-slate-800">Preview Bukti Tugas</h4>
            <button type="button" onclick="closePhotoModal()" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
        </div>
        <div class="p-4 bg-slate-900 flex items-center justify-center">
            <img id="photoModalImg" src="" alt="Bukti Tugas" class="max-h-[70vh] w-auto rounded-lg object-contain">
        </div>
    </div>
</div>

@push('scripts')
<script>
    function showPhotoModal(url, title) {
        document.getElementById('photoModalImg').src = url;
        document.getElementById('photoModalTitle').textContent = title || 'Preview Bukti Tugas';
        const modal = document.getElementById('photoModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
    function closePhotoModal() {
        const modal = document.getElementById('photoModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush
@endsection
