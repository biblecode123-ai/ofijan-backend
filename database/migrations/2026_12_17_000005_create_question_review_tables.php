<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * AI processing batches. A batch is one uploaded review package for one
 * department; each question in it becomes a review item, and its suggested
 * content is kept as a "proposed" question revision until an administrator
 * approves, rejects or skips it.
 *
 * Add-only: no existing table changes.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('question_review_batches')) {
            Schema::create('question_review_batches', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('department_id');
                $table->string('batch_code', 60);
                $table->string('package_id', 36)->nullable();
                // sha256 of questions.json as uploaded
                $table->char('file_checksum', 64);
                $table->string('file_name', 191)->nullable();
                // ai_file | manual
                $table->string('source', 12)->default('ai_file');
                // in_review | completed | cancelled
                $table->string('status', 12)->default('in_review');
                $table->unsignedInteger('total_items')->default(0);
                $table->unsignedInteger('unchanged_items')->default(0);
                $table->unsignedInteger('error_items')->default(0);
                $table->unsignedInteger('warning_items')->default(0);
                $table->unsignedInteger('stale_items')->default(0);
                $table->unsignedInteger('pending_items')->default(0);
                $table->unsignedInteger('approved_items')->default(0);
                $table->unsignedInteger('rejected_items')->default(0);
                $table->unsignedInteger('skipped_items')->default(0);
                $table->unsignedInteger('flagged_items')->default(0);
                $table->unsignedBigInteger('uploaded_by')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();

                $table->unique(['department_id', 'batch_code'], 'qrb_department_code_unique');
                $table->index(['department_id', 'status'], 'qrb_department_status_index');
            });
        }

        if (! Schema::hasTable('question_review_items')) {
            Schema::create('question_review_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('batch_id');
                $table->unsignedBigInteger('question_id');
                // update | flag | keep
                $table->string('action', 8);
                // pending | approved | rejected | skipped | flagged | invalid
                $table->string('status', 10)->default('pending');
                // the proposed question_revisions row (null when nothing to change)
                $table->unsignedBigInteger('revision_id')->nullable();
                // the revision the file was made from, and its content hash
                $table->unsignedBigInteger('base_revision_id')->nullable();
                $table->char('base_content_hash', 64)->nullable();
                $table->boolean('is_stale')->default(false);
                $table->json('changed_fields')->nullable();
                $table->json('places')->nullable();
                $table->json('quality_flags')->nullable();
                $table->decimal('confidence', 5, 4)->nullable();
                $table->string('note', 1000)->nullable();
                $table->json('errors')->nullable();
                $table->json('warnings')->nullable();
                $table->string('review_note', 500)->nullable();
                $table->unsignedBigInteger('reviewed_by')->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();

                $table->unique(['batch_id', 'question_id'], 'qri_batch_question_unique');
                $table->index(['batch_id', 'status'], 'qri_batch_status_index');
                $table->index(['question_id', 'status'], 'qri_question_status_index');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('question_review_items');
        Schema::dropIfExists('question_review_batches');
    }
};
