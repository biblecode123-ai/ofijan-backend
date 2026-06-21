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
            if (!Schema::hasColumn('leaderboards', 'quiz_id')) {
                $table->foreignId('quiz_id')->nullable()->constrained('daily_quizzes')->onDelete('cascade')->after('exam_id');
            }
            if (!Schema::hasColumn('leaderboards', 'mode')) {
                $table->string('mode')->nullable()->after('leaderboard_type');
            }
            if (!Schema::hasColumn('leaderboards', 'correct_answers')) {
                $table->integer('correct_answers')->default(0)->after('score');
            }
            if (!Schema::hasColumn('leaderboards', 'total_questions')) {
                $table->integer('total_questions')->default(0)->after('correct_answers');
            }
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
            $table->dropForeign(['quiz_id']);
            $table->dropColumn(['quiz_id', 'mode', 'correct_answers', 'total_questions']);
        });
    }
};
