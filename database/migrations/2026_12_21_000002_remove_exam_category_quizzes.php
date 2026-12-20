<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Quizzes are standalone quizzes only. This removes the old "quiz as an exam
 * category" system and the legacy daily/weekly/monthly quizzes:
 *
 *  - deletes every exam in the quiz categories, which also deletes their
 *    attempts, answers and question links (ON DELETE CASCADE). The questions
 *    themselves stay in the question bank;
 *  - keeps the XP ledger: xp_awards.exam_id is set to NULL by its foreign key,
 *    so students keep the XP, streaks and league points they earned;
 *  - deletes the quiz categories themselves;
 *  - drops the columns only those quizzes used (exams.league_id,
 *    exams.is_daily_quiz, exams.quiz_date, the quiz attempt guard,
 *    exam_categories.has_countdown and countdown_type).
 *
 * The deleted data can't be brought back by rolling back; down() only
 * restores the dropped columns, empty.
 */
return new class extends Migration
{
    private const QUIZ_SLUGS = ['quiz', 'daily-quiz', 'weekly-quiz', 'monthly-quiz'];

    public function up(): void
    {
        $categoryIds = DB::table('exam_categories')->whereIn('slug', self::QUIZ_SLUGS)->pluck('id');

        if ($categoryIds->isNotEmpty()) {
            DB::table('exams')->whereIn('category_id', $categoryIds)->orderBy('id')->chunkById(200, function ($exams) {
                DB::table('exams')->whereIn('id', $exams->pluck('id'))->delete();
            });
            DB::table('exam_categories')->whereIn('id', $categoryIds)->delete();
        }

        // The DB-level single-attempt guard for quiz-engine attempts.
        if (Schema::hasColumn('exam_attempts', 'quiz_attempt_guard')) {
            Schema::table('exam_attempts', function (Blueprint $table) {
                $table->dropUnique('exam_attempts_single_quiz_attempt_unique');
            });
            Schema::table('exam_attempts', function (Blueprint $table) {
                $table->dropColumn('quiz_attempt_guard');
            });
        }

        if (Schema::hasColumn('exams', 'league_id')) {
            Schema::table('exams', function (Blueprint $table) {
                $table->dropForeign(['league_id']);
            });
            $this->dropIndexIfExists('exams', 'idx_quiz_league');
            Schema::table('exams', function (Blueprint $table) {
                $table->dropColumn('league_id');
            });
        }

        $this->dropIndexIfExists('exams', 'idx_exams_is_daily_quiz');
        foreach (['is_daily_quiz', 'quiz_date'] as $column) {
            if (Schema::hasColumn('exams', $column)) {
                Schema::table('exams', fn (Blueprint $table) => $table->dropColumn($column));
            }
        }

        foreach (['has_countdown', 'countdown_type'] as $column) {
            if (Schema::hasColumn('exam_categories', $column)) {
                Schema::table('exam_categories', fn (Blueprint $table) => $table->dropColumn($column));
            }
        }
    }

    public function down(): void
    {
        Schema::table('exams', function (Blueprint $table) {
            if (! Schema::hasColumn('exams', 'league_id')) {
                $table->foreignId('league_id')->nullable()->constrained('leagues')->nullOnDelete();
            }
            if (! Schema::hasColumn('exams', 'is_daily_quiz')) {
                $table->boolean('is_daily_quiz')->default(false);
            }
            if (! Schema::hasColumn('exams', 'quiz_date')) {
                $table->date('quiz_date')->nullable();
            }
        });
        Schema::table('exam_categories', function (Blueprint $table) {
            if (! Schema::hasColumn('exam_categories', 'has_countdown')) {
                $table->boolean('has_countdown')->default(false);
            }
            if (! Schema::hasColumn('exam_categories', 'countdown_type')) {
                $table->string('countdown_type')->nullable();
            }
        });
    }

    private function dropIndexIfExists(string $table, string $index): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }
        $exists = DB::table('information_schema.statistics')
            ->where('table_schema', DB::getDatabaseName())
            ->where('table_name', $table)
            ->where('index_name', $index)
            ->exists();
        if ($exists) {
            Schema::table($table, fn (Blueprint $t) => $t->dropIndex($index));
        }
    }
};
