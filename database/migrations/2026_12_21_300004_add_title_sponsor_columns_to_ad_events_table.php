<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Exclusive title sponsor: two nullable columns on ad_events so sponsor views
 * and clicks share the raw event log (and its pruning) with campaigns.
 * Existing rows and code are unaffected (both columns are NULL for them).
 * Needs ad_events (100009).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('ad_events') || Schema::hasColumn('ad_events', 'title_sponsorship_id')) {
            return;
        }

        Schema::table('ad_events', function (Blueprint $table) {
            $table->unsignedBigInteger('title_sponsorship_id')->nullable()->after('legacy_ad_id');
            $table->string('page_key', 40)->nullable()->after('title_sponsorship_id');
            $table->index(['title_sponsorship_id', 'event_type', 'occurred_at'], 'ad_events_title_sponsor_idx');
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('ad_events') || ! Schema::hasColumn('ad_events', 'title_sponsorship_id')) {
            return;
        }

        Schema::table('ad_events', function (Blueprint $table) {
            $table->dropIndex('ad_events_title_sponsor_idx');
            $table->dropColumn(['title_sponsorship_id', 'page_key']);
        });
    }
};
