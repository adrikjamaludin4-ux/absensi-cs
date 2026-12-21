<?php

namespace App\Http\Controllers;

use App\Models\AttendanceSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminAttendanceSettingController extends Controller
{
    /**
     * Tampilkan halaman pengaturan jam presensi.
     */
    public function edit(): View
    {
        $setting = AttendanceSetting::current();

        return view('admin-attendance-settings', compact('setting'));
    }

    /**
     * Simpan pembaruan pengaturan jam presensi.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'jam_masuk_mulai'    => ['required', 'date_format:H:i'],
            'jam_masuk_selesai'  => ['required', 'date_format:H:i', 'after:jam_masuk_mulai'],
            'jam_pulang_mulai'   => ['required', 'date_format:H:i', 'after:jam_masuk_selesai'],
            'jam_pulang_selesai' => ['required', 'date_format:H:i', 'after:jam_pulang_mulai'],
        ], [
            'jam_masuk_selesai.after'  => 'Jam batas akhir presensi masuk harus lebih besar dari jam mulai presensi masuk.',
            'jam_pulang_mulai.after'   => 'Jam mulai presensi pulang harus lebih besar dari jam batas akhir presensi masuk.',
            'jam_pulang_selesai.after' => 'Jam batas akhir presensi pulang harus lebih besar dari jam mulai presensi pulang.',
        ]);

        $setting = AttendanceSetting::current();
        $setting->update([
            'jam_masuk_mulai'    => $validated['jam_masuk_mulai'] . ':00',
            'jam_masuk_selesai'  => $validated['jam_masuk_selesai'] . ':00',
            'jam_pulang_mulai'   => $validated['jam_pulang_mulai'] . ':00',
            'jam_pulang_selesai' => $validated['jam_pulang_selesai'] . ':00',
        ]);

        return redirect()
            ->route('admin.attendance-settings.edit')
            ->with('success', 'Pengaturan jam presensi berhasil diperbarui.');
    }
}
