<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Fix any invalid dates that might cause MySQL strict mode to fail during ALTER
        DB::statement("UPDATE questions SET deleted_at = NULL WHERE CAST(deleted_at AS CHAR) = '0000-00-00 00:00:00'");
        DB::statement("UPDATE questions SET created_at = NULL WHERE CAST(created_at AS CHAR) = '0000-00-00 00:00:00'");
        DB::statement("UPDATE questions SET updated_at = NULL WHERE CAST(updated_at AS CHAR) = '0000-00-00 00:00:00'");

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
