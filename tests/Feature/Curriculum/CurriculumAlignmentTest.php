<?php

namespace Tests\Feature\Curriculum;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Curriculum is the source of truth for blueprints, exam imports and exam courses:
 *
 *  1. Blueprint courses must come from the blueprint department's curriculum, once each.
 *  2. Exam JSON import checks each question's course → chapter → topic → subtopic chain,
 *     fills parents from the child, and refuses broken or foreign mappings.
 *  3. An exam assigned to a course only holds questions of that course
 *     (on import, on JSON update and on the normal exam edit).
 */
class CurriculumAlignmentTest extends TestCase
{
    use RefreshDatabase;

    public function refreshDatabase(): void
    {
        // Same fast path as the other MySQL feature tests: BI_SKIP_MIGRATE=1
        // trusts an already-migrated DB and rolls each test back.
        if (env('BI_SKIP_MIGRATE')) {
            $database = $this->app->make('db');
            $database->connection()->beginTransaction();
            $this->beforeApplicationDestroyed(function () use ($database) {
                $database->connection()->rollBack();
            });
            return;
        }
        try {
            $this->beforeRefreshingDatabase();
            $this->usingInMemoryDatabase()
                ? $this->refreshInMemoryDatabase()
                : $this->refreshTestDatabase();
            $this->afterRefreshingDatabase();
        } catch (QueryException) {
            $this->markTestSkipped('Migrations not compatible with ' . DB::getDriverName() . ' — requires MySQL');
        } catch (\BadMethodCallException) {
            $this->markTestSkipped('SQLite cannot drop foreign keys during migrations — requires MySQL');
        }
    }

    private array $ids = [];

    /**
     * Insert a row and return its id. (insertGetId can return 0 here because a
     * query listener runs between the INSERT and LAST_INSERT_ID().)
     */
    private function ins(string $table, array $row): int
    {
        DB::table($table)->insert($row);

        return (int) DB::table($table)->max('id');
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
        Cache::flush();
        $this->withoutMiddleware(ThrottleRequests::class);

        $roleId = (int) DB::table('roles')->where('slug', 'admin')->value('id');
        Sanctum::actingAs(User::factory()->create(['role_id' => $roleId]));

        $now = ['created_at' => now(), 'updated_at' => now()];
        $college = $this->ins('colleges', ['name' => 'Test College'] + $now);
        $cs = $this->ins('departments', ['name' => 'CS Test', 'college_id' => $college] + $now);
        $ee = $this->ins('departments', ['name' => 'EE Test', 'college_id' => $college] + $now);

        $compiler = $this->ins('courses', ['code' => 'CS-CD', 'name' => 'Compiler Design'] + $now);
        $db = $this->ins('courses', ['code' => 'CS-DB', 'name' => 'Database Systems'] + $now);
        $circuits = $this->ins('courses', ['code' => 'EE-CK', 'name' => 'Circuits'] + $now);
        DB::table('course_department')->insert([
            ['course_id' => $compiler, 'department_id' => $cs] + $now,
            ['course_id' => $db, 'department_id' => $cs] + $now,
            ['course_id' => $circuits, 'department_id' => $ee] + $now,
        ]);

        $lex = $this->ins('chapters', ['course_id' => $compiler, 'name' => 'Lexical Analysis'] + $now);
        $syn = $this->ins('chapters', ['course_id' => $compiler, 'name' => 'Syntax Analysis'] + $now);
        $sql = $this->ins('chapters', ['course_id' => $db, 'name' => 'SQL'] + $now);
        $tokens = $this->ins('topics', ['chapter_id' => $lex, 'topic_name' => 'Tokens'] + $now);
        $parsing = $this->ins('topics', ['chapter_id' => $syn, 'topic_name' => 'Parsing'] + $now);
        $joins = $this->ins('topics', ['chapter_id' => $sql, 'topic_name' => 'Joins'] + $now);
        $ll1 = $this->ins('sub_topics', ['topic_id' => $parsing, 'name' => 'LL(1)'] + $now);

        $category = $this->ins('exam_categories', ['name' => 'Model Exam', 'slug' => 'model-' . uniqid()] + $now);

        $this->ids = compact('cs', 'ee', 'compiler', 'db', 'circuits', 'lex', 'syn', 'sql', 'tokens', 'parsing', 'joins', 'll1', 'category');
    }

