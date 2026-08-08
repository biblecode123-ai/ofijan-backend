<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Question set defined by the admin for a quiz.
        Schema::create('quiz_engine_quiz_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('quiz_id')->constrained('quiz_engine_quizzes')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            $table->integer('position')->default(0);
            $table->unique(['quiz_id', 'question_id']);
            $table->timestamps();
        });

        // Persisted ordered question set for a given attempt (snapshot ordering at start time).
        Schema::create('quiz_engine_attempt_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('attempt_id')->constrained('quiz_engine_attempts')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            $table->integer('position')->default(0);
            $table->unique(['attempt_id', 'question_id']);
            $table->timestamps();
        });

        // Denominator-free per-question statistics, updated exactly once per finalized attempt.
        Schema::create('quiz_engine_question_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('quiz_id')->constrained('quiz_engine_quizzes')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            $table->unsignedBigInteger('total_attempts')->default(0);
            $table->unsignedBigInteger('correct_answers')->default(0);
            $table->unsignedBigInteger('wrong_answers')->default(0);
            $table->unique(['quiz_id', 'question_id']);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('quiz_engine_question_stats');
        Schema::dropIfExists('quiz_engine_attempt_questions');
        Schema::dropIfExists('quiz_engine_quiz_questions');
    }
};