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
        Schema::create('tenant_themes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->string('primary_color')->default('#8B5CF6');
            $table->string('secondary_color')->default('#A78BFA');
            $table->string('accent_color')->default('#C4B5FD');
            $table->string('background_color')->default('#F8FAFC');
            $table->string('text_color')->default('#1E293B');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->unique('tenant_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenant_themes');
    }
};
