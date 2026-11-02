<?php

namespace Tests\Unit\DocxImport;

use App\Services\DocxImport\InvalidDocxException;
use Tests\Unit\DocxImport\Support\DocxExtractionTestCase;
use ZipArchive;

/**
 * Invalid uploads must fail with a clear, safe message and never crash the
 * extraction pipeline or leak filesystem details.
 */
class InvalidDocumentsTest extends DocxExtractionTestCase
{
    public function test_a_text_file_renamed_to_docx_is_rejected(): void
    {
        $path = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'ofijan-fake-' . uniqid() . '.docx';
        file_put_contents($path, "This is not a Word document.\n");

        try {
            $this->expectException(InvalidDocxException::class);
            $this->service->extract($path);
        } finally {
            @unlink($path);
        }
    }

    public function test_a_non_docx_extension_is_rejected(): void
    {
        $path = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'ofijan-doc-' . uniqid() . '.doc';
        file_put_contents($path, 'fake');

        try {
            $this->expectException(InvalidDocxException::class);
            $this->expectExceptionMessage('Only .docx documents are supported.');
            $this->service->extract($path);
        } finally {
            @unlink($path);
        }
    }

    public function test_a_zip_without_a_document_part_is_rejected(): void
    {
        $path = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'ofijan-empty-' . uniqid() . '.docx';
        $zip = new ZipArchive();
        $zip->open($path, ZipArchive::CREATE);
        $zip->addFromString('word/styles.xml', '<w:styles xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"/>');
        $zip->close();

        try {
            $this->expectException(InvalidDocxException::class);
            $this->expectExceptionMessage('no word/document.xml part');
            $this->service->extract($path);
        } finally {
            @unlink($path);
        }
    }

    public function test_a_corrupted_package_is_rejected(): void
    {
        $path = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'ofijan-broken-' . uniqid() . '.docx';
        file_put_contents($path, "PK\x03\x04" . str_repeat("\x00", 200));

        try {
            $this->expectException(InvalidDocxException::class);
            $this->service->extract($path);
        } finally {
            @unlink($path);
        }
    }

    public function test_an_empty_document_yields_no_questions(): void
    {
        $result = $this->service->extract($this->buildDocx([]));

        $this->assertSame(0, $result['summary']['total_questions']);
        $this->assertSame([], $result['questions']);
        $this->assertSame([], $result['passages']);
        $this->assertSame([], $result['warnings']);
    }

    public function test_cover_page_text_is_kept_as_preamble_not_as_a_question(): void
    {
        $result = $this->service->extract($this->buildDocx([
            ['text' => 'OFIJAN NATIONAL EXAMINATION 2026', 'style' => 'Title'],
            'Duration: 2 hours',
            'Answer all questions in Section A.',
            'SECTION A: MULTIPLE CHOICE',
            '1. What is 2 + 2?',
            'A. 3',
            'B. 4',
            'Correct Answer: B',
            'Question Type: Multiple Choice',
        ]));

        $this->assertSame('OFIJAN NATIONAL EXAMINATION 2026', $result['document_title']);
        $this->assertSame(
            ['Duration: 2 hours', 'Answer all questions in Section A.'],
            $result['preamble'],
        );
        $this->assertSame(1, $result['summary']['total_questions']);
        $this->assertSame([], $result['warnings']);
    }
}
