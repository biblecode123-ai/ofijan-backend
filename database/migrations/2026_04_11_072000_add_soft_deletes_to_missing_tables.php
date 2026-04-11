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
        Schema::table('question_options', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('question_images', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('daily_quiz_questions', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('daily_quiz_answers', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('essay_answers', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('blank_answers', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('matching_pairs', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('question_options', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('question_images', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('daily_quiz_questions', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('daily_quiz_answers', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('essay_answers', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('blank_answers', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('matching_pairs', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
