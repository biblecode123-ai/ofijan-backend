<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Links standalone quizzes to leagues so their XP feeds the same XP ledger,
 * daily streak and league leaderboards as the exam-based quizzes.
 *
 * Add-only and guarded: safe to run on a database that already has some of
 * these columns, and it never drops or rewrites existing rows.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('standalone_quizzes') && ! Schema::hasColumn('standalone_quizzes', 'league_id')) {
            Schema::table('standalone_quizzes', function (Blueprint $table) {
                $table->unsignedBigInteger('league_id')->nullable()->after('quiz_type');
                $table->index('league_id', 'standalone_quizzes_league_id_index');
                if (Schema::hasTable('leagues')) {
                    $table->foreign('league_id', 'standalone_quizzes_league_id_foreign')
                        ->references('id')->on('leagues')->nullOnDelete();
                }
            });
        }

        if (Schema::hasTable('xp_awards') && ! Schema::hasColumn('xp_awards', 'standalone_quiz_id')) {
            Schema::table('xp_awards', function (Blueprint $table) {
                // No foreign key: standalone quizzes are soft-deleted and the
                // ledger must keep its rows either way.
                $table->unsignedBigInteger('standalone_quiz_id')->nullable()->after('exam_id');
                $table->index(['user_id', 'standalone_quiz_id'], 'idx_xp_user_standalone_quiz');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('xp_awards') && Schema::hasColumn('xp_awards', 'standalone_quiz_id')) {
            Schema::table('xp_awards', function (Blueprint $table) {
                $table->dropIndex('idx_xp_user_standalone_quiz');
                $table->dropColumn('standalone_quiz_id');
            });
        }

        if (Schema::hasTable('standalone_quizzes') && Schema::hasColumn('standalone_quizzes', 'league_id')) {
            Schema::table('standalone_quizzes', function (Blueprint $table) {
                if (Schema::hasTable('leagues')) {
                    $table->dropForeign('standalone_quizzes_league_id_foreign');
                }
                $table->dropIndex('standalone_quizzes_league_id_index');
                $table->dropColumn('league_id');
            });
        }
    }
};
