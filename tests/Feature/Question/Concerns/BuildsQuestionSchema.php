<?php

namespace Tests\Feature\Question\Concerns;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The full migration set needs MySQL, so these tests build only the tables
 * the question services read, then run the new migrations on top.
 */
trait BuildsQuestionSchema
{
    protected function buildQuestionSchema(array $extraMigrations = []): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            $this->markTestSkipped('Uses a hand-built SQLite schema.');
        }

        foreach (['student_answers', 'question_options', 'matching_pairs', 'blank_answers', 'essay_answers',
            'exam_questions', 'exams', 'exam_categories', 'course_department', 'courses', 'chapters', 'topics', 'sub_topics',
            'departments', 'questions', 'question_revisions', 'question_curriculum_mappings',
            'question_review_items', 'question_review_batches', 'question_review_exports'] as $t) {
            Schema::dropIfExists($t);
        }

        Schema::create('questions', function (Blueprint $t) {
            $t->id();
            $t->text('question_text')->nullable();
            $t->string('question_type')->nullable();
            $t->string('question_image')->nullable();
            $t->text('explanation')->nullable();
            $t->text('answer')->nullable();
            $t->text('matching_data')->nullable();
            $t->string('difficulty')->nullable();
            $t->string('domain')->nullable();
            $t->string('bloom_level')->nullable();
            $t->integer('points')->nullable();
            $t->unsignedBigInteger('passage_id')->nullable();
            $t->unsignedBigInteger('group_id')->nullable();
            $t->unsignedBigInteger('course_id')->nullable();
            $t->unsignedBigInteger('chapter_id')->nullable();
            $t->unsignedBigInteger('topic_id')->nullable();
            $t->unsignedBigInteger('sub_topic_id')->nullable();
            $t->timestamps();
        });
        Schema::create('question_options', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('question_id');
            $t->string('option_label')->nullable();
            $t->text('option_text')->nullable();
            $t->boolean('is_correct')->default(false);
            $t->timestamps();
        });
        foreach (['matching_pairs' => ['left_item', 'right_item'], 'blank_answers' => ['correct_answer'], 'essay_answers' => ['reference_answer']] as $name => $cols) {
            Schema::create($name, function (Blueprint $t) use ($cols) {
                $t->id();
                $t->unsignedBigInteger('question_id');
                foreach ($cols as $c) {
                    $t->text($c)->nullable();
                }
                $t->timestamps();
                $t->softDeletes();
            });
        }
        Schema::create('student_answers', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('attempt_id')->nullable();
            $t->unsignedBigInteger('question_id');
            $t->unsignedBigInteger('selected_option_id')->nullable();
            $t->string('selected_option')->nullable();
            $t->text('answer_text')->nullable();
            $t->boolean('is_correct')->nullable();
            $t->timestamps();
        });
        Schema::create('exam_categories', function (Blueprint $t) {
            $t->id();
            $t->string('name')->nullable();
            $t->string('slug')->nullable();
        });
        Schema::create('exams', function (Blueprint $t) {
            $t->id();
            $t->string('exam_title')->nullable();
            $t->unsignedBigInteger('category_id')->nullable();
            $t->unsignedBigInteger('department_id')->nullable();
        });
        Schema::create('exam_questions', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('exam_id');
            $t->unsignedBigInteger('question_id');
        });
        Schema::create('departments', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->timestamps();
            $t->softDeletes();
        });
        Schema::create('courses', function (Blueprint $t) {
            $t->id();
            $t->string('code')->nullable();
            $t->string('name');
            $t->timestamps();
        });
        Schema::create('course_department', function (Blueprint $t) {
            $t->unsignedBigInteger('course_id');
            $t->unsignedBigInteger('department_id');
        });
        Schema::create('chapters', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('course_id');
            $t->string('name');
            $t->integer('order_index')->default(0);
            $t->timestamps();
            $t->softDeletes();
        });
        Schema::create('topics', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('chapter_id');
            $t->string('topic_name');
            $t->timestamps();
            $t->softDeletes();
        });
        Schema::create('sub_topics', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('topic_id');
            $t->string('name');
            $t->timestamps();
            $t->softDeletes();
        });

        $migrations = array_merge([
            '2026_12_17_000002_create_question_curriculum_mappings_table',
            '2026_12_17_000003_create_question_revisions_table',
            '2026_12_17_000004_add_question_revision_columns',
        ], $extraMigrations);
        foreach ($migrations as $m) {
            (require database_path("migrations/{$m}.php"))->up();
        }

        \App\Services\Question\QuestionRevisionService::resetAvailability();
        \App\Services\Question\QuestionMappingService::resetAvailability();
    }

    /** Department 7 with course 1 › chapter 2 › topics 3 and 4 › subtopic 5. Returns the department id. */
    protected function seedCurriculum(): int
    {
        $now = now();
        DB::table('departments')->insert(['id' => 7, 'name' => 'Nursing', 'created_at' => $now, 'updated_at' => $now]);
        DB::table('departments')->insert(['id' => 8, 'name' => 'Pharmacy', 'created_at' => $now, 'updated_at' => $now]);
        DB::table('courses')->insert(['id' => 1, 'code' => 'NUR101', 'name' => 'Fundamentals', 'created_at' => $now, 'updated_at' => $now]);
        DB::table('courses')->insert(['id' => 9, 'code' => 'PHA101', 'name' => 'Pharmacology', 'created_at' => $now, 'updated_at' => $now]);
        DB::table('course_department')->insert([['course_id' => 1, 'department_id' => 7], ['course_id' => 9, 'department_id' => 8]]);
        DB::table('chapters')->insert(['id' => 2, 'course_id' => 1, 'name' => 'Vital signs', 'created_at' => $now, 'updated_at' => $now]);
        DB::table('chapters')->insert(['id' => 10, 'course_id' => 9, 'name' => 'Drugs', 'created_at' => $now, 'updated_at' => $now]);
        DB::table('topics')->insert(['id' => 3, 'chapter_id' => 2, 'topic_name' => 'Blood pressure', 'created_at' => $now, 'updated_at' => $now]);
        DB::table('topics')->insert(['id' => 4, 'chapter_id' => 2, 'topic_name' => 'Pulse', 'created_at' => $now, 'updated_at' => $now]);
        DB::table('topics')->insert(['id' => 11, 'chapter_id' => 10, 'topic_name' => 'Doses', 'created_at' => $now, 'updated_at' => $now]);
        DB::table('sub_topics')->insert(['id' => 5, 'topic_id' => 4, 'name' => 'Radial pulse', 'created_at' => $now, 'updated_at' => $now]);
        DB::table('exam_categories')->insert([['id' => 1, 'name' => 'Practice', 'slug' => 'practice'], ['id' => 2, 'name' => 'Real exam', 'slug' => 'real-exam']]);
        DB::table('exams')->insert([['id' => 1, 'exam_title' => 'Nursing practice', 'category_id' => 1, 'department_id' => 7], ['id' => 2, 'exam_title' => 'Nursing real', 'category_id' => 2, 'department_id' => 7]]);

        return 7;
    }

    /** A multiple choice question in exam $examId with options A–D (B correct). */
    protected function makeQuestion(string $text, int $examId = 1, ?int $topicId = 3): int
    {
        $id = DB::table('questions')->insertGetId([
            'question_text' => $text, 'question_type' => 'multiple_choice', 'explanation' => 'Because.',
            'answer' => 'B', 'difficulty' => 'easy',
            'course_id' => $topicId ? 1 : null, 'chapter_id' => $topicId ? 2 : null, 'topic_id' => $topicId,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        foreach (['A' => false, 'B' => true, 'C' => false, 'D' => false] as $label => $correct) {
            DB::table('question_options')->insert(['question_id' => $id, 'option_label' => $label, 'option_text' => "Option {$label}", 'is_correct' => $correct]);
        }
        DB::table('exam_questions')->insert(['exam_id' => $examId, 'question_id' => $id]);

        return $id;
    }
}
