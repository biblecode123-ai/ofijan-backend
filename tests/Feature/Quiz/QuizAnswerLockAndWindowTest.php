<?php

namespace Tests\Feature\Quiz;

use App\Models\Department;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamMode;
use App\Models\Question;
use App\Models\User;
use App\Models\XpAward;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Quiz play through the standard exam flow in Game Mode:
 *
 *  - the per-answer check never reveals the correct answer during a quiz;
 *  - the first answer to a question is final (check, batch save and the
 *    final submit can't change it);
 *  - the practice "submit-answer" endpoint is locked while a game or quiz
 *    attempt is running, so it can't be used to look answers up;
 *  - the quiz's open time, close time and hidden flag are enforced on the
 *    server at start, during play and at submit, and XP is only awarded to
 *    attempts that started inside the window.
 */
class QuizAnswerLockAndWindowTest extends QuizTestCase
{
    private ?Department $department = null;

    private ?\App\Models\ExamCategory $category = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
        // Departments need an exam category to exist first.
        $this->category = $this->quizCategory();
        $exitExam = \App\Models\ExamCategory::create(['name' => 'Exit Exam', 'slug' => 'exit-exam', 'is_real_exam' => false]);
        $this->department = Department::factory()->create([
            'name' => 'Quiz Lock Dep',
            'exam_category_id' => $exitExam->id,
        ]);
        ExamMode::firstOrCreate(['name' => 'gaming'], ['description' => 'Gaming mode']);
        Cache::flush();
    }

    /* ── helpers ─────────────────────────────────────────────── */

    private function roleId(string $slug): int
    {
        return (int) DB::table('roles')->where('slug', $slug)->value('id');
    }

    private function student(): User
    {
        return User::factory()->create([
            'role_id' => $this->roleId('student'),
            'department_id' => $this->department->id,
        ]);
    }

    private function quiz(array $overrides = []): Exam
    {
        $quiz = $this->makeQuiz($this->category, $overrides);
        $this->addQuestion($quiz, 5);
        $this->addQuestion($quiz, 5);

        return $quiz->fresh();
    }

    private function start(User $user, Exam $quiz)
    {
        return $this->actingAs($user, 'sanctum')
            ->postJson("/api/v1/student/exams/{$quiz->id}/start", ['exam_id' => $quiz->id, 'mode' => 'gaming']);
    }

    private function startOk(User $user, Exam $quiz): int
    {
        return (int) $this->start($user, $quiz)->assertStatus(200)->json('attempt.id');
    }

    private function check(User $user, int $attemptId, int $questionId, int $optionId)
    {
        return $this->actingAs($user, 'sanctum')
            ->postJson("/api/v1/student/exams/attempts/{$attemptId}/check-answer", [
                'question_id' => $questionId,
                'selected_option_id' => $optionId,
            ]);
    }

    private function correctOptionId(Question $question): int
    {
        return (int) $question->questionOptions()->where('is_correct', true)->value('id');
    }

    private function wrongOptionId(Question $question): int
    {
        return (int) $question->questionOptions()->where('is_correct', false)->value('id');
    }

    private function questions(Exam $quiz)
    {
        return $quiz->questions()->orderBy('exam_questions.order_number')->get();
    }

    /* ── answer leak ─────────────────────────────────────────── */

    public function test_quiz_answer_check_gives_a_verdict_but_never_the_correct_answer(): void
    {
        $quiz = $this->quiz();
        $student = $this->student();
        $attemptId = $this->startOk($student, $quiz);
        $question = $this->questions($quiz)->first();

        $body = $this->check($student, $attemptId, $question->id, $this->wrongOptionId($question))
            ->assertStatus(200)
            ->json('data');

        $this->assertSame('wrong', $body['verdict']);
        $this->assertFalse($body['reveals_answer']);
        $this->assertNull($body['correct_option_id']);
        $this->assertNull($body['correct_answer']);
        $this->assertNull($body['explanation']);
    }

    public function test_first_answer_is_final_and_cannot_be_changed(): void
    {
        $quiz = $this->quiz();
        $student = $this->student();
        $attemptId = $this->startOk($student, $quiz);
        [$q1, $q2] = $this->questions($quiz)->all();

        $wrong = $this->wrongOptionId($q1);
        $this->check($student, $attemptId, $q1->id, $wrong)->assertStatus(200);

        // A second check with the right option is refused as already answered.
        $again = $this->check($student, $attemptId, $q1->id, $this->correctOptionId($q1))
            ->assertStatus(200)
            ->json('data');
        $this->assertTrue($again['already_answered']);
        $this->assertSame($wrong, (int) $again['selected_option_id']);
        $this->assertSame('wrong', $again['verdict']);

        // Batch save can't overwrite it either.
        $this->actingAs($student, 'sanctum')
            ->postJson("/api/v1/student/exams/attempts/{$attemptId}/answers/batch", [
                'attempt_id' => $attemptId,
                'answers' => [['question_id' => $q1->id, 'selected_option_id' => $this->correctOptionId($q1)]],
            ]);
        $this->assertSame($wrong, (int) DB::table('student_answers')
            ->where('attempt_id', $attemptId)->where('question_id', $q1->id)->value('selected_option_id'));

        // The final submit sends the correct option for q1; the locked wrong
        // answer is what gets graded.
        $this->actingAs($student, 'sanctum')
            ->postJson("/api/v1/student/exams/attempts/{$attemptId}/submit", [
                'answers' => [
                    ['question_id' => $q1->id, 'selected_option_id' => $this->correctOptionId($q1)],
                    ['question_id' => $q2->id, 'selected_option_id' => $this->correctOptionId($q2)],
                ],
            ])
            ->assertStatus(200);

        $attempt = ExamAttempt::find($attemptId);
        $this->assertSame('completed', $attempt->status);
        $this->assertSame(1, (int) $attempt->correct_answers);
        $this->assertSame(1, XpAward::where('user_id', $student->id)
            ->where('source_type', XpAward::SOURCE_QUESTION_CORRECT)->count());
        $this->assertDatabaseMissing('xp_awards', [
            'idempotency_key' => "quiz:{$attemptId}:question:{$q1->id}",
        ]);
    }

    public function test_check_refuses_a_question_outside_the_attempt_and_another_students_attempt(): void
    {
        $quiz = $this->quiz();
        $other = $this->quiz(['exam_title' => 'Other quiz']);
        $student = $this->student();
        $attemptId = $this->startOk($student, $quiz);
        $foreign = $this->questions($other)->first();

        $this->check($student, $attemptId, $foreign->id, $this->correctOptionId($foreign))
            ->assertStatus(422);

        $q1 = $this->questions($quiz)->first();
        $this->check($this->student(), $attemptId, $q1->id, $this->correctOptionId($q1))
            ->assertStatus(403);
    }

    public function test_practice_answer_endpoint_is_locked_during_a_quiz_attempt(): void
    {
        $quiz = $this->quiz();
        $student = $this->student();
        $this->startOk($student, $quiz);
        $question = $this->questions($quiz)->first();

        $response = $this->actingAs($student, 'sanctum')
            ->postJson("/api/v1/questions/{$question->id}/submit-answer", [
                'selectedAnswer' => 'Option B',
            ]);

        $response->assertStatus(403);
        $this->assertStringNotContainsString('Option A', (string) $response->getContent());
    }

    /* ── quiz times ──────────────────────────────────────────── */

    public function test_quiz_cannot_be_started_before_it_opens(): void
    {
        $quiz = $this->quiz(['active_from' => now()->addHour(), 'active_until' => now()->addDay()]);

        $this->start($this->student(), $quiz)
            ->assertStatus(422)
            ->assertJsonPath('error_code', 'QUIZ_NOT_STARTED');
    }

    public function test_quiz_cannot_be_started_after_it_closes(): void
    {
        $quiz = $this->quiz(['active_from' => now()->subDays(2), 'active_until' => now()->subHour()]);

        $this->start($this->student(), $quiz)
            ->assertStatus(422)
            ->assertJsonPath('error_code', 'QUIZ_EXPIRED');
    }

    public function test_hidden_quiz_cannot_be_started(): void
    {
        $quiz = $this->quiz(['is_active' => false]);

        $response = $this->start($this->student(), $quiz);

        $this->assertContains($response->status(), [403, 404, 422]);
        $this->assertSame(0, ExamAttempt::where('exam_id', $quiz->id)->count());
    }

    public function test_attempt_time_limit_stops_at_the_quiz_close_time(): void
    {
        // 10-minute quiz that closes in 2 minutes.
        $quiz = $this->quiz(['active_from' => now()->subHour(), 'active_until' => now()->addMinutes(2)]);
        $attemptId = $this->startOk($this->student(), $quiz);

        $expiresAt = ExamAttempt::find($attemptId)->expires_at;
        $this->assertNotNull($expiresAt);
        $this->assertTrue($expiresAt->lte($quiz->active_until->copy()->addSecond()));
    }

    public function test_attempt_started_before_the_window_cannot_be_submitted_for_points(): void
    {
        $quiz = $this->quiz(['active_from' => now()->subHour(), 'active_until' => now()->addHour()]);
        $student = $this->student();
        $q1 = $this->questions($quiz)->first();

        // An attempt created before the quiz opened (e.g. before an admin
        // moved the open time) is refused at submit.
        $attempt = ExamAttempt::create([
            'user_id' => $student->id,
            'exam_id' => $quiz->id,
            'exam_mode_id' => ExamMode::where('name', 'gaming')->value('id'),
            'start_time' => now()->subHours(2),
            'expires_at' => now()->addMinutes(5),
            'status' => 'in_progress',
            'total_questions' => 2,
        ]);

        $this->actingAs($student, 'sanctum')
            ->postJson("/api/v1/student/exams/attempts/{$attempt->id}/submit", [
                'answers' => [['question_id' => $q1->id, 'selected_option_id' => $this->correctOptionId($q1)]],
            ])
            ->assertStatus(422)
            ->assertJsonPath('error_code', 'QUIZ_NOT_AVAILABLE');

        $this->assertSame(0, XpAward::where('user_id', $student->id)->count());
    }

    public function test_quiz_hidden_during_play_grades_the_attempt_but_awards_nothing(): void
    {
        $quiz = $this->quiz();
        $student = $this->student();
        $attemptId = $this->startOk($student, $quiz);
        $q1 = $this->questions($quiz)->first();

        $quiz->update(['is_active' => false]);

        $this->actingAs($student, 'sanctum')
            ->postJson("/api/v1/student/exams/attempts/{$attemptId}/submit", [
                'answers' => [['question_id' => $q1->id, 'selected_option_id' => $this->correctOptionId($q1)]],
            ]);

        $this->assertSame(0, XpAward::where('user_id', $student->id)->count());
        $this->assertDatabaseMissing('streaks', ['user_id' => $student->id, 'current_streak' => 1]);
    }

    public function test_public_start_route_cannot_start_a_closed_quiz_or_a_second_attempt(): void
    {
        $closed = $this->quiz(['active_from' => now()->subDays(2), 'active_until' => now()->subHour()]);
        $student = $this->student();

        $this->actingAs($student, 'sanctum')
            ->postJson("/api/v1/exams/public/{$closed->id}/start", ['mode' => 'gaming'])
            ->assertStatus(422)
            ->assertJsonPath('error_code', 'QUIZ_EXPIRED');

        $open = $this->quiz();
        $this->startOk($student, $open);

        $this->actingAs($student, 'sanctum')
            ->postJson("/api/v1/exams/public/{$open->id}/start", ['mode' => 'gaming'])
            ->assertStatus(422)
            ->assertJsonPath('error_code', 'QUIZ_ALREADY_COMPLETED');

        $this->assertSame(1, ExamAttempt::where('user_id', $student->id)->where('exam_id', $open->id)->count());
    }

    public function test_a_second_attempt_at_the_same_quiz_earns_no_more_xp(): void
    {
        $quiz = $this->quiz();
        $student = $this->student();
        $questions = $this->questions($quiz);
        $answers = $questions->map(fn ($q) => [
            'question_id' => $q->id,
            'selected_option_id' => $this->correctOptionId($q),
        ])->values()->all();

        $first = $this->startOk($student, $quiz);
        $this->actingAs($student, 'sanctum')
            ->postJson("/api/v1/student/exams/attempts/{$first}/submit", ['answers' => $answers])
            ->assertStatus(200);
        $this->assertSame(2, XpAward::where('user_id', $student->id)
            ->where('source_type', XpAward::SOURCE_QUESTION_CORRECT)->count());

        // A second attempt row made some other way (e.g. an old client).
        $second = ExamAttempt::create([
            'user_id' => $student->id,
            'exam_id' => $quiz->id,
            'exam_mode_id' => ExamMode::where('name', 'gaming')->value('id'),
            'start_time' => now(),
            'expires_at' => now()->addMinutes(10),
            'status' => 'in_progress',
            'total_questions' => 2,
        ]);
        $this->actingAs($student, 'sanctum')
            ->postJson("/api/v1/student/exams/attempts/{$second->id}/submit", ['answers' => $answers]);

        $this->assertSame(2, XpAward::where('user_id', $student->id)
            ->where('source_type', XpAward::SOURCE_QUESTION_CORRECT)->count());
    }

    public function test_late_submit_after_the_quiz_closed_only_counts_answers_given_while_open(): void
    {
        $quiz = $this->quiz(['active_from' => now()->subHour(), 'active_until' => now()->addMinutes(10)]);
        $student = $this->student();
        $attemptId = $this->startOk($student, $quiz);
        [$q1, $q2] = $this->questions($quiz)->all();

        $this->check($student, $attemptId, $q1->id, $this->correctOptionId($q1))->assertStatus(200);

        // The quiz closes while the student still has it open; they submit
        // well after the close with an answer they never gave in time.
        $this->travel(20)->minutes();

        $this->actingAs($student, 'sanctum')
            ->postJson("/api/v1/student/exams/attempts/{$attemptId}/submit", [
                'answers' => [
                    ['question_id' => $q1->id, 'selected_option_id' => $this->correctOptionId($q1)],
                    ['question_id' => $q2->id, 'selected_option_id' => $this->correctOptionId($q2)],
                ],
            ])
            ->assertStatus(200)
            ->assertJsonPath('correct_answers', 1);

        $this->assertSame(1, XpAward::where('user_id', $student->id)
            ->where('source_type', XpAward::SOURCE_QUESTION_CORRECT)->count());
    }

    public function test_submit_right_at_the_deadline_still_counts_its_answers(): void
    {
        $quiz = $this->quiz(['active_from' => now()->subHour(), 'active_until' => now()->addMinutes(10)]);
        $student = $this->student();
        $attemptId = $this->startOk($student, $quiz);
        [$q1, $q2] = $this->questions($quiz)->all();

        // An auto-submit that lands a few seconds after the close is graded
        // normally.
        $this->travel(10 * 60 + 30)->seconds();

        $this->actingAs($student, 'sanctum')
            ->postJson("/api/v1/student/exams/attempts/{$attemptId}/submit", [
                'answers' => [
                    ['question_id' => $q1->id, 'selected_option_id' => $this->correctOptionId($q1)],
                    ['question_id' => $q2->id, 'selected_option_id' => $this->correctOptionId($q2)],
                ],
            ])
            ->assertStatus(200)
            ->assertJsonPath('correct_answers', 2);
    }

    public function test_answer_check_is_refused_once_the_quiz_is_closed_early(): void
    {
        $quiz = $this->quiz();
        $student = $this->student();
        $attemptId = $this->startOk($student, $quiz);
        $q1 = $this->questions($quiz)->first();

        // An admin moves the close time to the past while the student plays.
        $quiz->update(['active_until' => now()->subMinute()]);

        $this->check($student, $attemptId, $q1->id, $this->correctOptionId($q1))
            ->assertStatus(423)
            ->assertJsonPath('error_code', 'QUIZ_EXPIRED');
    }

    public function test_hidden_quiz_details_are_not_shown_to_students_or_guests(): void
    {
        $quiz = $this->quiz(['is_active' => false]);

        $this->getJson("/api/v1/quizzes/public/{$quiz->id}")->assertStatus(404);
        $this->actingAs($this->student(), 'sanctum')
            ->getJson("/api/v1/quizzes/{$quiz->id}")
            ->assertStatus(404);

        $quiz->update(['is_active' => true]);
        $this->getJson("/api/v1/quizzes/public/{$quiz->id}")->assertStatus(200);
    }
}
