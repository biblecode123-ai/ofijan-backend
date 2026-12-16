<?php

namespace Tests\Feature\Exam;

use App\Models\ExamAttempt;
use App\Models\Question;
use App\Models\Role;
use App\Models\User;
use App\Services\Exam\AttemptReviewEnricher;
use App\Services\Question\QuestionRevisionService;
use App\Services\Quiz\QuizService;
use App\Services\ShortNote\ShortNoteWorkflowService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\Feature\Question\Concerns\BuildsQuestionSchema;
use Tests\TestCase;

/**
 * The student's review of a finished attempt: the version they answered,
 * every curriculum place named with the main one first, related published
 * notes only, unanswered kept apart from wrong, and capped attempts never
 * receiving answers for questions they were not allowed to see.
 */
class AttemptReviewTest extends TestCase
{
    use BuildsQuestionSchema;

    protected function setUp(): void
    {
        parent::setUp();
        $this->buildQuestionSchema();
        foreach (['study_material_places', 'study_material_revisions', 'study_materials', 'audience_assignments', 'users'] as $t) {
            Schema::dropIfExists($t);
        }
        Schema::table('exam_questions', fn (Blueprint $t) => $t->integer('order_number')->default(0));
        Schema::table('student_answers', fn (Blueprint $t) => $t->softDeletes());
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name')->nullable();
            $t->unsignedBigInteger('department_id')->nullable();
            $t->unsignedBigInteger('role_id')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });
        Schema::create('audience_assignments', function (Blueprint $t) {
            $t->id();
            $t->string('audienceable_type');
            $t->unsignedBigInteger('audienceable_id');
            $t->unsignedBigInteger('user_id');
            $t->timestamps();
        });
        Schema::create('study_materials', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->text('description')->nullable();
            $t->string('type')->default('other');
            $t->string('level')->nullable();
            $t->string('status')->nullable()->default('published');
            $t->string('material_type')->nullable();
            $t->unsignedBigInteger('department_id')->nullable();
            $t->unsignedBigInteger('course_id')->nullable();
            $t->unsignedBigInteger('chapter_id')->nullable();
            $t->unsignedBigInteger('topic_id')->nullable();
            $t->unsignedBigInteger('sub_topic_id')->nullable();
            $t->longText('content')->nullable();
            $t->string('file_path')->nullable();
            $t->unsignedBigInteger('created_by')->nullable();
            $t->boolean('is_active')->default(true);
            $t->boolean('is_premium')->default(false);
            $t->string('audience')->default('public');
            $t->timestamps();
        });
        (require database_path('migrations/2026_12_17_000007_create_short_note_workflow_tables.php'))->up();
        ShortNoteWorkflowService::resetAvailability();
        $this->seedCurriculum();
        DB::table('users')->insert(['id' => 3, 'name' => 'Student', 'department_id' => 7]);
    }

    private function student(): User
    {
        $user = User::find(3);
        $role = new Role();
        $role->slug = 'student';
        $role->name = 'Student';
        $user->setRelation('role', $role);

        return $user;
    }

    private function attempt(array $attrs = []): ExamAttempt
    {
        $attempt = new ExamAttempt();
        $attempt->forceFill($attrs + ['id' => 50, 'exam_id' => 1, 'user_id' => 3, 'status' => 'completed']);
        $attempt->exists = true;
        $attempt->setRelation('user', $this->student());

        return $attempt;
    }

    private function answer(int $questionId, ?string $label, bool $correct, ?int $revisionId = null): void
    {
        $optionId = $label ? DB::table('question_options')->where('question_id', $questionId)->where('option_label', $label)->value('id') : null;
        DB::table('student_answers')->insert([
            'attempt_id' => 50, 'question_id' => $questionId, 'selected_option_id' => $optionId,
            'is_correct' => $label ? $correct : null, 'question_revision_id' => $revisionId,
        ]);
    }

    private function note(string $title, array $attrs = []): int
    {
        return DB::table('study_materials')->insertGetId($attrs + [
            'title' => $title, 'type' => 'short_note', 'status' => 'published', 'content' => '<p>Read me.</p>',
            'department_id' => 7, 'course_id' => 1, 'chapter_id' => 2, 'topic_id' => 3, 'is_active' => true, 'audience' => 'public',
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    private function review(ExamAttempt $attempt): array
    {
        $method = new \ReflectionMethod(QuizService::class, 'reviewQuestions');
        $method->setAccessible(true);

        return $method->invoke(app(QuizService::class), $attempt);
    }

    public function test_a_question_in_two_topics_lists_both_places_named_with_the_main_one_first(): void
    {
        $q = $this->makeQuestion('Normal adult BP?');
        foreach ([['topic_id' => 4, 'sub_topic_id' => 5, 'role' => 'secondary'], ['topic_id' => 3, 'sub_topic_id' => null, 'role' => 'primary']] as $m) {
            DB::table('question_curriculum_mappings')->insert([
                'question_id' => $q, 'department_id' => 7, 'course_id' => 1, 'chapter_id' => 2, 'topic_id' => $m['topic_id'],
                'sub_topic_id' => $m['sub_topic_id'], 'location_key' => "c1:ch2:t{$m['topic_id']}:s" . ($m['sub_topic_id'] ?? 0),
                'role' => $m['role'], 'status' => 'approved', 'source' => 'manual', 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        // An AI suggestion that nobody approved must not show.
        DB::table('question_curriculum_mappings')->insert([
            'question_id' => $q, 'department_id' => 7, 'course_id' => 9, 'chapter_id' => 10, 'topic_id' => 11, 'location_key' => 'c9:ch10:t11:s0',
            'role' => 'secondary', 'status' => 'suggested', 'source' => 'ai', 'confidence' => 0.4, 'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->answer($q, 'A', false);

        $row = $this->review($this->attempt())[0];

        $this->assertSame('incorrect', $row['answer_status']);
        $this->assertCount(2, $row['places']);
        $this->assertSame('primary', $row['places'][0]['role']);
        $this->assertSame('Fundamentals › Vital signs › Blood pressure', $row['places'][0]['label']);
        $this->assertSame('Fundamentals › Vital signs › Pulse › Radial pulse', $row['places'][1]['label']);
        $this->assertArrayNotHasKey('confidence', $row['places'][0]);
    }

    public function test_the_review_shows_the_version_the_student_answered_when_the_question_changed_later(): void
    {
        $q = $this->makeQuestion('Old wording');
        $original = app(QuestionRevisionService::class)->captureOriginal(Question::find($q));
        $this->answer($q, 'B', true, $original->id);
        $untouched = $this->makeQuestion('Never edited');
        $this->answer($untouched, 'C', false);

        // An editor rewrites the question and changes the right answer.
        DB::table('questions')->where('id', $q)->update(['question_text' => 'New wording', 'explanation' => 'New reason.']);
        DB::table('question_options')->where('question_id', $q)->update(['is_correct' => false]);
        DB::table('question_options')->where('question_id', $q)->where('option_label', 'D')->update(['is_correct' => true, 'option_text' => 'Option D (new)']);

        $rows = collect($this->review($this->attempt()))->keyBy('question_id');

        $changed = $rows[$q];
        $this->assertSame('Old wording', $changed['question_text']);
        $this->assertSame('Because.', $changed['explanation']);
        $this->assertSame(['revision_number' => 1, 'changed_since_answered' => true], $changed['version']);
        $correct = collect($changed['options'])->firstWhere('is_correct', true);
        $this->assertSame('Option B', $correct['option_text']);
        $this->assertTrue(collect($changed['options'])->firstWhere('selected', true)['is_correct']);
        $this->assertSame('correct', $changed['answer_status']);

        $this->assertNull($rows[$untouched]['version']);
        $this->assertSame('Never edited', $rows[$untouched]['question_text']);
    }

    public function test_unanswered_is_kept_apart_from_incorrect(): void
    {
        $a = $this->makeQuestion('Answered wrong');
        $b = $this->makeQuestion('Skipped');
        $c = $this->makeQuestion('Never opened');
        $this->answer($a, 'A', false);
        $this->answer($b, null, false);

        $status = collect($this->review($this->attempt()))->pluck('answer_status', 'question_id');

        $this->assertSame('incorrect', $status[$a]);
        $this->assertSame('unanswered', $status[$b]);
        $this->assertSame('unanswered', $status[$c]);
    }

    public function test_related_notes_are_published_notes_the_student_may_open_closest_first(): void
    {
        $q = $this->makeQuestion('BP cuff size?');
        $this->answer($q, 'A', false);
        $topicNote = $this->note('Blood pressure in one page');
        $chapterNote = $this->note('Vital signs overview', ['topic_id' => null]);
        $this->note('Draft BP note', ['status' => 'draft']);
        $this->note('Hidden BP note', ['is_active' => false]);
        $this->note('Pharmacy note', ['department_id' => 8, 'course_id' => 9, 'chapter_id' => 10, 'topic_id' => 11]);

        $notes = $this->review($this->attempt())[0]['related_notes'];

        $this->assertSame([$topicNote, $chapterNote], array_column($notes, 'id'));
        $this->assertSame(['topic', 'chapter'], array_column($notes, 'match_level'));
    }

    public function test_a_capped_attempt_gets_no_review_for_questions_it_could_not_see(): void
    {
        $seen = $this->makeQuestion('Free question');
        $locked = $this->makeQuestion('Premium question');
        $this->answer($seen, 'B', true);

        $rows = $this->review($this->attempt(['access_question_ids' => [$seen]]));

        $this->assertSame([$seen], array_column($rows, 'question_id'));
        $this->assertNotContains($locked, array_column($rows, 'question_id'));
    }

    public function test_enricher_never_fails_the_review_without_mappings_or_notes_tables(): void
    {
        Schema::dropIfExists('study_material_places');
        Schema::dropIfExists('study_materials');
        ShortNoteWorkflowService::resetAvailability();
        $q = $this->makeQuestion('Plain');
        $this->answer($q, 'B', true);

        $rows = $this->review($this->attempt());

        $this->assertCount(1, $rows);
        $this->assertSame([], $rows[0]['related_notes']);
        $this->assertSame('Fundamentals › Vital signs › Blood pressure', $rows[0]['places'][0]['label']);
    }

    public function test_only_allowed_keeps_every_row_for_an_uncapped_attempt(): void
    {
        $rows = collect([(object) ['question_id' => 1], (object) ['question_id' => 2]]);

        $this->assertCount(2, AttemptReviewEnricher::onlyAllowed($this->attempt(), $rows));
        $this->assertCount(1, AttemptReviewEnricher::onlyAllowed($this->attempt(['access_question_ids' => [2]]), $rows));
    }
}
