<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Pro quiz editor fields:
 * - questions: difficulty (easy, medium, hard), tags and a hint students can open;
 * - options: the right-hand side of a matching pair;
 * - answers: the pairs a student made on a matching question.
 *
 * Ordering questions need no new column: options are stored in the correct
 * order and a student's order is kept in selected_option_ids.
 *
 * Add-only and guarded like 000003: safe to run twice, never drops or
 * rewrites existing rows.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('standalone_quiz_questions')) {
            $columns = [
                'difficulty' => fn (Blueprint $t) => $t->string('difficulty', 10)->nullable()->after('question_type'),
                'tags' => fn (Blueprint $t) => $t->json('tags')->nullable()->after('difficulty'),
                'hint' => fn (Blueprint $t) => $t->text('hint')->nullable()->after('explanation'),
            ];
            foreach ($columns as $name => $add) {
                if (! Schema::hasColumn('standalone_quiz_questions', $name)) {
                    Schema::table('standalone_quiz_questions', fn (Blueprint $table) => $add($table));
                }
            }
        }

        if (Schema::hasTable('standalone_quiz_options') && ! Schema::hasColumn('standalone_quiz_options', 'match_text')) {
            Schema::table('standalone_quiz_options', function (Blueprint $table) {
                $table->string('match_text', 255)->nullable()->after('option_text');
            });
        }

        if (Schema::hasTable('standalone_quiz_answers') && ! Schema::hasColumn('standalone_quiz_answers', 'answer_pairs')) {
            Schema::table('standalone_quiz_answers', function (Blueprint $table) {
                $table->json('answer_pairs')->nullable()->after('answer_text');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('standalone_quiz_answers') && Schema::hasColumn('standalone_quiz_answers', 'answer_pairs')) {
            Schema::table('standalone_quiz_answers', fn (Blueprint $table) => $table->dropColumn('answer_pairs'));
        }
        if (Schema::hasTable('standalone_quiz_options') && Schema::hasColumn('standalone_quiz_options', 'match_text')) {
            Schema::table('standalone_quiz_options', fn (Blueprint $table) => $table->dropColumn('match_text'));
        }
        if (Schema::hasTable('standalone_quiz_questions')) {
            foreach (['hint', 'tags', 'difficulty'] as $name) {
                if (Schema::hasColumn('standalone_quiz_questions', $name)) {
                    Schema::table('standalone_quiz_questions', fn (Blueprint $table) => $table->dropColumn($name));
                }
            }
        }
    }
};
