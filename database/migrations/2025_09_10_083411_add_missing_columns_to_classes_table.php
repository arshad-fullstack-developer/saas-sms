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
        Schema::table('classes', function (Blueprint $table) {
            // Add missing columns if they don't exist
            if (!Schema::hasColumn('classes', 'code')) {
                $table->string('code')->unique()->after('name');
            }
            if (!Schema::hasColumn('classes', 'room')) {
                $table->string('room')->nullable()->after('capacity');
            }
            if (!Schema::hasColumn('classes', 'start_time')) {
                $table->time('start_time')->nullable()->after('room');
            }
            if (!Schema::hasColumn('classes', 'end_time')) {
                $table->time('end_time')->nullable()->after('start_time');
            }
            if (!Schema::hasColumn('classes', 'schedule')) {
                $table->json('schedule')->nullable()->after('end_time');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('classes', function (Blueprint $table) {
            $table->dropColumn(['code', 'room', 'start_time', 'end_time', 'schedule']);
        });
    }
};
