<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('leaderboards', function (Blueprint $table) {
            // Make exam_id nullable for daily/weekly/monthly leaderboard entries
            // Check if column exists first - if so, just change it; if not, add it
            if (Schema::hasColumn('leaderboards', 'exam_id')) {
                // Column exists, just make it nullable
                $table->foreignId('exam_id')->nullable()->constrained('exams')->cascadeOnDelete()->change();
            } else {
                // Column doesn't exist, add it as nullable
                $table->foreignId('exam_id')->nullable()->constrained('exams')->cascadeOnDelete();
            }

            // Add quiz_id column if it doesn't exist (for daily/weekly/monthly leaderboards)
            if (! Schema::hasColumn('leaderboards', 'quiz_id')) {
                $table->foreignId('quiz_id')->nullable()->constrained('daily_quizzes')->cascadeOnDelete()->after('exam_id');
            }

            // Add missing columns only if they don't exist
            if (! Schema::hasColumn('leaderboards', 'leaderboard_type')) {
                $table->string('leaderboard_type')->nullable()->after('quiz_id');
            }

            if (! Schema::hasColumn('leaderboards', 'mode')) {
                $table->string('mode')->nullable()->after('leaderboard_type');
            }

            if (! Schema::hasColumn('leaderboards', 'accuracy_rate')) {
                $table->decimal('accuracy_rate', 5, 2)->nullable()->after('mode');
            }

            if (! Schema::hasColumn('leaderboards', 'correct_answers')) {
                $table->integer('correct_answers')->nullable()->after('accuracy_rate');
            }

            // Note: total_questions already exists based on the error
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('leaderboards', function (Blueprint $table) {
            // Only drop columns if they exist
            if (Schema::hasColumn('leaderboards', 'quiz_id')) {
                $table->dropForeign(['quiz_id']);
                $table->dropColumn('quiz_id');
            }
            if (Schema::hasColumn('leaderboards', 'leaderboard_type')) {
                $table->dropColumn('leaderboard_type');
            }
            if (Schema::hasColumn('leaderboards', 'mode')) {
                $table->dropColumn('mode');
            }
            if (Schema::hasColumn('leaderboards', 'accuracy_rate')) {
                $table->dropColumn('accuracy_rate');
            }
            if (Schema::hasColumn('leaderboards', 'correct_answers')) {
                $table->dropColumn('correct_answers');
            }

            // Make exam_id required again (will fail if data exists with null values)
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete()->change();
        });
    }
};
