<?php

namespace Tests\Unit\Exam;

use App\Services\Exam\ExamContentSanitizer;
use PHPUnit\Framework\TestCase;

class ExamContentSanitizerTest extends TestCase
{
    public function test_safe_image_sources_survive_sanitization(): void
    {
        if (! class_exists(\DOMDocument::class)) {
            $this->markTestSkipped('The DOM extension is required to preserve rich HTML safely.');
        }

        $html = '<p>Read the diagram.</p><img src="https://cdn.example.test/diagram.png" alt="Diagram" width="640" onerror="alert(1)">';

        $clean = ExamContentSanitizer::clean($html);

        $this->assertStringContainsString('src="https://cdn.example.test/diagram.png"', $clean);
        $this->assertStringContainsString('alt="Diagram"', $clean);
        $this->assertStringNotContainsString('onerror', strtolower($clean));
    }

    public function test_dangerous_image_urls_are_removed(): void
    {
        if (! class_exists(\DOMDocument::class)) {
            $this->markTestSkipped('The DOM extension is required for this parser-path assertion.');
        }

        $clean = ExamContentSanitizer::clean('<img src="javascript:alert(1)" alt="unsafe" onerror="alert(2)">');

        $this->assertStringNotContainsString('javascript:', strtolower($clean));
        $this->assertStringNotContainsString('onerror', strtolower($clean));
        $this->assertStringNotContainsString('src=', strtolower($clean));
    }

    public function test_safe_table_markup_survives_sanitization(): void
    {
        if (! class_exists(\DOMDocument::class)) {
            $this->markTestSkipped('The DOM extension is required to preserve rich tables safely.');
        }

        $clean = ExamContentSanitizer::clean('<table><tr><th>Year</th><td>2026</td></tr></table>');

        $this->assertStringContainsString('<table', $clean);
        $this->assertStringContainsString('2026', $clean);
    }

    public function test_plain_text_and_math_comparison_symbols_are_preserved(): void
    {
        $content = 'If x < y, then y > x.';

        $this->assertSame($content, ExamContentSanitizer::clean($content));
    }

    public function test_event_attributes_do_not_survive_on_allowed_tags(): void
    {
        if (! class_exists(\DOMDocument::class)) {
            $this->markTestSkipped('The DOM extension is required for this parser-path assertion.');
        }

        $clean = ExamContentSanitizer::clean('<p onclick="alert(1)">Safe text</p>');

        $this->assertStringContainsString('Safe text', $clean);
        $this->assertStringNotContainsString('onclick', strtolower($clean));
    }
}
