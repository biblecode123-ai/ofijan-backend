<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('weekly_report_id')->constrained('student_weekly_reports')->cascadeOnDelete();
            $table->foreignId('recommendation_rule_id')->constrained('recommendation_rules')->restrictOnDelete();
            $table->string('area_type', 32);
            $table->unsignedBigInteger('area_id');
            $table->json('numbers_used');
            $table->string('status', 20)->default('shown')->index();
            $table->decimal('score_before', 7, 3)->nullable();
            $table->decimal('score_after', 7, 3)->nullable();
            $table->timestamp('opened_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->unique(
                ['student_id', 'weekly_report_id', 'recommendation_rule_id', 'area_type', 'area_id'],
                'student_weekly_recommendation_unique'
            );
            $table->index(['student_id', 'weekly_report_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_recommendations');
    }
};
