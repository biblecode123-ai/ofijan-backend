<?php

namespace Tests\Unit\Services\Question;

use App\Models\QuestionCurriculumMapping;
use App\Services\Question\QuestionRevisionService;
use PHPUnit\Framework\TestCase;

class QuestionRevisionContentTest extends TestCase
{
    private function snapshot(array $overrides = []): array
    {
        return array_merge([
            'question_text' => 'What is 2 + 2?',
            'question_type' => 'multiple_choice',
            'explanation' => 'Simple addition.',
            'answer' => 'B',
            'options' => [
                ['id' => 10, 'label' => 'A', 'text' => '3', 'is_correct' => false],
                ['id' => 11, 'label' => 'B', 'text' => '4', 'is_correct' => true],
            ],
            'difficulty' => 'easy',
            'course_id' => 5,
        ], $overrides);
    }

    public function test_hash_ignores_whitespace_and_option_ids(): void
    {
        $a = $this->snapshot();
        $b = $this->snapshot([
            'question_text' => "  What is   2 + 2?\n",
            'options' => [
                ['id' => 90, 'label' => 'A', 'text' => ' 3 ', 'is_correct' => false],
                ['id' => 91, 'label' => 'B', 'text' => '4', 'is_correct' => true],
            ],
        ]);

        $this->assertSame(QuestionRevisionService::contentHash($a), QuestionRevisionService::contentHash($b));
        $this->assertSame([], QuestionRevisionService::changedFields($a, $b));
    }

    public function test_hash_changes_when_correct_option_changes(): void
    {
        $a = $this->snapshot();
        $b = $this->snapshot([
            'options' => [
                ['id' => 10, 'label' => 'A', 'text' => '3', 'is_correct' => true],
                ['id' => 11, 'label' => 'B', 'text' => '4', 'is_correct' => false],
            ],
        ]);

        $this->assertNotSame(QuestionRevisionService::contentHash($a), QuestionRevisionService::contentHash($b));
        $this->assertSame(['options'], QuestionRevisionService::changedFields($a, $b));
    }

    public function test_changed_fields_lists_each_edited_field(): void
    {
        $a = $this->snapshot();
        $b = $this->snapshot(['question_text' => 'What is 3 + 3?', 'explanation' => 'Add them.', 'difficulty' => 'medium']);

        $this->assertSame(['question_text', 'explanation', 'difficulty'], QuestionRevisionService::changedFields($a, $b));
    }

    public function test_curriculum_place_is_not_content(): void
    {
        $a = $this->snapshot();
        $b = $this->snapshot(['course_id' => 6]);

        $this->assertSame(QuestionRevisionService::contentHash($a), QuestionRevisionService::contentHash($b));
    }

    public function test_location_key_uses_zero_for_missing_levels(): void
    {
        $this->assertSame('c1:ch2:t3:s0', QuestionCurriculumMapping::locationKey(1, 2, 3, null));
        $this->assertSame('c1:ch2:t3:s4', QuestionCurriculumMapping::locationKey('1', '2', '3', '4'));
        $this->assertSame('c0:ch0:t3:s0', QuestionCurriculumMapping::locationKey(null, '', 3, ''));
    }
}
