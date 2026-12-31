<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_weekly_reports', function (Blueprint $table) {
            if (!Schema::hasColumn('student_weekly_reports', 'generation_status')) {
                $table->string('generation_status', 24)->default('completed')->index();
            }
            if (!Schema::hasColumn('student_weekly_reports', 'generation_error')) {
                $table->text('generation_error')->nullable();
            }
            if (!Schema::hasColumn('student_weekly_reports', 'pdf_path')) {
                $table->string('pdf_path')->nullable();
            }
            if (!Schema::hasColumn('student_weekly_reports', 'pdf_status')) {
                $table->string('pdf_status', 24)->default('pending')->index();
            }
            if (!Schema::hasColumn('student_weekly_reports', 'pdf_generated_at')) {
                $table->timestamp('pdf_generated_at')->nullable();
            }
            if (!Schema::hasColumn('student_weekly_reports', 'calculation_version')) {
                $table->string('calculation_version', 32)->default('weekly-v2');
            }
        });
    }

    public function down(): void
    {
        Schema::table('student_weekly_reports', function (Blueprint $table) {
            foreach (['generation_status', 'generation_error', 'pdf_path', 'pdf_status', 'pdf_generated_at', 'calculation_version'] as $column) {
                if (Schema::hasColumn('student_weekly_reports', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
