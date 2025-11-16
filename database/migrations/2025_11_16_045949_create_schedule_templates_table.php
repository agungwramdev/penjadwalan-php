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
        // Tabel untuk menyimpan template jadwal per minggu
        Schema::create('schedule_template_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_generator_id')->constrained()->cascadeOnDelete();
            $table->string('day_of_week'); // Monday, Tuesday, etc
            $table->unsignedTinyInteger('week_number'); // 1-4 dalam bulan, atau 1-52 dalam tahun
            $table->foreignId('resource_id')->constrained()->cascadeOnDelete();
            $table->time('start_time'); // 07:30
            $table->time('end_time'); // 10:00
            $table->timestamps();

            $table->unique(['schedule_generator_id', 'day_of_week', 'week_number', 'resource_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedule_templates');
    }
};
