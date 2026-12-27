<?php

namespace Tests\Feature\Quiz;

use App\Models\Role;
use App\Models\StandaloneQuizAnswer;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;

/**
 * The richer quiz editor on /admin/quizzes: ordering and matching questions,
 * difficulty, tags, hints, a time limit per question, a video link and an
 * audio clip.
 */
class StandaloneQuizProEditorTest extends QuizTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function wav(): string
    {
        $data = str_repeat("\0", 800);
        $bytes = 'RIFF'.pack('V', 36 + strlen($data)).'WAVEfmt '.pack('VvvVVvv', 16, 1, 1, 8000, 8000, 1, 8).'data'.pack('V', strlen($data)).$data;

        return 'data:audio/wav;base64,'.base64_encode($bytes);
    }

    private function user(string $slug): User
    {
        $role = Role::firstOrCreate(['slug' => $slug], ['name' => ucfirst($slug), 'description' => ucfirst($slug)]);

        return User::factory()->create(['role_id' => $role->id, 'department_id' => $this->testDepartment()->id]);
    }

    private function admin(): void
    {
        Sanctum::actingAs($this->user('admin'), ['*']);
    }

    private function questions(): array
    {
        return [
            [
                'question_text' => 'Put the stages of mitosis in order.',
                'question_type' => 'ordering',
                'difficulty' => 'hard',
                'tags' => ['Cell Biology', ' mitosis ', 'cell biology', ''],
                'hint' => 'It starts with the chromosomes condensing.',
                'time_limit_seconds' => 45,
                'points' => 2,
                'options' => [
                    ['option_text' => 'Prophase', 'is_correct' => false],
                    ['option_text' => 'Metaphase', 'is_correct' => true],
                    ['option_text' => 'Anaphase', 'is_correct' => false],
                    ['option_text' => 'Telophase', 'is_correct' => false],
                ],
            ],
            [
                'question_text' => 'Match each organelle with its job.',
                'question_type' => 'matching',
                'difficulty' => 'medium',
                'media' => [
                    'video' => 'https://youtu.be/dQw4w9WgXcQ?t=10',
                    'audio' => $this->wav(),
                ],
                'options' => [
                    ['option_text' => 'Mitochondria', 'match_text' => 'Makes energy', 'is_correct' => false],
                    ['option_text' => 'Ribosome', 'match_text' => 'Makes proteins', 'is_correct' => false],
                    ['option_text' => 'Nucleus', 'match_text' => 'Holds DNA', 'is_correct' => false],
                ],
            ],
        ];
    }

    private function createQuiz(): array
    {
        $this->admin();

        return $this->postJson('/api/v1/admin/standalone-quizzes', [
            'title' => 'Cell biology pro',
            'show_correct_answers' => true,
            'show_explanations' => true,
            'questions' => $this->questions(),
        ])->assertCreated()->json('data');
    }

    private function startAsStudent(array $quiz): array
    {
        $this->postJson("/api/v1/admin/standalone-quizzes/{$quiz['id']}/publish")->assertOk();
        Sanctum::actingAs($this->user('student'), ['*']);

        return $this->postJson("/api/v1/standalone-quizzes/{$quiz['id']}/start")->assertOk()->json();
    }

    public function test_admin_saves_ordering_matching_difficulty_tags_hint_time_video_and_audio(): void
    {
        $quiz = $this->createQuiz();
        [$ordering, $matching] = $quiz['questions'];

        $this->assertSame('ordering', $ordering['question_type']);
        $this->assertSame('hard', $ordering['difficulty']);
        $this->assertSame(['cell biology', 'mitosis'], $ordering['tags']);
        $this->assertSame('It starts with the chromosomes condensing.', $ordering['hint']);
        $this->assertSame(45, $ordering['time_limit_seconds']);
        // Ordering has no single right option.
        $this->assertSame([false, false, false, false], array_column($ordering['options'], 'is_correct'));
        $this->assertSame(['Prophase', 'Metaphase', 'Anaphase', 'Telophase'], array_column($ordering['options'], 'option_text'));

        $this->assertSame(['Makes energy', 'Makes proteins', 'Holds DNA'], array_column($matching['options'], 'match_text'));
        $this->assertSame(['provider' => 'youtube', 'id' => 'dQw4w9WgXcQ', 'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ'], $matching['media']['video']);
        $this->assertMatchesRegularExpression('#^standalone-quizzes/[a-f0-9-]+\.wav$#', $matching['media']['audio']);
        Storage::disk('public')->assertExists($matching['media']['audio']);
        $this->assertStringEndsWith('/storage/'.$matching['media']['audio'], $matching['audio_url']);
    }

    public function test_student_never_sees_the_right_order_or_pairs(): void
    {
        $quiz = $this->createQuiz();
        $start = $this->startAsStudent($quiz);
        $questions = collect($start['questions'])->keyBy('question_type');

        $ordering = $questions['ordering'];
        $this->assertSame('hard', $ordering['difficulty']);
        $this->assertSame('It starts with the chromosomes condensing.', $ordering['hint']);
        $this->assertSame(45, $ordering['time_limit_seconds']);
        $stored = array_column($quiz['questions'][0]['options'], 'id');
        // Always shown in a different order from the answer.
        $this->assertNotSame($stored, array_column($ordering['options'], 'id'));
        $this->assertEqualsCanonicalizing($stored, array_column($ordering['options'], 'id'));

        $matching = $questions['matching'];
        $this->assertEqualsCanonicalizing(['Makes energy', 'Makes proteins', 'Holds DNA'], $matching['matches']);
        $this->assertArrayNotHasKey('match_text', $matching['options'][0]);
        $this->assertSame('youtube', $matching['media']['video']['provider']);
        $this->assertArrayNotHasKey('audio', $matching['media']);
        $this->assertStringContainsString('/storage/standalone-quizzes/', $matching['media']['audio_url']);

        $raw = json_encode($start);
        $this->assertStringNotContainsString('is_correct', $raw);
        $this->assertStringNotContainsString('match_text', $raw);
        $this->assertStringNotContainsString('correct_order', $raw);
    }

    public function test_ordering_and_matching_are_graded_all_or_nothing(): void
    {
        $quiz = $this->createQuiz();
        $start = $this->startAsStudent($quiz);
        $attemptId = $start['attempt']['id'];
        [$ordering, $matching] = $quiz['questions'];
        $orderIds = array_column($ordering['options'], 'id');

        // A matching answer is saved and comes back on resume.
        $pairs = [
            ['option_id' => $matching['options'][0]['id'], 'match' => 'makes energy.'],
            ['option_id' => $matching['options'][1]['id'], 'match' => 'Makes proteins'],
            ['option_id' => $matching['options'][2]['id'], 'match' => 'Holds DNA'],
        ];
        $this->postJson("/api/v1/standalone-quizzes/attempts/{$attemptId}/answers", [
            'question_id' => $matching['id'], 'pairs' => $pairs,
        ])->assertOk();
        $resume = $this->getJson("/api/v1/standalone-quizzes/attempts/{$attemptId}")->assertOk();
        $saved = collect($resume->json('saved_answers'))->firstWhere('question_id', $matching['id']);
        $this->assertSame('Makes energy', $saved['answer_pairs'][0]['match']);

        // A right-hand text the question does not offer is refused.
        $this->postJson("/api/v1/standalone-quizzes/attempts/{$attemptId}/answers", [
            'question_id' => $matching['id'], 'pairs' => [['option_id' => $matching['options'][0]['id'], 'match' => 'Photosynthesis']],
        ])->assertStatus(422);

        $result = $this->postJson("/api/v1/standalone-quizzes/attempts/{$attemptId}/submit", ['answers' => [
            ['question_id' => $ordering['id'], 'selected_option_ids' => $orderIds],
            ['question_id' => $matching['id'], 'pairs' => $pairs],
        ]])->assertOk()->json('result');

        $this->assertEquals(3, $result['score']);
        $this->assertSame(2, $result['correct_count']);
        $rows = collect($result['answers'])->keyBy('question_type');
        $this->assertSame($orderIds, $rows['ordering']['correct_order']);
        $this->assertCount(3, $rows['matching']['correct_pairs']);
    }

    public function test_answer_timing_and_change_metadata_are_idempotent_and_preserve_first_answer_time(): void
    {
        $quiz = $this->createQuiz();
        $start = $this->startAsStudent($quiz);
        $attemptId = $start['attempt']['id'];
        $ordering = $quiz['questions'][0];
        $questionId = $ordering['id'];
        $firstSelection = array_column($ordering['options'], 'id');
        $changedSelection = array_reverse($firstSelection);
        $endpoint = "/api/v1/standalone-quizzes/attempts/{$attemptId}/answers";

        $this->postJson($endpoint, [
            'question_id' => $questionId,
            'selected_option_ids' => $firstSelection,
            'time_taken_seconds' => 17,
        ])->assertOk();

        $first = StandaloneQuizAnswer::where('attempt_id', $attemptId)->where('question_id', $questionId)->firstOrFail();
        $firstAnsweredAt = $first->first_answered_at?->toISOString();
        $this->assertSame(17, $first->time_taken_seconds);
        $this->assertSame(0, $first->answer_change_count);
        $this->assertNotNull($firstAnsweredAt);

        // A network retry with the same answer must not count as a change.
        $this->postJson($endpoint, [
            'question_id' => $questionId,
            'selected_option_ids' => $firstSelection,
            'time_taken_seconds' => 17,
        ])->assertOk();

        $retried = StandaloneQuizAnswer::where('attempt_id', $attemptId)->where('question_id', $questionId)->firstOrFail();
        $this->assertSame(0, $retried->answer_change_count);
        $this->assertSame($firstAnsweredAt, $retried->first_answered_at?->toISOString());

        // A genuine answer change increments the counter but preserves the first timestamp.
        $this->postJson($endpoint, [
            'question_id' => $questionId,
            'selected_option_ids' => $changedSelection,
            'time_taken_seconds' => 22,
        ])->assertOk();

        $changed = StandaloneQuizAnswer::where('attempt_id', $attemptId)->where('question_id', $questionId)->firstOrFail();
        $this->assertSame(1, $changed->answer_change_count);
        $this->assertSame($firstAnsweredAt, $changed->first_answered_at?->toISOString());
        $this->assertSame(22, $changed->time_taken_seconds);

        $this->postJson("/api/v1/standalone-quizzes/attempts/{$attemptId}/submit", ['answers' => [
            ['question_id' => $questionId, 'selected_option_ids' => $changedSelection, 'time_taken_seconds' => 22],
        ]])->assertOk();

        $submitted = StandaloneQuizAnswer::where('attempt_id', $attemptId)->where('question_id', $questionId)->firstOrFail();
        $this->assertSame(1, $submitted->answer_change_count);
        $this->assertSame($firstAnsweredAt, $submitted->first_answered_at?->toISOString());
        $this->assertSame(22, $submitted->time_taken_seconds);
    }

    public function test_one_item_out_of_place_scores_nothing(): void
    {
        $quiz = $this->createQuiz();
        $attemptId = $this->startAsStudent($quiz)['attempt']['id'];
        [$ordering, $matching] = $quiz['questions'];
        $ids = array_column($ordering['options'], 'id');
        [$ids[2], $ids[3]] = [$ids[3], $ids[2]];

        $result = $this->postJson("/api/v1/standalone-quizzes/attempts/{$attemptId}/submit", ['answers' => [
            ['question_id' => $ordering['id'], 'selected_option_ids' => $ids],
            ['question_id' => $matching['id'], 'pairs' => [
                ['option_id' => $matching['options'][0]['id'], 'match' => 'Makes proteins'],
                ['option_id' => $matching['options'][1]['id'], 'match' => 'Makes energy'],
                ['option_id' => $matching['options'][2]['id'], 'match' => 'Holds DNA'],
            ]],
        ]])->assertOk()->json('result');

        $this->assertEquals(0, $result['score']);
        // The student's own order is shown back, not the answer's.
        $ordered = collect($result['answers'])->firstWhere('question_type', 'ordering');
        $this->assertSame($ids, array_column($ordered['options'], 'id'));
    }

    public function test_bad_pro_content_is_refused(): void
    {
        $this->admin();
        $base = fn (array $question) => ['title' => 'Bad', 'questions' => [$question]];
        $matching = fn (array $options, array $extra = []) => $base(array_merge([
            'question_text' => 'Match', 'question_type' => 'matching', 'options' => $options,
        ], $extra));

        // The same answer twice on the right.
        $this->postJson('/api/v1/admin/standalone-quizzes', $matching([
            ['option_text' => 'A', 'match_text' => 'One', 'is_correct' => false],
            ['option_text' => 'B', 'match_text' => 'one', 'is_correct' => false],
        ]))->assertStatus(422)->assertJsonValidationErrors('questions.0.options.1.match_text');
        // A missing right-hand side.
        $this->postJson('/api/v1/admin/standalone-quizzes', $matching([
            ['option_text' => 'A', 'match_text' => 'One', 'is_correct' => false],
            ['option_text' => 'B', 'is_correct' => false],
        ]))->assertStatus(422);
        // Only YouTube and Vimeo videos.
        $this->postJson('/api/v1/admin/standalone-quizzes', $base([
            'question_text' => 'Q', 'options' => [['option_text' => 'a', 'is_correct' => true], ['option_text' => 'b', 'is_correct' => false]],
            'media' => ['video' => 'https://evil.example/watch?v=dQw4w9WgXcQ'],
        ]))->assertStatus(422)->assertJsonValidationErrors('questions.0.media.video');
        // Audio has to be real audio.
        $this->postJson('/api/v1/admin/standalone-quizzes', $base([
            'question_text' => 'Q', 'options' => [['option_text' => 'a', 'is_correct' => true], ['option_text' => 'b', 'is_correct' => false]],
            'media' => ['audio' => 'data:audio/mpeg;base64,'.base64_encode('<html>not audio</html>')],
        ]))->assertStatus(422)->assertJsonValidationErrors('questions.0.media.audio');
        // Bad difficulty and a too-short time limit.
        $this->postJson('/api/v1/admin/standalone-quizzes', $base([
            'question_text' => 'Q', 'difficulty' => 'extreme', 'time_limit_seconds' => 2,
            'options' => [['option_text' => 'a', 'is_correct' => true], ['option_text' => 'b', 'is_correct' => false]],
        ]))->assertStatus(422)->assertJsonValidationErrors(['questions.0.difficulty', 'questions.0.time_limit_seconds']);
        // An ordering question with one item.
        $this->postJson('/api/v1/admin/standalone-quizzes', $base([
            'question_text' => 'Order', 'question_type' => 'ordering', 'options' => [['option_text' => 'only', 'is_correct' => false]],
        ]))->assertStatus(422)->assertJsonValidationErrors('questions.0.options');
        Storage::disk('public')->assertDirectoryEmpty('standalone-quizzes');
    }

    public function test_duplicate_copies_pairs_tags_and_audio(): void
    {
        $quiz = $this->createQuiz();
        $copy = $this->postJson("/api/v1/admin/standalone-quizzes/{$quiz['id']}/duplicate")->assertCreated()->json('data');
        [$ordering, $matching] = $copy['questions'];

        $this->assertSame(['cell biology', 'mitosis'], $ordering['tags']);
        $this->assertSame('hard', $ordering['difficulty']);
        $this->assertSame(['Makes energy', 'Makes proteins', 'Holds DNA'], array_column($matching['options'], 'match_text'));
        $this->assertNotSame($quiz['questions'][1]['media']['audio'], $matching['media']['audio']);
        Storage::disk('public')->assertExists($matching['media']['audio']);
        $this->assertSame('dQw4w9WgXcQ', $matching['media']['video']['id']);
    }

    public function test_editing_keeps_reused_audio_and_removes_replaced_audio(): void
    {
        $quiz = $this->createQuiz();
        $old = $quiz['questions'][1]['media']['audio'];
        $questions = $this->questions();

        // Sent back as its URL: kept.
        $questions[1]['media']['audio'] = $quiz['questions'][1]['audio_url'];
        $kept = $this->putJson("/api/v1/admin/standalone-quizzes/{$quiz['id']}", ['questions' => $questions])->assertOk()->json('data');
        $this->assertSame($old, $kept['questions'][1]['media']['audio']);
        Storage::disk('public')->assertExists($old);

        // Removed: the file goes too.
        unset($questions[1]['media']['audio']);
        $this->putJson("/api/v1/admin/standalone-quizzes/{$quiz['id']}", ['questions' => $questions])->assertOk();
        Storage::disk('public')->assertMissing($old);
    }
}
