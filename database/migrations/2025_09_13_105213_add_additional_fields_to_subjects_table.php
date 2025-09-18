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
        Schema::table('subjects', function (Blueprint $table) {
            $table->string('type', 50)->nullable()->after('credits');
            $table->string('difficulty_level', 20)->nullable()->after('type');
            $table->string('prerequisites', 500)->nullable()->after('difficulty_level');
            $table->string('department', 100)->nullable()->after('prerequisites');
            $table->string('instructor', 100)->nullable()->after('department');
            $table->text('objectives')->nullable()->after('instructor');
            $table->text('outline')->nullable()->after('objectives');
            $table->string('assessment_method', 50)->nullable()->after('outline');
            $table->string('grading_scale', 50)->nullable()->after('assessment_method');
            $table->integer('passing_grade')->nullable()->after('grading_scale');
            $table->integer('max_attempts')->nullable()->after('passing_grade');
            $table->string('academic_year', 20)->nullable()->after('is_active');
            $table->string('semester', 20)->nullable()->after('academic_year');
            $table->string('class_level', 30)->nullable()->after('semester');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
            $table->dropColumn([
                'type',
                'difficulty_level',
                'prerequisites',
                'department',
                'instructor',
                'objectives',
                'outline',
                'assessment_method',
                'grading_scale',
                'passing_grade',
                'max_attempts',
                'academic_year',
                'semester',
                'class_level',
            ]);
        });
    }
};
