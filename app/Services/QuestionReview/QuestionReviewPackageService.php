<?php

namespace App\Services\QuestionReview;

use App\Models\Department;
use App\Models\Question;
use App\Services\CurriculumMapping\CurriculumMappingService;
use App\Services\Question\QuestionMappingService;
use App\Services\Question\QuestionRevisionService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Builds the department question review package: a ZIP with
 * manifest.json, curriculum.json, questions.json and AI_INSTRUCTIONS.md.
 *
 * An outside AI tool fills each question's "proposed" block and returns the
 * same files. Nothing in the package changes a question by itself: the
 * import (QuestionReviewImportService) turns it into proposed revisions that
 * an administrator approves.
 *
 * Questions are read in chunks and questions.json is written to disk one
 * question at a time, so memory stays flat for large departments.
 */
class QuestionReviewPackageService
{
    public const PACKAGE_TYPE = 'ofijan_question_review_package';
    public const SCHEMA_VERSION = '1.0';
    /** The import refuses files with more questions than this. */
    public const MAX_QUESTIONS_PER_FILE = 2000;
    private const CHUNK = 250;

    public function __construct(
        private CurriculumMappingService $curriculum,
        private QuestionRevisionService $revisions,
        private QuestionMappingService $mappings
    ) {
    }

    /**
     * Question ids in the department, in id order, after filters.
     *
     * @param  array{scope?: string, course_id?: ?int, include_protected?: bool}  $filters
     * @return array{ids: array<int>, excluded_protected: int}
     */
    public function questionIds(Department $department, array $filters = []): array
    {
        $ids = $this->curriculum->departmentQuestionIds((int) $department->id);

        $protected = $this->protectedQuestionIds($ids);
        $excluded = 0;
        if (empty($filters['include_protected'])) {
            $before = count($ids);
            $ids = array_values(array_diff($ids, $protected));
            $excluded = $before - count($ids);
        }

        if (! empty($filters['course_id'])) {
            $courseId = (int) $filters['course_id'];
            $keep = [];
            foreach (array_chunk($ids, 1000) as $chunk) {
                $keep = array_merge($keep, DB::table('questions')->whereIn('id', $chunk)->where('course_id', $courseId)->pluck('id')->map(fn ($v) => (int) $v)->all());
            }
            $ids = $keep;
        }

        if (($filters['scope'] ?? 'all') === 'unmapped') {
            $keep = [];
            foreach (array_chunk($ids, 1000) as $chunk) {
                $keep = array_merge($keep, DB::table('questions')->whereIn('id', $chunk)->whereNull('topic_id')->pluck('id')->map(fn ($v) => (int) $v)->all());
            }
            $ids = $keep;
        }

        sort($ids);

        return ['ids' => $ids, 'excluded_protected' => $excluded];
    }

    /**
     * Write the package to a temporary ZIP and return its path and name.
     *
     * @param  array{scope?: string, course_id?: ?int, include_protected?: bool, page?: int, per_page?: int}  $filters
     * @return array{path: string, filename: string, manifest: array}
     */
    public function buildZip(Department $department, array $filters = [], ?int $userId = null): array
    {
        if (! class_exists(\ZipArchive::class)) {
            throw new RuntimeException('The PHP zip extension is not installed on this server. Use format=json instead.');
        }

        $dir = storage_path('app/tmp/question-review');
        if (! is_dir($dir) && ! @mkdir($dir, 0775, true) && ! is_dir($dir)) {
            throw new RuntimeException('Could not create a temporary folder for the export.');
        }
        $this->cleanOldFiles($dir);

        $token = Str::random(12);
        $questionsPath = "{$dir}/{$token}-questions.json";
        $parts = $this->writeParts($department, $filters, $userId, $questionsPath);

        $zipName = sprintf('ofijan-question-review-d%d-%s-p%d.zip', $department->id, now()->format('Ymd-His'), $parts['manifest']['page']['number']);
        $zipPath = "{$dir}/{$token}.zip";

        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            @unlink($questionsPath);
            throw new RuntimeException('Could not create the ZIP file.');
        }
        $zip->addFromString('manifest.json', $this->json($parts['manifest']));
        $zip->addFromString('curriculum.json', $parts['curriculum_json']);
        $zip->addFile($questionsPath, 'questions.json');
        $zip->addFromString('AI_INSTRUCTIONS.md', self::instructions());
        $zip->close();
        @unlink($questionsPath);

