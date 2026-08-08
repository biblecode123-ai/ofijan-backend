<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\QuizEngine\Attempt;
use App\Models\QuizEngine\Answer;
use App\Models\QuizEngine\QuestionStats;
use App\Models\QuizEngine\Quiz;
use App\Models\QuizEngine\QuizQuestion;
use App\Models\User;
use App\Services\QuizEngine\Exceptions\QuizEngineException;
use App\Services\QuizEngine\QuizEngineService;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;

/**
 * Quiz engine domain tests.
 *
 * These run against the MySQL database inside transactions that are always
 * rolled back — no rows are ever committed or truncated by the engine tests.
 */
class QuizEngineTest extends BaseTestCase
{
    use \Tests\CreatesApplication;

    protected QuizEngineService $engine;

    protected function setUp(): void
    {
        parent::setUp();
        DB::beginTransaction();
        $this->engine = app(QuizEngineService::class);
    }

    protected function tearDown(): void
    {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        parent::tearDown();
    }

    // ------------------------------------------------------------------
    // Helpers
    // ------------------------------------------------------------------

    private function makeAdmin(): User
    {
        return User::factory()->admin()->create();
    }

    private function makeStudent(): User
    {
        return User::factory()->student()->create();
    }

    private function makeQuestion(): int
    {
        $question = Question::create([
            'question_text' => 'Question ' . uniqid(),
            'question_type' => 'multiple_choice',
            'created_by' => $this->makeAdmin()->id,
            'approved' => true,
        ]);

        QuestionOption::create([
            'question_id' => $question->id,
            'option_text' => 'Option A',
            'is_correct' => false,
        ]);
        QuestionOption::create([
            'question_id' => $question->id,
            'option_text' => 'Option B',
            'is_correct' => true,
        ]);

        return $question->id;
    }

    private function questionIds(int $count): array
    {
        $ids = [];
        for ($i = 0; $i < $count; $i++) {
            $ids[] = $this->makeQuestion();
        }

        return $ids;
    }

    private function makePublishedQuiz(array $questionIds = [], int $duration = 10): Quiz
    {
        $admin = $this->makeAdmin();
        $quiz = Quiz::create([
            'title' => 'Engine Quiz ' . uniqid(),
            'description' => 'desc',
            'status' => Quiz::STATUS_DRAFT,
            'duration_minutes' => $duration,
            'created_by' => $admin->id,
        ]);

        foreach ($questionIds as $i => $questionId) {
            QuizQuestion::create(['quiz_id' => $quiz->id, 'question_id' => $questionId, 'position' => $i]);
        }

        return $this->engine->publish($quiz, $admin->id);
    }

    // ------------------------------------------------------------------
    // Quiz lifecycle
    // ------------------------------------------------------------------

    public function test_publish_sets_expiry_to_exactly_24_hours()
    {
        $admin = $this->makeAdmin();
        $quiz = Quiz::create([
            'title' => 'Live Day 2',
            'description' => null,
            'status' => Quiz::STATUS_DRAFT,
            'duration_minutes' => 10,
            'created_by' => $admin->id,
        ]);
        QuizQuestion::create(['quiz_id' => $quiz->id, 'question_id' => $this->makeQuestion(), 'position' => 0]);

        $this->travelTo('2026-08-08 08:00:00');
        $this->engine->publish($quiz, $admin->id);

        $quiz->refresh();
        $this->assertSame('published', $quiz->status);
        $this->assertEquals('2026-08-08 08:00:00', $quiz->published_at->format('Y-m-d H:i:s'));
        $this->assertEquals('2026-08-09 08:00:00', $quiz->expires_at->format('Y-m-d H:i:s'));
    }

    public function test_publish_requires_draft_and_questions()
    {
        $admin = $this->makeAdmin();
        $quiz = Quiz::create([
            'title' => 'q',
            'status' => Quiz::STATUS_DRAFT,
            'duration_minutes' => 5,
            'created_by' => $admin->id,
        ]);

        try {
            $this->engine->publish($quiz, $admin->id);
            $this->fail('Expected QUIZ_HAS_NO_QUESTIONS');
        } catch (QuizEngineException $e) {
            $this->assertSame('QUIZ_HAS_NO_QUESTIONS', $e->getMessage());
        }

        $published = $this->makePublishedQuiz($this->questionIds(2));
        try {
            $this->engine->publish($published, $admin->id);
            $this->fail('Expected QUIZ_NOT_PUBLISHABLE');
        } catch (QuizEngineException $e) {
            $this->assertSame('QUIZ_NOT_PUBLISHABLE', $e->getMessage());
        }
    }

