<?php

namespace Tests\Feature;

use App\Models\ExamAttempt;
use App\Models\ExamCategory;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 *  - GET /api/v1/exam-attempts/exam/{id} lists only the student's own
 *    attempts (admins still see all); it used to list every student's
 *  - sending the same answer many times counts once, so a score can't pass 100%
 */
class AttemptListingAndDuplicateAnswerTest extends TestCase
{
    use RefreshDatabase;

    private ?\App\Models\Department $department = null;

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

        // DepartmentObserver requires the canonical fallback category. This test
        // uses RefreshDatabase and does not run application seeders, so create it
        // explicitly before the Department factory is invoked.
        ExamCategory::factory()->create([
            'name' => 'Exit Exam',
            'slug' => 'exit-exam',
        ]);

        $this->department = \App\Models\Department::factory()->create(['name' => 'Listing Test Dep']);
        Cache::flush();
    }

    private function roleId(string $slug): int
    {
        return (int) DB::table('roles')->where('slug', $slug)->value('id');
    }

    private function student(): User
    {
        return User::factory()->create(['role_id' => $this->roleId('student'), 'department_id' => $this->department->id]);
    }

    /** One public exam with 3 MCQs worth 2+3+5 points. */
    private function exam(): array
    {
        $creator = User::factory()->create(['role_id' => $this->roleId('admin')]);
        $catId = (int) DB::table('exam_categories')->insertGetId([
            'name' => 'Listing Test Cat', 'slug' => 'listing-test-cat-' . uniqid(),
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $examId = (int) DB::table('exams')->insertGetId([
            'exam_title' => 'Listing Test Exam ' . uniqid(),
            'category_id' => $catId,
            'total_time' => 120,
            'passing_percentage' => 50,
            'is_active' => 1,
            'audience' => 'public',
            'created_by' => $creator->id,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $correct = [];
        foreach ([1, 2, 3] as $i) {
            $key = ['A', 'B', 'C'][$i - 1];
            $qId = (int) DB::table('questions')->insertGetId([
                'question_text' => "Listing Q{$i}?",
                'question_type' => 'multiple_choice',
                'answer' => $key,
                'points' => 1,
                'created_by' => $creator->id,
                'created_at' => now(), 'updated_at' => now(),
            ]);
            foreach (['A', 'B', 'C', 'D'] as $label) {
                $optId = (int) DB::table('question_options')->insertGetId([
                    'question_id' => $qId,
                    'option_label' => strtolower($label),
                    'option_text' => "Q{$i} option {$label}",
                    'is_correct' => $label === $key ? 1 : 0,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
                if ($label === $key) {
                    $correct[$qId] = $optId;
                }
            }
            DB::table('exam_questions')->insert([
                'exam_id' => $examId, 'question_id' => $qId,
                'order_number' => $i, 'points' => [2, 3, 5][$i - 1],
            ]);
        }

        return ['exam_id' => $examId, 'correct' => $correct];
    }

    private function attempt(int $userId, int $examId): ExamAttempt
    {
        return ExamAttempt::create(['user_id' => $userId, 'exam_id' => $examId, 'status' => 'started']);
    }

    public function test_student_lists_only_own_attempts(): void
    {
        $data = $this->exam();
        $me = $this->student();
        $other = $this->student();
        $mine = $this->attempt($me->id, $data['exam_id']);
        $theirs = $this->attempt($other->id, $data['exam_id']);

        $url = "/api/v1/exam-attempts/exam/{$data['exam_id']}";
        $ids = array_column($this->actingAs($me, 'sanctum')->getJson($url)->assertOk()->json('data'), 'id');
        $this->assertContains($mine->id, $ids);
        $this->assertNotContains($theirs->id, $ids);

        // The plain list is admin-only (the admin route is registered last).
        $res = $this->actingAs($me, 'sanctum')->getJson('/api/v1/exam-attempts');
        if ($res->status() === 200) {
            $this->assertNotContains($theirs->id, array_column($res->json('data'), 'id'));
        } else {
            $res->assertStatus(403);
        }
    }

    public function test_admin_still_lists_all_attempts_for_an_exam(): void
    {
        $data = $this->exam();
        $a = $this->attempt($this->student()->id, $data['exam_id']);
        $b = $this->attempt($this->student()->id, $data['exam_id']);
        $admin = User::factory()->create(['role_id' => $this->roleId('admin')]);

        $ids = array_column(
            $this->actingAs($admin, 'sanctum')->getJson("/api/v1/exam-attempts/exam/{$data['exam_id']}")->assertOk()->json('data'),
            'id'
        );
        $this->assertContains($a->id, $ids);
        $this->assertContains($b->id, $ids);
    }

    public function test_repeating_a_correct_answer_counts_once(): void
    {
        $data = $this->exam();
        $owner = $this->student();
        $attempt = $this->attempt($owner->id, $data['exam_id']);
        $qids = array_keys($data['correct']);
        $last = $qids[2];

        // The 5-point question answered correctly 10 times, nothing else.
        $answers = array_fill(0, 10, ['question_id' => $last, 'selected_option_id' => $data['correct'][$last]]);

        $this->actingAs($owner, 'sanctum')
            ->postJson("/api/v1/student/exams/attempts/{$attempt->id}/submit", ['answers' => $answers])
            ->assertOk();

        $attempt->refresh();
        $this->assertSame(50.0, (float) $attempt->score);
        $this->assertSame(1, (int) $attempt->correct_answers);
        $this->assertLessThanOrEqual(100.0, (float) $attempt->score);
        $this->assertSame(1, DB::table('student_answers')->where('attempt_id', $attempt->id)->where('question_id', $last)->count());
    }

    public function test_last_answer_for_a_question_wins(): void
    {
        $data = $this->exam();
        $owner = $this->student();
        $attempt = $this->attempt($owner->id, $data['exam_id']);
        $qids = array_keys($data['correct']);
        $wrong = (int) DB::table('question_options')->where('question_id', $qids[0])->where('is_correct', 0)->value('id');

        // Q1 first answered correctly, then changed to a wrong answer.
        $this->actingAs($owner, 'sanctum')
            ->postJson("/api/v1/student/exams/attempts/{$attempt->id}/submit", ['answers' => [
                ['question_id' => $qids[0], 'selected_option_id' => $data['correct'][$qids[0]]],
                ['question_id' => $qids[0], 'selected_option_id' => $wrong],
            ]])
            ->assertOk();

        $attempt->refresh();
        $this->assertSame(0.0, (float) $attempt->score);
        $this->assertSame(0, (int) $attempt->correct_answers);
        $this->assertSame(1, (int) $attempt->wrong_answers);
    }

    public function test_batch_autosave_rejects_option_from_another_question(): void
    {
        $data = $this->exam();
        $owner = $this->student();
        $attempt = $this->attempt($owner->id, $data['exam_id']);
        $questionIds = array_keys($data['correct']);
        $firstQuestionId = $questionIds[0];
        $secondQuestionId = $questionIds[1];

        $this->actingAs($owner, 'sanctum')
            ->postJson("/api/v1/student/exams/attempts/{$attempt->id}/answers/batch", [
                'answers' => [[
                    'question_id' => $secondQuestionId,
                    'selected_option_id' => $data['correct'][$firstQuestionId],
                ]],
            ])
            ->assertStatus(422);

        $this->assertDatabaseMissing('student_answers', [
            'attempt_id' => $attempt->id,
            'question_id' => $secondQuestionId,
        ]);
    }

    public function test_batch_autosave_cannot_write_outside_the_premium_preview_subset(): void
    {
        $data = $this->exam();
        $owner = $this->student();
        $attempt = $this->attempt($owner->id, $data['exam_id']);
        $questionIds = array_keys($data['correct']);
        $attempt->forceFill(['access_question_ids' => [$questionIds[0]]])->save();

        $this->actingAs($owner, 'sanctum')
            ->postJson("/api/v1/student/exams/attempts/{$attempt->id}/answers/batch", [
                'answers' => [[
                    'question_id' => $questionIds[1],
                    'selected_option_id' => $data['correct'][$questionIds[1]],
                ]],
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('student_answers', [
            'attempt_id' => $attempt->id,
            'question_id' => $questionIds[1],
        ]);
    }

    public function test_final_submission_rejects_answers_outside_the_premium_preview_subset(): void
    {
        $data = $this->exam();
        $owner = $this->student();
        $attempt = $this->attempt($owner->id, $data['exam_id']);
        $questionIds = array_keys($data['correct']);
        $attempt->forceFill(['access_question_ids' => [$questionIds[0]]])->save();

        $this->actingAs($owner, 'sanctum')
            ->postJson("/api/v1/student/exams/attempts/{$attempt->id}/submit", [
                'answers' => [[
                    'question_id' => $questionIds[1],
                    'selected_option_id' => $data['correct'][$questionIds[1]],
                ]],
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('student_answers', [
            'attempt_id' => $attempt->id,
            'question_id' => $questionIds[1],
        ]);
    }

    public function test_final_submission_rejects_option_from_another_question(): void
    {
        $data = $this->exam();
        $owner = $this->student();
        $attempt = $this->attempt($owner->id, $data['exam_id']);
        $questionIds = array_keys($data['correct']);

        $this->actingAs($owner, 'sanctum')
            ->postJson("/api/v1/student/exams/attempts/{$attempt->id}/submit", [
                'answers' => [[
                    'question_id' => $questionIds[1],
                    'selected_option_id' => $data['correct'][$questionIds[0]],
                ]],
            ])
            ->assertStatus(422);

        $this->assertDatabaseMissing('student_answers', [
            'attempt_id' => $attempt->id,
            'question_id' => $questionIds[1],
        ]);
    }

    public function test_final_submission_rejects_cancelled_attempts(): void
    {
        $data = $this->exam();
        $owner = $this->student();
        $attempt = $this->attempt($owner->id, $data['exam_id']);
        $attempt->update(['status' => 'cancelled']);
        $questionId = array_key_first($data['correct']);

        $this->actingAs($owner, 'sanctum')
            ->postJson("/api/v1/student/exams/attempts/{$attempt->id}/submit", [
                'answers' => [[
                    'question_id' => $questionId,
                    'selected_option_id' => $data['correct'][$questionId],
                ]],
            ])
            ->assertStatus(423);

        $this->assertDatabaseMissing('student_answers', [
            'attempt_id' => $attempt->id,
            'question_id' => $questionId,
        ]);
    }

    public function test_single_answer_submit_updates_an_autosaved_answer(): void
    {
        $data = $this->exam();
        $owner = $this->student();
        $attempt = $this->attempt($owner->id, $data['exam_id']);
        $qid = array_keys($data['correct'])[0];
        $wrong = (int) DB::table('question_options')->where('question_id', $qid)->where('is_correct', 0)->value('id');

        // Autosave a wrong answer, then submit the correct one for the same question.
        $this->actingAs($owner, 'sanctum')
            ->postJson("/api/v1/student/exams/attempts/{$attempt->id}/answers/batch", ['answers' => [
                ['question_id' => $qid, 'selected_option_id' => $wrong],
            ]])
            ->assertOk();

        $this->actingAs($owner, 'sanctum')
            ->postJson('/api/v1/student/answers/submit', [
                'attempt_id' => $attempt->id,
                'question_id' => $qid,
                'selected_option_id' => $data['correct'][$qid],
            ])
            ->assertOk();

        $rows = DB::table('student_answers')->where('attempt_id', $attempt->id)->where('question_id', $qid)->get();
        $this->assertCount(1, $rows);
        $this->assertSame((int) $data['correct'][$qid], (int) $rows[0]->selected_option_id);
    }
}
