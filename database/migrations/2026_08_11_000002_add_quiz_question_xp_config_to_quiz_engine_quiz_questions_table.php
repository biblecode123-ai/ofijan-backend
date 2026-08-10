<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Adds quiz-specific competitive configuration to the quiz→question
     * relationship (quiz_engine_quiz_questions). The question itself stays a
     * plain member of the global question bank — these columns only change
     * how the question behaves INSIDE this quiz:
     *
     *   points           → base XP (already existed; per-question)
     *   speed_xp_enabled → whether a fast correct answer earns speed XP here
     *   bonus_rules      → free-form JSON for future per-question bonuses
     *
     * System-wide XP rules (speed bands, streak milestones, caps) live in
     * points_settings and are read via PointService — never hardcoded.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('quiz_engine_quiz_questions', 'speed_xp_enabled')) {
            Schema::table('quiz_engine_quiz_questions', function (Blueprint $table) {
                $table->boolean('speed_xp_enabled')->default(true)->after('points');
            });
        }

        if (!Schema::hasColumn('quiz_engine_quiz_questions', 'bonus_rules')) {
            Schema::table('quiz_engine_quiz_questions', function (Blueprint $table) {
                $table->json('bonus_rules')->nullable()->after('speed_xp_enabled');
            });
        }
    }

    public function down(): void
    {
        Schema::table('quiz_engine_quiz_questions', function (Blueprint $table) {
            if (Schema::hasColumn('quiz_engine_quiz_questions', 'bonus_rules')) {
                $table->dropColumn('bonus_rules');
            }
            if (Schema::hasColumn('quiz_engine_quiz_questions', 'speed_xp_enabled')) {
                $table->dropColumn('speed_xp_enabled');
            }
        });
    }
};
