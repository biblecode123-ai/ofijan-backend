<?php

namespace Tests\Unit\DocxImport;

use Tests\Unit\DocxImport\Support\DocxExtractionTestCase;

/**
 * Teachers prepare papers with hundreds of questions; the extraction engine
 * must handle them in one pass, in order, without dropping any.
 */
class LargeDocumentTest extends DocxExtractionTestCase
{
    public function test_it_extracts_a_hundred_and_twenty_questions_in_order(): void
    {
        $blocks = [
            ['text' => 'OFIJAN LARGE PAPER', 'style' => 'Title'],
            ['text' => 'SECTION A: MULTIPLE CHOICE', 'style' => 'Heading1'],
        ];

        for ($number = 1; $number <= 120; $number++) {
            $blocks[] = sprintf('Question %d. Sample question number %d?', $number, $number);
            $blocks[] = 'A. First option';
            $blocks[] = 'B. Second option';
            $blocks[] = 'C. Third option';
            $blocks[] = 'D. Fourth option';
            $blocks[] = 'Correct Answer: ' . ['A', 'B', 'C', 'D'][$number % 4];
            $blocks[] = 'Points: 2';
            $blocks[] = 'Difficulty: Medium';
            $blocks[] = 'Question Type: Multiple Choice';
        }

        $path = $this->buildDocx($blocks);

        $started = microtime(true);
        $result = $this->service->extract($path);
        $elapsed = microtime(true) - $started;

        $this->assertSame(120, $result['summary']['total_questions']);
        $this->assertSame(120, $result['summary']['valid']);
        $this->assertSame(240.0, (float) $result['summary']['total_points']);
        $this->assertSame(range(1, 120), array_column($result['questions'], 'source_number'));
        $this->assertSame('Sample question number 1?', ltrim($result['questions'][0]['question_text']));
        $this->assertSame('Sample question number 120?', ltrim($result['questions'][119]['question_text']));
        $this->assertTrue($result['questions'][0]['options'][1]['is_correct']);
        $this->assertTrue($result['questions'][1]['options'][2]['is_correct']);
        $this->assertLessThan(10.0, $elapsed, 'Extraction of 120 questions should stay well under ten seconds.');
    }
}
