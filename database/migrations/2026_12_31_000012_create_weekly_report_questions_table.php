<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_weekly_report_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('weekly_report_id')->constrained('student_weekly_reports')->cascadeOnDelete();
            $table->unsignedBigInteger('attempt_id')->nullable()->index();
            $table->unsignedBigInteger('question_id')->nullable()->index();
            $table->unsignedInteger('question_order')->nullable();
            $table->string('exam_name')->nullable();
            $table->timestamp('attempted_at')->nullable()->index();
            $table->string('result', 20);
            $table->unsignedInteger('time_spent_seconds')->default(0);
            $table->json('tags')->nullable();
            $table->longText('question_snapshot')->nullable();
            $table->timestamps();
            $table->index(['weekly_report_id', 'attempt_id'], 'weekly_report_questions_attempt_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_weekly_report_questions');
    }
};
