<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Growth tracking metrics - social, website, app, product growth snapshots
        Schema::create('growth_metrics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competitor_id')->constrained('competitors')->cascadeOnDelete();
            $table->string('metric_type'); // followers, views, likes, rating, reviews, content_pages, products, engagement
            $table->string('source'); // youtube, telegram, instagram, tiktok, play_store, website, app_store
            $table->decimal('current_value', 18, 4)->default(0);
            $table->decimal('previous_value', 18, 4)->default(0);
            $table->decimal('growth_percentage', 10, 4)->nullable();
            $table->decimal('absolute_change', 18, 4)->nullable();
            $table->string('period', 20)->default('weekly'); // weekly, monthly, quarterly, yearly
            $table->date('period_start');
            $table->date('period_end');
            $table->json('metadata')->nullable();
            $table->timestamp('recorded_at')->nullable();
            $table->timestamps();

            $table->index(['competitor_id', 'metric_type', 'period', 'period_end']);
        });

        // Competitor scoring and ranking across categories
        Schema::create('competitor_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competitor_id')->constrained('competitors')->cascadeOnDelete();
            $table->string('category'); // product, website, app, social_media, marketing, revenue, innovation
            $table->decimal('score', 8, 2)->default(0); // 0-100
            $table->decimal('weight', 5, 2)->default(1.00);
            $table->integer('rank')->nullable();
            $table->json('factors')->nullable(); // breakdown of scoring factors
            $table->timestamp('calculated_at')->nullable();
            $table->timestamps();

            $table->unique(['competitor_id', 'category']);
            $table->index(['category', 'score']);
        });

        // Competitor overall ranking snapshot
        Schema::create('competitor_rankings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competitor_id')->constrained('competitors')->cascadeOnDelete();
            $table->decimal('overall_score', 8, 2)->default(0);
            $table->integer('overall_rank');
            $table->json('category_breakdown')->nullable();
            $table->string('tier', 20)->nullable(); // leader, challenger, niche, emerging
            $table->timestamp('calculated_at');
            $table->timestamps();

            $table->index(['overall_rank', 'calculated_at']);
        });

        // Revenue estimates for competitors (AI estimated, never real)
        Schema::create('revenue_estimates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competitor_id')->constrained('competitors')->cascadeOnDelete();
            $table->decimal('estimated_min', 18, 2)->nullable();
            $table->decimal('estimated_max', 18, 2)->nullable();
            $table->decimal('estimated_mid', 18, 2)->nullable();
            $table->string('currency', 3)->default('USD');
            $table->decimal('confidence_score', 5, 2)->default(0.50);
            $table->string('reasoning', 1000)->nullable();
            $table->string('source_type', 50)->default('ai_estimate'); // ai_estimate, public_report, scraper
            $table->json('basis_factors')->nullable(); // traffic, pricing, app_activity, reviews, social_growth, advertising
            $table->timestamp('estimated_at');
            $table->timestamps();

            $table->index(['competitor_id', 'estimated_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('revenue_estimates');
        Schema::dropIfExists('competitor_rankings');
        Schema::dropIfExists('competitor_scores');
        Schema::dropIfExists('growth_metrics');
    }
};
