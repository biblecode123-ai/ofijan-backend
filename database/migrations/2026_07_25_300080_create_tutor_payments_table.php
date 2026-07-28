<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tutor_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tutor_assignment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tutor_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('session_id')->nullable()->constrained('tutor_sessions')->nullOnDelete();

            $table->decimal('amount', 10, 2);
            $table->string('currency', 3)->default('ETB');
            $table->string('payment_method')->nullable();
            $table->string('transaction_reference')->nullable();
            $table->string('status')->default('pending'); // pending, completed, failed, refunded
            $table->timestamp('paid_at')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['tutor_profile_id', 'status']);
            $table->index(['tutor_assignment_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tutor_payments');
    }
};
