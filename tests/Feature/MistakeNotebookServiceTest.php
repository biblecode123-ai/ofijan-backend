<?php

namespace Tests\Feature;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamCategory;
use App\Models\Question;
use App\Models\StudentAnswer;
use App\Models\User;
use App\Services\MistakeNotebookService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MistakeNotebookServiceTest extends TestCase
{
    use RefreshDatabase;

    private function completedAttempt(User $student, Exam $exam): ExamAttempt
    {
        return ExamAttempt::create([
            'user_id' => $student->id,
            'exam_id' => $exam->id,
            'status' => 'completed',
            'total_questions' => 1,
            'correct_answers' => 0,
            'wrong_answers' => 1,
            'skipped_answers' => 0,
            'score' => 0,
            'start_time' => now()->subMinutes(5),
            'end_time' => now(),
            'completed_at' => now(),
        ]);
    }

    private function recordWrongAnswer(ExamAttempt $attempt, Question $question, string $selected): void
    {
        StudentAnswer::create([
            'attempt_id' => $attempt->id,
            'question_id' => $question->id,
            'selected_option' => $selected,
            'is_correct' => false,
            'answered_at' => now(),
        ]);
    }

    public function test_notebook_groups_repeated_mistakes_and_is_scoped_to_the_student(): void
    {
        $student = User::factory()->create();
        $otherStudent = User::factory()->create();
        $category = ExamCategory::factory()->create();
        $exam = Exam::factory()->create(['category_id' => $category->id]);
        $repeatQuestion = Question::factory()->create(['topic_id' => null]);
        $singleQuestion = Question::factory()->create(['topic_id' => null]);

        $this->recordWrongAnswer($this->completedAttempt($student, $exam), $repeatQuestion, 'A');
        $this->recordWrongAnswer($this->completedAttempt($student, $exam), $repeatQuestion, 'B');
        $this->recordWrongAnswer($this->completedAttempt($student, $exam), $singleQuestion, 'C');
        $this->recordWrongAnswer($this->completedAttempt($otherStudent, $exam), $repeatQuestion, 'D');

        $service = app(MistakeNotebookService::class);
        $all = $service->forStudent($student->id);
        $repeated = $service->forStudent($student->id, 1, 20, true);

        $this->assertSame(2, $all['pagination']['total']);
        $this->assertCount(2, $all['data']);
        $this->assertSame(1, $repeated['pagination']['total']);
        $this->assertCount(1, $repeated['data']);
        $this->assertSame($repeatQuestion->id, $repeated['data'][0]['question_id']);
        $this->assertSame(2, $repeated['data'][0]['times_wrong']);
        $this->assertSame('normal', $repeated['data'][0]['review_priority']);
        $this->assertSame('A', $repeated['data'][0]['selected_answer']);
    }
}
