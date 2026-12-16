<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Per-question delivery tracking for the daily Telegram quiz, so a retry only
 * sends the questions that did not go out (no duplicates in the group).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('telegram_daily_post_questions', function (Blueprint $table) {
            if (! Schema::hasColumn('telegram_daily_post_questions', 'sent_at')) {
                $table->timestamp('sent_at')->nullable()->after('question_order');
            }
            if (! Schema::hasColumn('telegram_daily_post_questions', 'telegram_message_id')) {
                $table->string('telegram_message_id')->nullable()->after('sent_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('telegram_daily_post_questions', function (Blueprint $table) {
            if (Schema::hasColumn('telegram_daily_post_questions', 'telegram_message_id')) {
                $table->dropColumn('telegram_message_id');
            }
            if (Schema::hasColumn('telegram_daily_post_questions', 'sent_at')) {
                $table->dropColumn('sent_at');
            }
        });
    }
};
