<?php

namespace App\Console\Commands;

use App\Services\DocxImport\DocxExtractionService;
use App\Services\DocxImport\InvalidDocxException;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

/**
 * Runs the deterministic DOCX extraction engine against a Word document.
 *
 * This is the operator/QA entry point: it extracts questions, passages and
 * images exactly as the teacher review step will receive them, without
 * writing anything to the database.
 */
class ExtractDocxQuestionsCommand extends Command
{
    protected $signature = 'exam:docx-extract
        {path : Absolute or relative path to the .docx file}
        {--media-dir= : Directory that receives the extracted images}
        {--json= : Write the complete extraction result to this JSON file}
        {--list : Print every extracted question}';

    protected $description = 'Extract and validate examination questions from an Ofijan DOCX document';

    public function handle(DocxExtractionService $service): int
    {
        $path = $this->argument('path');
        if (!File::exists($path)) {
            $this->error("File not found: {$path}");

            return self::FAILURE;
        }

        $mediaDirectory = $this->option('media-dir')
            ?: storage_path('app/docx-import/' . now()->format('Ymd-His') . '/media');

        try {
            $result = $service->extract($path, $mediaDirectory);
        } catch (InvalidDocxException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $summary = $result['summary'];

        $this->info('DOCX extraction complete for ' . $result['document']['filename']);
        $this->table(
            ['Metric', 'Value'],
            [
                ['Questions detected', $summary['total_questions']],
                ['Valid', $summary['valid']],
                ['Needs review', $summary['needs_review']],
                ['Missing answers', $summary['missing_answers']],
                ['Invalid structure', $summary['invalid_structures']],
                ['Possible duplicates', $summary['possible_duplicates']],
                ['Total points', $summary['total_points']],
                ['Passages', $summary['passages']],
                ['Sections', $summary['sections']],
                ['Images', $summary['images']],
                ['Tables', $summary['tables']],
                ['Media files extracted', $result['document']['media_extracted']],
            ],
        );

        if ($result['warnings'] !== []) {
            $this->newLine();
            $this->warn('Warnings');
            foreach ($result['warnings'] as $warning) {
                $this->line('  - ' . $warning);
            }
        }

        if ($this->option('list')) {
            $this->newLine();
            foreach ($result['questions'] as $question) {
                $label = $question['reference'] ?? ('#' . $question['position']);
                $this->line(sprintf(
                    '%s [%s] %s — %s',
                    $label,
                    $question['status'],
                    $question['question_type'],
                    mb_strimwidth($question['question_text'], 0, 90, '…'),
                ));

                foreach ($question['issues'] as $issue) {
                    $this->line('    ! ' . $issue['message']);
                }
            }
        }

        $jsonPath = $this->option('json');
        if ($jsonPath) {
            File::ensureDirectoryExists(dirname($jsonPath));
            File::put($jsonPath, json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
            $this->newLine();
            $this->info('Full result written to ' . $jsonPath);
        }

        return self::SUCCESS;
    }
}
