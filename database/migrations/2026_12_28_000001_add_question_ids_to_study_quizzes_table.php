<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('study_quizzes', 'question_ids')) {
            Schema::table('study_quizzes', function (Blueprint $table) {
                $table->json('question_ids')->nullable()->after('size');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('study_quizzes', 'question_ids')) {
            Schema::table('study_quizzes', function (Blueprint $table) {
                $table->dropColumn('question_ids');
            });
        }
    }
};
