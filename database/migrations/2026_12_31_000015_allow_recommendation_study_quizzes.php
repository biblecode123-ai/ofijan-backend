<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('study_quizzes', function (Blueprint $table) {
            $table->dropForeign(['study_plan_task_id']);
            $table->unsignedBigInteger('study_plan_task_id')->nullable()->change();
            $table->foreign('study_plan_task_id')->references('id')->on('study_plan_tasks')->cascadeOnDelete();

            if (! Schema::hasColumn('study_quizzes', 'recommendation_id')) {
                $table->foreignId('recommendation_id')->nullable()
                    ->constrained('student_recommendations')->cascadeOnDelete();
            }
        });
    }

    public function down(): void
    {
        DB::table('study_quizzes')->whereNotNull('recommendation_id')->delete();
        Schema::table('study_quizzes', function (Blueprint $table) {
            if (Schema::hasColumn('study_quizzes', 'recommendation_id')) {
                $table->dropForeign(['recommendation_id']);
                $table->dropColumn('recommendation_id');
            }
            $table->dropForeign(['study_plan_task_id']);
            $table->unsignedBigInteger('study_plan_task_id')->nullable(false)->change();
            $table->foreign('study_plan_task_id')->references('id')->on('study_plan_tasks')->cascadeOnDelete();
        });
    }
};
