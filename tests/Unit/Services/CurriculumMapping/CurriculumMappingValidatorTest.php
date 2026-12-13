<?php

namespace Tests\Unit\Services\CurriculumMapping;

use App\Services\CurriculumMapping\CurriculumMappingValidator;
use PHPUnit\Framework\TestCase;

/**
 * php vendor/bin/phpunit --bootstrap vendor/autoload.php tests/Unit/Services/CurriculumMapping/CurriculumMappingValidatorTest.php
 *
 * Department curriculum used in these tests:
 *   course 10 → chapter 100 → topic 1000 → sub-topics 5000, 5001
 *                            → topic 1001
 *             → chapter 101 → topic 1010
 *   course 20 → chapter 200 → topic 2000 → sub-topic 6000
 * Course 30 / chapter 300 / topic 3000 belong to ANOTHER department.
 */
class CurriculumMappingValidatorTest extends TestCase
{
    private function validator(array $questions = null): CurriculumMappingValidator
    {
        return new CurriculumMappingValidator(
            [10 => true, 20 => true],
            [100 => 10, 101 => 10, 200 => 20],
            [1000 => 100, 1001 => 100, 1010 => 101, 2000 => 200],
            [5000 => 1000, 5001 => 1000, 6000 => 2000],
            $questions ?? [
                1 => ['course_id' => null, 'chapter_id' => null, 'topic_id' => null, 'sub_topic_id' => null],
                2 => ['course_id' => 10, 'chapter_id' => 100, 'topic_id' => 1000, 'sub_topic_id' => 5000],
                3 => ['course_id' => null, 'chapter_id' => null, 'topic_id' => 1010, 'sub_topic_id' => null],
            ]
        );
    }

    private function one(array $row, ?CurriculumMappingValidator $v = null): array
    {
        return ($v ?? $this->validator())->validate([$row])['rows'][0];
    }

    /** @test */
    public function a_sub_topic_alone_fills_in_topic_chapter_and_course(): void
    {
        $r = $this->one(['question_id' => 1, 'mapping' => ['sub_topic_id' => 5001]]);

        $this->assertSame('will_update', $r['status']);
        $this->assertSame(['course_id' => 10, 'chapter_id' => 100, 'topic_id' => 1000, 'sub_topic_id' => 5001], $r['new']);
    }

    /** @test */
    public function a_topic_alone_fills_in_chapter_and_course_and_clears_nothing_else(): void
    {
        $r = $this->one(['question_id' => 3, 'mapping' => ['topic_id' => 2000]]);

        $this->assertSame('will_update', $r['status']);
        $this->assertSame(['course_id' => 20, 'chapter_id' => 200, 'topic_id' => 2000, 'sub_topic_id' => null], $r['new']);
    }

    /** @test */
    public function a_full_consistent_chain_is_accepted(): void
    {
        $r = $this->one(['question_id' => 1, 'mapping' => ['course_id' => 20, 'chapter_id' => 200, 'topic_id' => 2000, 'sub_topic_id' => 6000, 'confidence' => 'high', 'note' => 'Inventory valuation']]);

        $this->assertSame('will_update', $r['status']);
        $this->assertSame('high', $r['confidence']);
        $this->assertSame('Inventory valuation', $r['note']);
    }

    /** @test */
    public function a_broken_chain_is_rejected_with_a_clear_reason(): void
    {
        $r = $this->one(['question_id' => 1, 'mapping' => ['topic_id' => 1000, 'chapter_id' => 200]]);
        $this->assertSame('error', $r['status']);
        $this->assertStringContainsString('topic_id 1000 belongs to chapter 100, not chapter 200', $r['message']);

        $r = $this->one(['question_id' => 1, 'mapping' => ['sub_topic_id' => 5000, 'topic_id' => 1001]]);
        $this->assertSame('error', $r['status']);
        $this->assertStringContainsString('belongs to topic 1000', $r['message']);

        $r = $this->one(['question_id' => 1, 'mapping' => ['chapter_id' => 101, 'course_id' => 20]]);
        $this->assertSame('error', $r['status']);
        $this->assertStringContainsString('belongs to course 10', $r['message']);
    }

    /** @test */
    public function ids_from_another_department_are_rejected(): void
    {
        $this->assertSame('error', $this->one(['question_id' => 1, 'mapping' => ['topic_id' => 3000]])['status']);
        $this->assertSame('error', $this->one(['question_id' => 1, 'mapping' => ['course_id' => 30]])['status']);
    }

    /** @test */
    public function questions_outside_the_department_or_duplicated_are_rejected(): void
    {
        $this->assertSame('Question not found in this department.', $this->one(['question_id' => 999, 'mapping' => ['topic_id' => 1000]])['message']);

        $report = $this->validator()->validate([
            ['question_id' => 1, 'mapping' => ['topic_id' => 1000]],
            ['question_id' => 1, 'mapping' => ['topic_id' => 1001]],
        ]);
        $this->assertSame('will_update', $report['rows'][0]['status']);
        $this->assertSame('error', $report['rows'][1]['status']);
    }

    /** @test */
    public function same_mapping_as_now_is_unchanged_and_empty_mapping_is_skipped(): void
    {
        $this->assertSame('unchanged', $this->one(['question_id' => 2, 'mapping' => ['sub_topic_id' => 5000]])['status']);
        $this->assertSame('skipped', $this->one(['question_id' => 1, 'mapping' => ['topic_id' => null]])['status']);
        $this->assertSame('skipped', $this->one(['question_id' => 1])['status']);
    }

    /** @test */
    public function ids_may_be_strings_and_subtopic_id_spelling_is_accepted(): void
    {
        $r = $this->one(['question_id' => '1', 'mapping' => ['subtopic_id' => '6000']]);
        $this->assertSame('will_update', $r['status']);
        $this->assertSame(6000, $r['new']['sub_topic_id']);
    }

    /** @test */
    public function invalid_id_values_are_errors(): void
    {
        $this->assertSame('error', $this->one(['question_id' => 1, 'mapping' => ['topic_id' => 'abc']])['status']);
        $this->assertSame('error', $this->one(['question_id' => 1, 'mapping' => ['topic_id' => -5]])['status']);
        $this->assertSame('error', $this->one(['question_id' => null, 'mapping' => ['topic_id' => 1000]])['status']);
    }

    /** @test */
    public function summary_counts_every_status(): void
    {
        $report = $this->validator()->validate([
            ['question_id' => 1, 'mapping' => ['topic_id' => 1000]],     // will_update
            ['question_id' => 2, 'mapping' => ['sub_topic_id' => 5000]], // unchanged
            ['question_id' => 3, 'mapping' => []],                     // skipped
            ['question_id' => 999, 'mapping' => ['topic_id' => 1000]],  // error
        ]);

        $this->assertSame(['total' => 4, 'will_update' => 1, 'unchanged' => 1, 'skipped' => 1, 'errors' => 1], $report['summary']);
    }
}