    /* ── helpers ─────────────────────────────────────────────── */

    private function question(array $mapping = []): array
    {
        return array_merge([
            'question_text' => 'Q ' . uniqid(),
            'explanation' => 'because',
            'options' => [
                ['option_text' => 'A', 'is_correct' => true],
                ['option_text' => 'B', 'is_correct' => false],
            ],
        ], $mapping);
    }

    private function jsonFile(array $payload): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('exam.json', json_encode($payload));
    }

    private function createExam(array $questions, array $form = [])
    {
        return $this->post('/api/v1/admin/exams/create-new', array_merge([
            'json_file' => $this->jsonFile(['questions' => $questions]),
            'exam_title' => 'Import ' . uniqid(),
            'category_id' => $this->ids['category'],
            'department_id' => $this->ids['cs'],
            'total_time' => 60,
        ], $form), ['Accept' => 'application/json']);
    }

    /* ── 1. blueprints ───────────────────────────────────────── */

    private function blueprintTheme(): int
    {
        $bp = $this->ins('blueprints', [
            'department_id' => $this->ids['cs'], 'academic_year_ec' => '2018', 'created_at' => now(), 'updated_at' => now(),
        ]);

        return $this->ins('blueprint_themes', [
            'blueprint_id' => $bp, 'name' => 'Core', 'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    public function test_blueprint_accepts_a_course_from_its_department_curriculum(): void
    {
        $theme = $this->blueprintTheme();
        $this->postJson('/api/v1/blueprints/courses', [
            'blueprint_theme_id' => $theme, 'course_id' => $this->ids['compiler'], 'weight_percentage' => 15,
        ])->assertCreated();
    }

    public function test_blueprint_rejects_a_course_from_another_department(): void
    {
        $theme = $this->blueprintTheme();
        $this->postJson('/api/v1/blueprints/courses', [
            'blueprint_theme_id' => $theme, 'course_id' => $this->ids['circuits'], 'weight_percentage' => 15,
        ])->assertStatus(422)->assertJsonValidationErrors('course_id');
    }

    public function test_blueprint_rejects_the_same_course_twice(): void
    {
        $theme = $this->blueprintTheme();
        $body = ['blueprint_theme_id' => $theme, 'course_id' => $this->ids['compiler'], 'weight_percentage' => 10];
        $this->postJson('/api/v1/blueprints/courses', $body)->assertCreated();
        $this->postJson('/api/v1/blueprints/courses', $body)->assertStatus(422)->assertJsonValidationErrors('course_id');
    }

    public function test_blueprint_course_cannot_be_switched_to_a_foreign_course(): void
    {
        $theme = $this->blueprintTheme();
        $id = $this->postJson('/api/v1/blueprints/courses', [
            'blueprint_theme_id' => $theme, 'course_id' => $this->ids['compiler'], 'weight_percentage' => 10,
        ])->json('data.id');

        $this->putJson("/api/v1/blueprints/courses/{$id}", ['course_id' => $this->ids['circuits']])
            ->assertStatus(422);
        $this->putJson("/api/v1/blueprints/courses/{$id}", ['course_id' => $this->ids['db']])
            ->assertOk();
    }

    public function test_blueprint_outcome_must_sit_under_the_blueprint_course(): void
    {
        $theme = $this->blueprintTheme();
        $bcId = $this->postJson('/api/v1/blueprints/courses', [
            'blueprint_theme_id' => $theme, 'course_id' => $this->ids['compiler'], 'weight_percentage' => 10,
        ])->json('data.id');

        $this->postJson('/api/v1/blueprints/outcomes', [
            'blueprint_course_id' => $bcId, 'chapter_id' => $this->ids['sql'],
            'objective_statement' => 'x', 'outcome_share_percentage' => 10,
        ])->assertStatus(422);

        $this->postJson('/api/v1/blueprints/outcomes', [
            'blueprint_course_id' => $bcId, 'topic_id' => $this->ids['parsing'],
            'objective_statement' => 'x', 'outcome_share_percentage' => 10,
        ])->assertCreated();
    }

    /* ── 2. exam import mapping ──────────────────────────────── */

    public function test_validate_reports_mapping_summary_and_fills_parents(): void
    {
        $res = $this->post('/api/v1/admin/exams/validate-json', [
            'json_file' => $this->jsonFile(['questions' => [
                $this->question(['sub_topic_id' => $this->ids['ll1']]),
                $this->question(['topic_id' => $this->ids['tokens']]),
                $this->question(),
            ]]),
            'department_id' => $this->ids['cs'],
        ], ['Accept' => 'application/json'])->assertOk();

        $res->assertJsonPath('valid', true)
            ->assertJsonPath('curriculum_audit.summary.mapped', 2)
            ->assertJsonPath('curriculum_audit.summary.unmapped', 1)
            ->assertJsonPath('curriculum_audit.summary.with_topic', 2);
        $first = collect($res->json('curriculum_audit.issues'));
        $this->assertTrue($first->contains(fn ($i) => $i['number'] === 3 && $i['status'] === 'unmapped'));
    }

    public function test_validate_flags_a_broken_chain(): void
    {
        $this->post('/api/v1/admin/exams/validate-json', [
            'json_file' => $this->jsonFile(['questions' => [
                // Tokens is in Lexical Analysis, not Syntax Analysis
                $this->question(['chapter_id' => $this->ids['syn'], 'topic_id' => $this->ids['tokens']]),
                $this->question(['topic_id' => 99999999]),
            ]]),
        ], ['Accept' => 'application/json'])
            ->assertOk()
            ->assertJsonPath('valid', false)
            ->assertJsonPath('curriculum_audit.summary.invalid', 2);
    }

    public function test_import_saves_the_full_resolved_chain(): void
    {
        $examId = $this->createExam([
            $this->question(['sub_topic_id' => $this->ids['ll1']]),
        ])->assertCreated()->json('exam_id');

        $q = DB::table('questions')->join('exam_questions', 'exam_questions.question_id', '=', 'questions.id')
            ->where('exam_questions.exam_id', $examId)->select('questions.*')->first();
        $this->assertSame($this->ids['compiler'], (int) $q->course_id);
        $this->assertSame($this->ids['syn'], (int) $q->chapter_id);
        $this->assertSame($this->ids['parsing'], (int) $q->topic_id);
        $this->assertSame($this->ids['ll1'], (int) $q->sub_topic_id);
    }

    public function test_import_rejects_a_question_from_another_department(): void
    {
        $this->createExam([$this->question(['course_id' => $this->ids['circuits']])])
            ->assertStatus(422);
        $this->assertSame(0, DB::table('exams')->where('department_id', $this->ids['cs'])->count());
    }

    public function test_import_rejects_a_broken_chain_and_writes_nothing(): void
    {
        $before = DB::table('questions')->count();
        $this->createExam([
            $this->question(['topic_id' => $this->ids['tokens']]),
            $this->question(['chapter_id' => $this->ids['sql'], 'topic_id' => $this->ids['parsing']]),
        ])->assertStatus(422);
        $this->assertSame($before, DB::table('questions')->count());
    }

    /* ── 3. one exam, one course ─────────────────────────────── */

    public function test_course_exam_import_inherits_course_for_unmapped_questions(): void
    {
        $examId = $this->createExam([
            $this->question(['topic_id' => $this->ids['parsing']]),
            $this->question(),
        ], ['course_id' => $this->ids['compiler']])->assertCreated()->json('exam_id');

        $this->assertSame($this->ids['compiler'], (int) DB::table('exams')->where('id', $examId)->value('course_id'));
        $courses = DB::table('questions')->join('exam_questions', 'exam_questions.question_id', '=', 'questions.id')
            ->where('exam_questions.exam_id', $examId)->pluck('questions.course_id')->map(fn ($c) => (int) $c)->unique()->values()->all();
        $this->assertSame([$this->ids['compiler']], $courses);
        // inherited question got the course only, no invented topic
        $this->assertSame(1, DB::table('questions')->join('exam_questions', 'exam_questions.question_id', '=', 'questions.id')
            ->where('exam_questions.exam_id', $examId)->whereNull('questions.topic_id')->count());
    }

    public function test_course_exam_import_rejects_a_question_from_another_course(): void
    {
        $this->createExam([
            $this->question(['topic_id' => $this->ids['parsing']]),
            $this->question(['topic_id' => $this->ids['joins']]),
        ], ['course_id' => $this->ids['compiler']])
            ->assertStatus(422)
            ->assertJsonFragment(['success' => false]);
    }

    public function test_exam_course_must_belong_to_the_exam_department(): void
    {
        $this->createExam([$this->question()], ['course_id' => $this->ids['circuits']])->assertStatus(422);
    }

    public function test_assigning_a_course_to_an_existing_exam_checks_its_questions(): void
    {
        $examId = $this->createExam([
            $this->question(['topic_id' => $this->ids['parsing']]),
            $this->question(['topic_id' => $this->ids['joins']]),
        ])->assertCreated()->json('exam_id');

        $this->putJson("/api/v1/exams/{$examId}", ['course_id' => $this->ids['compiler']])
            ->assertStatus(422)
            ->assertJsonPath('error_code', 'EXAM_QUESTIONS_NOT_IN_COURSE')
            ->assertJsonCount(1, 'misaligned_questions');

        $this->putJson("/api/v1/exams/{$examId}", ['course_id' => $this->ids['circuits']])
            ->assertStatus(422)
            ->assertJsonPath('error_code', 'COURSE_NOT_IN_DEPARTMENT');
    }

    public function test_assigning_a_matching_course_to_an_existing_exam_succeeds(): void
    {
        $examId = $this->createExam([
            $this->question(['topic_id' => $this->ids['parsing']]),
            $this->question(['topic_id' => $this->ids['tokens']]),
        ])->assertCreated()->json('exam_id');

        $this->putJson("/api/v1/exams/{$examId}", ['course_id' => $this->ids['compiler']])->assertOk();
        $this->assertSame($this->ids['compiler'], (int) DB::table('exams')->where('id', $examId)->value('course_id'));
    }

    public function test_json_update_can_remap_questions_and_keeps_course_alignment(): void
    {
        $examId = $this->createExam([
            $this->question(['topic_id' => $this->ids['parsing']]),
        ], ['course_id' => $this->ids['compiler']])->assertCreated()->json('exam_id');
        $qid = (int) DB::table('exam_questions')->where('exam_id', $examId)->value('question_id');

        // Moving the question to a Database Systems topic breaks the exam's course.
        $this->post('/api/v1/admin/exams/apply-update', [
            'json_file' => $this->jsonFile(['exam' => ['database_id' => $examId, 'questions' => [
                ['database_id' => $qid, 'topic_id' => $this->ids['joins']],
            ]]]),
        ], ['Accept' => 'application/json'])->assertStatus(422);
        $this->assertSame($this->ids['parsing'], (int) DB::table('questions')->where('id', $qid)->value('topic_id'));

        // Moving within the course works and fills the chapter.
        $this->post('/api/v1/admin/exams/apply-update', [
            'json_file' => $this->jsonFile(['exam' => ['database_id' => $examId, 'questions' => [
                ['database_id' => $qid, 'topic_id' => $this->ids['tokens']],
            ]]]),
        ], ['Accept' => 'application/json'])->assertOk();
        $row = DB::table('questions')->where('id', $qid)->first();
        $this->assertSame($this->ids['tokens'], (int) $row->topic_id);
        $this->assertSame($this->ids['lex'], (int) $row->chapter_id);
    }
}
