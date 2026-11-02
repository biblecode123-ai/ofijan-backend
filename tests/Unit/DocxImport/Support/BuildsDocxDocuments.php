<?php

namespace Tests\Unit\DocxImport\Support;

use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;

/**
 * Builds real .docx fixtures with PHPWord so the extraction engine is tested
 * against genuine OOXML packages (relationships, media, tables), not against
 * hand-written XML stubs.
 */
trait BuildsDocxDocuments
{
    /** @var array<int, string> */
    private array $docxFixtures = [];

    /** @var array<int, string> */
    private array $docxMediaFiles = [];

    /**
     * @param  array<int, mixed>  $blocks  strings, ['text'=>..., 'style'=>..., 'bold'=>bool],
     *                                     ['table'=>rows], ['image'=>path, 'width'=>int],
     *                                     ['page_break'=>true]
     */
    protected function buildDocx(array $blocks): string
    {
        $phpWord = new PhpWord();
        $phpWord->addParagraphStyle('Heading1', ['size' => 16, 'bold' => true]);
        $phpWord->addParagraphStyle('Heading2', ['size' => 13, 'bold' => true]);
        $phpWord->addParagraphStyle('Title', ['size' => 20, 'bold' => true]);

        $section = $phpWord->addSection(['marginLeft' => 600, 'marginRight' => 600]);

        foreach ($blocks as $block) {
            $this->writeBlock($section, $block);
        }

        $path = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'ofijan-docx-' . uniqid() . '.docx';
        IOFactory::createWriter($phpWord, 'Word2007')->save($path);
        $this->docxFixtures[] = $path;

        return $path;
    }

    private function writeBlock($section, mixed $block): void
    {
        if (is_string($block)) {
            $section->addText($block);

            return;
        }

        if (isset($block['page_break'])) {
            $section->addTextBreak(1);

            return;
        }

        if (isset($block['table'])) {
            $rows = $block['table'];
            $table = $section->addTable(['borderSize' => 6, 'borderColor' => '999999']);
            foreach ($rows as $row) {
                $table->addRow();
                foreach ((array) $row as $cell) {
                    $table->addCell(3000)->addText((string) $cell);
                }
            }

            return;
        }

        if (isset($block['image'])) {
            $section->addImage($block['image'], [
                'width' => $block['width'] ?? 40,
                'height' => $block['height'] ?? 40,
                'alt' => $block['alt'] ?? null,
                'title' => $block['title'] ?? null,
            ]);

            return;
        }

        $text = (string) ($block['text'] ?? '');
        $style = $block['style'] ?? ($block['bold'] ?? false ? ['bold' => true] : null);
        $runStyle = [];

        if (!empty($block['font_bold'])) {
            $runStyle['bold'] = true;
        }

        $section->addText($text, $runStyle, $style);
    }

    /**
     * Create a small valid PNG for image fixtures.
     */
    protected function pngFile(string $hex = '3b82f6'): string
    {
        $path = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'ofijan-img-' . uniqid() . '.png';
        $image = imagecreatetruecolor(8, 8);
        [$r, $g, $b] = array_map('hexdec', str_split($hex, 2));
        $colour = imagecolorallocate($image, $r, $g, $b);
        imagefilledrectangle($image, 0, 0, 8, 8, $colour);
        imagepng($image, $path);
        imagedestroy($image);
        $this->docxMediaFiles[] = $path;

        return $path;
    }

    /**
     * Remove an entry from a built DOCX (used to simulate broken media links).
     */
    protected function removePackageEntry(string $docxPath, string $entry): void
    {
        $zip = new \ZipArchive();
        if ($zip->open($docxPath) !== true) {
            throw new \RuntimeException('Could not open fixture for editing.');
        }
        $zip->deleteName($entry);
        $zip->close();
    }

    protected function findPackageEntry(string $docxPath, string $prefix): ?string
    {
        $zip = new \ZipArchive();
        if ($zip->open($docxPath) !== true) {
            return null;
        }

        $match = null;
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = (string) $zip->getNameIndex($i);
            if (str_starts_with($name, $prefix)) {
                $match = $name;
                break;
            }
        }
        $zip->close();

        return $match;
    }

    protected function cleanupDocxFixtures(): void
    {
        foreach (array_merge($this->docxFixtures, $this->docxMediaFiles) as $path) {
            if (is_file($path)) {
                @unlink($path);
            }
        }
        $this->docxFixtures = [];
        $this->docxMediaFiles = [];
    }
}
