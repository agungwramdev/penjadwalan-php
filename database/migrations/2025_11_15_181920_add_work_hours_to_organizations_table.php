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
        Schema::table('organizations', function (Blueprint $table) {
            $table->time('work_start_time')->default('07:00')->comment('Jam mulai kerja (default 07:00)');
            $table->time('work_end_time')->default('15:00')->comment('Jam akhir kerja (default 15:00)');
            $table->json('work_days')->default('["Monday","Tuesday","Wednesday","Thursday","Friday"]')->comment('Hari kerja dalam seminggu');
            $table->integer('daily_work_hours')->default(8)->comment('Total jam kerja per hari');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('organizations', function (Blueprint $table) {
            $table->dropColumn(['work_start_time', 'work_end_time', 'work_days', 'daily_work_hours']);
        });
    }
};
