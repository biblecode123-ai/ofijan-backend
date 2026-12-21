<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Exclusive title sponsor: one annual sponsor shown on Ofijan's main pages.
 * Part of the ads system (links an advertiser and, optionally, an agreement).
 * Additive, new table only. Needs advertisers and ad_agreements (100001-100002).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ad_title_sponsorships')) {
            return;
        }

        Schema::create('ad_title_sponsorships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('advertiser_id')->constrained('advertisers')->restrictOnDelete();
            $table->foreignId('agreement_id')->nullable()->constrained('ad_agreements')->nullOnDelete();

            // Working copy, edited in the CMS. The public site only reads the
            // published snapshot below, so edits show after "Publish".
            $table->string('sponsor_name');
            $table->string('description', 500)->nullable();
            $table->string('partnership_statement', 300)->nullable();
            $table->string('website_url', 500)->nullable();
            $table->string('cta_text', 60)->nullable();
            $table->string('cta_url', 500)->nullable();
            $table->string('logo_path')->nullable();
            $table->unsignedInteger('logo_width')->nullable();
            $table->unsignedInteger('logo_height')->nullable();
            $table->string('logo_dark_path')->nullable();
            $table->unsignedInteger('logo_dark_width')->nullable();
            $table->unsignedInteger('logo_dark_height')->nullable();
            $table->string('logo_alt', 191)->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->text('internal_notes')->nullable();

            // draft|published|inactive. Shown status (draft, scheduled, active,
            // expired, inactive) is worked out from this and the published dates.
            $table->string('publication_status', 20)->default('draft');
            $table->boolean('has_unpublished_changes')->default(false);
            $table->json('published_snapshot')->nullable();
            $table->date('published_start_date')->nullable();
            $table->date('published_end_date')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedInteger('publish_count')->default(0);
            $table->timestamp('deactivated_at')->nullable();
            $table->foreignId('deactivated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('deactivation_reason')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['publication_status', 'published_start_date', 'published_end_date'], 'ad_title_sponsor_live_idx');
            $table->index('advertiser_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ad_title_sponsorships');
    }
};
