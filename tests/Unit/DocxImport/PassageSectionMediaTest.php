<?php

namespace Tests\Unit\DocxImport;

use Tests\Unit\DocxImport\Support\DocxExtractionTestCase;

/**
 * Relationship scenarios from the specification: shared passages, media
 * associations, section membership, duplicates and broken media links.
 */
class PassageSectionMediaTest extends DocxExtractionTestCase
{
    private string $mediaDir = '';

    protected function setUp(): void
    {
        parent::setUp();
        $this->mediaDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'ofijan-media-' . uniqid();
    }

    protected function tearDown(): void
    {
        if ($this->mediaDir !== '' && is_dir($this->mediaDir)) {
            foreach (glob($this->mediaDir . DIRECTORY_SEPARATOR . '*') ?: [] as $file) {
                @unlink($file);
            }
            @rmdir($this->mediaDir);
        }
        parent::tearDown();
    }

    public function test_shared_passage_binds_its_declared_questions(): void
    {
        $path = $this->buildDocx([
            'PASSAGE 1: Read the following passage and answer Questions 1–3.',
            'The water cycle describes the continuous movement of water within the Earth and atmosphere.',
            'It involves evaporation, condensation, precipitation and collection.',
            ['image' => $this->pngFile('0ea5e9')],
            'Figure 1: The water cycle',

            '1. What is the main idea of the passage?',
            'A. How computers store data.',
            'B. The continuous movement of water on Earth.',
            'C. The history of weather forecasting.',
            'Correct Answer: B',
            'Question Type: Multiple Choice',

            '2. According to the passage, which process turns water into vapour?',
            'A. Evaporation',
            'B. Condensation',
            'C. Collection',
            'Correct Answer: A',
            'Question Type: Multiple Choice',

            '3. Which statement is correct?',
            'A. Water never leaves the atmosphere.',
            'B. Condensation follows collection.',
            'C. The cycle includes precipitation.',
            'Correct Answer: C',
            'Question Type: Multiple Choice',
        ]);

        $result = $this->service->extract($path);

        $this->assertSame(3, $result['summary']['total_questions']);
        $this->assertSame(1, $result['summary']['passages']);
        $this->assertSame(1, $result['summary']['images']);

        $passage = $result['passages']['P1'];
        $this->assertSame([1, 2, 3], $passage['question_indexes']);
        $this->assertTrue($passage['confirmed']);
        $this->assertSame('valid', $passage['status']);
        $this->assertStringContainsString('water cycle describes', $passage['content']);
        $this->assertCount(1, $passage['images']);
        $this->assertStringContainsString('Figure 1', (string) $passage['images'][0]['caption']);

        foreach ($result['questions'] as $question) {
            $this->assertQuestionStatus($question, 'valid');
            $this->assertSame('P1', $question['passage']['key']);
            $this->assertSame('declared_range', $question['passage']['link']);
        }

        $this->assertSame([2, 3], $result['questions'][0]['passage']['shared_with']);
        $this->assertSame([1, 3], $result['questions'][1]['passage']['shared_with']);
    }

    public function test_question_with_two_images_keeps_both_images_in_order(): void
    {
        $first = $this->pngFile('ef4444');
        $second = $this->pngFile('22c55e');

        $path = $this->buildDocx([
            '1. Study the two diagrams below.',
            ['image' => $first],
            ['image' => $second],
            'A. Diagram one',
            'B. Diagram two',
            'Correct Answer: A',
        ]);

        $result = $this->service->extract($path, $this->mediaDir);
        $question = $result['questions'][0];

        $this->assertCount(2, $question['images']);
        $this->assertTrue($question['images'][0]['exists']);
        $this->assertTrue($question['images'][1]['exists']);
        $this->assertNotSame($question['images'][0]['sha256'], $question['images'][1]['sha256']);
        $this->assertFileExists($question['images'][0]['path']);
        $this->assertFileExists($question['images'][1]['path']);
        $this->assertSame(2, $result['document']['media_extracted']);
    }