        return ['path' => $zipPath, 'filename' => $zipName, 'manifest' => $parts['manifest']];
    }

    /**
     * The same package as one JSON document, for hosts without the zip
     * extension and for tests.
     */
    public function buildDocument(Department $department, array $filters = [], ?int $userId = null): array
    {
        $dir = storage_path('app/tmp/question-review');
        if (! is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        $questionsPath = $dir.'/'.Str::random(12).'-questions.json';
        try {
            $parts = $this->writeParts($department, $filters, $userId, $questionsPath);
            $questions = json_decode((string) file_get_contents($questionsPath), true);
        } finally {
            @unlink($questionsPath);
        }

        return [
            'manifest' => $parts['manifest'],
            'curriculum' => json_decode($parts['curriculum_json'], true),
            'questions' => $questions,
            'instructions' => self::instructions(),
        ];
    }

    /** @return array{manifest: array, curriculum_json: string} */
    private function writeParts(Department $department, array $filters, ?int $userId, string $questionsPath): array
    {
        $perPage = max(1, min(self::MAX_QUESTIONS_PER_FILE, (int) ($filters['per_page'] ?? self::MAX_QUESTIONS_PER_FILE)));
        $page = max(1, (int) ($filters['page'] ?? 1));

        $selection = $this->questionIds($department, $filters);
        $allIds = $selection['ids'];
        $totalPages = max(1, (int) ceil(count($allIds) / $perPage));
        $ids = array_slice($allIds, ($page - 1) * $perPage, $perPage);

        $index = $this->curriculum->curriculumIndex((int) $department->id);
        $curriculumDoc = [
            'type' => 'ofijan_question_review_curriculum',
            'schema_version' => self::SCHEMA_VERSION,
            'department' => ['id' => (int) $department->id, 'name' => $department->name],
            'courses' => $index['tree'],
        ];
        $curriculumJson = $this->json($curriculumDoc);

        $count = $this->writeQuestions($ids, $questionsPath);

        $packageId = (string) Str::uuid();
        $manifest = [
            'type' => self::PACKAGE_TYPE,
            'schema_version' => self::SCHEMA_VERSION,
            'package_id' => $packageId,
            'batch_code' => sprintf('D%d-%s-P%d', $department->id, now()->format('YmdHis'), $page),
            'exported_at' => now()->toIso8601String(),
            'exported_by' => $userId,
            'department' => ['id' => (int) $department->id, 'name' => $department->name],
            'filters' => [
                'scope' => ($filters['scope'] ?? 'all') === 'unmapped' ? 'unmapped' : 'all',
                'course_id' => ! empty($filters['course_id']) ? (int) $filters['course_id'] : null,
                'include_protected' => ! empty($filters['include_protected']),
            ],
            'page' => [
                'number' => $page,
                'of' => $totalPages,
                'per_page' => $perPage,
                'questions_in_department_selection' => count($allIds),
            ],
            'counts' => [
                'questions' => $count,
                'courses' => count($index['tree']),
                'chapters' => count($index['chapters']),
                'topics' => count($index['topics']),
                'sub_topics' => count($index['sub_topics']),
                'protected_questions_left_out' => $selection['excluded_protected'],
            ],
            'files' => [
                'curriculum.json' => ['sha256' => hash('sha256', $curriculumJson)],
                'questions.json' => ['sha256' => hash_file('sha256', $questionsPath)],
            ],
            'curriculum_checksum' => \App\Services\Curriculum\CurriculumVersionService::checksum($index['tree']),
            'limits' => ['max_questions_per_file' => self::MAX_QUESTIONS_PER_FILE, 'max_file_megabytes' => 10],
            'instructions_file' => 'AI_INSTRUCTIONS.md',
        ];

        $this->recordExport($manifest);

        return ['manifest' => $manifest, 'curriculum_json' => $curriculumJson];
    }

    /** Log the download for the quality dashboard. Never blocks an export. */
    private function recordExport(array $manifest): void
    {
        try {
            if (! \Illuminate\Support\Facades\Schema::hasTable('question_review_exports')) {
                return;
            }
            DB::table('question_review_exports')->insert([
                'department_id' => $manifest['department']['id'],
                'batch_code' => $manifest['batch_code'],
                'package_id' => $manifest['package_id'],
                'page_number' => $manifest['page']['number'],
                'question_count' => $manifest['counts']['questions'],
                'filters' => json_encode($manifest['filters']),
                'exported_by' => $manifest['exported_by'],
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /** Stream questions to a JSON array file. Returns how many were written. */
    private function writeQuestions(array $ids, string $path): int
    {
        $fh = fopen($path, 'wb');
        if ($fh === false) {
            throw new RuntimeException('Could not write the questions file.');
        }
        fwrite($fh, '[');
        $written = 0;
        $examTitles = $this->examTitles($ids);

        foreach (array_chunk($ids, self::CHUNK) as $chunk) {
            $places = $this->mappings->locationsForQuestions($chunk);
            $questions = Question::query()
                ->whereIn('id', $chunk)
                ->with(['options', 'matchingPairs', 'blankAnswer', 'essayAnswer'])
                ->orderBy('id')
                ->get();

            foreach ($questions as $q) {
                $snapshot = $this->revisions->snapshot($q);
                $row = [
                    'question_id' => (int) $q->id,
                    'revision_id' => $q->current_revision_id !== null ? (int) $q->current_revision_id : null,
                    'content_hash' => QuestionRevisionService::contentHash($snapshot),
                    'question_type' => $snapshot['question_type'],
                    'question_text' => $snapshot['question_text'],
                    'has_image' => ! empty($snapshot['question_image']),
                    'options' => array_map(fn ($o, $i) => [
                        'label' => $o['label'] ?: chr(65 + $i),
                        'text' => $o['text'],
                        'is_correct' => $o['is_correct'],
                    ], $snapshot['options'], array_keys($snapshot['options'])),
                    'matching_pairs' => $snapshot['matching_pairs'],
                    'blank_answer' => $snapshot['blank_answer'],
                    'essay_reference' => $snapshot['essay_reference'],
                    'explanation' => $snapshot['explanation'],
                    'difficulty' => $snapshot['difficulty'],
                    'bloom_level' => $snapshot['bloom_level'],
                    'domain' => $snapshot['domain'],
                    'exams' => $examTitles[$q->id] ?? [],
                    'places' => array_map(fn ($p) => [
                        'course_id' => $p['course_id'],
                        'chapter_id' => $p['chapter_id'],
                        'topic_id' => $p['topic_id'],
                        'sub_topic_id' => $p['sub_topic_id'],
                        'role' => $p['role'],
                    ], $places[$q->id] ?? []),
                    'proposed' => null,
                ];
                fwrite($fh, ($written > 0 ? ",\n" : "\n").$this->json($row, false));
                $written++;
            }
        }
        fwrite($fh, "\n]\n");
        fclose($fh);

        return $written;
    }

    /** Questions linked to a real exam (their text is stored encrypted). */
    public function protectedQuestionIds(array $questionIds): array
    {
        if (! $questionIds) {
            return [];
        }
        $categoryIds = DB::table('exam_categories')
            ->where(function ($q) {
                $q->whereIn('slug', ['real-exam', 'realexam', 'real_exam']);
                if (Schema::hasColumn('exam_categories', 'is_real_exam')) {
                    $q->orWhere('is_real_exam', 1);
                }
            })
            ->pluck('id')->all();
        if (! $categoryIds) {
            return [];
        }
        $out = [];
        foreach (array_chunk($questionIds, 1000) as $chunk) {
            $out = array_merge($out, DB::table('exam_questions')
                ->join('exams', 'exams.id', '=', 'exam_questions.exam_id')
                ->whereIn('exam_questions.question_id', $chunk)
                ->whereIn('exams.category_id', $categoryIds)
                ->pluck('exam_questions.question_id')->map(fn ($v) => (int) $v)->all());
        }

        return array_values(array_unique($out));
    }

    /** @return array<int, array<int, array{id: int, title: string}>> */
    private function examTitles(array $questionIds): array
    {
        $out = [];
        foreach (array_chunk($questionIds, 1000) as $chunk) {
            $rows = DB::table('exam_questions')
                ->join('exams', 'exams.id', '=', 'exam_questions.exam_id')
                ->whereIn('exam_questions.question_id', $chunk)
                ->get(['exam_questions.question_id', 'exams.id', 'exams.exam_title']);
            foreach ($rows as $r) {
                $out[(int) $r->question_id][] = ['id' => (int) $r->id, 'title' => (string) $r->exam_title];
            }
        }

        return $out;
    }

    private function json($value, bool $pretty = true): string
    {
        $flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE;

        return json_encode($value, $pretty ? $flags | JSON_PRETTY_PRINT : $flags);
    }

    /** Remove temporary exports older than an hour. */
    private function cleanOldFiles(string $dir): void
    {
        foreach (glob($dir.'/*') ?: [] as $file) {
            if (is_file($file) && filemtime($file) < time() - 3600) {
                @unlink($file);
            }
        }
    }

    /** The instructions an AI tool (or a person) follows to fill the package. */
    public static function instructions(): string
    {
        return <<<'MD'
# Ofijan question review package: how to fill it

This package holds one department's questions and its curriculum. Your job is
to review each question and write your suggestions in its `proposed` block.
Nothing you write changes a question directly. An administrator checks every
suggestion in the Ofijan CMS and approves or rejects it.

## Files

- `manifest.json`: what this package is. **Return it unchanged.** The
  `package_id`, `batch_code` and `department` must match on import.
- `curriculum.json`: the department's courses, chapters, topics and
  subtopics with their ids. Use only these ids.
- `questions.json`: one entry per question. Fill `proposed` and leave every
  other field as it is. `content_hash` lets Ofijan tell whether the question
  was edited after export; such questions are flagged for a second look.
- `AI_INSTRUCTIONS.md`: this file.

## The `proposed` block

Set `proposed` to `null` to leave a question alone. Otherwise use:

```json
{
  "action": "update",
  "question_text": "Corrected question text, or null to keep it",
  "options": [
    {"label": "A", "text": "Option text", "is_correct": false},
    {"label": "B", "text": "Option text", "is_correct": true}
  ],
  "explanation": "Why the correct answer is correct, or null to keep it",
  "difficulty": "easy | medium | hard, or null",
  "bloom_level": "remember | understand | apply | analyze | evaluate | create, or null",
  "places": [
    {"course_id": 1, "chapter_id": 2, "topic_id": 3, "sub_topic_id": null, "role": "primary", "confidence": 0.9}
  ],
  "quality_flags": ["ambiguous_wording", "wrong_answer_key", "duplicate", "outdated", "missing_explanation", "formatting", "other"],
  "confidence": 0.85,
  "note": "One or two sentences on what you changed and why"
}
```

Rules:

1. `action` is `update` (suggest changes), `flag` (only raise a problem, with
   `quality_flags` and `note`) or `keep` (the question is fine as it is).
2. Leave a field `null` to keep the current value. Send `options` only to
   change them, and then send the full list with exactly one correct option
   for single-answer questions.
3. Use only ids from `curriculum.json`. A topic is required for each place;
   a subtopic is optional. Exactly one place may have `role: "primary"`;
   the others are `secondary`.
4. `confidence` is a number from 0 to 1.
5. Do not add, remove or reorder questions, and do not change `question_id`,
   `revision_id` or `content_hash`.
6. Keep HTML and math markup as they are unless the markup itself is wrong.
7. Do not invent facts. When unsure, use `action: "flag"` and explain.

Limits: at most 2,000 questions and 10 MB per `questions.json`.
MD;
    }
}
