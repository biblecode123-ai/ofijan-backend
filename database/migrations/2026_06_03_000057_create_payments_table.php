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
        // Check if table already exists
        if (! Schema::hasTable('payments')) {
            Schema::create('payments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('service_name');
                $table->decimal('amount', 10, 2);
                $table->string('currency', 3)->default('ETB');
                $table->string('transaction_reference')->unique();
                $table->string('chapa_tx_id')->nullable();
                $table->enum('payment_status', ['pending', 'completed', 'failed', 'cancelled'])->default('pending');
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();

                // Index for faster queries
                $table->index('user_id');
                $table->index('transaction_reference');
                $table->index('payment_status');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