    public function test_passage_table_and_image_are_preserved(): void
    {
        $path = $this->buildDocx([
            'PASSAGE 2: Read the passage and answer Question 1.',
            'The table below summarises network layers.',
            ['table' => [
                ['Layer', 'Function'],
                ['Transport', 'End-to-end delivery'],
                ['Network', 'Routing'],
            ]],
            ['image' => $this->pngFile('a855f7')],

            '1. According to the passage, which layer performs routing?',
            'A. Transport',
            'B. Network',
            'Correct Answer: B',
            'Question Type: Multiple Choice',
        ]);

        $result = $this->service->extract($path);
        $this->assertArrayHasKey('P1', $result['passages']);
        $passage = $result['passages']['P1'];

        $this->assertCount(1, $passage['tables']);
        $this->assertCount(3, $passage['tables'][0]['rows']);
        $this->assertSame('Layer', $passage['tables'][0]['rows'][0]['cells'][0]['text']);
        $this->assertSame('Transport', $passage['tables'][0]['rows'][1]['cells'][0]['text']);
        $this->assertCount(1, $passage['images']);
        $this->assertSame([1], $passage['question_indexes']);
        $this->assertQuestionStatus($result['questions'][0], 'valid');
    }

    public function test_sections_collect_their_questions(): void
    {
        $path = $this->buildDocx([
            'SECTION A: MULTIPLE CHOICE',
            '1. First section question.',
            'A. One',
            'B. Two',
            'Correct Answer: A',

            'SECTION B: TRUE/FALSE',
            '2. The sky is green.',
            'Correct Answer: False',
        ]);

        $result = $this->service->extract($path);

        $this->assertSame(2, $result['summary']['sections']);
        $this->assertSame('SECTION A: MULTIPLE CHOICE', $result['sections'][0]['title']);
        $this->assertSame('multiple_choice', $result['sections'][0]['question_type_hint']);
        $this->assertSame([1], $result['sections'][0]['question_indexes']);
        $this->assertSame([2], $result['sections'][1]['question_indexes']);
        $this->assertSame('true_false', $result['sections'][1]['question_type_hint']);

        $this->assertSame('SECTION A: MULTIPLE CHOICE', $result['questions'][0]['section']);
        $this->assertSame('SECTION B: TRUE/FALSE', $result['questions'][1]['section']);
    }

    public function test_duplicate_questions_are_flagged_not_deleted(): void
    {
        $path = $this->buildDocx([
            '1. What is the capital of Rwanda?',
            'A. Kigali',
            'B. Nairobi',
            'Correct Answer: A',
            'Question Type: Multiple Choice',
            '2. What is the capital of Rwanda?',
            'A. Kigali',
            'B. Nairobi',
            'Correct Answer: A',
            'Question Type: Multiple Choice',
        ]);

        $result = $this->service->extract($path);

        $this->assertSame(2, $result['summary']['total_questions']);
        $this->assertSame(1, $result['summary']['possible_duplicates']);
        $this->assertQuestionStatus($result['questions'][0], 'valid');
        $this->assertQuestionStatus($result['questions'][1], 'possible_duplicate');
        $this->assertHasIssue($result['questions'][1], 'possible_duplicate');
    }

    public function test_proximity_only_passage_link_is_flagged_for_review(): void
    {
        $path = $this->buildDocx([
            'PASSAGE 1:',
            'Photosynthesis converts light energy into chemical energy.',
            '1. Which organelle performs this process?',
            'A. Chloroplast',
            'B. Nucleus',
            'Correct Answer: A',
        ]);

        $result = $this->service->extract($path);
        $question = $result['questions'][0];

        $this->assertSame('P1', $question['passage']['key']);
        $this->assertSame('proximity', $question['passage']['link']);
        $this->assertQuestionStatus($question, 'needs_review');
        $this->assertHasIssue($question, 'needs_review');

        $passage = $result['passages']['P1'];
        $this->assertFalse($passage['confirmed']);
        $this->assertSame('needs_review', $passage['status']);
    }

