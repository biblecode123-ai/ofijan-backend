<?php

namespace Tests\Unit\DocxImport;

use App\Services\DocxImport\DocxExtractionService;
use App\Services\DocxImport\DocxTemplateBuilder;
use PhpOffice\PhpWord\IOFactory;
use Tests\TestCase;
use Tests\Unit\DocxImport\Support\BuildsDocxDocuments;

/**
 * The downloadable template must be readable by the engine that ships with it.
 * This builds the real template, saves it as a .docx, and extracts it again:
 * every documented question type has to survive the round trip with its answer.
 */
class OfficialTemplateBuilderTest extends TestCase
{
    use BuildsDocxDocuments;

    private array $generated = [];

    protected function tearDown(): void
    {
        foreach ($this->generated as $path) {
            @unlink($path);
        }
        $this->cleanupDocxFixtures();
        parent::tearDown();
    }

    public function test_the_official_template_round_trips_through_the_engine(): void
    {
        $path = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'ofijan-template-' . uniqid() . '.docx';
        IOFactory::createWriter((new DocxTemplateBuilder())->build(), 'Word2007')->save($path);
        $this->generated[] = $path;

        $result = app(DocxExtractionService::class)->extract($path);

        // Five numbered examples plus the two questions under the passage example.
        $this->assertSame(7, $result['summary']['total_questions']);

        $questions = $result['questions'];
        $this->assertSame(
            ['multiple_choice', 'true_false', 'matching', 'blank', 'essay', 'multiple_choice', 'blank'],
            array_column($questions, 'question_type'),
        );

        $this->assertSame('A', $questions[0]['answer']);
        $this->assertCount(4, $questions[0]['options']);
        $this->assertSame(2, (int) $questions[0]['points']);
        $this->assertSame('easy', $questions[0]['difficulty']);

        $this->assertSame('True', $questions[1]['answer']);
        $this->assertSame('matching', $questions[2]['question_type']);
        $this->assertCount(3, $questions[2]['matching_data']['column_a']);
        $this->assertCount(3, $questions[2]['matching_data']['column_b']);
        $this->assertSame('Operating System', $questions[3]['answer']);
        $this->assertSame(10, (int) $questions[4]['points']);

        // The passage example shares one passage between questions 6 and 7.
        $passageKeys = array_values(array_filter(array_column($questions, 'passage_key')));
        $this->assertCount(2, $passageKeys);
        $this->assertSame($passageKeys[0], $passageKeys[1]);
        $this->assertSame(1, $result['summary']['passages']);
        $this->assertSame('A', $questions[5]['answer']);
        $this->assertSame('memory and files', $questions[6]['answer']);

        // Every question is valid: the template must not produce review warnings
        // beyond the two questions it deliberately leaves without points.
        $this->assertSame(0, $result['summary']['missing_answers']);
        $this->assertSame(0, $result['summary']['invalid_structures']);
    }
}
