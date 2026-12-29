<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('student_exam_results')) {
            return;
        }
        Schema::create('student_exam_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->string('exam_name', 191);
            $table->date('exam_date');
            $table->decimal('score', 8, 2);
            $table->decimal('max_score', 8, 2);
            $table->boolean('consent')->default(false);
            $table->string('source', 64)->nullable();
            $table->timestamps();
            $table->unique(['student_id', 'exam_name', 'exam_date'], 'student_exam_result_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_exam_results');
    }
};
