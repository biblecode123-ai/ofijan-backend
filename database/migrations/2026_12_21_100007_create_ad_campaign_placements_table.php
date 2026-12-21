<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sponsorship ads: which placements (per channel) a campaign runs in.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ad_campaign_placements')) {
            return;
        }

        Schema::create('ad_campaign_placements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained('ad_campaigns')->cascadeOnDelete();
            $table->foreignId('placement_id')->constrained('ad_placements')->cascadeOnDelete();
            $table->string('channel', 16)->default('website'); // website|android
            $table->dateTime('start_at')->nullable();
            $table->dateTime('end_at')->nullable();
            $table->string('status', 20)->default('active'); // active|paused
            $table->timestamps();

            $table->unique(['campaign_id', 'placement_id', 'channel'], 'ad_campaign_placements_unique');
            $table->index(['placement_id', 'channel', 'status'], 'ad_campaign_placements_delivery_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ad_campaign_placements');
    }
};
