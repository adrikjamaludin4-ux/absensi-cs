<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceSetting extends Model
{
    protected $fillable = [
        'jam_masuk_mulai',
        'jam_masuk_selesai',
        'jam_pulang_mulai',
        'jam_pulang_selesai',
    ];

    /**
     * Ambil baris pengaturan aktif atau buat default jika belum ada.
     */
    public static function current(): self
    {
        return self::firstOrCreate([], [
            'jam_masuk_mulai'   => '05:00:00',
            'jam_masuk_selesai' => '05:30:00',
            'jam_pulang_mulai'  => '15:00:00',
            'jam_pulang_selesai'=> '18:00:00',
        ]);
    }
}
