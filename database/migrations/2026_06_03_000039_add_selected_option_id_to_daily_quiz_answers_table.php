<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Adds selected_option_id column to daily_quiz_answers table
     * for linking answers to specific question options.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('daily_quiz_answers', function (Blueprint $table) {
            $table->unsignedBigInteger('selected_option_id')
                ->nullable()
                ->after('selected_option');

            // Add foreign key constraint
            $table->foreign('selected_option_id')
                ->references('id')
                ->on('question_options')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('daily_quiz_answers', function (Blueprint $table) {
            $table->dropForeign(['selected_option_id']);
            $table->dropColumn('selected_option_id');
        });
    }
};
