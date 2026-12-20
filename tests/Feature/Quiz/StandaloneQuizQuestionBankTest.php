<?php

namespace Tests\Feature\Quiz;

use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\ExamQuestion;
use App\Models\Passage;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;

/**
 * The one Quizzes page in the CMS reuses questions from the question bank
 * and can copy a quiz. Real-exam questions are never offered.
 */
class StandaloneQuizQuestionBankTest extends QuizTestCase
{
    private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==';

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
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

    private function exam(string $slug, bool $real = false, string $title = 'Biology model exam'): Exam
    {
        $category = ExamCategory::firstOrCreate(['slug' => $slug], ['name' => ucwords(str_replace('-', ' ', $slug)), 'is_real_exam' => $real]);

        return $this->makeQuiz($category, ['exam_title' => $title]);
    }

    private function question(Exam $exam, string $text, string $type, array $options = [], array $extra = []): Question
    {
        $question = Question::create(array_merge([
            'question_text' => $text,
            'question_type' => $type,
            'approved' => true,
            'points' => 1,
            'created_by' => User::factory()->create()->id,
        ], $extra));
        ExamQuestion::create(['exam_id' => $exam->id, 'question_id' => $question->id, 'order_number' => $exam->questions()->count() + 1, 'points' => 1]);
        foreach ($options as $i => [$label, $correct]) {
            QuestionOption::create(['question_id' => $question->id, 'option_label' => chr(65 + $i), 'option_text' => $label, 'is_correct' => $correct]);
        }

        return $question;
    }

    public function test_bank_lists_open_exams_and_hides_real_exams(): void
    {
        $this->admin();
        $open = $this->exam('model-exam');
        $this->question($open, 'Which organelle makes ATP?', 'multiple_choice', [['Mitochondria', true], ['Ribosome', false]]);
        $real = $this->exam('real-exam', true, 'National real exam');
        $this->question($real, 'Secret question', 'multiple_choice', [['A', true], ['B', false]]);

        $ids = collect($this->getJson('/api/v1/admin/standalone-quizzes/question-bank/exams')->assertOk()->json('data'))->pluck('id');
        $this->assertTrue($ids->contains($open->id));
        $this->assertFalse($ids->contains($real->id));

        $this->getJson("/api/v1/admin/standalone-quizzes/question-bank/exams/{$real->id}/questions")->assertForbidden();
        $this->getJson("/api/v1/admin/standalone-quizzes/question-bank/exams/{$open->id}/questions")
            ->assertOk()
            ->assertJsonPath('data.questions.0.supported', true)
            ->assertJsonPath('data.questions.0.quiz_type', 'single_choice');
    }

    public function test_picked_questions_become_editor_drafts_that_save(): void
    {
        $this->admin();
        Storage::disk('public')->put('questions/cell.png', base64_decode(self::PNG));
        $exam = $this->exam('model-exam');
        $passage = Passage::create(['title' => 'The cell', 'content' => '<p>Cells are the <b>basic</b> unit of life.</p>']);

        $single = $this->question($exam, 'Which organelle makes ATP?', 'multiple_choice', [['Mitochondria', true], ['Ribosome', false]], [
            'question_image' => 'questions/cell.png',
            'passage_id' => $passage->id,
            'explanation' => 'It is the powerhouse.',
        ]);
        $multi = $this->question($exam, 'Which are prime?', 'multiple_choice', [['2', true], ['3', true], ['4', false]]);
        $tf = $this->question($exam, 'DNA is double stranded.', 'true_false', [], ['answer' => 'True']);
        $blank = $this->question($exam, 'Capital of France?', 'short_answer', [], ['answer' => 'Paris | paris.']);
        $essay = $this->question($exam, 'Discuss evolution.', 'essay');
        $real = $this->exam('real-exam', true, 'National real exam');
        $secret = $this->question($real, 'Secret question', 'multiple_choice', [['A', true], ['B', false]]);

        $res = $this->postJson('/api/v1/admin/standalone-quizzes/question-bank/drafts', [
            'question_ids' => [$single->id, $multi->id, $tf->id, $blank->id, $essay->id, $secret->id],
        ])->assertOk();

        $drafts = $res->json('data.questions');
        $this->assertSame(['single_choice', 'multiple_choice', 'true_false', 'fill_blank'], array_column($drafts, 'question_type'));
        $this->assertStringStartsWith('data:image/png;base64,', $drafts[0]['question_image']);
        $this->assertSame('The cell', $drafts[0]['passage_title']);
        $this->assertSame('Cells are the basic unit of life.', $drafts[0]['passage']);
        $this->assertSame([['True', true], ['False', false]], array_map(fn ($o) => [$o['option_text'], $o['is_correct']], $drafts[2]['options']));
        $this->assertSame(['Paris'], $drafts[3]['accepted_answers']);

        $skipped = collect($res->json('data.skipped'))->pluck('id')->all();
        $this->assertEqualsCanonicalizing([$essay->id, $secret->id], $skipped);

        // The drafts save as a quiz exactly as the editor would send them.
        $payload = array_map(function ($d) {
            unset($d['source_question_id']);

            return $d;
        }, $drafts);
        $quiz = $this->postJson('/api/v1/admin/standalone-quizzes', ['title' => 'From the bank', 'questions' => $payload])
            ->assertCreated()
            ->json('data');
        $this->assertCount(4, $quiz['questions']);
        $this->assertStringStartsWith('standalone-quizzes/', $quiz['questions'][0]['question_image']);
        $this->postJson("/api/v1/admin/standalone-quizzes/{$quiz['id']}/publish")->assertOk();
    }

