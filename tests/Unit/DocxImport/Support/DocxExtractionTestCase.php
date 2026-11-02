<?php

namespace Tests\Unit\DocxImport\Support;

use App\Services\DocxImport\DocxDocumentReader;
use App\Services\DocxImport\DocxExtractionService;
use App\Services\DocxImport\QuestionSetExtractor;
use PHPUnit\Framework\TestCase;

/**
 * The extraction engine is framework-free, so these tests run without
 * booting Laravel or touching a database.
 */
abstract class DocxExtractionTestCase extends TestCase
{
    use BuildsDocxDocuments;

    protected DocxExtractionService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new DocxExtractionService(
            new DocxDocumentReader(),
            new QuestionSetExtractor(),
        );
    }

    protected function tearDown(): void
    {
        $this->cleanupDocxFixtures();
        parent::tearDown();
    }

    /**
     * @param  array<string, mixed>  $question
     */
    protected function assertQuestionStatus(array $question, string $status): void
    {
        $this->assertSame(
            $status,
            $question['status'],
            sprintf(
                '%s had status "%s": %s',
                $question['reference'] ?? ('#' . $question['position']),
                $question['status'],
                json_encode($question['issues'], JSON_UNESCAPED_SLASHES),
            ),
        );
    }

    /**
     * @param  array<string, mixed>  $question
     */
    protected function assertHasIssue(array $question, string $code): void
    {
        $codes = array_column($question['issues'], 'code');
        $this->assertContains(
            $code,
            $codes,
            'Expected issue "' . $code . '", got: ' . json_encode($question['issues'], JSON_UNESCAPED_SLASHES),
        );
    }
}