    public function test_quiz_expires_at_boundary()
    {
        $quiz = $this->makePublishedQuiz($this->questionIds(2));

        $this->travelTo($quiz->expires_at->copy()->subSecond());
        $this->assertTrue($quiz->refresh()->isAvailable());
        $this->engine->assertQuizAvailable($quiz->refresh());

        $this->travelTo($quiz->expires_at->copy());
        $this->assertFalse($quiz->refresh()->isAvailable());
        $this->expectException(QuizEngineException::class);
        $this->engine->assertQuizAvailable($quiz->refresh());
    }

    public function test_draft_quiz_not_available()
    {
        $quiz = Quiz::create([
            'title' => 'draft',
            'status' => Quiz::STATUS_DRAFT,
            'duration_minutes' => 5,
            'created_by' => $this->makeAdmin()->id,
        ]);

        $this->expectException(QuizEngineException::class);
        $this->engine->assertQuizAvailable($quiz);
    }

    // ------------------------------------------------------------------
    // Start / attempt timing
    // ------------------------------------------------------------------

    public function test_start_attempt_sets_expected_timer()
    {
        $quiz = $this->makePublishedQuiz($this->questionIds(2), 10);

        $this->travelTo('2026-08-08 12:30:00');
        $attempt = $this->engine->startAttempt($quiz, $this->makeStudent()->id);

        $this->assertSame('in_progress', $attempt->status);
        $this->assertEquals('2026-08-08 12:30:00', $attempt->started_at->format('Y-m-d H:i:s'));
        $this->assertEquals('2026-08-08 12:40:00', $attempt->expires_at->format('Y-m-d H:i:s'));
        $this->assertSame(2, $attempt->total_questions);
    }

    public function test_attempt_expiration_never_exceeds_quiz_expiration()
    {
        $quiz = $this->makePublishedQuiz($this->questionIds(2), 10);

        $this->travelTo($quiz->expires_at->copy()->subMinutes(5));
        $attempt = $this->engine->startAttempt($quiz, $this->makeStudent()->id);

        $this->assertTrue($attempt->expires_at->equalTo($quiz->expires_at));
        $this->assertFalse($attempt->expires_at->greaterThan($quiz->expires_at));
    }

    public function test_start_is_idempotent_for_live_attempt()
    {
        $quiz = $this->makePublishedQuiz($this->questionIds(2), 30);
        $student = $this->makeStudent();

        $first = $this->engine->startAttempt($quiz, $student->id);
        $second = $this->engine->startAttempt($quiz, $student->id);

        $this->assertSame($first->id, $second->id);
        $this->assertSame(1, Attempt::where('quiz_id', $quiz->id)->where('student_id', $student->id)->count());
    }

    public function test_start_rejects_second_attempt_after_submission()
    {
        $quiz = $this->makePublishedQuiz($this->questionIds(2), 30);
        $student = $this->makeStudent();

        $attempt = $this->engine->startAttempt($quiz, $student->id);
        $this->engine->submitAttempt($attempt, $student->id);

        $this->expectException(QuizEngineException::class);
        $this->expectExceptionMessage('ATTEMPT_ALREADY_EXISTS');
        $this->engine->startAttempt($quiz, $student->id);
    }

    public function test_start_rejects_unpublished_quiz()
    {
        $quiz = Quiz::create([
            'title' => 'draft',
            'status' => Quiz::STATUS_DRAFT,
            'duration_minutes' => 5,
            'created_by' => $this->makeAdmin()->id,
        ]);

        $this->expectException(QuizEngineException::class);
        $this->expectExceptionMessage('QUIZ_NOT_PUBLISHED');
        $this->engine->startAttempt($quiz, $this->makeStudent()->id);
    }

    public function test_start_rejects_expired_quiz()
    {
        $quiz = $this->makePublishedQuiz($this->questionIds(2), 10);
        $this->travelTo($quiz->expires_at->copy()->addMinute());

        $this->expectException(QuizEngineException::class);
        $this->expectExceptionMessage('QUIZ_EXPIRED');
        $this->engine->startAttempt($quiz, $this->makeStudent()->id);
    }

    public function test_attempt_question_set_is_a_snapshot()
    {
        $questions = $this->questionIds(2);
        $quiz = $this->makePublishedQuiz($questions, 10);

        $attempt = $this->engine->startAttempt($quiz, $this->makeStudent()->id);

        $ids = $attempt->attemptQuestions()->orderBy('position')->get()->pluck('question_id')->all();
        $this->assertSame($questions, $ids);
    }

