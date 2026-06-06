<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            if (!Schema::hasColumn('questions', 'course_id')) {
                $table->foreignId('course_id')->nullable()->after('topic_id')->constrained()->nullOnDelete();
            }
            if (!Schema::hasColumn('questions', 'chapter_id')) {
                $table->foreignId('chapter_id')->nullable()->after('course_id')->constrained()->nullOnDelete();
            }
            if (!Schema::hasColumn('questions', 'difficulty_level')) {
                $table->enum('difficulty_level', ['easy', 'medium', 'hard', 'very_hard'])->nullable()->after('question_type');
            }
            if (!Schema::hasColumn('questions', 'year_relevance')) {
                $table->string('year_relevance', 20)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->dropForeign(['course_id']);
            $table->dropForeign(['chapter_id']);
            $table->dropColumn(['course_id', 'chapter_id', 'difficulty_level', 'year_relevance']);
        });
    }
};
