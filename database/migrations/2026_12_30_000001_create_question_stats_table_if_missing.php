<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Restores question_stats when it is missing. The live database came from an
 * import and has no question_stats table, so statistics cannot be recorded.
 * On a normal database the older migrations already created the table, so this
 * migration does nothing there.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('question_stats')) {
            Schema::create('question_stats', function (Blueprint $table) {
                $table->id();
                $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
                $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
                $table->integer('total_attempts')->default(0);
                $table->integer('correct_answers')->default(0);
                $table->integer('wrong_answers')->default(0);
                $table->integer('skipped_answers')->default(0);
                $table->unsignedInteger('unique_users_count')->default(0);
                $table->decimal('average_score', 5, 2)->default(0);
                $table->decimal('difficulty_index', 5, 4)->default(0);
                $table->decimal('average_time_seconds', 8, 2)->default(0);
                $table->decimal('total_time_seconds', 12, 2)->default(0);
                $table->decimal('difficulty_score', 5, 2)->default(0);
                $table->string('difficulty_level', 20)->default('medium');
                $table->string('confidence_score', 10)->default('low');
                $table->unsignedInteger('hint_used_count')->default(0);
                $table->unsignedInteger('ai_explanation_count')->default(0);
                $table->unsignedInteger('bookmark_count')->default(0);
                $table->unsignedInteger('report_count')->default(0);
                $table->timestamp('last_attempted_at')->nullable();
                $table->timestamps();

                $table->unique(['exam_id', 'question_id'], 'question_stats_exam_id_question_id_unique');
                $table->index('question_id', 'question_stats_question_id_index');
                $table->index(['question_id', 'exam_id'], 'idx_question_stats_question_exam');
            });

            return;
        }

        // Repair a partial question_stats table from an older import.
        Schema::table('question_stats', function (Blueprint $table) {
            if (! Schema::hasColumn('question_stats', 'unique_users_count')) {
                $table->unsignedInteger('unique_users_count')->default(0);
            }
            if (! Schema::hasColumn('question_stats', 'average_score')) {
                $table->decimal('average_score', 5, 2)->default(0);
            }
            if (! Schema::hasColumn('question_stats', 'average_time_seconds')) {
                $table->decimal('average_time_seconds', 8, 2)->default(0);
            }
            if (! Schema::hasColumn('question_stats', 'total_time_seconds')) {
                $table->decimal('total_time_seconds', 12, 2)->default(0);
            }
            if (! Schema::hasColumn('question_stats', 'difficulty_score')) {
                $table->decimal('difficulty_score', 5, 2)->default(0);
            }
            if (! Schema::hasColumn('question_stats', 'difficulty_level')) {
                $table->string('difficulty_level', 20)->default('medium');
            }
            if (! Schema::hasColumn('question_stats', 'confidence_score')) {
                $table->string('confidence_score', 10)->default('low');
            }
            if (! Schema::hasColumn('question_stats', 'hint_used_count')) {
                $table->unsignedInteger('hint_used_count')->default(0);
            }
            if (! Schema::hasColumn('question_stats', 'ai_explanation_count')) {
                $table->unsignedInteger('ai_explanation_count')->default(0);
            }
            if (! Schema::hasColumn('question_stats', 'bookmark_count')) {
                $table->unsignedInteger('bookmark_count')->default(0);
            }
            if (! Schema::hasColumn('question_stats', 'report_count')) {
                $table->unsignedInteger('report_count')->default(0);
            }
            if (! Schema::hasColumn('question_stats', 'last_attempted_at')) {
                $table->timestamp('last_attempted_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        // The table belongs to the original question statistics migrations.
        // Do not drop it on rollback: existing answers write to it.
    }
};
