<?php

namespace Tests\Feature;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\Question;
use App\Models\QuestionFeedback;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Admin > Exam feedback (ofijan-cms): the question reports students send from
 * exams. Student submits -> admin lists, filters, resolves, deletes.
 */
class QuestionFeedbackAdminTest extends TestCase
{
    use RefreshDatabase;

    public function refreshDatabase(): void
    {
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

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
        QuestionFeedback::forgetSchemaCache();
    }

    private string $base = '/api/v1/admin/question-feedback';

    private function roleId(string $slug): int
    {
        return (int) DB::table('roles')->where('slug', $slug)->value('id');
    }

    private function user(string $role, array $attrs = []): User
    {
        return User::factory()->create(array_merge(['role_id' => $this->roleId($role)], $attrs));
    }

    private function report(array $attrs = []): QuestionFeedback
    {
        return QuestionFeedback::create(array_merge([
            'user_id' => $this->user('student')->id,
            'question_id' => Question::factory()->create()->id,
            'feedback_type' => 'wrong_answer',
            'comment' => 'Option B is the right answer, not C.',
        ], $attrs));
    }

    public function test_student_report_reaches_the_admin_list_and_can_be_resolved(): void
    {
        $student = $this->user('student', ['name' => 'Abebe']);
        $question = Question::factory()->create();
        $this->actingAs($student, 'sanctum')->postJson('/api/v1/student/questions/feedback', [
            'question_id' => $question->id,
            'feedback_type' => 'typo',
            'comment' => 'Spelling mistake in the second option.',
        ])->assertStatus(201);
        $report = QuestionFeedback::query()->latest('id')->firstOrFail();

        $admin = $this->user('admin');
        $this->actingAs($admin, 'sanctum')->getJson($this->base . '?status=pending')
            ->assertOk()
            ->assertJsonPath('data.0.id', $report->id)
            ->assertJsonPath('data.0.status', 'pending')
            ->assertJsonPath('data.0.feedback_type', 'typo')
            ->assertJsonPath('data.0.user.name', 'Abebe')
            ->assertJsonPath('data.0.question.id', $question->id)
            ->assertJsonPath('meta.total', 1);

        $this->actingAs($admin, 'sanctum')->patchJson("{$this->base}/{$report->id}", [
            'status' => 'resolved',
            'admin_notes' => 'Fixed the spelling.',
        ])->assertOk()->assertJsonPath('data.status', 'resolved')->assertJsonPath('data.admin_notes', 'Fixed the spelling.');

        $report->refresh();
        $this->assertSame($admin->id, (int) $report->resolved_by);
        $this->assertNotNull($report->resolved_at);

        $this->actingAs($admin, 'sanctum')->getJson($this->base . '?status=pending')
            ->assertOk()->assertJsonPath('meta.total', 0);
        $this->actingAs($admin, 'sanctum')->getJson($this->base . '/stats')
            ->assertOk()
            ->assertJsonPath('data.total', 1)
            ->assertJsonPath('data.resolved', 1)
            ->assertJsonPath('data.pending', 0)
            ->assertJsonPath('data.by_type.typo', 1)
            ->assertJsonPath('data.can_resolve', true);

        $this->actingAs($admin, 'sanctum')->patchJson("{$this->base}/{$report->id}", ['status' => 'pending'])
            ->assertOk()->assertJsonPath('data.status', 'pending');
        $this->assertNull($report->fresh()->resolved_at);
    }

    public function test_filters_by_type_and_search(): void
    {
        $a = $this->report(['feedback_type' => 'wrong_answer', 'comment' => 'Answer key is wrong']);
        $this->report(['feedback_type' => 'unclear', 'comment' => 'Hard to understand']);
        $admin = $this->user('admin');

        $this->actingAs($admin, 'sanctum')->getJson($this->base . '?type=wrong_answer')
            ->assertOk()->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.id', $a->id);
        $this->actingAs($admin, 'sanctum')->getJson($this->base . '?search=understand')
            ->assertOk()->assertJsonPath('meta.total', 1);
        $this->actingAs($admin, 'sanctum')->getJson($this->base . '?type=nonsense')->assertStatus(422);
    }

    public function test_only_admins_can_read_or_change_reports(): void
    {
        $report = $this->report();
        $this->getJson($this->base)->assertStatus(401);
        $this->actingAs($this->user('student'), 'sanctum')->getJson($this->base)->assertStatus(403);
        $this->actingAs($this->user('student'), 'sanctum')
            ->patchJson("{$this->base}/{$report->id}", ['status' => 'resolved'])->assertStatus(403);
        $this->actingAs($this->user('student'), 'sanctum')->deleteJson("{$this->base}/{$report->id}")->assertStatus(403);
        $this->assertNotNull($report->fresh());
    }

    public function test_admin_can_delete_a_report(): void
    {
        $report = $this->report();
        $this->actingAs($this->user('admin'), 'sanctum')->deleteJson("{$this->base}/{$report->id}")->assertOk();
        $this->assertNull(QuestionFeedback::find($report->id));
    }

    public function test_update_rejects_unknown_status(): void
    {
        $report = $this->report();
        $this->actingAs($this->user('admin'), 'sanctum')
            ->patchJson("{$this->base}/{$report->id}", ['status' => 'done'])->assertStatus(422);
    }

    public function test_exam_comes_from_the_question_when_the_report_has_no_attempt(): void
    {
        $exam = Exam::factory()->create(['exam_title' => 'Accounting Exit Exam 2025']);
        $question = Question::factory()->create();
        DB::table('exam_questions')->insert([
            'exam_id' => $exam->id,
            'question_id' => $question->id,
        ]);
        $withExam = $this->report(['question_id' => $question->id]);
        $withoutExam = $this->report();

        $rows = collect($this->actingAs($this->user('admin'), 'sanctum')->getJson($this->base)
            ->assertOk()->json('data'))->keyBy('id');

        $this->assertSame(['id' => $exam->id, 'title' => 'Accounting Exit Exam 2025', 'via' => 'question'], $rows[$withExam->id]['exam']);
        $this->assertNull($rows[$withoutExam->id]['exam']);
    }

    public function test_exam_comes_from_the_attempt_when_there_is_one(): void
    {
        $exam = Exam::factory()->create(['exam_title' => 'Nursing Exit Exam']);
        $student = $this->user('student');
        $attempt = ExamAttempt::factory()->create(['exam_id' => $exam->id, 'user_id' => $student->id]);
        $report = $this->report(['user_id' => $student->id, 'exam_attempt_id' => $attempt->id]);

        $this->actingAs($this->user('admin'), 'sanctum')->getJson($this->base)
            ->assertOk()
            ->assertJsonPath('data.0.id', $report->id)
            ->assertJsonPath('data.0.exam.title', 'Nursing Exit Exam')
            ->assertJsonPath('data.0.exam.via', 'attempt')
            ->assertJsonPath('data.0.exam_attempt_id', $attempt->id);
    }
}
