<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('standalone_quizzes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('instructions')->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->string('quiz_type', 20)->default('practice')->index();
            $table->unsignedInteger('duration_seconds')->nullable();
            $table->unsignedInteger('max_attempts')->nullable();
            $table->boolean('shuffle_questions')->default(false);
            $table->boolean('shuffle_options')->default(false);
            $table->boolean('show_correct_answers')->default(true);
            $table->boolean('show_explanations')->default(true);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status', 'starts_at', 'ends_at']);
        });

        Schema::create('standalone_quiz_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->constrained('standalone_quizzes')->cascadeOnDelete();
            $table->longText('question_text');
            $table->longText('explanation')->nullable();
            $table->string('question_type', 24)->default('single_choice');
            $table->decimal('points', 8, 2)->default(1);
            $table->unsignedInteger('time_limit_seconds')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['quiz_id', 'sort_order']);
        });

        Schema::create('standalone_quiz_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained('standalone_quiz_questions')->cascadeOnDelete();
            $table->longText('option_text');
            $table->boolean('is_correct')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['question_id', 'sort_order']);
        });

        Schema::create('standalone_quiz_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->constrained('standalone_quizzes')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('attempt_number')->default(1);
            $table->string('status', 20)->default('in_progress')->index();
            $table->timestamp('started_at');
            $table->timestamp('submitted_at')->nullable();
            $table->decimal('score', 10, 2)->default(0);
            $table->decimal('max_score', 10, 2)->default(0);
            $table->unsignedInteger('correct_count')->default(0);
            $table->unsignedInteger('total_questions')->default(0);
            $table->unsignedInteger('duration_seconds')->default(0);
            $table->timestamps();
            $table->index(['user_id', 'quiz_id', 'status']);
        });

        Schema::create('standalone_quiz_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attempt_id')->constrained('standalone_quiz_attempts')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('standalone_quiz_questions')->cascadeOnDelete();
            $table->json('selected_option_ids')->nullable();
            $table->longText('answer_text')->nullable();
            $table->boolean('is_correct')->nullable();
            $table->decimal('points_awarded', 8, 2)->default(0);
            $table->timestamp('answered_at')->nullable();
            $table->timestamps();
            $table->unique(['attempt_id', 'question_id'], 'standalone_quiz_answer_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('standalone_quiz_answers');
        Schema::dropIfExists('standalone_quiz_attempts');
        Schema::dropIfExists('standalone_quiz_options');
        Schema::dropIfExists('standalone_quiz_questions');
        Schema::dropIfExists('standalone_quizzes');
    }
};
