<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('competitors')) {
            return;
        }

        // Drop partially-created tables from failed previous runs
        Schema::dropIfExists('revenue_estimates');
        Schema::dropIfExists('competitor_rankings');
        Schema::dropIfExists('competitor_scores');
        Schema::dropIfExists('growth_metrics');

        Schema::create('growth_metrics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competitor_id')->constrained('competitors')->cascadeOnDelete();
            $table->string('metric_type');
            $table->string('source');
            $table->decimal('current_value', 18, 4)->default(0);
            $table->decimal('previous_value', 18, 4)->default(0);
            $table->decimal('growth_percentage', 10, 4)->nullable();
            $table->decimal('absolute_change', 18, 4)->nullable();
            $table->string('period', 20)->default('weekly');
            $table->date('period_start');
            $table->date('period_end');
            $table->json('metadata')->nullable();
            $table->timestamp('recorded_at')->nullable();
            $table->timestamps();

            $table->index(['competitor_id', 'metric_type', 'period', 'period_end']);
        });

        Schema::create('competitor_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competitor_id')->constrained('competitors')->cascadeOnDelete();
            $table->string('category');
            $table->decimal('score', 8, 2)->default(0);
            $table->decimal('weight', 5, 2)->default(1.00);
            $table->integer('rank')->nullable();
            $table->json('factors')->nullable();
            $table->timestamp('calculated_at')->nullable();
            $table->timestamps();

            $table->unique(['competitor_id', 'category']);
            $table->index(['category', 'score']);
        });

        Schema::create('competitor_rankings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competitor_id')->constrained('competitors')->cascadeOnDelete();
            $table->decimal('overall_score', 8, 2)->default(0);
            $table->integer('overall_rank');
            $table->json('category_breakdown')->nullable();
            $table->string('tier', 20)->nullable();
            $table->timestamp('calculated_at');
            $table->timestamps();

            $table->index(['overall_rank', 'calculated_at']);
        });

        Schema::create('revenue_estimates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competitor_id')->constrained('competitors')->cascadeOnDelete();
            $table->decimal('estimated_min', 18, 2)->nullable();
            $table->decimal('estimated_max', 18, 2)->nullable();
            $table->decimal('estimated_mid', 18, 2)->nullable();
            $table->string('currency', 3)->default('USD');
            $table->decimal('confidence_score', 5, 2)->default(0.50);
            $table->string('reasoning', 1000)->nullable();
            $table->string('source_type', 50)->default('ai_estimate');
            $table->json('basis_factors')->nullable();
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
