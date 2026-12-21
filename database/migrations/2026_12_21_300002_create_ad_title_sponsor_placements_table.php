<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Exclusive title sponsor: per-page display settings (on/off, variant,
 * message, CTA). Page keys are fixed in config('ads.title_sponsor.pages').
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ad_title_sponsor_placements')) {
            return;
        }

        Schema::create('ad_title_sponsor_placements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('title_sponsorship_id')->constrained('ad_title_sponsorships')->cascadeOnDelete();
            $table->string('page_key', 40);
            $table->boolean('is_enabled')->default(true);
            $table->string('variant', 20)->default('landing'); // homepage|landing|compact
            $table->string('display_message', 300)->nullable();
            $table->boolean('show_cta')->default(true);
            $table->timestamps();

            $table->unique(['title_sponsorship_id', 'page_key'], 'ad_title_sponsor_page_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ad_title_sponsor_placements');
    }
};
