<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * quiz_engine_attempts was created without the total_questions column that
 * the Attempt model and QuizEngineService rely on (it is populated right
 * after the attempt's question set snapshot is persisted).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quiz_engine_attempts', function (Blueprint $table) {
            $table->unsignedInteger('total_questions')->nullable()->after('percentage');
        });
    }

    public function down(): void
    {
        Schema::table('quiz_engine_attempts', function (Blueprint $table) {
            $table->dropColumn('total_questions');
        });
    }
};
