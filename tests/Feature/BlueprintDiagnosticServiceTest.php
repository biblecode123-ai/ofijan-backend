<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Question;
use App\Models\QuestionCurriculumMapping;
use App\Models\SystemSetting;
use App\Services\Diagnostic\BlueprintDiagnosticService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BlueprintDiagnosticServiceTest extends TestCase
{
    use RefreshDatabase;

    private function addEligibleQuestion(Course $course, int $correctOptions = 1, int $optionCount = 4, ?string $difficulty = null, ?string $bloomLevel = null): Question
    {
        $question = Question::factory()->create([
            'course_id' => $course->id,
            'approved' => true,
            'question_type' => 'multiple_choice',
            'difficulty' => $difficulty,
            'bloom_level' => $bloomLevel,
        ]);

        for ($index = 0; $index < $optionCount; $index++) {
            DB::table('question_options')->insert([
                'question_id' => $question->id,
                'option_text' => 'Option '.($index + 1),
                'is_correct' => $index < $correctOptions,
            ]);
        }

        return $question;
    }

    public function test_selects_at_most_one_random_approved_four_option_question_per_blueprint_course(): void
    {
        $firstCourse = Course::factory()->create();
        $secondCourse = Course::factory()->create();

        $firstQuestion = $this->addEligibleQuestion($firstCourse);
        $secondQuestion = $this->addEligibleQuestion($firstCourse);
        // Excluded: exactly four options are required and exactly one must be correct.
        $this->addEligibleQuestion($firstCourse, correctOptions: 2);
        $this->addEligibleQuestion($firstCourse, correctOptions: 1, optionCount: 3);

        $selection = app(BlueprintDiagnosticService::class)->selectQuestions(collect([
            $firstCourse,
            $secondCourse,
        ]));

        $this->assertCount(1, $selection['questions']);
        $this->assertSame(
            $firstCourse->id,
            (int) $selection['questions']->first()->course_id
        );
        $this->assertContains(
            (int) $selection['questions']->first()->id,
            [$firstQuestion->id, $secondQuestion->id]
        );
        $this->assertSame(2, $selection['coverage']['total_courses']);
        $this->assertSame(1, $selection['coverage']['tested_courses']);
        $this->assertSame(1, $selection['coverage']['untested_courses']);
        $this->assertSame('not_tested', $selection['coverage']['courses'][1]['status']);
    }

    public function test_unapproved_questions_are_never_selected(): void
    {
        $course = Course::factory()->create();
        $question = $this->addEligibleQuestion($course);
        $question->update(['approved' => false]);

        $selection = app(BlueprintDiagnosticService::class)->selectQuestions(collect([$course]));

        $this->assertCount(0, $selection['questions']);
        $this->assertSame(1, $selection['coverage']['untested_courses']);
    }

    public function test_manual_selection_uses_the_configured_question_for_each_course_without_random_fallback(): void
    {
        $firstCourse = Course::factory()->create();
        $secondCourse = Course::factory()->create();
        $manualQuestion = $this->addEligibleQuestion($firstCourse);
        $this->addEligibleQuestion($secondCourse);

        SystemSetting::set('diagnostic_selection_mode', 'manual');
        SystemSetting::set('diagnostic_manual_question_map', json_encode([
            (string) $firstCourse->id => $manualQuestion->id,
        ]));

        $selection = app(BlueprintDiagnosticService::class)->selectQuestions(collect([
            $firstCourse,
            $secondCourse,
        ]));

        $this->assertCount(1, $selection['questions']);
        $this->assertSame($manualQuestion->id, (int) $selection['questions']->first()->id);
        $this->assertSame('manual', $selection['coverage']['selection_mode']);
        $this->assertSame(1, $selection['coverage']['untested_courses']);
    }

    public function test_automatic_selection_targets_sixty_percent_medium_and_twenty_percent_easy_and_hard(): void
    {
        $courses = Course::factory()->count(5)->create();
        foreach ($courses as $course) {
            $this->addEligibleQuestion($course, difficulty: 'easy', bloomLevel: 'Remember');
            $this->addEligibleQuestion($course, difficulty: 'medium', bloomLevel: 'Apply');
            $this->addEligibleQuestion($course, difficulty: 'hard', bloomLevel: 'Analyze');
        }

        $selection = app(BlueprintDiagnosticService::class)->selectQuestions($courses);

        $this->assertCount(5, $selection['questions']);
        $this->assertSame(1, $selection['coverage']['difficulty_distribution']['easy']);
        $this->assertSame(3, $selection['coverage']['difficulty_distribution']['medium']);
        $this->assertSame(1, $selection['coverage']['difficulty_distribution']['hard']);
        $this->assertSame(5, array_sum($selection['coverage']['bloom_distribution']));
    }

    public function test_approved_secondary_curriculum_mapping_can_supply_a_course_question(): void
    {
        $course = Course::factory()->create();
        $question = Question::factory()->create([
            'course_id' => null,
            'approved' => true,
            'question_type' => 'multiple_choice',
        ]);

        for ($index = 0; $index < 4; $index++) {
            DB::table('question_options')->insert([
                'question_id' => $question->id,
                'option_text' => 'Mapped option '.($index + 1),
                'is_correct' => $index === 0,
            ]);
        }

        QuestionCurriculumMapping::create([
            'question_id' => $question->id,
            'course_id' => $course->id,
            'chapter_id' => null,
            'topic_id' => null,
            'sub_topic_id' => null,
            'location_key' => QuestionCurriculumMapping::locationKey($course->id, null, null, null),
            'role' => QuestionCurriculumMapping::ROLE_SECONDARY,
            'status' => QuestionCurriculumMapping::STATUS_APPROVED,
            'source' => 'manual',
        ]);

        $selection = app(BlueprintDiagnosticService::class)->selectQuestions(collect([$course]));

        $this->assertCount(1, $selection['questions']);
        $this->assertSame($question->id, (int) $selection['questions']->first()->id);
        $this->assertSame(1, $selection['coverage']['tested_courses']);
    }

    public function test_same_question_mapped_to_two_courses_is_not_reused_twice_in_one_diagnostic(): void
    {
        $firstCourse = Course::factory()->create();
        $secondCourse = Course::factory()->create();
        $question = Question::factory()->create([
            'course_id' => null,
            'approved' => true,
            'question_type' => 'multiple_choice',
        ]);

        for ($index = 0; $index < 4; $index++) {
            DB::table('question_options')->insert([
                'question_id' => $question->id,
                'option_text' => 'Shared option '.($index + 1),
                'is_correct' => $index === 0,
            ]);
        }

        foreach ([$firstCourse, $secondCourse] as $course) {
            QuestionCurriculumMapping::create([
                'question_id' => $question->id,
                'course_id' => $course->id,
                'location_key' => QuestionCurriculumMapping::locationKey($course->id, null, null, null),
                'role' => QuestionCurriculumMapping::ROLE_SECONDARY,
                'status' => QuestionCurriculumMapping::STATUS_APPROVED,
                'source' => 'manual',
            ]);
        }

        $selection = app(BlueprintDiagnosticService::class)->selectQuestions(collect([
            $firstCourse,
            $secondCourse,
        ]));

        $this->assertCount(1, $selection['questions']);
        $this->assertSame(1, $selection['coverage']['tested_courses']);
        $this->assertSame(1, $selection['coverage']['untested_courses']);
    }
}
