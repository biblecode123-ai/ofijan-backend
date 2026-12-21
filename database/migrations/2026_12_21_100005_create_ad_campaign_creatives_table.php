<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sponsorship ads: the images, videos or texts a campaign shows.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ad_campaign_creatives')) {
            return;
        }

        Schema::create('ad_campaign_creatives', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained('ad_campaigns')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('media_type', 10)->default('image'); // image|video|text
            $table->string('media_path')->nullable();
            $table->string('media_mime', 100)->nullable();
            $table->unsignedBigInteger('media_size')->nullable();
            $table->string('thumbnail_path')->nullable();
            // Extra slides (legacy slideshows): [{path, media_type, caption, sort_order}]
            $table->json('media_items')->nullable();
            $table->boolean('is_slideshow')->default(false);
            $table->unsignedInteger('slideshow_timer')->default(5000);
            $table->string('click_url', 2048)->nullable();
            $table->string('call_to_action', 100)->nullable();
            $table->string('alt_text')->nullable();
            // draft|pending_review|approved|rejected|archived
            $table->string('creative_status', 20)->default('draft');
            $table->text('approval_notes')->nullable();
            $table->unsignedBigInteger('replaces_creative_id')->nullable();
            $table->boolean('is_legacy')->default(false);
            $table->unsignedBigInteger('legacy_ad_id')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['campaign_id', 'creative_status']);
            $table->index('creative_status');
            $table->index('replaces_creative_id');
            $table->index('legacy_ad_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ad_campaign_creatives');
    }
};
