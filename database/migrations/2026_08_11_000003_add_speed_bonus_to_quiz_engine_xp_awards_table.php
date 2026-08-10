<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Records the speed component of an XP award so the final award is
     * immutable (XP is never recalculated later — it is snapshotted at
     * finalization and stored in the award row).
     *
     * XP breakdown per award:
     *   base_xp + difficulty_bonus_xp + completion_bonus_xp
     *   + speed_bonus_xp + streak_bonus_xp = total_xp
     *
     * The unique(attempt_id) constraint (2026_08_08_100200) still guarantees
     * one finalized attempt → one award.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('quiz_engine_xp_awards', 'speed_bonus_xp')) {
            Schema::table('quiz_engine_xp_awards', function (Blueprint $table) {
                $table->unsignedInteger('speed_bonus_xp')->default(0)->after('completion_bonus_xp');
            });
        }
    }

    public function down(): void
    {
        Schema::table('quiz_engine_xp_awards', function (Blueprint $table) {
            if (Schema::hasColumn('quiz_engine_xp_awards', 'speed_bonus_xp')) {
                $table->dropColumn('speed_bonus_xp');
            }
        });
    }
};
