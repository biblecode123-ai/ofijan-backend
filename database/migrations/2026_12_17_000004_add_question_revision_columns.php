<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * questions.current_revision_id: the revision students see now (null until a
 * question is first changed through a tracked path).
 * student_answers.question_revision_id: the revision the student answered.
 * Null means the question had no revisions yet, so the answer belongs to the
 * question's "original" revision once one exists.
 *
 * Both columns are new and nullable; no existing value changes.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('questions') && ! Schema::hasColumn('questions', 'current_revision_id')) {
            Schema::table('questions', function (Blueprint $table) {
                $table->unsignedBigInteger('current_revision_id')->nullable();
                $table->index('current_revision_id', 'questions_current_revision_id_index');
            });
        }

        if (Schema::hasTable('student_answers') && ! Schema::hasColumn('student_answers', 'question_revision_id')) {
            Schema::table('student_answers', function (Blueprint $table) {
                $table->unsignedBigInteger('question_revision_id')->nullable();
                $table->index('question_revision_id', 'student_answers_question_revision_id_index');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('student_answers', 'question_revision_id')) {
            Schema::table('student_answers', function (Blueprint $table) {
                $table->dropIndex('student_answers_question_revision_id_index');
                $table->dropColumn('question_revision_id');
            });
        }
        if (Schema::hasColumn('questions', 'current_revision_id')) {
            Schema::table('questions', function (Blueprint $table) {
                $table->dropIndex('questions_current_revision_id_index');
                $table->dropColumn('current_revision_id');
            });
        }
    }
};
