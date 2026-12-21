<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sponsorship ads: campaigns (what runs, when, where and how often).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ad_campaigns')) {
            return;
        }

        Schema::create('ad_campaigns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('advertiser_id')->constrained('advertisers')->cascadeOnDelete();
            $table->foreignId('agreement_id')->nullable()->constrained('ad_agreements')->nullOnDelete();
            $table->string('campaign_name');
            $table->text('campaign_description')->nullable();
            $table->string('campaign_type', 20)->default('sponsorship'); // sponsorship|banner|popup|video|text
            $table->dateTime('start_at');
            $table->dateTime('end_at');
            // draft|pending_approval|approved|scheduled|running|paused|completed|rejected|cancelled
            $table->string('campaign_status', 20)->default('draft');
            $table->unsignedTinyInteger('priority')->default(50);
            $table->string('delivery_mode', 10)->default('even'); // even|asap
            $table->unsignedInteger('frequency_cap_daily')->nullable();
            $table->unsignedInteger('frequency_cap_total')->nullable();
            $table->unsignedInteger('cooldown_seconds')->nullable();
            $table->unsignedInteger('daily_limit')->nullable();
            $table->unsignedBigInteger('total_impression_target')->nullable();
            $table->unsignedBigInteger('total_click_target')->nullable();
            $table->text('agreement_exception_reason')->nullable();
            $table->text('payment_override_reason')->nullable();
            $table->foreignId('payment_override_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('rejection_reason')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->boolean('is_legacy')->default(false);
            $table->unsignedBigInteger('legacy_ad_id')->nullable()->unique();
            $table->timestamp('submitted_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('activated_at')->nullable();
            $table->timestamp('paused_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['campaign_status', 'start_at', 'end_at'], 'ad_campaigns_delivery_idx');
            $table->index('agreement_id');
            $table->index('priority');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ad_campaigns');
    }
};
