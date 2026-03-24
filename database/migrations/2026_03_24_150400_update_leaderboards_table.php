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
            $table->foreignId('exam_id')->nullable()->constrained('exams')->cascadeOnDelete()->change();

            // Add quiz_id column for daily/weekly/monthly leaderboard entries
            $table->foreignId('quiz_id')->nullable()->constrained('daily_quizzes')->cascadeOnDelete()->after('exam_id');

            // Add missing columns
            $table->string('leaderboard_type')->nullable()->after('quiz_id');
            $table->string('mode')->nullable()->after('leaderboard_type');
            $table->decimal('accuracy_rate', 5, 2)->nullable()->after('mode');
            $table->integer('correct_answers')->nullable()->after('accuracy_rate');
            $table->integer('total_questions')->nullable()->after('correct_answers');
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
            $table->dropColumn([
                'quiz_id',
                'leaderboard_type',
                'mode',
                'accuracy_rate',
                'correct_answers',
                'total_questions',
            ]);

            // Make exam_id required again (will fail if data exists with null values)
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete()->change();
        });
    }
};
