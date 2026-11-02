<?php

namespace Tests\Unit\DocxImport;

use Tests\Unit\DocxImport\Support\DocxExtractionTestCase;

/**
 * The official Ofijan template must extract perfectly: every question type,
 * the metadata lines, option order and answer keys.
 */
class OfficialTemplateExtractionTest extends DocxExtractionTestCase
{
    private function officialTemplate(): string
    {
        return $this->buildDocx([
            ['text' => 'OFIJAN EXAMINATION — SAMPLE PAPER', 'style' => 'Title'],
            ['text' => 'SECTION A: MULTIPLE CHOICE', 'style' => 'Heading1'],

            'Question 1. What is the primary function of an operating system?',
            'A. To manage computer hardware and software resources.',
            'B. To manufacture computer processors.',
            'C. To create computer hardware.',
            'D. To design websites.',
            'Correct Answer: A',
            'Points: 2',
            'Difficulty: Easy',
            'Question Type: Multiple Choice',
            'Explanation: An operating system manages computer hardware and software resources and provides services to applications.',

            'Question 2. An operating system manages computer memory.',
            'Correct Answer: True',
            'Points: 1',
            'Difficulty: Easy',
            'Question Type: True/False',

            'Question 3. Match the following operating system components with their functions.',
            'Column A:',
            '1. CPU Scheduler',
            '2. Memory Manager',
            '3. File System',
            'Column B:',
            'A. Organizes and manages files.',
            'B. Allocates and manages memory.',
            'C. Determines which process uses the CPU.',
            'Correct Answers:',
            '1 - C',
            '2 - B',
            '3 - A',
            'Points: 3',
            'Question Type: Matching',

            'Question 4. The main component responsible for managing computer resources is called the ________.',
            'Correct Answer: Operating System',
            'Points: 2',
            'Question Type: Fill in the Blank',

            'Question 5. Explain the major functions of an operating system.',
            'Points: 10',
            'Question Type: Essay',
            'Expected Answer: An explanation of process management, memory management, file management, device management, and security.',
        ]);
    }

    public function test_it_extracts_the_official_template(): void
    {
        $result = $this->service->extract($this->officialTemplate());

        $this->assertSame(5, $result['summary']['total_questions']);
        $this->assertSame(0, $result['summary']['passages']);
        $this->assertSame(18.0, (float) $result['summary']['total_points']);

        $questions = $result['questions'];
        $this->assertSame(
            ['multiple_choice', 'true_false', 'matching', 'blank', 'essay'],
            array_column($questions, 'question_type'),
        );
        $this->assertSame([1, 2, 3, 4, 5], array_column($questions, 'source_number'));
        $this->assertSame('Q1', $questions[0]['reference']);
    }

    public function test_multiple_choice_question_is_complete(): void
    {
        $question = $this->service->extract($this->officialTemplate())['questions'][0];

        $this->assertSame('valid', $question['status'], json_encode($question['issues']));
        $this->assertStringContainsString('primary function of an operating system', $question['question_text']);
        $this->assertSame('declared', $question['type_source']);
        $this->assertCount(4, $question['options']);
        $this->assertSame(['A', 'B', 'C', 'D'], array_column($question['options'], 'label'));
        $this->assertSame(
            'To manage computer hardware and software resources.',
            $question['options'][0]['text'],
        );
        $this->assertTrue($question['options'][0]['is_correct']);
        $this->assertFalse($question['options'][1]['is_correct']);
        $this->assertSame('A', $question['answer']);
        $this->assertSame(2.0, (float) $question['points']);
        $this->assertSame('easy', $question['difficulty']);
        $this->assertStringContainsString('hardware and software resources', $question['explanation']);
        $this->assertSame('SECTION A: MULTIPLE CHOICE', $question['section']);
        $this->assertNull($question['passage']);
    }

    public function test_true_false_question_gets_true_and_false_options(): void
    {
        $question = $this->service->extract($this->officialTemplate())['questions'][1];

        $this->assertSame('valid', $question['status'], json_encode($question['issues']));
        $this->assertSame('True', $question['answer']);
        $this->assertSame(['True', 'False'], array_column($question['options'], 'text'));
        $this->assertTrue($question['options'][0]['is_correct']);
        $this->assertFalse($question['options'][1]['is_correct']);
        $this->assertSame(1.0, (float) $question['points']);
    }

    public function test_matching_question_keeps_both_columns_and_pairs(): void
    {
        $question = $this->service->extract($this->officialTemplate())['questions'][2];

        $this->assertSame('valid', $question['status'], json_encode($question['issues']));
        $matching = $question['matching_data'];

        $this->assertSame(['CPU Scheduler', 'Memory Manager', 'File System'], $matching['column_a']);
        $this->assertCount(3, $matching['column_b']);
        $this->assertStringContainsString('Organizes and manages files', $matching['column_b'][0]);
        $this->assertSame(
            [
                ['left' => 1, 'right' => 'C'],
                ['left' => 2, 'right' => 'B'],
                ['left' => 3, 'right' => 'A'],
            ],
            $matching['pairs'],
        );
        $this->assertSame([], $question['options']);
        $this->assertSame(3.0, (float) $question['points']);
    }

    public function test_fill_in_the_blank_question_keeps_the_answer(): void
    {
        $question = $this->service->extract($this->officialTemplate())['questions'][3];

        $this->assertSame('valid', $question['status'], json_encode($question['issues']));
        $this->assertSame('blank', $question['question_type']);
        $this->assertStringContainsString('________', $question['question_text']);
        $this->assertSame(['Operating System'], $question['blank_answers']);
        $this->assertSame('Operating System', $question['answer']);
    }

    public function test_essay_question_keeps_expected_answer_as_guidance(): void
    {
        $question = $this->service->extract($this->officialTemplate())['questions'][4];

        $this->assertSame('valid', $question['status'], json_encode($question['issues']));
        $this->assertSame('essay', $question['question_type']);
        $this->assertSame(10.0, (float) $question['points']);
        $this->assertStringContainsString('process management', $question['expected_answer']);
        $this->assertNull($question['answer']);
        $this->assertSame([], $question['options']);
    }

    public function test_every_question_is_valid_for_the_official_template(): void
    {
        $result = $this->service->extract($this->officialTemplate());

        foreach ($result['questions'] as $question) {
            $this->assertSame('valid', $question['status'], sprintf(
                '%s was flagged: %s',
                $question['reference'],
                json_encode($question['issues'], JSON_UNESCAPED_SLASHES),
            ));
        }
        $this->assertSame(0, $result['summary']['needs_review']);
        $this->assertSame([], $result['warnings']);
        $this->assertSame('OFIJAN EXAMINATION — SAMPLE PAPER', $result['document_title']);
    }
}
