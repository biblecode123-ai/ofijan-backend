<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adaptive_quizzes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('study_plan_task_id')->nullable();
            $table->integer('size');
            $table->integer('score')->nullable();
            $table->string('status')->default('pending');
            $table->json('weak_topics')->nullable();
            $table->json('topic_distribution')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index('student_id');
            $table->index('study_plan_task_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adaptive_quizzes');
    }
};
