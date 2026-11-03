<?php

namespace Tests\Unit\Services;

use App\Services\Question\DuplicateQuestionDetectionService;
use Tests\TestCase;

class DuplicateQuestionDetectionServiceTest extends TestCase
{
    /** @test */
    public function it_normalizes_markup_case_punctuation_and_whitespace(): void
    {
        $service = new DuplicateQuestionDetectionService();

        $this->assertSame(
            'what is photosynthesis',
            $service->normalizeText('  <p>What&nbsp;IS photosynthesis?</p>  ')
        );
    }

    /** @test */
    public function it_preserves_unicode_letters_when_normalizing(): void
    {
        $service = new DuplicateQuestionDetectionService();

        $this->assertSame(
            'ሰላም ዓለም',
            $service->normalizeText('<p>ሰላም፣ ዓለም!</p>')
        );
    }
}
