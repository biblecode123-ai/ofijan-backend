<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * League membership — lets a student compete on MANY leagues at once.
 *
 * A student's league board presence is the union of:
 *   1. Explicit memberships here, and
 *   2. A legacy bracket fallback for students with no memberships at all
 *      (their lifetime-XP bracket league), so existing leaderboards are
 *      unchanged until students start joining.
 *
 * The DB-level unique(student_id, league_id) makes join idempotent.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiz_engine_league_memberships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('league_id')->constrained('leagues')->cascadeOnDelete();
            $table->timestamp('joined_at')->useCurrent();
            $table->timestamps();

            $table->unique(['student_id', 'league_id']);
            $table->index('league_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_engine_league_memberships');
    }
};
