<?php

namespace Tests\Feature\Quiz;

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;

/**
 * Pro quiz questions built in the CMS at /admin/standalone-quizzes: images,
 * a reading passage, an author-made chart or table, option images, true or
 * false, and fill in the blank.
 */
class StandaloneQuizRichContentTest extends QuizTestCase
{
    /** A real 1x1 PNG. */
    private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==';

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function png(): string
    {
        return 'data:image/png;base64,'.self::PNG;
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

    private function chart(array $overrides = []): array
    {
        return array_merge([
            'type' => 'bar',
            'title' => 'Hospital admissions',
            'x_label' => 'Month',
            'y_label' => 'Patients',
            'labels' => ['Jan', 'Feb', 'Mar'],
            'series' => [['name' => '2026', 'values' => [120, '95', 140]]],
        ], $overrides);
    }

    private function questions(): array
    {
        return [
            [
                'question_text' => 'In which month were admissions highest?',
                'question_type' => 'single_choice',
                'question_image' => $this->png(),
                'passage_title' => 'Ward report',
                'passage' => 'The ward tracked admissions for the first quarter.',
                'media' => [
                    'chart' => $this->chart(),
                    'table' => ['caption' => 'Beds', 'headers' => ['Ward', 'Beds'], 'rows' => [['A', '12'], ['B', '8'], ['', '']]],
                ],
                'points' => 2,
                'options' => [
                    ['option_text' => 'January', 'is_correct' => false],
                    ['option_text' => 'March', 'is_correct' => true, 'option_image' => $this->png()],
                ],
            ],
            [
                'question_text' => 'The heart has four chambers.',
                'question_type' => 'true_false',
                'options' => [
                    ['option_text' => 'True', 'is_correct' => true],
                    ['option_text' => 'False', 'is_correct' => false],
                ],
            ],
            [
                'question_text' => 'Solve $x^2 = 1764$ for positive $x$.',
                'question_type' => 'fill_blank',
                'accepted_answers' => ['42', ' 42 ', 'forty-two'],
                'points' => 3,
            ],
            [
                'question_text' => 'Capital of France?',
                'question_type' => 'fill_blank',
                'accepted_answers' => ['Paris'],
            ],
        ];
    }

    private function createQuiz(array $overrides = []): array
    {
        $this->admin();

        return $this->postJson('/api/v1/admin/standalone-quizzes', array_merge([
            'title' => 'Pro quiz',
            'show_correct_answers' => true,
            'questions' => $this->questions(),
        ], $overrides))->assertCreated()->json('data');
    }

    public function test_admin_saves_images_passage_chart_table_and_new_types(): void
    {
        $quiz = $this->createQuiz();
        [$chartQ, $tfQ, $blankQ] = $quiz['questions'];

        $this->assertMatchesRegularExpression('#^standalone-quizzes/[a-f0-9-]+\.png$#', $chartQ['question_image']);
        Storage::disk('public')->assertExists($chartQ['question_image']);
        $this->assertStringEndsWith('/storage/'.$chartQ['question_image'], $chartQ['question_image_url']);
        $this->assertSame('Ward report', $chartQ['passage_title']);
        $this->assertSame([120, 95, 140], $chartQ['media']['chart']['series'][0]['values']);
        // The empty table row is dropped.
        $this->assertSame([['A', '12'], ['B', '8']], $chartQ['media']['table']['rows']);
        Storage::disk('public')->assertExists($chartQ['options'][1]['option_image']);
        $this->assertSame('true_false', $tfQ['question_type']);
        // Duplicates (after trimming) are removed.
        $this->assertSame(['42', 'forty-two'], $blankQ['accepted_answers']);
        $this->assertSame([], $blankQ['options']);

        $this->postJson("/api/v1/admin/standalone-quizzes/{$quiz['id']}/publish")->assertOk();
    }

    public function test_student_sees_rich_content_but_never_the_answers(): void
    {
        $quiz = $this->createQuiz();
        $this->postJson("/api/v1/admin/standalone-quizzes/{$quiz['id']}/publish")->assertOk();

        Sanctum::actingAs($this->user('student'), ['*']);
        $start = $this->postJson("/api/v1/standalone-quizzes/{$quiz['id']}/start")->assertOk();
        $questions = collect($start->json('questions'))->keyBy('id');
        $first = $questions[$quiz['questions'][0]['id']];

        $this->assertStringStartsWith('http', $first['question_image']);
        $this->assertSame('bar', $first['media']['chart']['type']);
        $this->assertSame('Beds', $first['media']['table']['caption']);
        $this->assertStringStartsWith('http', $first['options'][array_search('March', array_column($first['options'], 'text'))]['image']);
        $blank = $questions[$quiz['questions'][2]['id']];
        $this->assertSame([], $blank['options']);

        $raw = json_encode($start->json());
        $this->assertStringNotContainsString('accepted_answers', $raw);
        $this->assertStringNotContainsString('is_correct', $raw);
        $this->assertStringNotContainsString('forty-two', $raw);
    }

    public function test_fill_blank_and_true_false_are_graded(): void
    {
        $quiz = $this->createQuiz();
        $this->postJson("/api/v1/admin/standalone-quizzes/{$quiz['id']}/publish")->assertOk();
        [$chartQ, $tfQ, $numQ, $cityQ] = $quiz['questions'];

        Sanctum::actingAs($this->user('student'), ['*']);
        $attemptId = $this->postJson("/api/v1/standalone-quizzes/{$quiz['id']}/start")->assertOk()->json('attempt.id');

        // A typed answer is saved and comes back when the student resumes.
        $this->postJson("/api/v1/standalone-quizzes/attempts/{$attemptId}/answers", [
            'question_id' => $numQ['id'], 'answer_text' => '42.0',
        ])->assertOk();
        $saved = collect($this->getJson("/api/v1/standalone-quizzes/attempts/{$attemptId}")->assertOk()->json('saved_answers'))
            ->firstWhere('question_id', $numQ['id']);
        $this->assertSame('42.0', $saved['answer_text']);

        $march = collect($chartQ['options'])->firstWhere('option_text', 'March')['id'];
        $false = collect($tfQ['options'])->firstWhere('option_text', 'False')['id'];
        $result = $this->postJson("/api/v1/standalone-quizzes/attempts/{$attemptId}/submit", ['answers' => [
            ['question_id' => $chartQ['id'], 'selected_option_ids' => [$march]],
            ['question_id' => $tfQ['id'], 'selected_option_ids' => [$false]],
            ['question_id' => $numQ['id'], 'answer_text' => ' 42.0 '],
            ['question_id' => $cityQ['id'], 'answer_text' => 'paris.'],
        ]])->assertOk()->json('result');

        $byId = collect($result['answers'])->keyBy('question_id');
        $this->assertTrue($byId[$chartQ['id']]['is_correct']);
        $this->assertFalse($byId[$tfQ['id']]['is_correct']);
        $this->assertTrue($byId[$numQ['id']]['is_correct']);
        $this->assertTrue($byId[$cityQ['id']]['is_correct']);
        $this->assertSame('42.0', $byId[$numQ['id']]['answer_text']);
        $this->assertSame(['42', 'forty-two'], $byId[$numQ['id']]['accepted_answers']);
        $this->assertSame('Ward report', $byId[$chartQ['id']]['passage_title']);
        $this->assertCount(2, $byId[$chartQ['id']]['options']);
        $this->assertSame(6.0, (float) $result['score']);
        $this->assertSame(7.0, (float) $result['max_score']);
    }

    public function test_a_wrong_typed_answer_scores_nothing(): void
    {
        $quiz = $this->createQuiz();
        $this->postJson("/api/v1/admin/standalone-quizzes/{$quiz['id']}/publish")->assertOk();
        $cityQ = $quiz['questions'][3];

        Sanctum::actingAs($this->user('student'), ['*']);
        $attemptId = $this->postJson("/api/v1/standalone-quizzes/{$quiz['id']}/start")->assertOk()->json('attempt.id');
        $result = $this->postJson("/api/v1/standalone-quizzes/attempts/{$attemptId}/submit", ['answers' => [
            ['question_id' => $cityQ['id'], 'answer_text' => 'Lyon'],
        ]])->assertOk()->json('result');

        $this->assertFalse($result['answers'][0]['is_correct']);
        $this->assertSame(0.0, (float) $result['score']);
    }

    public function test_bad_content_is_refused(): void
    {
        $this->admin();
        $base = fn (array $q) => ['title' => 'Bad', 'questions' => [$q]];
        $choice = fn (array $extra = []) => array_merge([
            'question_text' => 'Q',
            'options' => [['option_text' => 'A', 'is_correct' => true], ['option_text' => 'B', 'is_correct' => false]],
        ], $extra);

        $svg = 'data:image/svg+xml;base64,'.base64_encode('<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>');
        $this->postJson('/api/v1/admin/standalone-quizzes', $base($choice(['question_image' => $svg])))
            ->assertStatus(422)->assertJsonValidationErrors('questions.0.question_image');
        // A label that says PNG does not make other bytes a PNG.
        $this->postJson('/api/v1/admin/standalone-quizzes', $base($choice(['question_image' => 'data:image/png;base64,'.base64_encode('<html>hi</html>')])))
            ->assertStatus(422)->assertJsonValidationErrors('questions.0.question_image');
        // Only images uploaded through the editor for this quiz can be reused.
        $this->postJson('/api/v1/admin/standalone-quizzes', $base($choice(['question_image' => 'questions/other.png'])))
            ->assertStatus(422)->assertJsonValidationErrors('questions.0.question_image');
        $this->postJson('/api/v1/admin/standalone-quizzes', $base($choice(['media' => ['chart' => $this->chart(['type' => 'pie', 'series' => [['name' => 'x', 'values' => [3, -1, 2]]]])]])))
            ->assertStatus(422)->assertJsonValidationErrors('questions.0.media');
        $nine = range(1, 9);
        $this->postJson('/api/v1/admin/standalone-quizzes', $base($choice(['media' => ['chart' => $this->chart(['type' => 'pie', 'labels' => array_map('strval', $nine), 'series' => [['name' => 'x', 'values' => $nine]]])]])))
            ->assertStatus(422)->assertJsonValidationErrors('questions.0.media');
        $this->postJson('/api/v1/admin/standalone-quizzes', $base($choice(['media' => ['chart' => $this->chart(['series' => []])]])))
            ->assertStatus(422)->assertJsonValidationErrors('questions.0.media');
        $this->postJson('/api/v1/admin/standalone-quizzes', $base($choice(['media' => ['chart' => $this->chart(['series' => [['name' => 'x', 'values' => ['ten']]]])]])))
            ->assertStatus(422)->assertJsonValidationErrors('questions.0.media');
        $this->postJson('/api/v1/admin/standalone-quizzes', $base(['question_text' => 'Q', 'options' => [
            ['option_text' => '', 'is_correct' => true], ['option_text' => 'B', 'is_correct' => false],
        ]]))->assertStatus(422)->assertJsonValidationErrors('questions.0.options.0.option_text');
        $this->postJson('/api/v1/admin/standalone-quizzes', $base(['question_text' => 'Q', 'question_type' => 'true_false', 'options' => [
            ['option_text' => 'True', 'is_correct' => true], ['option_text' => 'False', 'is_correct' => false], ['option_text' => 'Maybe', 'is_correct' => false],
        ]]))->assertStatus(422)->assertJsonValidationErrors('questions.0.options');
        $this->postJson('/api/v1/admin/standalone-quizzes', $base(['question_text' => 'Q', 'question_type' => 'essay']))
            ->assertStatus(422)->assertJsonValidationErrors('questions.0.question_type');

        // A failed save leaves no stray image files behind.
        $this->postJson('/api/v1/admin/standalone-quizzes', ['title' => 'Bad', 'questions' => [
            $choice(['question_image' => $this->png()]),
            $choice(['media' => ['chart' => $this->chart(['series' => []])]]),
        ]])->assertStatus(422);
        $this->assertSame([], Storage::disk('public')->allFiles('standalone-quizzes'));

        // A fill-in-the-blank question needs an accepted answer before publishing.
        $id = $this->postJson('/api/v1/admin/standalone-quizzes', $base(['question_text' => 'Q', 'question_type' => 'fill_blank']))
            ->assertCreated()->json('data.id');
        $this->postJson("/api/v1/admin/standalone-quizzes/{$id}/publish")->assertStatus(422)
            ->assertJsonPath('message', 'Question 1: add at least one accepted answer.');
    }

    public function test_editing_keeps_reused_images_and_removes_replaced_ones(): void
    {
        $quiz = $this->createQuiz();
        $questions = $this->questions();
        $old = $quiz['questions'][0];

        // Keep the question image (sent back as its URL), replace the option image.
        $questions[0]['question_image'] = $old['question_image_url'];
        $questions[0]['options'][1]['option_image'] = $this->png();
        $updated = $this->putJson("/api/v1/admin/standalone-quizzes/{$quiz['id']}", ['questions' => $questions])
            ->assertOk()->json('data.questions.0');

        $this->assertSame($old['question_image'], $updated['question_image']);
        Storage::disk('public')->assertExists($old['question_image']);
        Storage::disk('public')->assertMissing($old['options'][1]['option_image']);
        Storage::disk('public')->assertExists($updated['options'][1]['option_image']);
        $this->assertCount(2, Storage::disk('public')->allFiles('standalone-quizzes'));
    }
}
