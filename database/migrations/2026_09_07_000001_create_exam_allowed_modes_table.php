<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Per-exam allowed attempt modes.
 *
 * Previously the allowed modes for an exam were derived at runtime from the
 * exam category slug (ExamCategory::getAllowedModes()). This pivot lets an
 * administrator explicitly configure which modes (study/test/gaming/real_state)
 * an exam supports. When no rows exist for an exam, the category-derived
 * defaults remain in force (backward compatible).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_allowed_modes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
            $table->foreignId('exam_mode_id')->constrained('exam_modes')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['exam_id', 'exam_mode_id'], 'uq_exam_allowed_modes');
            $table->index('exam_mode_id', 'idx_exam_allowed_modes_mode');
        });

        // Mode is read on every attempt start and result lookup.
        Schema::table('exam_attempts', function (Blueprint $table) {
            if (!Schema::hasIndex('exam_attempts', 'idx_attempts_mode_status')) {
                $table->index(['exam_mode_id', 'status'], 'idx_attempts_mode_status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('exam_attempts', function (Blueprint $table) {
            if (Schema::hasIndex('exam_attempts', 'idx_attempts_mode_status')) {
                $table->dropIndex('idx_attempts_mode_status');
            }
        });

        Schema::dropIfExists('exam_allowed_modes');
    }
};
