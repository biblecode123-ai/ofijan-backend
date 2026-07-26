<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. AIInsight: add confidence_score, ai_confidence_score, source
        Schema::table('ai_insights', function (Blueprint $table) {
            $table->decimal('confidence_score', 5, 2)->nullable()->after('category')
                ->comment('Confidence score from the external engine');
            $table->decimal('ai_confidence_score', 5, 2)->nullable()->after('confidence_score')
                ->comment('AI-generated confidence score');
            $table->string('source', 100)->nullable()->after('ai_confidence_score')
                ->comment('Source of the insight, e.g. External Engine');
        });

        // 2. IntelligenceAlert: add category, competitor_id
        Schema::table('intelligence_alerts', function (Blueprint $table) {
            $table->string('category', 100)->nullable()->after('message')
                ->comment('Alert category e.g. pricing, feature, social');
            $table->foreignUuid('competitor_id')->nullable()->after('category')
                ->constrained('competitors')->nullOnDelete();
        });

        // 3. CrawlerSource: add crawl_frequency, is_active (keep type for backward compat)
        Schema::table('crawler_sources', function (Blueprint $table) {
            $table->string('crawl_frequency', 50)->nullable()->after('url')
                ->comment('e.g. hourly, daily, weekly');
            $table->boolean('is_active')->default(true)->after('crawl_frequency');
        });

        // 4. CrawlResult: add crawled_at (keep status for backward compat)
        Schema::table('crawl_results', function (Blueprint $table) {
            $table->timestamp('crawled_at')->nullable()->after('status')
                ->comment('When the crawl was performed');
        });

        // 5. SocialMetric: add account_id (nullable foreign key)
        Schema::table('social_metrics', function (Blueprint $table) {
            $table->foreignUuid('account_id')->nullable()->after('competitor_id')
                ->constrained('competitor_social_accounts')->nullOnDelete();
        });

        // 6. ContentTopic: add content_id
        Schema::table('content_topics', function (Blueprint $table) {
            $table->foreignUuid('content_id')->nullable()->after('id')
                ->constrained('competitor_content')->nullOnDelete();
        });

        // 7. MarketingCampaign: add competitor_id
        Schema::table('marketing_campaigns', function (Blueprint $table) {
            $table->foreignUuid('competitor_id')->nullable()->after('name')
                ->constrained('competitors')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('marketing_campaigns', function (Blueprint $table) {
            $table->dropConstrainedForeignId('competitor_id');
        });

        Schema::table('content_topics', function (Blueprint $table) {
            $table->dropConstrainedForeignId('content_id');
        });

        Schema::table('social_metrics', function (Blueprint $table) {
            $table->dropConstrainedForeignId('account_id');
        });

        Schema::table('crawl_results', function (Blueprint $table) {
            $table->dropColumn('crawled_at');
        });

        Schema::table('crawler_sources', function (Blueprint $table) {
            $table->dropColumn(['crawl_frequency', 'is_active']);
        });

        Schema::table('intelligence_alerts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('competitor_id');
            $table->dropColumn('category');
        });

        Schema::table('ai_insights', function (Blueprint $table) {
            $table->dropColumn(['confidence_score', 'ai_confidence_score', 'source']);
        });
    }
};
