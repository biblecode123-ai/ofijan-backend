<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('standalone_quizzes', function (Blueprint $table) {
            $table->unsignedInteger('xp_reward')->default(0)->after('max_attempts');
        });

        Schema::create('standalone_quiz_xp_ledger', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('quiz_id')->nullable()->constrained('standalone_quizzes')->nullOnDelete();
            $table->foreignId('attempt_id')->nullable()->constrained('standalone_quiz_attempts')->nullOnDelete();
            $table->string('event_type', 40);
            $table->integer('points');
            $table->string('idempotency_key')->unique();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'created_at']);
        });

        Schema::create('standalone_quiz_streaks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('daily_participation_current')->default(0);
            $table->unsignedInteger('daily_participation_best')->default(0);
            $table->date('last_participation_date')->nullable();
            $table->unsignedInteger('consecutive_correct_current')->default(0);
            $table->unsignedInteger('consecutive_correct_best')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('standalone_quiz_streaks');
        Schema::dropIfExists('standalone_quiz_xp_ledger');
        Schema::table('standalone_quizzes', function (Blueprint $table) {
            $table->dropColumn('xp_reward');
        });
    }
};
