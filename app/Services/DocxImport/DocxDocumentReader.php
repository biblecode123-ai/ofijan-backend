<?php

namespace App\Services\DocxImport;

use DOMDocument;
use DOMElement;
use DOMXPath;
use ZipArchive;

/**
 * Reads a DOCX package into ordered blocks without losing structure.
 *
 * The reader works on the package itself (word/document.xml plus its
 * relationships) rather than on a text dump, because:
 *
 *  - images must be resolved through the package relationships (r:embed ->
 *    word/_rels/document.xml.rels -> word/media/...) to know exactly which
 *    picture belongs to which paragraph, and
 *  - tables and question/option ordering carry meaning that a flattened
 *    string would destroy.
 *
 * Only the DOCX package is trusted: targets that escape the archive, huge
 * files, external media and non-DOCX payloads are rejected.
 */
class DocxDocumentReader
{
    public const MAX_BYTES = 20 * 1024 * 1024;

    private const NS = [
        'w' => 'http://schemas.openxmlformats.org/wordprocessingml/2006/main',
        'r' => 'http://schemas.openxmlformats.org/officeDocument/2006/relationships',
        'a' => 'http://schemas.openxmlformats.org/drawingml/2006/main',
        'wp' => 'http://schemas.openxmlformats.org/drawingml/2006/wordprocessingDrawing',
        'v' => 'urn:schemas-microsoft-com:vml',
        'mc' => 'http://schemas.openxmlformats.org/markup-compatibility/2006',
    ];

    /**
     * @param  string|null  $mediaDirectory  when given, image bytes are written here
     * @param  array<int, string>|null  $warnings  collector, by reference, for the caller's result
     */
    public function read(string $path, ?string $mediaDirectory = null, ?array &$warnings = null): DocxDocument
    {
        $warnings ??= [];

        if (!is_file($path)) {
            throw InvalidDocxException::notAFile($path);
        }

        if (strtolower(pathinfo($path, PATHINFO_EXTENSION)) !== 'docx') {
            throw InvalidDocxException::wrongExtension(basename($path));
        }

        $size = filesize($path) ?: 0;
        if ($size > self::MAX_BYTES) {
            throw InvalidDocxException::tooLarge($size, self::MAX_BYTES);
        }

        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw InvalidDocxException::notAPackage();
        }

