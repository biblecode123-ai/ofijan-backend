<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('topics', function (Blueprint $table) {
            if (!Schema::hasColumn('topics', 'chapter_id')) {
                $table->foreignId('chapter_id')->nullable()->after('id')->constrained()->nullOnDelete();
            }
            if (!Schema::hasColumn('topics', 'course_id')) {
                $table->foreignId('course_id')->nullable()->after('chapter_id')->constrained()->nullOnDelete();
            }
            if (!Schema::hasColumn('topics', 'description')) {
                $table->text('description')->nullable();
            }
            if (!Schema::hasColumn('topics', 'learning_objectives')) {
                $table->json('learning_objectives')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('topics', function (Blueprint $table) {
            $table->dropForeign(['chapter_id']);
            $table->dropForeign(['course_id']);
            $table->dropColumn(['chapter_id', 'course_id', 'description', 'learning_objectives']);
        });
    }
};
