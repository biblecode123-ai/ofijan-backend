<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Idempotent XP ledger for the quiz engine.
 *
 * The UNIQUE constraint on attempt_id is the hard guarantee that a finalized
 * attempt produces at most one XP award — double submissions, retries and any
 * future code path can never double-award.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiz_engine_xp_awards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignUuid('attempt_id')->constrained('quiz_engine_attempts')->cascadeOnDelete();
            $table->foreignUuid('quiz_id')->constrained('quiz_engine_quizzes')->cascadeOnDelete();
            $table->unsignedBigInteger('league_id')->nullable();
            $table->unsignedInteger('base_xp')->default(0);
            $table->unsignedInteger('difficulty_bonus_xp')->default(0);
            $table->unsignedInteger('completion_bonus_xp')->default(0);
            $table->unsignedInteger('streak_bonus_xp')->default(0);
            $table->unsignedInteger('total_xp')->default(0);
            $table->timestamp('awarded_at');
            $table->timestamps();

            $table->unique('attempt_id');
            $table->index('user_id');
            $table->index(['league_id', 'awarded_at']);
            $table->foreign('league_id')->references('id')->on('leagues')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_engine_xp_awards');
    }
};
