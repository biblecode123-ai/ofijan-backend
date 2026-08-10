<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Adds an admin-configurable availability window to quiz_engine_quizzes.
     *
     * The window is expressed as starts_at (when the quiz becomes available)
     * + availability_hours (how long it stays available). This is separate
     * from the per-attempt duration (duration_minutes) — two distinct
     * concepts per the canonical architecture:
     *
     *   Quiz availability:  starts_at → starts_at + availability_hours
     *   Student attempt:    started_at → min(started_at + duration, quiz.expires_at)
     *
     * publish() computes expires_at from these values server-side.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('quiz_engine_quizzes', 'starts_at')) {
            Schema::table('quiz_engine_quizzes', function (Blueprint $table) {
                $table->timestamp('starts_at')->nullable()->after('published_at');
            });
        }

        if (!Schema::hasColumn('quiz_engine_quizzes', 'availability_hours')) {
            Schema::table('quiz_engine_quizzes', function (Blueprint $table) {
                $table->unsignedInteger('availability_hours')->default(24)->after('starts_at');
            });
        }
    }

    public function down(): void
    {
        Schema::table('quiz_engine_quizzes', function (Blueprint $table) {
            if (Schema::hasColumn('quiz_engine_quizzes', 'starts_at')) {
                $table->dropColumn('starts_at');
            }
            if (Schema::hasColumn('quiz_engine_quizzes', 'availability_hours')) {
                $table->dropColumn('availability_hours');
            }
        });
    }
};
