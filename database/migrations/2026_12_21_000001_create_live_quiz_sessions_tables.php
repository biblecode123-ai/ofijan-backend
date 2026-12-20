<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Live quiz show (TikTok Live): a host runs a standalone quiz one question
 * at a time; players answer on ofijan.com (/play/CODE) or, through the
 * TikTok bridge, by commenting A/B/C/D on the stream.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('live_quiz_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 12)->unique();
            $table->foreignId('quiz_id')->constrained('standalone_quizzes')->cascadeOnDelete();
            $table->foreignId('league_id')->nullable()->constrained('leagues')->nullOnDelete();
            $table->foreignId('host_id')->nullable()->constrained('users')->nullOnDelete();
            // lobby -> question -> reveal -> leaderboard -> question ... -> ended
            $table->string('status', 16)->default('lobby')->index();
            $table->json('question_ids');
            $table->integer('current_index')->default(-1);
            $table->timestamp('phase_started_at', 3)->nullable();
            $table->timestamp('question_ends_at', 3)->nullable();
            $table->unsignedSmallInteger('default_seconds')->default(20);
            $table->boolean('auto_advance')->default(true);
            $table->boolean('allow_tiktok')->default(false);
            $table->unsignedSmallInteger('tiktok_delay_seconds')->default(5);
            $table->string('bridge_token_hash', 64)->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->timestamp('xp_awarded_at')->nullable();
            $table->timestamps();
            $table->index(['league_id', 'status']);
        });

        Schema::create('live_quiz_players', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('live_quiz_sessions')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('tiktok_user_id', 64)->nullable();
            $table->string('source', 8)->default('web');
            $table->string('display_name', 64);
            $table->integer('score')->default(0);
            $table->unsignedInteger('correct_count')->default(0);
            $table->unsignedInteger('answer_streak')->default(0);
            $table->timestamps();
            $table->unique(['session_id', 'user_id']);
            $table->unique(['session_id', 'tiktok_user_id']);
            $table->index(['session_id', 'score']);
        });

        Schema::create('live_quiz_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('live_quiz_sessions')->cascadeOnDelete();
            $table->foreignId('player_id')->constrained('live_quiz_players')->cascadeOnDelete();
            $table->unsignedBigInteger('question_id');
            $table->unsignedBigInteger('option_id')->nullable();
            $table->boolean('is_correct')->default(false);
            $table->integer('points')->default(0);
            $table->unsignedInteger('response_ms')->default(0);
            $table->timestamps();
            $table->unique(['player_id', 'question_id']);
            $table->index(['session_id', 'question_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('live_quiz_answers');
        Schema::dropIfExists('live_quiz_players');
        Schema::dropIfExists('live_quiz_sessions');
    }
};
