<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('exam_attempts') && ! Schema::hasColumn('exam_attempts', 'diagnostic_course_coverage')) {
            Schema::table('exam_attempts', function (Blueprint $table) {
                $table->json('diagnostic_course_coverage')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('exam_attempts') && Schema::hasColumn('exam_attempts', 'diagnostic_course_coverage')) {
            Schema::table('exam_attempts', function (Blueprint $table) {
                $table->dropColumn('diagnostic_course_coverage');
            });
        }
    }
};