    public function test_duplicate_copies_questions_and_images_as_a_draft(): void
    {
        $this->admin();
        $png = 'data:image/png;base64,'.self::PNG;
        $source = $this->postJson('/api/v1/admin/standalone-quizzes', [
            'title' => 'Cell biology sprint',
            'starts_at' => now()->subHour()->toIso8601String(),
            'ends_at' => now()->addDay()->toIso8601String(),
            'questions' => [
                [
                    'question_text' => 'Pick the cell picture',
                    'question_type' => 'single_choice',
                    'question_image' => $png,
                    'media' => ['table' => ['caption' => 'Sizes', 'headers' => ['Cell', 'Size'], 'rows' => [['Red', '8']]]],
                    'options' => [
                        ['option_text' => '', 'option_image' => $png, 'is_correct' => true],
                        ['option_text' => 'None', 'is_correct' => false],
                    ],
                ],
                ['question_text' => 'Powerhouse?', 'question_type' => 'fill_blank', 'accepted_answers' => ['mitochondria']],
            ],
        ])->assertCreated()->json('data');
        $this->postJson("/api/v1/admin/standalone-quizzes/{$source['id']}/publish")->assertOk();

        $copy = $this->postJson("/api/v1/admin/standalone-quizzes/{$source['id']}/duplicate")->assertCreated()->json('data');

        $this->assertSame('Copy of Cell biology sprint', $copy['title']);
        $this->assertSame('draft', $copy['status']);
        $this->assertNull($copy['starts_at']);
        $this->assertCount(2, $copy['questions']);
        $this->assertNotSame($source['questions'][0]['question_image'], $copy['questions'][0]['question_image']);
        Storage::disk('public')->assertExists($copy['questions'][0]['question_image']);
        Storage::disk('public')->assertExists($copy['questions'][0]['options'][0]['option_image']);
        $this->assertSame('Sizes', $copy['questions'][0]['media']['table']['caption']);
        $this->assertSame(['mitochondria'], $copy['questions'][1]['accepted_answers']);

        // Editing the copy leaves the original's pictures alone.
        $this->putJson("/api/v1/admin/standalone-quizzes/{$copy['id']}", [
            'questions' => [['question_text' => 'Plain', 'question_type' => 'single_choice', 'options' => [
                ['option_text' => 'A', 'is_correct' => true], ['option_text' => 'B', 'is_correct' => false],
            ]]],
        ])->assertOk();
        Storage::disk('public')->assertExists($source['questions'][0]['question_image']);
    }

    public function test_students_cannot_use_the_bank_or_duplicate(): void
    {
        Sanctum::actingAs($this->user('student'), ['*']);
        $this->getJson('/api/v1/admin/standalone-quizzes/question-bank/exams')->assertForbidden();
        $this->postJson('/api/v1/admin/standalone-quizzes/question-bank/drafts', ['question_ids' => [1]])->assertForbidden();
        $this->postJson('/api/v1/admin/standalone-quizzes/1/duplicate')->assertForbidden();
    }
}
