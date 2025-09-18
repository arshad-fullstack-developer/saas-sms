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
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id');
            $table->string('site_title')->default('SchoolSaaS');
            $table->string('primary_color')->default('#3B82F6');
            $table->string('secondary_color')->default('#8B5CF6');
            $table->string('accent_color')->default('#10B981');
            $table->string('text_color')->default('#1F2937');
            $table->string('background_color')->default('#FFFFFF');
            $table->boolean('dark_mode')->default(false);
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->unique('tenant_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
