<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('student_weekly_reports')) {
            return;
        }
        Schema::create('student_weekly_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->date('period_start');
            $table->date('period_end');
            $table->json('payload');
            $table->timestamp('generated_at')->nullable();
            $table->timestamps();
            $table->unique(['student_id', 'period_start'], 'student_weekly_report_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_weekly_reports');
    }
};
