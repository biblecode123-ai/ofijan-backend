<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('study_quiz_answers', 'time_taken_seconds')) {
            Schema::table('study_quiz_answers', function (Blueprint $table) {
                $table->unsignedInteger('time_taken_seconds')->default(0)->after('is_correct');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('study_quiz_answers', 'time_taken_seconds')) {
            Schema::table('study_quiz_answers', function (Blueprint $table) {
                $table->dropColumn('time_taken_seconds');
            });
        }
    }
};
