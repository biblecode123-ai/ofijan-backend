<?php

$migrations = [
    'competitor_categories' => "
        \$table->uuid('id')->primary();
        \$table->string('name');
        \$table->string('slug')->unique();
        \$table->text('description')->nullable();
        \$table->foreignUuid('parent_id')->nullable()->constrained('competitor_categories')->nullOnDelete();
        \$table->timestamps();",
    'competitors' => "
        \$table->uuid('id')->primary();
        \$table->foreignUuid('category_id')->nullable()->constrained('competitor_categories')->nullOnDelete();
        \$table->string('name');
        \$table->string('slug')->unique();
        \$table->text('description')->nullable();
        \$table->string('website', 500)->nullable();
        \$table->string('logo', 500)->nullable();
        \$table->string('country', 100);
        \$table->string('city', 100)->nullable();
        \$table->integer('founded_year')->nullable();
        \$table->text('target_market')->nullable();
        \$table->string('business_model', 255)->nullable();
        \$table->string('company_size', 100)->nullable();
        \$table->decimal('threat_score', 5, 2)->default(0);
        \$table->enum('threat_level', ['LOW', 'MEDIUM', 'HIGH', 'CRITICAL'])->default('LOW');
        \$table->boolean('ai_discovered')->default(false);
        \$table->decimal('ai_confidence_score', 5, 2)->default(0);
        \$table->enum('status', ['ACTIVE', 'INACTIVE', 'UNKNOWN'])->default('ACTIVE');
        \$table->text('notes')->nullable();
        \$table->timestamps();",
    'social_metrics' => "
        \$table->uuid('id')->primary();
        \$table->foreignUuid('social_account_id')->constrained('competitor_social_accounts')->cascadeOnDelete();
        \$table->bigInteger('followers');
        \$table->bigInteger('following');
        \$table->bigInteger('views');
        \$table->bigInteger('likes');
        \$table->bigInteger('comments');
        \$table->bigInteger('shares');
        \$table->integer('posts_count');
        \$table->decimal('engagement_rate', 5, 2);
        \$table->date('recorded_date');
        \$table->timestamps();",
    'competitor_products' => "
        \$table->uuid('id')->primary();
        \$table->foreignUuid('competitor_id')->constrained()->cascadeOnDelete();
        \$table->string('name');
        \$table->text('description')->nullable();
        \$table->string('platform', 100);
        \$table->string('product_type', 100);
        \$table->text('target_users')->nullable();
        \$table->string('exam_category', 255)->nullable();
        \$table->date('launch_date')->nullable();
        \$table->enum('status', ['ACTIVE', 'DISCONTINUED', 'UNKNOWN'])->default('ACTIVE');
        \$table->timestamps();",
    'competitor_apps' => "
        \$table->uuid('id')->primary();
        \$table->foreignUuid('competitor_id')->constrained()->cascadeOnDelete();
        \$table->foreignUuid('product_id')->nullable()->constrained('competitor_products')->nullOnDelete();
        \$table->string('store', 100);
        \$table->string('app_name');
        \$table->string('package_name')->nullable();
        \$table->string('url', 500);
        \$table->bigInteger('downloads')->default(0);
        \$table->decimal('rating', 3, 2);
        \$table->bigInteger('review_count');
        \$table->string('version', 100);
        \$table->date('last_update')->nullable();
        \$table->timestamps();",
    'app_reviews' => "
        \$table->uuid('id')->primary();
        \$table->foreignUuid('app_id')->constrained('competitor_apps')->cascadeOnDelete();
        \$table->longText('review_text');
        \$table->integer('rating');
        \$table->string('language', 50);
        \$table->enum('sentiment', ['POSITIVE', 'NEUTRAL', 'NEGATIVE']);
        \$table->decimal('sentiment_score', 5, 2);
        \$table->string('problem_category', 255);
        \$table->text('ai_summary')->nullable();
        \$table->date('review_date');
        \$table->timestamps();",
    'competitor_content' => "
        \$table->uuid('id')->primary();
        \$table->foreignUuid('competitor_id')->constrained()->cascadeOnDelete();
        \$table->foreignUuid('channel_id')->nullable()->constrained('digital_channels')->nullOnDelete();
        \$table->string('title', 500);
        \$table->string('content_type', 100);
        \$table->text('description')->nullable();
        \$table->string('url', 500);
        \$table->string('topic', 255);
        \$table->bigInteger('views')->default(0);
        \$table->bigInteger('likes')->default(0);
        \$table->bigInteger('comments')->default(0);
        \$table->bigInteger('shares')->default(0);
        \$table->decimal('engagement_score', 5, 2);
        \$table->timestamp('published_at')->nullable();
        \$table->timestamps();",
    'content_topics' => "
        \$table->uuid('id')->primary();
        \$table->string('name');
        \$table->string('slug');
        \$table->foreignUuid('parent_id')->nullable()->constrained('content_topics')->nullOnDelete();
        \$table->text('description')->nullable();
        \$table->timestamps();",
    'competitor_features' => "
        \$table->uuid('id')->primary();
        \$table->foreignUuid('competitor_id')->constrained()->cascadeOnDelete();
        \$table->string('feature_name');
        \$table->text('description')->nullable();
        \$table->string('category', 100);
        \$table->enum('status', ['AVAILABLE', 'REMOVED', 'UNKNOWN'])->default('AVAILABLE');
        \$table->date('detected_date');
        \$table->decimal('ai_confidence', 5, 2);
        \$table->timestamps();",
    'feature_changes' => "
        \$table->uuid('id')->primary();
        \$table->foreignUuid('feature_id')->constrained('competitor_features')->cascadeOnDelete();
        \$table->string('old_status', 100);
        \$table->string('new_status', 100);
        \$table->text('change_description')->nullable();
        \$table->string('source', 500);
        \$table->timestamp('detected_at');",
    'competitor_pricing' => "
        \$table->uuid('id')->primary();
        \$table->foreignUuid('competitor_id')->constrained()->cascadeOnDelete();
        \$table->foreignUuid('product_id')->nullable()->constrained('competitor_products')->nullOnDelete();
        \$table->string('plan_name');
        \$table->decimal('price', 10, 2);
        \$table->string('currency', 10);
        \$table->string('billing_cycle', 50);
        \$table->json('features')->nullable();
        \$table->string('source_url', 500);
        \$table->timestamp('checked_at');
        \$table->timestamps();",
    'pricing_history' => "
        \$table->uuid('id')->primary();
        \$table->foreignUuid('pricing_id')->constrained('competitor_pricing')->cascadeOnDelete();
        \$table->decimal('old_price', 10, 2);
        \$table->decimal('new_price', 10, 2);
        \$table->text('change_reason')->nullable();
        \$table->date('changed_date');",
    'discovered_entities' => "
        \$table->uuid('id')->primary();
        \$table->string('entity_type', 100);
        \$table->string('name');
        \$table->text('description')->nullable();
        \$table->string('source_url', 500);
        \$table->decimal('confidence_score', 5, 2);
        \$table->enum('status', ['PENDING', 'APPROVED', 'REJECTED'])->default('PENDING');
        \$table->timestamp('discovered_at');",
    'crawler_sources' => "
        \$table->uuid('id')->primary();
        \$table->string('name');
        \$table->string('url', 500);
        \$table->string('source_type', 100);
        \$table->string('crawl_frequency', 50);
        \$table->timestamp('last_run')->nullable();
        \$table->enum('status', ['ACTIVE', 'FAILED', 'DISABLED'])->default('ACTIVE');
        \$table->timestamps();",
    'crawl_results' => "
        \$table->uuid('id')->primary();
        \$table->foreignUuid('source_id')->constrained('crawler_sources')->cascadeOnDelete();
        \$table->longText('content');
        \$table->string('content_hash');
        \$table->boolean('changes_detected');
        \$table->timestamp('crawled_at');",
    'ai_insights' => "
        \$table->uuid('id')->primary();
        \$table->string('entity_type', 100);
        \$table->foreignUuid('entity_id')->nullable();
        \$table->string('insight_type', 100);
        \$table->string('title', 500);
        \$table->longText('description');
        \$table->enum('impact_level', ['LOW', 'MEDIUM', 'HIGH', 'CRITICAL'])->default('LOW');
        \$table->decimal('confidence_score', 5, 2);
        \$table->longText('recommended_action');
        \$table->timestamps();",
    'intelligence_reports' => "
        \$table->uuid('id')->primary();
        \$table->string('report_type', 100);
        \$table->string('title', 500);
        \$table->longText('content');
        \$table->enum('priority', ['LOW', 'MEDIUM', 'HIGH', 'CRITICAL'])->default('LOW');
        \$table->boolean('generated_by_ai');
        \$table->date('report_date');
        \$table->timestamps();",
    'internal_metrics' => "
        \$table->uuid('id')->primary();
        \$table->string('metric_name');
        \$table->string('metric_type', 100);
        \$table->decimal('metric_value', 15, 2);
        \$table->string('source', 255);
        \$table->date('recorded_date');
        \$table->timestamps();",
    'student_behavior_metrics' => "
        \$table->uuid('id')->primary();
        \$table->string('metric_name');
        \$table->string('subject');
        \$table->string('topic');
        \$table->decimal('value', 15, 2);
        \$table->date('period');
        \$table->timestamps();",
    'marketing_campaigns' => "
        \$table->uuid('id')->primary();
        \$table->string('name');
        \$table->string('platform', 100);
        \$table->decimal('budget', 12, 2);
        \$table->date('start_date');
        \$table->date('end_date');
        \$table->json('results')->nullable();
        \$table->timestamps();",
    'intelligence_alerts' => "
        \$table->uuid('id')->primary();
        \$table->foreignUuid('competitor_id')->nullable()->constrained()->cascadeOnDelete();
        \$table->string('alert_type', 100);
        \$table->string('title', 500);
        \$table->longText('message');
        \$table->enum('severity', ['LOW', 'MEDIUM', 'HIGH', 'CRITICAL'])->default('LOW');
        \$table->boolean('is_read')->default(false);
        \$table->timestamps();",
];

foreach ($migrations as $table => $columns) {
    \$className = 'Create' . str_replace(' ', '', ucwords(str_replace('_', ' ', $table))) . 'Table';
    \$fileName = date('Y_m_d_His') . '_create_' . $table . '_table.php';
    \$content = "<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('$table', function (Blueprint \$table) {
            $columns
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('$table');
    }
};";
    file_put_contents('database/migrations/' . $fileName, \$content);
    echo "Created $fileName\n";
    sleep(1); // Ensure distinct timestamps
}
",filePath: