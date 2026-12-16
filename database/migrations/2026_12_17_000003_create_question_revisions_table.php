<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Full history of a question's content. Before the first tracked change the
 * question as it was is saved as revision 1 (status "original"); every
 * approved change adds a revision. The snapshot (text, type, options with
 * correct flags, answer data, explanation) is stored encrypted, because some
 * questions are encrypted in the questions table too.
 *
 * Add-only: no existing table changes.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('question_revisions')) {
            return;
        }

        Schema::create('question_revisions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('question_id');
            $table->unsignedInteger('revision_number');
            // original | proposed | approved | rejected | skipped | superseded
            $table->string('status', 12);
            // manual | ai | import | system
            $table->string('source', 12)->default('manual');
            $table->unsignedBigInteger('batch_id')->nullable();
            $table->string('reason', 500)->nullable();
            // sha256 of the normalised content, to spot "no real change"
            $table->char('content_hash', 64);
            // encrypted JSON
            $table->longText('snapshot');
            $table->json('changed_fields')->nullable();
            $table->unsignedBigInteger('submitted_by')->nullable();
            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->unique(['question_id', 'revision_number'], 'qr_question_number_unique');
            $table->index(['question_id', 'status'], 'qr_question_status_index');
            $table->index(['batch_id', 'status'], 'qr_batch_status_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_revisions');
    }
};
