<?php

namespace Tests\Feature\Question;

use App\Models\Question;
use App\Models\QuestionCurriculumMapping;
use App\Models\QuestionRevision;
use App\Models\StudentAnswer;
use App\Services\Question\QuestionMappingService;
use App\Services\Question\QuestionRevisionService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Revision history and curriculum mappings on a small hand-built schema.
 * The full migration set needs MySQL, so only the tables these services
 * touch are created here, then the two Phase 2 migrations are run on top.
 */
class QuestionRevisionAndMappingFlowTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (DB::getDriverName() !== 'sqlite') {
            $this->markTestSkipped('Uses a hand-built SQLite schema.');
        }

        foreach (['student_answers', 'question_options', 'matching_pairs', 'blank_answers', 'essay_answers',
            'exam_questions', 'exams', 'course_department', 'questions', 'question_revisions', 'question_curriculum_mappings'] as $t) {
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
        Schema::create('exams', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('department_id')->nullable();
        });
        Schema::create('exam_questions', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('exam_id');
            $t->unsignedBigInteger('question_id');
        });
        Schema::create('course_department', function (Blueprint $t) {
            $t->unsignedBigInteger('course_id');
            $t->unsignedBigInteger('department_id');
        });

        foreach (['2026_12_17_000002_create_question_curriculum_mappings_table', '2026_12_17_000003_create_question_revisions_table', '2026_12_17_000004_add_question_revision_columns'] as $m) {
            (require database_path("migrations/{$m}.php"))->up();
        }

        QuestionRevisionService::resetAvailability();
        QuestionMappingService::resetAvailability();
    }

    protected function tearDown(): void
    {
        QuestionRevisionService::resetAvailability();
        QuestionMappingService::resetAvailability();
        parent::tearDown();
    }

    private function question(): Question
    {
        $id = DB::table('questions')->insertGetId([
            'question_text' => 'What is 2 + 2?', 'question_type' => 'multiple_choice',
            'explanation' => 'Add them.', 'course_id' => 1, 'chapter_id' => 2, 'topic_id' => 3,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('question_options')->insert([
            ['question_id' => $id, 'option_label' => 'A', 'option_text' => '3', 'is_correct' => 0],
            ['question_id' => $id, 'option_label' => 'B', 'option_text' => '4', 'is_correct' => 1],
        ]);
        DB::table('course_department')->insert(['course_id' => 1, 'department_id' => 7]);

        return Question::findOrFail($id);
    }

    public function test_first_edit_keeps_the_original_and_adds_an_approved_revision(): void
    {
        $q = $this->question();
        $service = app(QuestionRevisionService::class);

        $original = $service->captureOriginal($q, 5);
        $this->assertNotNull($original);
        $this->assertSame(1, (int) $original->revision_number);
        $this->assertSame($original->id, (int) DB::table('questions')->where('id', $q->id)->value('current_revision_id'));

        // A second capture does nothing.
        $this->assertNull($service->captureOriginal($q, 5));

        // Saving with no real change adds nothing.
        $this->assertNull($service->recordApproved($q, 'manual', 5));

        DB::table('questions')->where('id', $q->id)->update(['question_text' => 'What is 3 + 3?']);
        $approved = $service->recordApproved($q, 'manual', 5, 'Fixed the numbers');
        $this->assertNotNull($approved);
        $this->assertSame(2, (int) $approved->revision_number);
        $this->assertSame(QuestionRevision::STATUS_APPROVED, $approved->status);
        $this->assertSame(['question_text'], $approved->changed_fields);
        $this->assertSame($approved->id, (int) DB::table('questions')->where('id', $q->id)->value('current_revision_id'));

        // The snapshot is stored encrypted, not as plain text.
        $raw = DB::table('question_revisions')->where('id', $approved->id)->value('snapshot');
        $this->assertStringNotContainsString('3 + 3', $raw);
        $this->assertSame('What is 3 + 3?', QuestionRevision::find($approved->id)->snapshot['question_text']);
    }

    public function test_answers_remember_the_revision_they_were_given_against(): void
    {
        $q = $this->question();
        $service = app(QuestionRevisionService::class);

        $old = StudentAnswer::create(['question_id' => $q->id, 'selected_option' => 'B']);
        $this->assertNull($old->question_revision_id);
        // An answer from before any revision maps to the original.
        $service->captureOriginal($q);
        $this->assertSame(1, (int) $service->revisionForAnswer($q->id, null)->revision_number);

        DB::table('questions')->where('id', $q->id)->update(['explanation' => 'Two plus two is four.']);
        $rev2 = $service->recordApproved($q);

        $new = StudentAnswer::create(['question_id' => $q->id, 'selected_option' => 'A']);
        $this->assertSame($rev2->id, (int) $new->question_revision_id);
        $this->assertSame(2, (int) $service->revisionForAnswer($q->id, $new->question_revision_id)->revision_number);
    }

    public function test_primary_place_follows_the_question_and_secondary_places_can_be_added(): void
    {
        $q = $this->question();
        $mappings = app(QuestionMappingService::class);

        $this->assertSame(1, $mappings->syncPrimaryFromQuestions([$q->id], 'legacy'));
        $primary = QuestionCurriculumMapping::where('question_id', $q->id)->sole();
        $this->assertSame('primary', $primary->role);
        $this->assertSame(7, (int) $primary->department_id);
        // Running it again changes nothing.
        $this->assertSame(0, $mappings->syncPrimaryFromQuestions([$q->id], 'legacy'));

        // Moving the question moves the primary place and retires the old one.
        DB::table('questions')->where('id', $q->id)->update(['topic_id' => 4]);
        $mappings->syncPrimaryFromQuestions([$q->id], 'manual');
        $active = QuestionCurriculumMapping::where('question_id', $q->id)->where('status', 'approved')->get();
        $this->assertCount(1, $active);
        $this->assertSame(4, (int) $active->first()->topic_id);
        $this->assertSame('removed', QuestionCurriculumMapping::find($primary->id)->status);

        $locations = $mappings->locationsForQuestions([$q->id])[$q->id] ?? [];
        $this->assertSame(4, $locations[0]['topic_id'] ?? null);
        $this->assertSame('primary', $locations[0]['role'] ?? null);
    }
}
