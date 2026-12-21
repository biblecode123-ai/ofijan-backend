<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sponsorship ads: signed agreements (contracts) with an advertiser.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ad_agreements')) {
            return;
        }

        Schema::create('ad_agreements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('advertiser_id')->constrained('advertisers')->cascadeOnDelete();
            $table->string('agreement_number', 50)->unique();
            $table->string('title');
            $table->text('description')->nullable();
            $table->decimal('total_amount', 14, 2)->default(0);
            $table->char('currency', 3)->default('ETB');
            $table->date('start_date');
            $table->date('end_date');
            $table->text('payment_terms')->nullable();
            $table->json('channels')->nullable();
            $table->json('placement_keys')->nullable();
            $table->text('target_audience')->nullable();
            $table->text('deliverables')->nullable();
            $table->text('special_conditions')->nullable();
            $table->text('internal_notes')->nullable();
            $table->boolean('allow_exclusive')->default(false);
            // draft|pending|approved|active|completed|cancelled|expired
            $table->string('agreement_status', 20)->default('draft');
            // unpaid|partially_paid|paid|refunded|cancelled
            $table->string('payment_status', 20)->default('unpaid');
            $table->text('status_reason')->nullable();
            $table->string('contract_path')->nullable();
            $table->string('contract_original_name')->nullable();
            $table->string('contract_mime', 100)->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['advertiser_id', 'agreement_status']);
            $table->index('agreement_status');
            $table->index('payment_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ad_agreements');
    }
};
