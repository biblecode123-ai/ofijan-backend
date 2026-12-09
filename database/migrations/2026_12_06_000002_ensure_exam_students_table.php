<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * exam_students is the authoritative "who may sit this exam" roster used by
 * RealExamService and the invigilation module. A historical refactor migration
 * renames it to user_exams when user_exams does not exist, so a freshly
 * migrated database ended up without it while production kept both.
 *
 * This migration restores parity additively: it only creates the table when it
 * is missing, and never touches existing data.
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
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('assigned_by')->constrained('users')->cascadeOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['exam_id', 'student_id']);
        });
    }

    public function down(): void
    {
        // Intentionally left in place: dropping the roster would destroy data
        // that other modules depend on.
    }
};
