<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quiz_engine_quizzes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('status')->default('draft');
            $table->datetime('published_at')->nullable();
            $table->datetime('expires_at')->nullable();
            $table->integer('duration_minutes');
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->index('status');
            $table->index('expires_at');
        });

        Schema::create('quiz_engine_attempts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('quiz_id')->constrained('quiz_engine_quizzes')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users');
            $table->dateTime('started_at');
            $table->dateTime('expires_at');
            $table->dateTime('submitted_at')->nullable();
            $table->string('status')->default('in_progress');
            $table->decimal('score', 5, 2)->nullable();
            $table->decimal('percentage', 5, 2)->nullable();
            $table->timestamps();
            $table->index('student_id');
            $table->index('quiz_id');
            $table->index('status');
            $table->index('expires_at');
        });

        Schema::create('quiz_engine_answers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('attempt_id')->constrained('quiz_engine_attempts')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            $table->foreignId('selected_option_id')->constrained('question_options')->cascadeOnDelete();
            $table->boolean('is_correct')->default(false);
            $table->dateTime('answered_at');
            $table->timestamps();
            $table->unique(['attempt_id', 'question_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('quiz_engine_answers');
        Schema::dropIfExists('quiz_engine_attempts');
        Schema::dropIfExists('quiz_engine_quizzes');
    }
};
