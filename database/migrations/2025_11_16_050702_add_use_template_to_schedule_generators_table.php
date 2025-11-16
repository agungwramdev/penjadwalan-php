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
        Schema::table('schedule_generators', function (Blueprint $table) {
            // 'fixed' = gunakan template yang sama setiap minggu
            // 'random' = acak jadwal setiap minggu (mode lama)
            $table->enum('schedule_mode', ['fixed', 'random'])->default('fixed')->comment('Cara generate jadwal: fixed (template sama) atau random (acak)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('schedule_generators', function (Blueprint $table) {
            $table->dropColumn('schedule_mode');
        });
    }
};
