<?php

namespace App\Services\DocxImport;

/**
 * Ordered, structure-preserving view of a DOCX document body.
 *
 * Blocks are the paragraphs and tables of the document in reading order.
 * Images are never flattened away: each block lists the images it contains,
 * resolved through the package relationships (r:embed) to a media entry, so
 * callers can associate an image with the exact question or passage it
 * belongs to instead of guessing by filename or proximity.
 */
class DocxDocument
{
    public function __construct(
        /** @var array<int, array<string, mixed>> */
        public array $blocks,
        /** @var array<string, array<string, mixed>> keyed by relationship id */
        public array $media,
        /** @var array<int, array<string, mixed>> */
        public array $warnings = [],
        public string $sourcePath = '',
    ) {
    }

    /**
     * Paragraph blocks only (tables excluded).
     *
     * @return array<int, array<string, mixed>>
     */
    public function paragraphBlocks(): array
    {
        return array_values(array_filter($this->blocks, fn ($b) => $b['type'] === 'paragraph'));
    }

    /**
     * All images in document order, with their owning block index.
     *
     * @return array<int, array<string, mixed>>
     */
    public function images(): array
    {
        $images = [];
        foreach ($this->blocks as $index => $block) {
            foreach ($block['images'] ?? [] as $image) {
                $image['block_index'] = $index;
                $images[] = $image;
            }
        }

        return $images;
    }

    public function mediaFor(?string $relationshipId): ?array
    {
        if ($relationshipId === null) {
            return null;
        }

        return $this->media[$relationshipId] ?? null;
    }
}
