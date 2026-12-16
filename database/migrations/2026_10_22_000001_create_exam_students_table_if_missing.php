<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The teacher Real Exam workflow (TeacherRealExamController, ExamStudent model,
 * RealExamService::preflight, ExamLifecycle) reads and writes `exam_students`
 * with a `student_id` column. A June refactor renamed that table to
 * `user_exams` (with `user_id`), so databases that followed the rename answer
 * every governed real-exams request with SQLSTATE 42S02 ("A database error
 * occurred") the moment decorate() counts assigned students.
 *
 * This additive, guarded migration restores `exam_students` next to
 * `user_exams` so both flows work, and no-ops on databases that still have it.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('exam_students')) {
            return;
        }

        Schema::create('exam_students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('exams')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('assigned_by')->constrained('users')->onDelete('cascade');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['exam_id', 'student_id']);
        });
    }

    public function down(): void
    {
        // Intentionally a no-op: only drop the table when we created it in this
        // same migration run is unsafe to detect — leaving it in place is harmless.
    }
};
