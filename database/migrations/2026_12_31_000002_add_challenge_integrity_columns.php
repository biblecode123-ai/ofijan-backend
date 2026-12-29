<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $duplicates = DB::table('telegram_daily_challenge_answers')
            ->whereNotNull('telegram_user_id')
            ->groupBy('telegram_daily_post_question_id', 'telegram_user_id')
            ->havingRaw('COUNT(*) > 1')
            ->select('telegram_user_id')->get()->count();
        if ($duplicates > 0) {
            throw new RuntimeException("{$duplicates} Telegram users have more than one answer to the same challenge question. Review telegram_daily_challenge_answers before adding the one-answer rule. Nothing was changed.");
        }

        Schema::table('telegram_daily_post_questions', function (Blueprint $table) {
            // poll, bot, text or held. Empty for posts sent before this change.
            $table->string('mode', 8)->nullable()->after('question_order');
            $table->unsignedBigInteger('question_revision_id')->nullable()->after('question_id');
        });
        Schema::table('telegram_daily_challenge_answers', function (Blueprint $table) {
            $table->unique(['telegram_daily_post_question_id', 'telegram_user_id'], 'tg_challenge_first_telegram_answer_unique');
        });
    }

    public function down(): void
    {
        Schema::table('telegram_daily_challenge_answers', function (Blueprint $table) {
            // MySQL needs an index for the foreign key while the unique one is dropped.
            $table->index('telegram_daily_post_question_id', 'tg_challenge_post_question_idx');
            $table->dropUnique('tg_challenge_first_telegram_answer_unique');
        });
        Schema::table('telegram_daily_post_questions', function (Blueprint $table) {
            $table->dropColumn(['mode', 'question_revision_id']);
        });
    }
};
