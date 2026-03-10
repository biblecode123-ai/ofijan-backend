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
       Schema::create('daily_quizzes', function (Blueprint $table) {
    $table->id();
    $table->foreignId('category_id')->constrained('exam_categories')->cascadeOnDelete();
    $table->foreignId('topic_id')->constrained('topics')->cascadeOnDelete();
    $table->date('quiz_date');
    $table->integer('number_of_questions');
    $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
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
        Schema::dropIfExists('daily_quizzes');
    }
};
