<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_attempt_question_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attempt_id')->constrained('exam_attempts')->cascadeOnDelete();
            // Keep the question id as a scalar: deleting a live question must not
            // delete the historical evidence for a completed attempt.
            $table->unsignedBigInteger('question_id');
            $table->unsignedBigInteger('question_revision_id')->nullable();
            $table->unsignedInteger('question_order')->nullable();
            $table->unsignedInteger('points')->default(1);
            $table->unsignedBigInteger('course_id')->nullable();
            $table->unsignedBigInteger('chapter_id')->nullable();
            $table->unsignedBigInteger('topic_id')->nullable();
            $table->unsignedBigInteger('sub_topic_id')->nullable();
            $table->string('bloom_level', 80)->nullable();
            $table->string('difficulty', 80)->nullable();
            $table->string('snapshot_source', 32)->default('at_attempt_start');
            $table->timestamps();

            $table->unique(['attempt_id', 'question_id'], 'attempt_question_snapshot_unique');
            $table->index(['attempt_id', 'chapter_id'], 'attempt_snapshot_chapter_idx');
            $table->index(['attempt_id', 'topic_id'], 'attempt_snapshot_topic_idx');
            $table->index(['attempt_id', 'sub_topic_id'], 'attempt_snapshot_subtopic_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_attempt_question_snapshots');
    }
};
