<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A question can belong to more than one place in the curriculum. Each row is
 * one place (course, chapter, topic, optional subtopic). Exactly one approved
 * row per question is the primary; it always matches the question's own
 * course_id, chapter_id, topic_id and sub_topic_id columns, which stay in use.
 *
 * Rows are never deleted: removal is a status, so the history is kept.
 * Add-only: no existing table changes.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('question_curriculum_mappings')) {
            return;
        }

        Schema::create('question_curriculum_mappings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('question_id');
            $table->unsignedBigInteger('department_id')->nullable();
            $table->unsignedBigInteger('course_id')->nullable();
            $table->unsignedBigInteger('chapter_id')->nullable();
            $table->unsignedBigInteger('topic_id')->nullable();
            $table->unsignedBigInteger('sub_topic_id')->nullable();
            // "c{course}:ch{chapter}:t{topic}:s{subtopic}" with 0 for empty. Keeps
            // one row per question and place even though the ids are nullable.
            $table->string('location_key', 100);
            // primary | secondary
            $table->string('role', 12)->default('secondary');
            // suggested | approved | rejected | removed
            $table->string('status', 12)->default('approved');
            // legacy | manual | ai | import
            $table->string('source', 12)->default('manual');
            $table->decimal('confidence', 5, 4)->nullable();
            $table->unsignedBigInteger('batch_id')->nullable();
            $table->string('note', 500)->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->unique(['question_id', 'location_key'], 'qcm_question_location_unique');
            $table->index(['question_id', 'status', 'role'], 'qcm_question_status_role_index');
            $table->index(['topic_id', 'status'], 'qcm_topic_status_index');
            $table->index(['chapter_id', 'status'], 'qcm_chapter_status_index');
            $table->index(['sub_topic_id', 'status'], 'qcm_subtopic_status_index');
            $table->index(['department_id', 'status'], 'qcm_department_status_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_curriculum_mappings');
    }
};
