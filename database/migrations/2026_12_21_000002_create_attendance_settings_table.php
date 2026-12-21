<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('attendance_settings', function (Blueprint $table) {
            $table->id();
            $table->time('jam_masuk_mulai')->default('05:00:00');
            $table->time('jam_masuk_selesai')->default('05:30:00');
            $table->time('jam_pulang_mulai')->default('15:00:00');
            $table->time('jam_pulang_selesai')->default('18:00:00');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_settings');
    }
};
