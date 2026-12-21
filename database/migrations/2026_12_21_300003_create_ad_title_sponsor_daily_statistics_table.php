<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Exclusive title sponsor: daily views and clicks per page, kept apart from
 * campaign statistics so the two reports never mix.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ad_title_sponsor_daily_statistics')) {
            return;
        }

        Schema::create('ad_title_sponsor_daily_statistics', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('title_sponsorship_id');
            $table->string('page_key', 40);
            $table->date('date');
            $table->unsignedBigInteger('impressions')->default(0);
            $table->unsignedBigInteger('unique_impressions')->default(0);
            $table->unsignedBigInteger('clicks')->default(0);
            $table->timestamps();

            $table->unique(['title_sponsorship_id', 'page_key', 'date'], 'ad_title_sponsor_stats_unique');
            $table->index(['date', 'title_sponsorship_id'], 'ad_title_sponsor_stats_date_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ad_title_sponsor_daily_statistics');
    }
};
