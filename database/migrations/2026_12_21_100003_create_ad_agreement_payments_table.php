<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sponsorship ads: payments recorded against an agreement (with receipts).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ad_agreement_payments')) {
            return;
        }

        Schema::create('ad_agreement_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agreement_id')->constrained('ad_agreements')->cascadeOnDelete();
            $table->decimal('amount_due', 14, 2)->nullable();
            $table->decimal('amount_paid', 14, 2);
            $table->char('currency', 3)->default('ETB');
            $table->date('payment_date');
            $table->string('payment_reference')->nullable();
            $table->string('payment_method', 100)->nullable();
            $table->text('internal_notes')->nullable();
            $table->string('receipt_path')->nullable();
            $table->string('receipt_original_name')->nullable();
            $table->string('receipt_mime', 100)->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['agreement_id', 'payment_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ad_agreement_payments');
    }
};
