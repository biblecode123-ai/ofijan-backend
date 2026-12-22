<?php

namespace Tests\Feature;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamCategory;
use App\Models\ExamSection;
use App\Models\Department;
use App\Models\Question;
use App\Models\StudentAnswer;
use App\Models\User;
use App\Services\GatReadinessService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class GatReadinessServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_gat_readiness_aggregates_timed_attempts_and_real_exam_sections(): void
    {
        $student = User::factory()->create();
        $category = ExamCategory::factory()->create([
            'name' => 'National Graduate Admission Test',
            'slug' => 'gat',
        ]);
        config(['exam_categories.gat_category_id' => $category->id]);
        $exam = Exam::factory()->create([
            'category_id' => $category->id,
            'exam_title' => 'NGAT Full Practice',
            'total_time' => 60,
        ]);

        $sections = [
            'Verbal Reasoning' => [],
            'Quantitative Reasoning' => [],
            'Analytical Reasoning' => [],
        ];

        foreach ($sections as $title => &$questionIds) {
            $section = ExamSection::create([
                'exam_id' => $exam->id,
                'title' => $title,
                'order' => count($sections),
            ]);

            for ($i = 0; $i < 10; $i++) {
                $question = Question::factory()->create([
                    'approved' => true,
                    'topic_id' => null,
                ]);
                $section->questions()->attach($question->id, ['order' => $i]);
                $questionIds[] = $question->id;
            }
        }
        unset($questionIds);

        for ($attemptNumber = 0; $attemptNumber < 3; $attemptNumber++) {
            $attempt = ExamAttempt::create([
                'user_id' => $student->id,
                'exam_id' => $exam->id,
                'status' => 'completed',
                'score' => 80,
                'total_questions' => 30,
                'correct_answers' => 24,
                'wrong_answers' => 6,
                'skipped_answers' => 0,
                'time_taken' => 1800,
                'start_time' => now()->subMinutes(30),
                'end_time' => now(),
                'completed_at' => now(),
            ]);
            DB::table('exam_attempts')->where('id', $attempt->id)->update(['mode' => 'test']);

            foreach ($sections as $questionIds) {
                foreach ($questionIds as $index => $questionId) {
                    StudentAnswer::create([
                        'attempt_id' => $attempt->id,
                        'question_id' => $questionId,
                        'is_correct' => $index < 8,
                        'answered_at' => now(),
                    ]);
                }
            }
        }

        $result = app(GatReadinessService::class)->forStudent($student->id);

        $this->assertSame('gat', $result['category']);
        $this->assertSame(3, $result['attempt_count']);
        $this->assertSame(3, $result['timed_attempts']);
        $this->assertSame(90, $result['questions_attempted']);
        $this->assertSame(72, $result['correct_answers']);
        $this->assertSame(80.0, $result['accuracy']);
        $this->assertSame('strong_practice', $result['readiness']['status']);
        $this->assertSame(3, $result['readiness']['minimum_timed_attempts']);
        $this->assertSame(100.0, $result['time_limit_adherence_percentage']);
        $this->assertCount(3, $result['sections']);
        $this->assertSame(
            ['Analytical reasoning', 'Quantitative reasoning', 'Verbal reasoning'],
            array_column($result['sections'], 'section_name')
        );
        $this->assertSame(100.0, $result['time_limit_adherence_percentage']);
    }

    public function test_gat_readiness_does_not_score_without_enough_timed_evidence(): void
    {
        $student = User::factory()->create();

        $result = app(GatReadinessService::class)->forStudent($student->id);

        $this->assertSame(0, $result['attempt_count']);
        $this->assertSame('insufficient_evidence', $result['readiness']['status']);
        $this->assertNull($result['readiness']['score']);
        $this->assertSame(3, $result['readiness']['minimum_timed_attempts']);
        $this->assertSame(30, $result['readiness']['minimum_answered_questions']);
    }
    public function test_legacy_ngat_attempts_are_included_when_department_identifies_gat(): void
    {
        $student = User::factory()->create();
        $exitCategory = ExamCategory::factory()->create([
            'name' => 'Exit Exam',
            'slug' => 'exit-exam',
        ]);
        $department = Department::factory()->create([
            'name' => '_GAT Graduate Admission Test',
        ]);
        $exam = Exam::factory()->create([
            'category_id' => $exitCategory->id,
            'department_id' => $department->id,
            'exam_title' => 'Ethiopian National Graduate Admission Test (NGAT) - Legacy',
            'total_time' => 180,
        ]);
        $attempt = ExamAttempt::create([
            'user_id' => $student->id,
            'exam_id' => $exam->id,
            'status' => 'completed',
            'score' => 60,
            'total_questions' => 30,
            'correct_answers' => 18,
            'wrong_answers' => 12,
            'skipped_answers' => 0,
            'time_taken' => 3600,
            'start_time' => now()->subHour(),
            'end_time' => now(),
            'completed_at' => now(),
        ]);
        DB::table('exam_attempts')->where('id', $attempt->id)->update(['mode' => 'test']);

        $result = app(GatReadinessService::class)->forStudent($student->id);

        $this->assertSame(1, $result['attempt_count']);
        $this->assertSame(1, $result['timed_attempts']);
        $this->assertSame(30, $result['questions_attempted']);
        $this->assertSame(60.0, $result['accuracy']);
        $this->assertSame('insufficient_evidence', $result['readiness']['status']);
    }


}
