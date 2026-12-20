<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Rich content for standalone quiz questions: an image, a reading passage,
 * an author-made chart or table, accepted answers for fill-in-the-blank, and
 * an image on each option.
 *
 * Add-only and guarded: every column is checked first, so it is safe to run
 * on a database that already has some of them, and it never drops or rewrites
 * existing rows.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('standalone_quiz_questions')) {
            $columns = [
                'question_image' => fn (Blueprint $t) => $t->string('question_image', 500)->nullable()->after('question_text'),
                'passage_title' => fn (Blueprint $t) => $t->string('passage_title', 255)->nullable()->after('question_image'),
                'passage' => fn (Blueprint $t) => $t->longText('passage')->nullable()->after('passage_title'),
                'media' => fn (Blueprint $t) => $t->json('media')->nullable()->after('passage'),
                'accepted_answers' => fn (Blueprint $t) => $t->json('accepted_answers')->nullable()->after('media'),
            ];
            foreach ($columns as $name => $add) {
                if (! Schema::hasColumn('standalone_quiz_questions', $name)) {
                    Schema::table('standalone_quiz_questions', fn (Blueprint $table) => $add($table));
                }
            }
        }

        if (Schema::hasTable('standalone_quiz_options') && ! Schema::hasColumn('standalone_quiz_options', 'option_image')) {
            Schema::table('standalone_quiz_options', function (Blueprint $table) {
                $table->string('option_image', 500)->nullable()->after('option_text');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('standalone_quiz_options') && Schema::hasColumn('standalone_quiz_options', 'option_image')) {
            Schema::table('standalone_quiz_options', fn (Blueprint $table) => $table->dropColumn('option_image'));
        }

        if (Schema::hasTable('standalone_quiz_questions')) {
            foreach (['accepted_answers', 'media', 'passage', 'passage_title', 'question_image'] as $name) {
                if (Schema::hasColumn('standalone_quiz_questions', $name)) {
                    Schema::table('standalone_quiz_questions', fn (Blueprint $table) => $table->dropColumn($name));
                }
            }
        }
    }
};
