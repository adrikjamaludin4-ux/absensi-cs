<?php

namespace Tests\Feature;

use App\Models\AttendanceSetting;
use App\Models\User;
use App\services\AttendanceLocationService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceSettingTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_attendance_setting_is_created_automatically(): void
    {
        $setting = AttendanceSetting::current();

        $this->assertSame('05:00:00', $setting->jam_masuk_mulai);
        $this->assertSame('05:30:00', $setting->jam_masuk_selesai);
        $this->assertSame('15:00:00', $setting->jam_pulang_mulai);
        $this->assertSame('18:00:00', $setting->jam_pulang_selesai);
    }

    public function test_admin_can_update_attendance_settings_and_validation_works(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        // Validasi urutan waktu gagal
        $invalid = $this->actingAs($admin)->put(route('admin.attendance-settings.update'), [
            'jam_masuk_mulai'    => '06:00',
            'jam_masuk_selesai'  => '05:30',
            'jam_pulang_mulai'   => '16:15',
            'jam_pulang_selesai' => '17:45',
        ]);
        $invalid->assertSessionHasErrors('jam_masuk_selesai');

        // Update valid (ubah jam pulang menjadi 16:15 - 17:45)
        $valid = $this->actingAs($admin)->put(route('admin.attendance-settings.update'), [
            'jam_masuk_mulai'    => '05:10',
            'jam_masuk_selesai'  => '05:45',
            'jam_pulang_mulai'   => '16:15',
            'jam_pulang_selesai' => '17:45',
        ]);

        $valid->assertRedirect(route('admin.attendance-settings.edit'));
        $valid->assertSessionHas('success');

        $setting = AttendanceSetting::current();
        $this->assertSame('05:10:00', $setting->jam_masuk_mulai);
        $this->assertSame('05:45:00', $setting->jam_masuk_selesai);
        $this->assertSame('16:15:00', $setting->jam_pulang_mulai);
        $this->assertSame('17:45:00', $setting->jam_pulang_selesai);
    }

    public function test_cs_dashboard_and_attendance_gate_follow_dynamic_settings(): void
    {
        $cs = User::factory()->create(['role' => 'cs']);

        AttendanceSetting::current()->update([
            'jam_masuk_mulai'    => '05:10:00',
            'jam_masuk_selesai'  => '05:45:00',
            'jam_pulang_mulai'   => '16:15:00',
            'jam_pulang_selesai' => '17:45:00',
        ]);

        // Set waktu simulasi ke 16:20 WIB (dalam rentang pulang baru 16:15 - 17:45)
        Carbon::setTestNow(Carbon::create(2026, 12, 21, 16, 20, 0, 'Asia/Jakarta'));

        $service = app(AttendanceLocationService::class);
        $status = $service->getTimeStatusForUser($cs->id);

        $this->assertTrue($status['can_clock_out']);
        $this->assertSame('pulang', $status['action_type']);
        $this->assertSame('16.15 - 17.45 WIB', $status['pulang_range']);

        $dashboard = $this->actingAs($cs)->get(route('dashboard.cs'));
        $dashboard->assertStatus(200);
        $dashboard->assertSee('05.10-05.45');
        $dashboard->assertSee('16.15-17.45');

        $absensi = $this->actingAs($cs)->get(route('absensi.cs'));
        $absensi->assertStatus(200);
        $absensi->assertSee('16.15 - 17.45 WIB');

        // Set waktu simulasi ke 17:46 WIB (1 menit setelah batas akhir pulang)
        Carbon::setTestNow(Carbon::create(2026, 12, 21, 17, 46, 0, 'Asia/Jakarta'));
        $closedStatus = $service->getTimeStatusForUser($cs->id);
        $this->assertFalse($closedStatus['can_clock_out']);

        Carbon::setTestNow();
    }
}