    // ------------------------------------------------------------------
    // Answers
    // ------------------------------------------------------------------

    public function test_valid_answer_is_graded_server_side()
    {
        [$q1] = $this->questionIds(1);
        $quiz = $this->makePublishedQuiz([$q1], 10);
        $attempt = $this->engine->startAttempt($quiz, $this->makeStudent()->id);

        $option = QuestionOption::where('question_id', $q1)->where('is_correct', true)->firstOrFail();
        $answer = $this->engine->saveAnswer($attempt, $q1, $option->id, $attempt->student_id);

        $this->assertTrue($answer->is_correct);
    }

    public function test_wrong_option_is_graded_wrong()
    {
        [$q1] = $this->questionIds(1);
        $quiz = $this->makePublishedQuiz([$q1], 10);
        $attempt = $this->engine->startAttempt($quiz, $this->makeStudent()->id);

        $option = QuestionOption::where('question_id', $q1)->where('is_correct', false)->firstOrFail();
        $answer = $this->engine->saveAnswer($attempt, $q1, $option->id, $attempt->student_id);

        $this->assertFalse($answer->is_correct);
    }

    public function test_question_outside_attempt_rejected()
    {
        [$q1, $q2] = $this->questionIds(2);
        $quiz = $this->makePublishedQuiz([$q1], 10);
        $attempt = $this->engine->startAttempt($quiz, $this->makeStudent()->id);

        $option = QuestionOption::where('question_id', $q2)->firstOrFail();

        $this->expectException(QuizEngineException::class);
        $this->expectExceptionMessage('QUESTION_NOT_IN_ATTEMPT');
        $this->engine->saveAnswer($attempt, $q2, $option->id, $attempt->student_id);
    }

    public function test_option_from_another_question_rejected()
    {
        [$q1, $q2] = $this->questionIds(2);
        $quiz = $this->makePublishedQuiz([$q1, $q2], 10);
        $attempt = $this->engine->startAttempt($quiz, $this->makeStudent()->id);

        $foreign = QuestionOption::where('question_id', $q2)->firstOrFail();

        $this->expectException(QuizEngineException::class);
        $this->expectExceptionMessage('INVALID_OPTION');
        $this->engine->saveAnswer($attempt, $q1, $foreign->id, $attempt->student_id);
    }

    public function test_answer_can_be_changed_before_submission()
    {
        [$q1] = $this->questionIds(1);
        $quiz = $this->makePublishedQuiz([$q1], 10);
        $attempt = $this->engine->startAttempt($quiz, $this->makeStudent()->id);

        $wrong = QuestionOption::where('question_id', $q1)->where('is_correct', false)->firstOrFail();
        $correct = QuestionOption::where('question_id', $q1)->where('is_correct', true)->firstOrFail();

        $this->engine->saveAnswer($attempt, $q1, $wrong->id, $attempt->student_id);
        $answer = $this->engine->saveAnswer($attempt, $q1, $correct->id, $attempt->student_id);

        $this->assertTrue($answer->is_correct);
        $this->assertSame(1, Answer::where('attempt_id', $attempt->id)->where('question_id', $q1)->count());
    }

    public function test_answer_on_expired_attempt_rejected()
    {
        [$q1] = $this->questionIds(1);
        $quiz = $this->makePublishedQuiz([$q1], 1);
        $attempt = $this->engine->startAttempt($quiz, $this->makeStudent()->id);

        $this->travelTo($attempt->expires_at->copy()->addSecond());

        $this->expectException(QuizEngineException::class);
        $this->expectExceptionMessage('ATTEMPT_EXPIRED');
        $this->engine->saveAnswer($attempt, $q1, 1, $attempt->student_id);
    }

    public function test_student_cannot_answer_anothers_attempt()
    {
        [$q1] = $this->questionIds(1);
        $quiz = $this->makePublishedQuiz([$q1], 10);
        $attempt = $this->engine->startAttempt($quiz, $this->makeStudent()->id);
        $intruder = $this->makeStudent();

        $option = QuestionOption::where('question_id', $q1)->firstOrFail();

        $this->expectException(QuizEngineException::class);
        $this->expectExceptionMessage('ATTEMPT_ACCESS_DENIED');
        $this->engine->saveAnswer($attempt, $q1, $option->id, $intruder->id);
    }

    // ------------------------------------------------------------------
    // Submission / scoring / statistics
    // ------------------------------------------------------------------

