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
        Schema::create('daily_quiz_questions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('daily_quiz_id')->constrained('daily_quizzes')->cascadeOnDelete();
    $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
});
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('daily_quiz_questions');
    }
};
