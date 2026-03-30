<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('scholarships', function (Blueprint $table) {
            // Restore fields that were accidentally dropped in the redesign
            if (!Schema::hasColumn('scholarships', 'is_fully_funded')) {
                $table->boolean('is_fully_funded')->nullable()->default(false)->after('education_level');
            }
        });

        Schema::table('exams', function (Blueprint $table) {
            if (!Schema::hasColumn('exams', 'is_daily_quiz')) {
                $table->boolean('is_daily_quiz')->default(false)->after('is_active');
            }
            if (!Schema::hasColumn('exams', 'quiz_date')) {
                $table->date('quiz_date')->nullable()->after('is_daily_quiz');
            }
            if (Schema::hasColumn('exams', 'points_per_question')) {
                $table->dropColumn('points_per_question');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('scholarships', function (Blueprint $table) {
            if (Schema::hasColumn('scholarships', 'is_fully_funded')) {
                $table->dropColumn('is_fully_funded');
            }
        });

        Schema::table('exams', function (Blueprint $table) {
            if (Schema::hasColumn('exams', 'is_daily_quiz')) {
                $table->dropColumn('is_daily_quiz');
            }
            if (Schema::hasColumn('exams', 'quiz_date')) {
                $table->dropColumn('quiz_date');
            }
        });
    }
};
