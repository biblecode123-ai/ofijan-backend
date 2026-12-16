<?php

namespace Tests\Feature\Learning;

use App\Models\Role;
use App\Models\User;
use App\Services\Learning\LearningImprovementService;
use App\Services\ShortNote\ShortNoteWorkflowService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Laravel\Sanctum\Sanctum;
use Tests\Feature\Question\Concerns\BuildsQuestionSchema;
use Tests\TestCase;

/**
 * My Learning Improvement: each question once in totals, once per place,
 * unanswered apart from wrong, first vs latest, one miss is not "weak",
 * capped attempts, filters, and students seeing only their own data.
 */
class LearningImprovementTest extends TestCase
{
    use BuildsQuestionSchema;

    private int $attemptId = 100;

    protected function setUp(): void
    {
        parent::setUp();
        $this->buildQuestionSchema();
        foreach (['exam_attempts', 'study_material_places', 'study_material_revisions', 'study_materials', 'audience_assignments', 'users'] as $t) {
            Schema::dropIfExists($t);
        }
        Schema::table('student_answers', fn (Blueprint $t) => $t->softDeletes());
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name')->nullable();
            $t->unsignedBigInteger('department_id')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });
        Schema::create('exam_attempts', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id');
            $t->unsignedBigInteger('exam_id');
            $t->string('status')->default('completed');
            $t->text('access_question_ids')->nullable();
            $t->timestamp('completed_at')->nullable();
            $t->timestamps();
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
            $t->string('status')->nullable()->default('published');
            $t->unsignedBigInteger('department_id')->nullable();
            $t->unsignedBigInteger('course_id')->nullable();
            $t->unsignedBigInteger('chapter_id')->nullable();
            $t->unsignedBigInteger('topic_id')->nullable();
            $t->unsignedBigInteger('sub_topic_id')->nullable();
            $t->longText('content')->nullable();
            $t->string('file_path')->nullable();
            $t->boolean('is_active')->default(true);
            $t->boolean('is_premium')->default(false);
            $t->string('audience')->default('public');
            $t->timestamps();
        });
        (require database_path('migrations/2026_12_17_000007_create_short_note_workflow_tables.php'))->up();
        ShortNoteWorkflowService::resetAvailability();
        $this->seedCurriculum();
        DB::table('users')->insert([['id' => 3, 'name' => 'Student', 'department_id' => 7], ['id' => 4, 'name' => 'Other student', 'department_id' => 7]]);
    }

    private function student(int $id = 3): User
    {
        $user = User::find($id);
        $role = new Role();
        $role->slug = 'student';
        $role->name = 'Student';
        $user->setRelation('role', $role);

        return $user;
    }

    /** One finished attempt. $answers: question id => 'A'..'D' (B is right) or null for left blank. */
    private function attempt(int $examId, array $answers, string $date, int $userId = 3, ?array $cap = null): int
    {
        $id = ++$this->attemptId;
        DB::table('exam_attempts')->insert([
            'id' => $id, 'user_id' => $userId, 'exam_id' => $examId, 'status' => 'completed',
            'access_question_ids' => $cap ? json_encode($cap) : null, 'completed_at' => "$date 10:00:00",
        ]);
        foreach ($answers as $qid => $label) {
            $optionId = $label ? DB::table('question_options')->where('question_id', $qid)->where('option_label', $label)->value('id') : null;
            DB::table('student_answers')->insert([
                'attempt_id' => $id, 'question_id' => $qid, 'selected_option_id' => $optionId,
                'is_correct' => $label ? $label === 'B' : null,
            ]);
        }

        return $id;
    }

    private function mapAlso(int $questionId, int $topicId, ?int $subTopicId = null): void
    {
        DB::table('question_curriculum_mappings')->insert([
            ['question_id' => $questionId, 'department_id' => 7, 'course_id' => 1, 'chapter_id' => 2, 'topic_id' => 3, 'sub_topic_id' => null,
                'location_key' => 'c1:ch2:t3:s0', 'role' => 'primary', 'status' => 'approved', 'source' => 'manual', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $questionId, 'department_id' => 7, 'course_id' => 1, 'chapter_id' => 2, 'topic_id' => $topicId, 'sub_topic_id' => $subTopicId,
                'location_key' => "c1:ch2:t{$topicId}:s" . ($subTopicId ?? 0), 'role' => 'secondary', 'status' => 'approved', 'source' => 'manual', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    private function summary(array $filters = []): array
    {
        return app(LearningImprovementService::class)->summary($this->student(), $filters);
    }

    private function node(array $summary, string $level, int $id): ?array
    {
        return collect($summary['by_level'][$level])->firstWhere('id', $id);
    }

    public function test_a_retried_question_counts_once_by_its_latest_answer(): void
    {
        $q1 = $this->makeQuestion('Q1');
        $q2 = $this->makeQuestion('Q2');
        $this->attempt(1, [$q1 => 'A', $q2 => 'B'], '2026-12-01');
        $this->attempt(1, [$q1 => 'B', $q2 => 'B'], '2026-12-05');

        $s = $this->summary();

        $this->assertSame(2, $s['overall']['questions']);
        $this->assertSame(2, $s['overall']['correct']);
        $this->assertSame(0, $s['overall']['incorrect']);
        $this->assertSame(100.0, $s['overall']['accuracy']);
        $this->assertSame(50.0, $s['overall']['first_try_accuracy']);
        $this->assertSame(1, $s['progress']['improved']);
        $this->assertSame(2, $s['progress']['retried_questions']);
    }

    public function test_a_question_in_two_topics_counts_in_each_topic_but_once_overall_and_once_for_the_chapter(): void
    {
        $q = $this->makeQuestion('Shared');
        $this->mapAlso($q, 4, 5);
        $this->attempt(1, [$q => 'A'], '2026-12-01');

        $s = $this->summary();

        $this->assertSame(1, $s['overall']['questions']);
        $this->assertSame(1, $this->node($s, 'topic', 3)['questions']);
        $this->assertSame(1, $this->node($s, 'topic', 4)['questions']);
        $this->assertSame(1, $this->node($s, 'subtopic', 5)['questions']);
        $this->assertSame(1, $this->node($s, 'chapter', 2)['questions']);
        $this->assertSame(1, $this->node($s, 'course', 1)['questions']);
        $this->assertSame('Fundamentals › Vital signs › Pulse › Radial pulse', $this->node($s, 'subtopic', 5)['label']);
    }

    public function test_unanswered_stays_apart_from_incorrect_and_a_later_answer_replaces_it(): void
    {
        $q1 = $this->makeQuestion('Left blank');
        $q2 = $this->makeQuestion('Never touched');
        $q3 = $this->makeQuestion('Blank then answered');
        $this->attempt(1, [$q1 => null, $q3 => null], '2026-12-01');
        $this->attempt(1, [$q3 => 'C'], '2026-12-02');

        $s = $this->summary();

        $this->assertSame(3, $s['overall']['questions']);
        $this->assertSame(2, $s['overall']['unanswered']);
        $this->assertSame(1, $s['overall']['incorrect']);
        $this->assertSame(0.0, $s['overall']['accuracy']);
    }

    public function test_one_wrong_answer_does_not_make_a_topic_weak_but_repeated_or_many_misses_do(): void
    {
        $one = $this->makeQuestion('Single miss', 1, 4);
        $this->attempt(1, [$one => 'A'], '2026-12-01');
        $s = $this->summary();
        $this->assertSame('not_enough_data', $this->node($s, 'topic', 4)['state']);
        $this->assertSame([], $s['recommendations']);

        // The same question missed again in a second attempt.
        $this->attempt(1, [$one => 'C'], '2026-12-02');
        $s = $this->summary();
        $this->assertSame(1, $this->node($s, 'topic', 4)['repeated_mistakes']);

        // Three answered questions in the topic, mostly wrong.
        $two = $this->makeQuestion('Second', 2, 4);
        $three = $this->makeQuestion('Third', 2, 4);
        $this->attempt(2, [$two => 'A', $three => 'B'], '2026-12-03');
        $s = $this->summary();
        $topic = $this->node($s, 'topic', 4);
        $this->assertSame(3, $topic['answered']);
        $this->assertSame('needs_work', $topic['state']);
        $this->assertSame('Fundamentals › Vital signs › Pulse', $s['recommendations'][0]['label']);
        $this->assertEqualsCanonicalizing([$one, $two], $s['recommendations'][0]['practice_question_ids']);
    }

    public function test_recommendations_name_published_notes_only(): void
    {
        $qs = [$this->makeQuestion('a', 1, 4), $this->makeQuestion('b', 1, 4), $this->makeQuestion('c', 1, 4)];
        $this->attempt(1, array_fill_keys($qs, 'A'), '2026-12-01');
        $base = ['type' => 'short_note', 'department_id' => 7, 'course_id' => 1, 'chapter_id' => 2, 'topic_id' => 4, 'content' => 'x', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()];
        $published = DB::table('study_materials')->insertGetId($base + ['title' => 'Pulse notes', 'status' => 'published']);
        DB::table('study_materials')->insert($base + ['title' => 'Pulse draft', 'status' => 'draft']);

        $rec = $this->summary()['recommendations'][0];

        $this->assertSame([$published], array_column($rec['notes'], 'id'));
    }

    public function test_capped_attempts_only_count_the_questions_they_showed(): void
    {
        $free = $this->makeQuestion('Free');
        $locked = $this->makeQuestion('Locked');
        $this->attempt(1, [$free => 'B'], '2026-12-01', 3, [$free]);

        $s = $this->summary();

        $this->assertSame(1, $s['overall']['questions']);
        $this->assertSame(0, $s['overall']['unanswered']);
    }

    public function test_filters_by_topic_exam_and_date(): void
    {
        $bp = $this->makeQuestion('BP', 1, 3);
        $pulse = $this->makeQuestion('Pulse', 2, 4);
        $this->attempt(1, [$bp => 'B'], '2026-11-01');
        $this->attempt(2, [$pulse => 'A'], '2026-12-10');

        $this->assertSame(1, $this->summary(['topic_id' => 4])['overall']['questions']);
        $this->assertSame(0, $this->summary(['topic_id' => 4])['overall']['correct']);
        $this->assertSame(1, $this->summary(['exam_id' => 1])['overall']['correct']);
        $this->assertSame(1, $this->summary(['from' => '2026-12-01', 'to' => '2026-12-31'])['overall']['questions']);
        $this->assertSame(0, $this->summary(['department_id' => 8])['overall']['questions']);

        $exams = collect($this->summary()['by_exam'])->keyBy('exam_id');
        $this->assertSame(100.0, $exams[1]['latest_score_percent']);
        $this->assertSame(0.0, $exams[2]['latest_score_percent']);
    }

    public function test_history_lists_questions_with_status_filters_and_no_answers(): void
    {
        $q1 = $this->makeQuestion('<p>Which <b>pulse</b> site?</p>');
        $q2 = $this->makeQuestion('Other');
        $this->attempt(1, [$q1 => 'A', $q2 => 'B'], '2026-12-01');
        $this->attempt(1, [$q1 => 'C', $q2 => 'B'], '2026-12-02');

        $h = app(LearningImprovementService::class)->history($this->student(), ['status' => 'repeated']);

        $this->assertSame(1, $h['total']);
        $row = $h['items'][0];
        $this->assertSame($q1, $row['question_id']);
        $this->assertSame('Which pulse site?', $row['question_excerpt']);
        $this->assertSame(2, $row['times_wrong']);
        $this->assertSame('incorrect', $row['latest_status']);
        $this->assertArrayNotHasKey('correct_option', $row);
        $this->assertArrayNotHasKey('options', $row);
    }

    public function test_students_only_see_their_own_results_through_the_api(): void
    {
        $q = $this->makeQuestion('Mine?');
        $this->attempt(1, [$q => 'A'], '2026-12-01', 4);   // another student's attempt
        Sanctum::actingAs($this->student(3));

        $this->getJson('/api/v1/student/learning/summary?user_id=4')
            ->assertOk()
            ->assertJsonPath('data.overall.questions', 0);
        $this->getJson('/api/v1/student/learning/history?status=nope')->assertStatus(422);
    }

    public function test_guests_cannot_read_learning_data(): void
    {
        $this->getJson('/api/v1/student/learning/summary')->assertUnauthorized();
    }
}
