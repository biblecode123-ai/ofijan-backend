<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Audit trail for question → curriculum mapping imports.
 * One batch per applied file; one change row per updated question, holding
 * the old and new course/chapter/topic/sub-topic so a batch can be reverted.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('question_curriculum_mapping_batches')) {
            Schema::create('question_curriculum_mapping_batches', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('department_id')->index();
                $table->string('source', 30)->default('api'); // api | cli
                $table->string('file_name')->nullable();
                $table->string('status', 20)->default('applied'); // applied | reverted
                $table->unsignedInteger('total_rows')->default(0);
                $table->unsignedInteger('updated_count')->default(0);
                $table->unsignedInteger('unchanged_count')->default(0);
                $table->unsignedInteger('skipped_count')->default(0);
                $table->unsignedInteger('error_count')->default(0);
                $table->unsignedBigInteger('applied_by')->nullable();
                $table->timestamp('reverted_at')->nullable();
                $table->unsignedBigInteger('reverted_by')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('question_curriculum_mapping_changes')) {
            Schema::create('question_curriculum_mapping_changes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('batch_id')
                    ->constrained('question_curriculum_mapping_batches')
                    ->cascadeOnDelete();
                $table->unsignedBigInteger('question_id')->index();
                $table->unsignedBigInteger('old_course_id')->nullable();
                $table->unsignedBigInteger('old_chapter_id')->nullable();
                $table->unsignedBigInteger('old_topic_id')->nullable();
                $table->unsignedBigInteger('old_sub_topic_id')->nullable();
                $table->unsignedBigInteger('new_course_id')->nullable();
                $table->unsignedBigInteger('new_chapter_id')->nullable();
                $table->unsignedBigInteger('new_topic_id')->nullable();
                $table->unsignedBigInteger('new_sub_topic_id')->nullable();
                $table->string('confidence', 20)->nullable();
                $table->text('note')->nullable();
                $table->timestamp('reverted_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('question_curriculum_mapping_changes');
        Schema::dropIfExists('question_curriculum_mapping_batches');
    }
};
