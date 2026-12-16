<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Records who graded an answer and when.
 *
 * The exam_attempts table only stores the aggregate score, so a submitted
 * attempt that still contains answers to manual-grading questions (essay,
 * matching, text) could not be distinguished from a fully evaluated one.
 * These two nullable columns make "pending evaluation" a fact stored by the
 * server instead of a guess made by a client, and they carry the responsible
 * grader and the timestamp next to the awarded marks.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_answers', function (Blueprint $table) {
            if (! Schema::hasColumn('student_answers', 'graded_at')) {
                $table->timestamp('graded_at')->nullable()->after('points');
            }

            if (! Schema::hasColumn('student_answers', 'graded_by')) {
                $table->unsignedBigInteger('graded_by')->nullable()->after('graded_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('student_answers', function (Blueprint $table) {
            if (Schema::hasColumn('student_answers', 'graded_by')) {
                $table->dropColumn('graded_by');
            }

            if (Schema::hasColumn('student_answers', 'graded_at')) {
                $table->dropColumn('graded_at');
            }
        });
    }
};
