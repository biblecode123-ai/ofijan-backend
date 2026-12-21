<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sponsorship ads: daily totals per campaign, creative, placement and
 * channel. Kept forever (raw events are pruned).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ad_campaign_daily_statistics')) {
            return;
        }

        Schema::create('ad_campaign_daily_statistics', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('campaign_id');
            $table->unsignedBigInteger('creative_id');
            $table->unsignedBigInteger('placement_id');
            $table->string('channel', 16)->default('website');
            $table->date('date');
            $table->unsignedBigInteger('served')->default(0);
            $table->unsignedBigInteger('impressions')->default(0);
            $table->unsignedBigInteger('unique_impressions')->default(0);
            $table->unsignedBigInteger('clicks')->default(0);
            $table->unsignedBigInteger('dismissals')->default(0);
            $table->timestamps();

            $table->unique(['campaign_id', 'creative_id', 'placement_id', 'channel', 'date'], 'ad_daily_stats_unique');
            $table->index(['date', 'campaign_id'], 'ad_daily_stats_date_idx');
            $table->index(['placement_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ad_campaign_daily_statistics');
    }
};
