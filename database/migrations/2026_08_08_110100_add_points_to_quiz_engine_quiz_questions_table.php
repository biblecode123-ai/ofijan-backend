<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Design v2: each quiz question carries the point value copied from the
 * exam_questions pivot (source exam). awardXp() weights base XP by these
 * points; NULL falls back to the xp_base_per_question setting so legacy
 * manually-assembled quizzes keep their existing behavior.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quiz_engine_quiz_questions', function (Blueprint $table) {
            $table->unsignedInteger('points')->nullable()->after('position');
        });
    }

    public function down(): void
    {
        Schema::table('quiz_engine_quiz_questions', function (Blueprint $table) {
            $table->dropColumn('points');
        });
    }
};
