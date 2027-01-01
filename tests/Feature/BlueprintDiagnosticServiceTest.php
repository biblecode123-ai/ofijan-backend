<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Services\Diagnostic\BlueprintDiagnosticService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlueprintDiagnosticServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_selects_one_approved_four_option_question_per_course_and_reports_missing_courses(): void
    {
        $courses = Course::factory()->count(3)->create();

        foreach ($courses->take(2) as $course) {
            foreach (range(1, 3) as $candidate) {
                $question = Question::factory()->create([
                    'course_id' => $course->id,
                    'approved' => true,
                    'question_type' => 'multiple_choice',
                ]);

                foreach (range(1, 4) as $option) {
                    QuestionOption::create([
                        'question_id' => $question->id,
                        'option_label' => chr(64 + $option),
                        'option_text' => 'Option '.$option,
                        'is_correct' => $option === 1,
                    ]);
                }
            }
        }

        // An unapproved question and a question with only three options must
        // never count as eligible diagnostic evidence.
        $unapproved = Question::factory()->create([
            'course_id' => $courses[2]->id,
            'approved' => false,
            'question_type' => 'multiple_choice',
        ]);
        foreach (range(1, 4) as $option) {
            QuestionOption::create([
                'question_id' => $unapproved->id,
                'option_label' => chr(64 + $option),
                'option_text' => 'Option '.$option,
                'is_correct' => $option === 1,
            ]);
        }

        $invalid = Question::factory()->create([
            'course_id' => $courses[2]->id,
            'approved' => true,
            'question_type' => 'multiple_choice',
        ]);
        foreach (range(1, 3) as $option) {
            QuestionOption::create([
                'question_id' => $invalid->id,
                'option_label' => chr(64 + $option),
                'option_text' => 'Option '.$option,
                'is_correct' => $option === 1,
            ]);
        }

        $result = app(BlueprintDiagnosticService::class)->selectQuestions($courses);

        $this->assertCount(2, $result['questions']);
        $this->assertEqualsCanonicalizing(
            $courses->take(2)->pluck('id')->all(),
            $result['questions']->pluck('course_id')->all()
        );
        $this->assertSame(3, $result['coverage']['total_courses']);
        $this->assertSame(2, $result['coverage']['tested_courses']);
        $this->assertSame(1, $result['coverage']['untested_courses']);
        $this->assertSame('not_tested', $result['coverage']['courses'][2]['status']);
    }
}
