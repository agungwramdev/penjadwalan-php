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
        Schema::create('schedule_generators', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->onDelete('cascade');
            $table->string('name')->comment('Nama generator/grup jadwal (misal: Kelas 1A)');
            $table->text('description')->nullable();
            $table->date('start_date')->comment('Tanggal mulai berlaku jadwal');
            $table->date('end_date')->comment('Tanggal akhir berlaku jadwal');
            $table->time('start_time')->comment('Jam mulai');
            $table->time('end_time')->comment('Jam akhir');
            $table->json('assigned_resources')->comment('Array of resource_id dengan assignment_hours_per_day');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('organization_id');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedule_generators');
    }
};
