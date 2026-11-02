<?php

namespace App\Services\DocxImport;

use RuntimeException;

/**
 * Thrown when an uploaded file is not a readable, well-formed DOCX package.
 *
 * Callers turn this into a 422 for teachers; the message is safe to display
 * (it never contains filesystem paths).
 */
class InvalidDocxException extends RuntimeException
{
    public static function notAFile(string $path): self
    {
        return new self('The uploaded document could not be read.');
    }

    public static function wrongExtension(string $name): self
    {
        return new self('Only .docx documents are supported.');
    }

    public static function tooLarge(int $bytes, int $limit): self
    {
        return new self(sprintf(
            'The document is %s MB; the maximum permitted size is %s MB.',
            number_format($bytes / 1048576, 1),
            number_format($limit / 1048576, 1),
        ));
    }

    public static function notAPackage(): self
    {
        return new self('The file is not a valid DOCX package (it could not be opened as a ZIP archive).');
    }

    public static function missingDocumentPart(): self
    {
        return new self('The DOCX package has no word/document.xml part, so it contains no readable content.');
    }

    public static function unreadableDocumentPart(): self
    {
        return new self('The DOCX document body could not be parsed.');
    }

    public static function unsafeRelationship(string $target): self
    {
        return new self('The document references a file outside the package, so it was rejected.');
    }
}
