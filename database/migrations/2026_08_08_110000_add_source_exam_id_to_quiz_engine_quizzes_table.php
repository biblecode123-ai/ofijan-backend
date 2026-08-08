<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Design v2: a quiz engine quiz is sourced from an existing exam. The
 * admin picks an exam; the question set + per-question points are copied
 * from the exam_questions pivot at quiz creation time. source_exam_id
 * keeps the provenance link (null for legacy manually-assembled quizzes).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quiz_engine_quizzes', function (Blueprint $table) {
            $table->unsignedBigInteger('source_exam_id')->nullable()->after('league_id');
            $table->foreign('source_exam_id')->references('id')->on('exams')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('quiz_engine_quizzes', function (Blueprint $table) {
            $table->dropForeign(['source_exam_id']);
            $table->dropColumn('source_exam_id');
        });
    }
};
