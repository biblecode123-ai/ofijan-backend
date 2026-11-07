<?php

namespace Tests\Unit;

use App\Http\Controllers\Api\V1\Media\StudyMaterialController;
use PHPUnit\Framework\TestCase;

class StudyMaterialLessonTest extends TestCase
{
    protected StudyMaterialController $controller;

    protected function setUp(): void
    {
        $this->controller = new StudyMaterialController();
    }

    public function test_sanitize_lesson_html_preserves_educational_tags(): void
    {
        $rawHtml = '
            <h2>Introduction to Databases</h2>
            <p>A database is a structured collection of data.</p>
            <div class="callout-block callout-definition border-l-4 border-indigo-500 bg-indigo-50/70 p-4 rounded-r-xl">
                <span class="badge">Definition</span>
                <div>DBMS stands for Database Management System.</div>
            </div>
            <figure class="my-6 text-center">
                <img src="/storage/study_materials/media/db-arch.png" alt="Architecture" class="rounded-xl shadow-sm" />
                <figcaption>Figure 1: Database Architecture</figcaption>
            </figure>
            <div class="table-container">
                <table>
                    <thead>
                        <tr><th>Database</th><th>Type</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>MySQL</td><td>Relational</td></tr>
                        <tr><td>MongoDB</td><td>NoSQL</td></tr>
                    </tbody>
                </table>
            </div>
            <pre><code class="language-sql">SELECT * FROM students;</code></pre>
        ';

        $clean = $this->controller->sanitizeLessonHtml($rawHtml);

        $this->assertStringContainsString('<h2>Introduction to Databases</h2>', $clean);
        $this->assertStringContainsString('<p>A database is a structured collection of data.</p>', $clean);
        $this->assertStringContainsString('DBMS stands for Database Management System.', $clean);
        $this->assertStringContainsString('<img', $clean);
        $this->assertStringContainsString('src="/storage/study_materials/media/db-arch.png"', $clean);
        $this->assertStringContainsString('Figure 1: Database Architecture', $clean);
        $this->assertStringContainsString('<table>', $clean);
        $this->assertStringContainsString('MySQL', $clean);
        $this->assertStringContainsString('SELECT * FROM students;', $clean);
    }

    public function test_sanitize_lesson_html_blocks_malicious_xss_and_scripts(): void
    {
        $malicious = '
            <p>Normal text</p>
            <script>alert("XSS")</script>
            <img src="javascript:alert(1)" onerror="alert(2)" />
            <a href="javascript:evil()">Click me</a>
            <iframe src="https://evil.com"></iframe>
        ';

        $clean = $this->controller->sanitizeLessonHtml($malicious);

        $this->assertStringNotContainsString('<script>', $clean);
        $this->assertStringNotContainsString('alert("XSS")', $clean);
        $this->assertStringNotContainsString('onerror', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
        $this->assertStringNotContainsString('<iframe>', $clean);
        $this->assertStringContainsString('Normal text', $clean);
    }

    public function test_sanitize_lesson_blocks_validates_and_sanitizes_structure(): void
    {
        $payload = [
            'schema_version' => '1.0',
            'blocks' => [
                [
                    'id' => 'b1',
                    'type' => 'heading',
                    'level' => 2,
                    'content' => 'What is a Database?<script>evil()</script>',
                ],
                [
                    'id' => 'b2',
                    'type' => 'callout',
                    'variant' => 'important',
                    'title' => 'Important Notice',
                    'content' => '<p>Primary keys must be unique.<script>alert(1)</script></p>',
                ],
                [
                    'id' => 'b3',
                    'type' => 'table',
                    'headers' => ['DBMS', 'Model'],
                    'rows' => [
                        ['PostgreSQL', 'Relational'],
                        ['Redis', 'Key-Value'],
                    ],
                ],
                [
                    'id' => 'b4',
                    'type' => 'code',
                    'language' => 'SQL',
                    'code' => 'SELECT COUNT(*) FROM users;',
                ],
                [
                    'id' => 'b5',
                    'type' => 'chart',
                    'chart_type' => 'bar',
                    'title' => 'Student Growth',
                    'data' => [
                        ['label' => 'Year 1', 'value' => 120],
                        ['label' => 'Year 2', 'value' => '250'],
                    ],
                ],
                [
                    'id' => 'b6',
                    'type' => 'image',
                    'url' => 'javascript:alert(1)',
                    'alt' => 'Bad image',
                ],
                [
                    'id' => 'b7',
                    'type' => 'image',
                    'url' => 'https://images.unsplash.com/photo-1544383835-bda2bc66a55d',
                    'alt' => 'Database Servers',
                    'caption' => 'Modern Data Center',
                ],
            ],
        ];

        $sanitized = $this->controller->sanitizeLessonBlocks($payload);

        $this->assertEquals('1.0', $sanitized['schema_version']);
        $this->assertCount(7, $sanitized['blocks']);

        // b1: script stripped
        $this->assertEquals('What is a Database?', $sanitized['blocks'][0]['content']);

        // b2: callout sanitized
        $this->assertEquals('important', $sanitized['blocks'][1]['variant']);
        $this->assertStringNotContainsString('<script>', $sanitized['blocks'][1]['content']);

        // b3: table
        $this->assertEquals(['DBMS', 'Model'], $sanitized['blocks'][2]['headers']);
        $this->assertEquals('PostgreSQL', $sanitized['blocks'][2]['rows'][0][0]);

        // b4: code
        $this->assertEquals('sql', $sanitized['blocks'][3]['language']);
        $this->assertEquals('SELECT COUNT(*) FROM users;', $sanitized['blocks'][3]['code']);

        // b5: chart
        $this->assertEquals('bar', $sanitized['blocks'][4]['chart_type']);
        $this->assertEquals(250.0, $sanitized['blocks'][4]['data'][1]['value']);

        // b6: invalid javascript url stripped
        $this->assertEquals('', $sanitized['blocks'][5]['url']);

        // b7: safe image preserved
        $this->assertEquals('https://images.unsplash.com/photo-1544383835-bda2bc66a55d', $sanitized['blocks'][6]['url']);
    }

    public function test_compile_blocks_to_html_generates_educational_markup(): void
    {
        $payload = [
            'schema_version' => '1.0',
            'blocks' => [
                [
                    'id' => 'b1',
                    'type' => 'heading',
                    'level' => 2,
                    'content' => 'Introduction to DBMS',
                ],
                [
                    'id' => 'b2',
                    'type' => 'learning_objectives',
                    'title' => 'What You Will Learn',
                    'items' => [
                        'Understand Relational Databases',
                        'Write Basic SQL Queries',
                    ],
                ],
                [
                    'id' => 'b3',
                    'type' => 'callout',
                    'variant' => 'definition',
                    'title' => 'Definition',
                    'content' => 'A DBMS is software used to manage databases.',
                ],
                [
                    'id' => 'b4',
                    'type' => 'code',
                    'language' => 'sql',
                    'code' => 'SELECT name FROM students;',
                    'caption' => 'query.sql',
                ],
            ],
        ];

        $html = $this->controller->compileBlocksToHtml($payload);

        $this->assertStringContainsString('Introduction to DBMS', $html);
        $this->assertStringContainsString('id="introduction-to-dbms"', $html);
        $this->assertStringContainsString('What You Will Learn', $html);
        $this->assertStringContainsString('Understand Relational Databases', $html);
        $this->assertStringContainsString('callout-definition', $html);
        $this->assertStringContainsString('A DBMS is software used to manage databases.', $html);
        $this->assertStringContainsString('SELECT name FROM students;', $html);
        $this->assertStringContainsString('query.sql', $html);
    }
}
