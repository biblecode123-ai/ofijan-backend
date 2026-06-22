<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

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
        });

        // Populate course_id and chapter_id from the topic → chapter → course chain
        DB::statement('
            UPDATE questions q
            LEFT JOIN topics t ON q.topic_id = t.id
            LEFT JOIN chapters ch ON t.chapter_id = ch.id
            LEFT JOIN courses c ON ch.course_id = c.id
            SET q.course_id = c.id, q.chapter_id = ch.id
            WHERE q.course_id IS NULL
        ');
    }

    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->dropForeign(['course_id']);
            $table->dropForeign(['chapter_id']);
            $table->dropColumn(['course_id', 'chapter_id']);
        });
    }
};