    public function test_question_outside_the_declared_range_is_not_bound(): void
    {
        $path = $this->buildDocx([
            'PASSAGE 1: Read the passage and answer Questions 1–2.',
            'Water freezes at zero degrees Celsius at sea level.',
            '1. At what temperature does water freeze?',
            'A. Zero degrees Celsius',
            'B. One hundred degrees Celsius',
            'Correct Answer: A',
            '2. According to the passage, where does this happen?',
            'A. At sea level',
            'B. In space',
            'Correct Answer: A',
            '3. According to the passage, which statement is correct?',
            'A. Water boils at zero degrees.',
            'B. Water freezes at zero degrees.',
            'Correct Answer: B',
        ]);

        $result = $this->service->extract($path);

        $this->assertSame('P1', $result['questions'][0]['passage']['key']);
        $this->assertSame('P1', $result['questions'][1]['passage']['key']);
        $this->assertNull($result['questions'][2]['passage']);
        $this->assertHasIssue($result['questions'][2], 'unresolved_relationship');
        $this->assertQuestionStatus($result['questions'][2], 'unresolved_relationship');
    }

    public function test_broken_image_relationship_is_flagged_not_silently_dropped(): void
    {
        $path = $this->buildDocx([
            '1. Identify the device shown in the diagram.',
            ['image' => $this->pngFile('f59e0b')],
            'A. Router',
            'B. Switch',
            'Correct Answer: A',
        ]);

        $entry = $this->findPackageEntry($path, 'word/media/');
        $this->assertNotNull($entry, 'The fixture should contain an embedded image.');
        $this->removePackageEntry($path, $entry);

        $result = $this->service->extract($path);
        $question = $result['questions'][0];

        $this->assertCount(1, $question['images']);
        $this->assertFalse($question['images'][0]['exists']);
        $this->assertQuestionStatus($question, 'missing_media');
        $this->assertHasIssue($question, 'missing_media');
        $this->assertNotEmpty($result['warnings']);
    }

    public function test_matching_question_in_a_two_column_table(): void
    {
        $path = $this->buildDocx([
            '1. Match each protocol with its default port.',
            ['table' => [
                ['Column A', 'Column B'],
                ['1. HTTP', 'A. Port 443'],
                ['2. HTTPS', 'B. Port 80'],
                ['3. FTP', 'C. Port 21'],
            ]],
            'Correct Matches: 1 - B, 2 - A, 3 - C',
        ]);

        $question = $this->service->extract($path)['questions'][0];

        $this->assertSame('matching', $question['question_type']);
        $this->assertQuestionStatus($question, 'valid');
        $this->assertSame(['HTTP', 'HTTPS', 'FTP'], $question['matching_data']['column_a']);
        $this->assertCount(3, $question['matching_data']['column_b']);
        $this->assertSame(
            [
                ['left' => 1, 'right' => 'B'],
                ['left' => 2, 'right' => 'A'],
                ['left' => 3, 'right' => 'C'],
            ],
            $question['matching_data']['pairs'],
        );
    }

    public function test_matching_question_allows_more_column_b_items_than_column_a(): void
    {
        $path = $this->buildDocx([
            '1. Match the device with its purpose.',
            'Column A:',
            '1. Router',
            '2. Switch',
            'Column B:',
            'A. Forwards packets between networks.',
            'B. Connects devices inside one network.',
            'C. Stores web pages.',
            'Correct Answers:',
            '1 - A',
            '2 - B',
        ]);

        $question = $this->service->extract($path)['questions'][0];

        $this->assertCount(2, $question['matching_data']['column_a']);
        $this->assertCount(3, $question['matching_data']['column_b']);
        $this->assertQuestionStatus($question, 'valid');
    }
}
