<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sponsorship ads: raw impression/click/dismiss events. Kept for the
 * retention window (config ads.event_retention_days) and pruned by
 * `php artisan ads:prune-events`; totals live in the daily statistics.
 * No foreign keys on purpose: it is an append-only log that is pruned.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ad_events')) {
            return;
        }

        Schema::create('ad_events', function (Blueprint $table) {
            $table->id();
            $table->string('event_type', 16); // impression|click|dismiss
            $table->unsignedBigInteger('campaign_id')->nullable();
            $table->unsignedBigInteger('creative_id')->nullable();
            $table->unsignedBigInteger('advertiser_id')->nullable();
            $table->unsignedBigInteger('placement_id')->nullable();
            $table->unsignedBigInteger('legacy_ad_id')->nullable();
            $table->string('channel', 16)->default('website');
            $table->string('viewer_hash', 64)->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('ip_hash', 64)->nullable();
            $table->string('token_hash', 64)->nullable();
            $table->string('idempotency_key', 64)->unique();
            $table->boolean('is_unique')->default(false);
            $table->dateTime('occurred_at');
            $table->timestamp('created_at')->nullable();

            // One event of each type per served item (tracking token).
            $table->unique(['token_hash', 'event_type'], 'ad_events_token_type_unique');
            $table->index(['viewer_hash', 'event_type', 'occurred_at'], 'ad_events_viewer_idx');
            $table->index(['campaign_id', 'event_type', 'occurred_at'], 'ad_events_campaign_idx');
            $table->index(['creative_id', 'event_type', 'occurred_at'], 'ad_events_creative_idx');
            $table->index(['legacy_ad_id', 'event_type'], 'ad_events_legacy_idx');
            $table->index('occurred_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ad_events');
    }
};
