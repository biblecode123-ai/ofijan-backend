<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Hard-guarantee the one-attempt rule at the database level.
     *
     * The application already enforces one attempt per student per quiz inside
     * a transaction (QuizEngineService::startAttempt — lockForUpdate on the quiz
     * row, an existing-attempt check, and a 409 for completed attempts), but the
     * attempts table previously carried only plain indices. This unique index
     * makes the invariant impossible to violate even under a concurrent request
     * race, a retried request, or any future code path that bypasses the service.
     *
     * Safe to run on production data: normal operation cannot produce duplicate
     * (student_id, quiz_id) rows, so the index creation is expected to succeed.
     * If it fails, it fails loudly (no data is modified) and signals a data
     * anomaly that predates this guard.
     */
    public function up()
    {
        Schema::table('quiz_engine_attempts', function (Blueprint $table) {
            $table->unique(['student_id', 'quiz_id'], 'quiz_engine_attempts_student_quiz_unique');
        });
    }

    public function down()
    {
        Schema::table('quiz_engine_attempts', function (Blueprint $table) {
            $table->dropUnique('quiz_engine_attempts_student_quiz_unique');
        });
    }
};
