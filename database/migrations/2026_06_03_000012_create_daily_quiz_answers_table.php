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
        Schema::create('daily_quiz_answers', function (Blueprint $table) {
    $table->id();
    $table->foreignId('daily_quiz_id')->constrained('daily_quizzes')->cascadeOnDelete();
    $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
    $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
    $table->string('selected_option')->nullable();
    $table->boolean('is_correct')->default(false);
    $table->integer('points')->nullable();
    $table->timestamp('answered_at')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('daily_quiz_answers');
    }
};
