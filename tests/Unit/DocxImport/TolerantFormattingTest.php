<?php

namespace Tests\Unit\DocxImport;

use Tests\Unit\DocxImport\Support\DocxExtractionTestCase;

/**
 * Teachers do not always follow the template exactly. These are the common
 * variations the engine promises to read without inventing or losing data.
 */
class TolerantFormattingTest extends DocxExtractionTestCase
{
    public function test_it_reads_numbering_variations(): void
    {
        $path = $this->buildDocx([
            '1) First question with a closing parenthesis.',
            'a) Alpha',
            'b) Beta',
            'Correct Answer: a',

            'Q2. Second question with a Q prefix.',
            'A. One',
            'B. Two',
            'Answer: B',

            'Question 3 - Third question with a dash.',
            'A. Red',
            'B. Blue',
            'Correct Answer: B',
        ]);

        $questions = $this->service->extract($path)['questions'];

        $this->assertCount(3, $questions);
        $this->assertSame([1, 2, 3], array_column($questions, 'source_number'));
        $this->assertSame('First question with a closing parenthesis.', $questions[0]['question_text']);
        $this->assertSame('Second question with a Q prefix.', $questions[1]['question_text']);
        $this->assertSame('Third question with a dash.', $questions[2]['question_text']);
        $this->assertTrue($questions[0]['options'][0]['is_correct']);
        $this->assertTrue($questions[1]['options'][1]['is_correct']);
        $this->assertSame(['Alpha', 'Beta'], array_column($questions[0]['options'], 'text'));
    }

    public function test_it_reads_parenthesised_options(): void
    {
        $path = $this->buildDocx([
            '1. Which protocol is connection-oriented?',
            '(A) UDP',
            '(B) TCP',
            '(C) ICMP',
            'Correct Answer: B',
        ]);

        $question = $this->service->extract($path)['questions'][0];

        $this->assertSame(['A', 'B', 'C'], array_column($question['options'], 'label'));
        $this->assertSame(['UDP', 'TCP', 'ICMP'], array_column($question['options'], 'text'));
        $this->assertTrue($question['options'][1]['is_correct']);
        $this->assertQuestionStatus($question, 'needs_review');
        $this->assertHasIssue($question, 'needs_review');
    }

    public function test_it_splits_options_written_on_one_line(): void
    {
        $path = $this->buildDocx([
            '1. Which of these is a transport layer protocol?',
            'A. TCP B. UDP C. ICMP D. ARP',
            'Correct Answer: A',
        ]);

        $question = $this->service->extract($path)['questions'][0];

        $this->assertCount(4, $question['options']);
        $this->assertSame(['TCP', 'UDP', 'ICMP', 'ARP'], array_column($question['options'], 'text'));
        $this->assertTrue($question['options'][0]['is_correct']);
    }

    public function test_it_splits_options_inline_with_the_question(): void
    {
        $path = $this->buildDocx([
            '1. Pick the correct statement. A. First statement B. Second statement C. Third statement',
            'Correct Answer: C',
        ]);

        $question = $this->service->extract($path)['questions'][0];

        $this->assertSame('Pick the correct statement.', $question['question_text']);
        $this->assertSame(['First statement', 'Second statement', 'Third statement'], array_column($question['options'], 'text'));
        $this->assertTrue($question['options'][2]['is_correct']);
    }

    public function test_it_reads_questions_and_options_from_tables(): void
    {
        $path = $this->buildDocx([
            ['table' => [
                ['4. Which OSI layer routes packets between networks?', ''],
                ['A. Transport', ''],
                ['B. Network', ''],
                ['C. Data link', ''],
                ['D. Physical', ''],
                ['Correct Answer: B', ''],
            ]],
            ['table' => [
                ['5. What does DNS do?', ''],
                ['A. Resolves names to addresses', ''],
                ['B. Encrypts traffic', ''],
                ['Correct Answer: A', ''],
            ]],
        ]);

        $result = $this->service->extract($path);
        $questions = $result['questions'];

        $this->assertCount(2, $questions);
        $this->assertSame('Which OSI layer routes packets between networks?', $questions[0]['question_text']);
        $this->assertCount(4, $questions[0]['options']);
        $this->assertTrue($questions[0]['options'][1]['is_correct']);
        $this->assertSame(1, $result['summary']['tables']);
    }

    public function test_it_flags_questions_without_an_answer_instead_of_dropping_them(): void
    {
        $path = $this->buildDocx([
            '1. A question with options but no answer key.',
            'A. First',
            'B. Second',
            'C. Third',
        ]);

        $question = $this->service->extract($path)['questions'][0];

        $this->assertCount(3, $question['options']);
        $this->assertSame('multiple_choice', $question['question_type']);
        $this->assertQuestionStatus($question, 'missing_answer');
        $this->assertHasIssue($question, 'missing_answer');
    }

    public function test_it_flags_a_multiple_choice_question_with_too_few_options(): void
    {
        $path = $this->buildDocx([
            '1. Only one option follows.',
            'A. Alone',
            'Correct Answer: A',
            'Question Type: Multiple Choice',
        ]);

        $question = $this->service->extract($path)['questions'][0];

        $this->assertQuestionStatus($question, 'invalid_structure');
        $this->assertHasIssue($question, 'invalid_structure');
    }

    public function test_it_keeps_unsupported_declared_types_and_infers_the_real_one(): void
    {
        $path = $this->buildDocx([
            '1. Select the correct statement.',
            'A. One',
            'B. Two',
            'Correct Answer: B',
            'Question Type: Short Answer',
        ]);

        $question = $this->service->extract($path)['questions'][0];

        $this->assertSame('multiple_choice', $question['question_type']);
        $this->assertHasIssue($question, 'needs_review');
        $this->assertQuestionStatus($question, 'needs_review');
    }

    public function test_it_does_not_treat_answer_lines_as_new_questions(): void
    {
        $path = $this->buildDocx([
            '1. First question.',
            'A. Yes',
            'B. No',
            'Correct Answer: A',
            '2. Second question.',
            'A. Yes',
            'B. No',
            'Correct Answer: B',
        ]);

        $questions = $this->service->extract($path)['questions'];

        $this->assertCount(2, $questions);
        $this->assertSame('First question.', $questions[0]['question_text']);
        $this->assertSame('Second question.', $questions[1]['question_text']);
        $this->assertTrue($questions[1]['options'][1]['is_correct']);
    }
}
