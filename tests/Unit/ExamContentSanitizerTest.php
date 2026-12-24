<?php

namespace Tests\Unit;

use App\Services\Exam\ExamContentSanitizer;
use Tests\TestCase;

class ExamContentSanitizerTest extends TestCase
{
    public function test_it_keeps_safe_image_sources_and_dimensions(): void
    {
        if (! class_exists(\DOMDocument::class)) {
            $this->markTestSkipped('DOM extension is required to preserve safe rich HTML.');
        }

        $html = '<figure><img src="/storage/questions/chart.png" alt="Chart" width="640" height="320"></figure>';
        $clean = ExamContentSanitizer::clean($html);

        $this->assertStringContainsString('src="/storage/questions/chart.png"', $clean);
        $this->assertStringContainsString('alt="Chart"', $clean);
        $this->assertStringContainsString('width="640"', $clean);
        $this->assertStringContainsString('height="320"', $clean);
    }

    public function test_it_removes_event_handlers_and_unsafe_image_urls(): void
    {
        if (! class_exists(\DOMDocument::class)) {
            $this->markTestSkipped('DOM extension is required to preserve safe rich HTML.');
        }

        $html = '<img src="javascript:alert(1)" onerror="alert(2)" alt="bad"><p onclick="alert(3)">Safe text</p>';
        $clean = ExamContentSanitizer::clean($html);

        $this->assertStringNotContainsString('javascript:', $clean);
        $this->assertStringNotContainsString('onerror', $clean);
        $this->assertStringNotContainsString('onclick', $clean);
        $this->assertStringContainsString('Safe text', $clean);
    }

    public function test_it_removes_script_blocks_but_keeps_safe_tables(): void
    {
        if (! class_exists(\DOMDocument::class)) {
            $this->markTestSkipped('DOM extension is required to preserve safe rich HTML.');
        }

        $html = '<script>alert(1)</script><table><tr><th>Year</th><td>2026</td></tr></table>';
        $clean = ExamContentSanitizer::clean($html);

        $this->assertStringNotContainsString('alert(1)', $clean);
        $this->assertStringContainsString('<table', $clean);
        $this->assertStringContainsString('2026', $clean);
    }

    public function test_it_preserves_plain_text_comparison_and_latex(): void
    {
        $text = 'If x < 5, solve $x^2 = 25$.';
        $this->assertSame($text, ExamContentSanitizer::clean($text));
    }
}
