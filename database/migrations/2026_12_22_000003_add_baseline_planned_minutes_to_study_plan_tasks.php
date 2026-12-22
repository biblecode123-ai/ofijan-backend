<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('study_plan_tasks', 'baseline_planned_minutes')) {
            Schema::table('study_plan_tasks', function (Blueprint $table) {
                $table->unsignedSmallInteger('baseline_planned_minutes')->nullable()->after('planned_minutes');
            });
        }

        DB::table('study_plan_tasks')
            ->whereNull('baseline_planned_minutes')
            ->whereNotNull('planned_minutes')
            ->update(['baseline_planned_minutes' => DB::raw('planned_minutes')]);
    }

    public function down(): void
    {
        if (Schema::hasColumn('study_plan_tasks', 'baseline_planned_minutes')) {
            Schema::table('study_plan_tasks', function (Blueprint $table) {
                $table->dropColumn('baseline_planned_minutes');
            });
        }
    }
};
