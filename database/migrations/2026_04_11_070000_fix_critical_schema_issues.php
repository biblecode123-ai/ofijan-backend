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
        Schema::table('questions', function (Blueprint $table) {
            // Remove redundant exam_id foreign key and column
            if (Schema::hasColumn('questions', 'exam_id')) {
                $table->dropForeign(['exam_id']);
                $table->dropColumn('exam_id');
            }
        });

        Schema::table('questions', function (Blueprint $table) {
            // Fix cascade delete rule for topic_id
            $table->dropForeign(['topic_id']);
            $table->foreign('topic_id')
                  ->references('id')
                  ->on('topics')
                  ->onDelete('cascade');
        });

        Schema::table('daily_quizzes', function (Blueprint $table) {
            // Fix cascade delete rule for topic_id
            $table->dropForeign(['topic_id']);
            $table->foreign('topic_id')
                  ->references('id')
                  ->on('topics')
                  ->onDelete('cascade');
        });

        // Add missing performance indexes
        Schema::table('questions', function (Blueprint $table) {
            $table->index('topic_id');
            $table->index('created_by');
        });

        Schema::table('exam_attempts', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('exam_id');
        });

        Schema::table('student_answers', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('exam_attempt_id');
            $table->index('question_id');
        });

        Schema::table('leaderboard', function (Blueprint $table) {
            $table->index('student_id');
            $table->index('leaderboard_type');
            $table->index(['leaderboard_type', 'period_start']);
        });

        Schema::table('exam_questions', function (Blueprint $table) {
            $table->index(['exam_id', 'question_id']);
        });

        Schema::table('daily_quizzes', function (Blueprint $table) {
            $table->index('category_id');
            $table->index('topic_id');
            $table->index('quiz_date');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('exam_questions', function (Blueprint $table) {
            $table->dropIndex(['exam_id', 'question_id']);
        });

        Schema::table('leaderboard', function (Blueprint $table) {
            $table->dropIndex(['leaderboard_type', 'period_start']);
            $table->dropIndex('leaderboard_type');
            $table->dropIndex('student_id');
        });

        Schema::table('student_answers', function (Blueprint $table) {
            $table->dropIndex('question_id');
            $table->dropIndex('exam_attempt_id');
            $table->dropIndex('user_id');
        });

        Schema::table('exam_attempts', function (Blueprint $table) {
            $table->dropIndex('exam_id');
            $table->dropIndex('user_id');
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->dropIndex('created_by');
            $table->dropIndex('topic_id');
        });

        Schema::table('daily_quizzes', function (Blueprint $table) {
            $table->dropIndex('quiz_date');
            $table->dropIndex('topic_id');
            $table->dropIndex('category_id');
        });

        Schema::table('daily_quizzes', function (Blueprint $table) {
            $table->dropForeign(['topic_id']);
            $table->foreign('topic_id')
                  ->references('id')
                  ->on('topics')
                  ->onDelete('set null');
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->dropForeign(['topic_id']);
            $table->foreign('topic_id')
                  ->references('id')
                  ->on('topics')
                  ->onDelete('set null');
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->foreignId('exam_id')->constrained('exams')->onDelete('set null');
        });
    }
};
