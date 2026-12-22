<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('study_plan_tasks', function (Blueprint $table) {
            if (! Schema::hasColumn('study_plan_tasks', 'task_type')) {
                $table->string('task_type', 24)->nullable()->after('description')->index();
            }
            if (! Schema::hasColumn('study_plan_tasks', 'blueprint_weight')) {
                $table->decimal('blueprint_weight', 7, 4)->nullable()->after('planned_minutes');
            }
        });

        Schema::table('study_quizzes', function (Blueprint $table) {
            if (! Schema::hasColumn('study_quizzes', 'question_ids')) {
                $table->json('question_ids')->nullable()->after('size');
            }
        });
    }

    public function down(): void
    {
        Schema::table('study_quizzes', function (Blueprint $table) {
            if (Schema::hasColumn('study_quizzes', 'question_ids')) {
                $table->dropColumn('question_ids');
            }
        });

        Schema::table('study_plan_tasks', function (Blueprint $table) {
            if (Schema::hasColumn('study_plan_tasks', 'blueprint_weight')) {
                $table->dropColumn('blueprint_weight');
            }
            if (Schema::hasColumn('study_plan_tasks', 'task_type')) {
                $table->dropIndex(['task_type']);
                $table->dropColumn('task_type');
            }
        });
    }
};