        try {
            $documentXml = $zip->getFromName('word/document.xml');
            if ($documentXml === false) {
                throw InvalidDocxException::missingDocumentPart();
            }

            $rels = $this->readRelationships($zip, $warnings);
            $contentTypes = $this->readContentTypes($zip);

            $dom = new DOMDocument();
            $previous = libxml_use_internal_errors(true);
            $loaded = $dom->loadXML($documentXml, LIBXML_NONET | LIBXML_COMPACT);
            libxml_clear_errors();
            libxml_use_internal_errors($previous);

            if (!$loaded || !$dom->documentElement) {
                throw InvalidDocxException::unreadableDocumentPart();
            }

            $xpath = new DOMXPath($dom);
            foreach (self::NS as $prefix => $uri) {
                $xpath->registerNamespace($prefix, $uri);
            }

            $body = $xpath->query('//w:body')->item(0);
            if (!$body instanceof DOMElement) {
                throw InvalidDocxException::unreadableDocumentPart();
            }

            $media = $this->collectMedia($zip, $rels, $contentTypes, $mediaDirectory, $warnings);
            $blocks = $this->readContainer($body, $xpath, $warnings);

            return new DocxDocument($blocks, $media, $warnings, $path);
        } finally {
            $zip->close();
        }
    }

    /**
     * Resolve word/_rels/document.xml.rels into id => target info.
     *
     * @return array<string, array{target: string, type: string, external: bool}>
     */
    private function readRelationships(ZipArchive $zip, array &$warnings): array
    {
        $relationships = [];
        $xml = $zip->getFromName('word/_rels/document.xml.rels');
        if ($xml === false) {
            return $relationships;
        }

        $dom = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $loaded = $dom->loadXML($xml, LIBXML_NONET | LIBXML_COMPACT);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        if (!$loaded) {
            $warnings[] = 'The document relationships could not be read; embedded images were skipped.';

            return $relationships;
        }

        foreach ($dom->getElementsByTagName('Relationship') as $relationship) {
            /** @var DOMElement $relationship */
            $id = $relationship->getAttribute('Id');
            if ($id === '') {
                continue;
            }

            $relationships[$id] = [
                'target' => $relationship->getAttribute('Target'),
                'type' => $relationship->getAttribute('Type'),
                'external' => strtolower($relationship->getAttribute('TargetMode')) === 'external',
            ];
        }

        return $relationships;
    }

    /**
     * @return array<string, string> extension => content type, e.g. png => image/png
     */
    private function readContentTypes(ZipArchive $zip): array
    {
        $map = [];
        $xml = $zip->getFromName('[Content_Types].xml');
        if ($xml === false) {
            return $map;
        }

        $dom = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $loaded = $dom->loadXML($xml, LIBXML_NONET | LIBXML_COMPACT);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        if (!$loaded) {
            return $map;
        }

        foreach ($dom->getElementsByTagName('Default') as $default) {
            /** @var DOMElement $default */
            $extension = strtolower($default->getAttribute('Extension'));
            $type = $default->getAttribute('ContentType');
            if ($extension !== '' && $type !== '') {
                $map[$extension] = $type;
            }
        }

        return $map;
    }

    /**
     * Read every image relationship from the package.
     *
     * @param  array<string, array{target: string, type: string, external: bool}>  $rels
     * @param  array<string, string>  $contentTypes
     * @return array<string, array<string, mixed>>
     */
    private function collectMedia(
        ZipArchive $zip,
        array $rels,
        array $contentTypes,
        ?string $mediaDirectory,
        array &$warnings,
    ): array {
        $media = [];

        foreach ($rels as $id => $rel) {
            if (!str_contains($rel['type'], '/image')) {
                continue;
            }

            if ($rel['external']) {
                $warnings[] = "An image is linked from an external address ({$id}); it was not imported.";
                $media[$id] = [
                    'relationship_id' => $id,
                    'entry' => null,
                    'filename' => basename(parse_url($rel['target'], PHP_URL_PATH) ?: $rel['target']),
                    'exists' => false,
                    'external' => true,
                    'content_type' => null,
                    'size' => 0,
                    'sha256' => null,
                    'path' => null,
                ];
                continue;
            }

            $entry = $this->normalisePartPath('word', $rel['target']);
            $contents = $entry !== null ? $zip->getFromName($entry) : false;
            $extension = strtolower(pathinfo($entry ?? $rel['target'], PATHINFO_EXTENSION));
            $missing = $contents === false;

            if ($missing) {
                $warnings[] = "An image reference ({$id}) points at a missing media file.";
            }

            $record = [
                'relationship_id' => $id,
                'entry' => $entry,
                'filename' => basename($entry ?? $rel['target']),
                'exists' => !$missing,
                'external' => false,
                'content_type' => $contentTypes[$extension] ?? null,
                'size' => $missing ? 0 : strlen($contents),
                'sha256' => $missing ? null : hash('sha256', $contents),
                'path' => null,
            ];

            if (!$missing && $mediaDirectory !== null) {
                $record['path'] = $this->writeMedia($mediaDirectory, $id, $record['filename'], $contents);
            }

            $media[$id] = $record;
        }

        return $media;
    }

    private function writeMedia(string $directory, string $relationshipId, string $filename, string $contents): ?string
    {
        if (!is_dir($directory) && !@mkdir($directory, 0775, true) && !is_dir($directory)) {
            return null;
        }

        $safe = preg_replace('/[^A-Za-z0-9._-]/', '-', $filename) ?: 'image';
        $target = rtrim($directory, '/\\') . DIRECTORY_SEPARATOR . $relationshipId . '-' . $safe;

        return @file_put_contents($target, $contents) === false ? null : $target;
    }

    /**
     * Resolve a relationship target to a package-internal path, refusing any
     * target that would escape the archive (path traversal).
     */
    private function normalisePartPath(string $baseDir, string $target): ?string
    {
        $target = str_replace('\\', '/', trim($target));
        if ($target === '' || preg_match('#^[a-z][a-z0-9+.-]*:#i', $target)) {
            return null;
        }

        $target = ltrim($target, '/');
        $parts = [];
        foreach (explode('/', $target) as $segment) {
            if ($segment === '' || $segment === '.') {
                continue;
            }
            if ($segment === '..') {
                throw InvalidDocxException::unsafeRelationship($target);
            }
            $parts[] = $segment;
        }

        if ($parts === []) {
            return null;
        }

        if (in_array($parts[0], ['word', 'docProps', 'customXml'], true)) {
            return implode('/', $parts);
        }

        return implode('/', array_merge(explode('/', $baseDir), $parts));
    }

    /**
     * Walk a container's children (body, table cell, sdt content) in order.
     *
     * @return array<int, array<string, mixed>>
     */
    private function readContainer(DOMElement $container, DOMXPath $xpath, array &$warnings): array
    {
        $blocks = [];

        foreach ($container->childNodes as $node) {
            if (!$node instanceof DOMElement) {
                continue;
            }

            switch ($node->localName) {
                case 'p':
                    $paragraph = $this->readParagraph($node, $xpath, $warnings);
                    if ($paragraph !== null) {
                        $blocks[] = $paragraph;
                    }
                    break;

                case 'tbl':
                    $blocks[] = $this->readTable($node, $xpath, $warnings);
                    break;

                case 'sdt':
                    $content = $xpath->query('./w:sdtContent', $node)->item(0);
                    if ($content instanceof DOMElement) {
                        foreach ($this->readContainer($content, $xpath, $warnings) as $nested) {
                            $blocks[] = $nested;
                        }
                    }
                    break;

                case 'altChunk':
                    $warnings[] = 'The document contains an embedded alternative-format chunk that was skipped.';
                    break;
            }
        }

        return $blocks;
    }

    /**
     * @return array<string, mixed>|null null for a paragraph that carries nothing
     */
    private function readParagraph(DOMElement $paragraph, DOMXPath $xpath, array &$warnings): ?array
    {
        $images = [];
        $text = '';
        $boldRuns = 0;
        $textRuns = 0;

        foreach ($xpath->query('.//w:r', $paragraph) as $run) {
            /** @var DOMElement $run */
            $runText = '';
            $runBold = (bool) $xpath->query('./w:rPr/w:b', $run)->length;

            foreach ($run->childNodes as $child) {
                if (!$child instanceof DOMElement) {
                    continue;
                }

                switch ($child->localName) {
                    case 't':
                        $runText .= $child->textContent;
                        break;
                    case 'tab':
                        $runText .= "\t";
                        break;
                    case 'br':
                    case 'cr':
                        $runText .= "\n";
                        break;
                    case 'noBreakHyphen':
                        $runText .= '-';
                        break;
                    case 'drawing':
                    case 'pict':
                        foreach ($this->readDrawingImages($child, $xpath) as $image) {
                            $images[] = $image;
                        }
                        break;
                    case 'object':
                        $warnings[] = 'The document contains an embedded object (for example an equation or chart); it was not extracted.';
                        break;
                }
            }

            if (trim($runText) !== '') {
                $textRuns++;
                if ($runBold) {
                    $boldRuns++;
                }
            }

            $text .= $runText;
        }

        $text = trim(str_replace("\u{00A0}", ' ', $text));

        if ($text === '' && $images === []) {
            return null;
        }

        $style = $this->attribute($xpath, './w:pPr/w:pStyle', 'w:val', $paragraph);
        $listLevel = $this->attribute($xpath, './w:pPr/w:numPr/w:ilvl', 'w:val', $paragraph);

        return [
            'type' => 'paragraph',
            'text' => $text,
            'style' => $style,
            'heading_level' => $this->headingLevel($style),
            'is_bold' => $textRuns > 0 && $boldRuns === $textRuns,
            'list_level' => $listLevel === null ? null : (int) $listLevel,
            'images' => $images,
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function readDrawingImages(DOMElement $container, DOMXPath $xpath): array
    {
        $images = [];

        foreach ($xpath->query('.//a:blip', $container) as $blip) {
            /** @var DOMElement $blip */
            $relationshipId = $blip->getAttributeNS(self::NS['r'], 'embed')
                ?: $blip->getAttribute('r:embed');
            if ($relationshipId === '') {
                continue;
            }
            $images[] = $this->imageRecord($relationshipId, $blip, $xpath);
        }

        foreach ($xpath->query('.//v:imagedata', $container) as $imageData) {
            /** @var DOMElement $imageData */
            $relationshipId = $imageData->getAttributeNS(self::NS['r'], 'id')
                ?: $imageData->getAttribute('r:id');
            if ($relationshipId === '') {
                continue;
            }
            $images[] = $this->imageRecord($relationshipId, $imageData, $xpath);
        }

        return $images;
    }

    /**
     * @return array<string, mixed>
     */
    private function imageRecord(string $relationshipId, DOMElement $node, DOMXPath $xpath): array
    {
        $docPr = $xpath->query(
            'ancestor::wp:inline[1]/wp:docPr | ancestor::wp:anchor[1]/wp:docPr',
            $node,
        )->item(0);

        return [
            'relationship_id' => $relationshipId,
            'alt' => $docPr instanceof DOMElement ? $this->cleanMetadata($docPr->getAttribute('descr')) : null,
            'title' => $docPr instanceof DOMElement ? $this->cleanMetadata($docPr->getAttribute('title')) : null,
            'name' => $docPr instanceof DOMElement ? $this->cleanMetadata($docPr->getAttribute('name')) : null,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function readTable(DOMElement $table, DOMXPath $xpath, array &$warnings): array
    {
        $rows = [];
        $images = [];

        foreach ($xpath->query('./w:tr', $table) as $row) {
            /** @var DOMElement $row */
            $cells = [];
            foreach ($xpath->query('./w:tc', $row) as $cell) {
                /** @var DOMElement $cell */
                $blocks = $this->readContainer($cell, $xpath, $warnings);
                $cellImages = [];
                foreach ($blocks as $block) {
                    foreach ($block['images'] ?? [] as $image) {
                        $cellImages[] = $image;
                        $images[] = $image;
                    }
                }

                $cells[] = [
                    'text' => trim(implode(' ', array_filter(
                        array_map(fn ($b) => $b['type'] === 'paragraph' ? $b['text'] : '', $blocks),
                    ))),
                    'blocks' => $blocks,
                    'grid_span' => (int) ($this->attribute($xpath, './w:tcPr/w:gridSpan', 'w:val', $cell) ?? 1),
                    'images' => $cellImages,
                ];
            }
            $rows[] = ['cells' => $cells];
        }

        return ['type' => 'table', 'rows' => $rows, 'images' => $images];
    }

    private function attribute(DOMXPath $xpath, string $path, string $attribute, DOMElement $context): ?string
    {
        $node = $xpath->query($path, $context)->item(0);
        if (!$node instanceof DOMElement) {
            return null;
        }

        $local = str_contains($attribute, ':') ? explode(':', $attribute, 2)[1] : $attribute;

        $value = $node->getAttributeNS(self::NS['w'], $local);
        if ($value === '') {
            $value = $node->getAttribute('w:' . $local);
        }

        return $value === '' ? null : $value;
    }

    private function headingLevel(?string $style): ?int
    {
        if ($style === null) {
            return null;
        }

        if (preg_match('/^heading\s*(\d)$/i', str_replace(['-', '_'], ' ', $style), $matches)) {
            return (int) $matches[1];
        }

        if (preg_match('/^title$/i', $style)) {
            return 1;
        }

        return null;
    }

    private function cleanMetadata(string $value): ?string
    {
        $value = trim(preg_replace('/\s+/u', ' ', $value) ?? '');

        return $value === '' ? null : $value;
    }
}
