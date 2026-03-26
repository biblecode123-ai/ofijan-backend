<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Adds new fields for the enhanced leaderboard system with daily/weekly/monthly/yearly/lifetime support.
     */
    public function up()
    {
        Schema::table('leaderboards', function (Blueprint $table) {
            // Add quiz_id (missing from original migration)
            if (!Schema::hasColumn('leaderboards', 'quiz_id')) {
                $table->foreignId('quiz_id')->nullable()->constrained('daily_quizzes')->cascadeOnDelete();
            }
            // Add leaderboard_type and mode
            if (!Schema::hasColumn('leaderboards', 'leaderboard_type')) {
                $table->string('leaderboard_type')->default('daily')->after('quiz_id');
            }
            if (!Schema::hasColumn('leaderboards', 'mode')) {
                $table->string('mode')->default('practice')->after('leaderboard_type');
            }
            // Add new fields for enhanced leaderboard tracking
            if (!Schema::hasColumn('leaderboards', 'correct_answers')) {
                $table->integer('correct_answers')->default(0)->after('mode');
            }
            if (!Schema::hasColumn('leaderboards', 'wrong_answers')) {
                $table->integer('wrong_answers')->default(0)->after('correct_answers');
            }
            if (!Schema::hasColumn('leaderboards', 'skipped_answers')) {
                $table->integer('skipped_answers')->default(0)->after('wrong_answers');
            }
            if (!Schema::hasColumn('leaderboards', 'total_questions')) {
                $table->integer('total_questions')->default(10)->after('skipped_answers');
            }
            if (!Schema::hasColumn('leaderboards', 'accuracy_rate')) {
                $table->decimal('accuracy_rate', 5, 2)->default(0)->after('total_questions');
            }
            if (!Schema::hasColumn('leaderboards', 'period_start')) {
                $table->date('period_start')->nullable()->after('accuracy_rate');
            }
            if (!Schema::hasColumn('leaderboards', 'period_end')) {
                $table->date('period_end')->nullable()->after('period_start');
            }
            if (!Schema::hasColumn('leaderboards', 'participation_count')) {
                $table->integer('participation_count')->default(1)->after('period_end');
            }
            if (!Schema::hasColumn('leaderboards', 'average_score')) {
                $table->decimal('average_score', 8, 2)->nullable()->after('participation_count');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('leaderboards', function (Blueprint $table) {
            $table->dropColumn([
                'wrong_answers',
                'skipped_answers',
                'period_start',
                'period_end',
                'participation_count',
                'average_score',
            ]);
        });
    }
};
