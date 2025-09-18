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
        Schema::create('fee_collections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('fee_structure_id')->constrained()->onDelete('cascade');
            $table->string('receipt_number')->unique();
            $table->decimal('amount_paid', 10, 2);
            $table->decimal('amount_due', 10, 2);
            $table->decimal('concession_amount', 10, 2)->default(0);
            $table->date('payment_date');
            $table->enum('payment_method', ['cash', 'cheque', 'online', 'card']);
            $table->string('transaction_id')->nullable();
            $table->enum('status', ['paid', 'pending', 'partial', 'overdue'])->default('paid');
            $table->text('remarks')->nullable();
            $table->foreignId('collected_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fee_collections');
    }
};
