<?php

namespace App\Services\DocxImport;

/**
 * Entry point for DOCX question extraction.
 *
 * Reads the package, resolves media, and returns the structured question set
 * with its passages, sections, images and validation status. Nothing is
 * written to the database here: the reviewed, approved result is what later
 * steps import, so a document can be inspected repeatedly without side
 * effects.
 */
class DocxExtractionService
{
    public function __construct(
        private readonly DocxDocumentReader $reader,
        private readonly QuestionSetExtractor $extractor,
    ) {
    }

    /**
     * @param  string  $path  absolute path to a .docx file
     * @param  string|null  $mediaDirectory  directory that receives extracted images
     * @return array<string, mixed>
     *
     * @throws InvalidDocxException when the package is not a readable DOCX
     */
    public function extract(string $path, ?string $mediaDirectory = null): array
    {
        $warnings = [];
        $document = $this->reader->read($path, $mediaDirectory, $warnings);
        $result = $this->extractor->extract($document->blocks, $document->media, $document->warnings);

        $extractedMedia = array_filter(
            $document->media,
            fn (array $media) => ($media['exists'] ?? false) && ($media['path'] ?? null) !== null,
        );

        $result['document'] = [
            'filename' => basename($path),
            'bytes' => is_file($path) ? (filesize($path) ?: 0) : 0,
            'blocks' => count($document->blocks),
            'media_in_package' => count($document->media),
            'media_extracted' => count($extractedMedia),
            'media_directory' => $mediaDirectory,
        ];

        $result['warnings'] = array_values(array_unique(array_merge(
            $result['warnings'],
            $warnings,
        )));

        return $result;
    }
}