    public function test_submission_scores_and_percentage()
    {
        [$q1, $q2] = $this->questionIds(2);
        $quiz = $this->makePublishedQuiz([$q1, $q2], 10);
        $attempt = $this->engine->startAttempt($quiz, $this->makeStudent()->id);

        $c1 = QuestionOption::where('question_id', $q1)->where('is_correct', true)->firstOrFail();
        $w2 = QuestionOption::where('question_id', $q2)->where('is_correct', false)->firstOrFail();
        $this->engine->saveAnswer($attempt, $q1, $c1->id, $attempt->student_id);
        $this->engine->saveAnswer($attempt, $q2, $w2->id, $attempt->student_id);

        $done = $this->engine->submitAttempt($attempt, $attempt->student_id);

        $this->assertSame('submitted', $done->status);
        $this->assertNotNull($done->submitted_at);
        $this->assertEquals(1.0, (float) $done->score);
        $this->assertEquals(50.0, (float) $done->percentage);

        $result = $this->engine->result($done, $attempt->student_id);
        $this->assertSame(2, $result['total_questions']);
        $this->assertSame(2, $result['answered_questions']);
        $this->assertSame(1, $result['correct_answers']);
        $this->assertSame(1, $result['wrong_answers']);
        $this->assertSame(0, $result['unanswered_questions']);
    }

    public function test_duplicate_submission_is_idempotent_and_statistics_once()
    {
        [$q1, $q2] = $this->questionIds(2);
        $quiz = $this->makePublishedQuiz([$q1, $q2], 10);
        $attempt = $this->engine->startAttempt($quiz, $this->makeStudent()->id);

        $this->engine->saveAnswer($attempt, $q1, QuestionOption::where('question_id', $q1)->where('is_correct', true)->firstOrFail()->id, $attempt->student_id);
        $this->engine->saveAnswer($attempt, $q2, QuestionOption::where('question_id', $q2)->where('is_correct', false)->firstOrFail()->id, $attempt->student_id);

        $first = $this->engine->submitAttempt($attempt, $attempt->student_id);
        $second = $this->engine->submitAttempt($attempt, $attempt->student_id);
        $third = $this->engine->submitAttempt($attempt, $attempt->student_id);

        $this->assertSame($first->id, $second->id);
        $this->assertSame($first->id, $third->id);

        $stats = QuestionStats::where('quiz_id', $quiz->id)->get();
        $this->assertCount(2, $stats);
        $this->assertSame(1, $stats->firstWhere('question_id', $q1)->total_attempts);
        $this->assertSame(1, $stats->firstWhere('question_id', $q1)->correct_answers);
        $this->assertSame(1, $stats->firstWhere('question_id', $q2)->wrong_answers);
    }

    public function test_expired_submission_finalizes_as_expired()
    {
        [$q1] = $this->questionIds(1);
        $quiz = $this->makePublishedQuiz([$q1], 1);
        $attempt = $this->engine->startAttempt($quiz, $this->makeStudent()->id);

        $this->engine->saveAnswer($attempt, $q1, QuestionOption::where('question_id', $q1)->where('is_correct', true)->firstOrFail()->id, $attempt->student_id);

        $this->travelTo($attempt->expires_at->copy()->addSecond());
        $done = $this->engine->submitAttempt($attempt, $attempt->student_id);

        $this->assertSame('expired', $done->status);
        $result = $this->engine->result($done, $attempt->student_id);
        $this->assertSame('expired', $result['status']);
        $this->assertSame(1, $result['correct_answers']);
    }

    public function test_expiry_rejects_further_answers()
    {
        [$q1, $q2] = $this->questionIds(2);
        $quiz = $this->makePublishedQuiz([$q1, $q2], 1);
        $attempt = $this->engine->startAttempt($quiz, $this->makeStudent()->id);

        $this->travelTo($attempt->expires_at->copy()->addSecond());
        $this->engine->expireIfNecessary($attempt);
        $attempt->refresh();

        $this->expectException(QuizEngineException::class);
        $this->expectExceptionMessage('ATTEMPT_EXPIRED');
        $this->engine->saveAnswer($attempt, $q2, 1, $attempt->student_id);
    }

    public function test_submission_blocked_for_non_owner()
    {
        [$q1] = $this->questionIds(1);
        $quiz = $this->makePublishedQuiz([$q1], 10);
        $attempt = $this->engine->startAttempt($quiz, $this->makeStudent()->id);
        $intruder = $this->makeStudent();

        $this->expectException(QuizEngineException::class);
        $this->expectExceptionMessage('ATTEMPT_ACCESS_DENIED');
        $this->engine->submitAttempt($attempt, $intruder->id);
    }
}