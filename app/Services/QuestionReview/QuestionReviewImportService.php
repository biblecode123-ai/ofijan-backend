<?php

namespace App\Services\QuestionReview;

use App\Models\Department;
use App\Models\Question;
use App\Models\QuestionCurriculumMapping;
use App\Models\QuestionReviewBatch as Batch;
use App\Models\QuestionReviewItem as Item;
use App\Models\QuestionRevision;
use App\Services\Curriculum\CurriculumVersionService;
use App\Services\CurriculumMapping\CurriculumMappingService;
use App\Services\Question\QuestionMappingService;
use App\Services\Question\QuestionRevisionService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use RuntimeException;

/**
 * Reads a filled question review package, checks every suggestion, and keeps
 * the valid ones as proposed revisions in a batch. Nothing reaches a question
 * until an administrator approves it (decide() or approveAllEligible()).
 *
 * Uploading the same file again returns the existing batch; nothing is
 * created twice.
 */
class QuestionReviewImportService
{
    public const MAX_FILE_BYTES = 10 * 1024 * 1024;
    public const DIFFICULTIES = ['easy', 'medium', 'hard'];
    public const BLOOM_LEVELS = ['remember', 'understand', 'apply', 'analyze', 'evaluate', 'create'];
    public const QUALITY_FLAGS = ['ambiguous_wording', 'wrong_answer_key', 'duplicate', 'outdated', 'missing_explanation', 'formatting', 'other'];
    private const SINGLE_ANSWER_TYPES = ['multiple_choice', 'true_false'];
    private const MAX_TEXT = 20000;
    private const MAX_PLACES = 10;

    public function __construct(
        private CurriculumMappingService $curriculum,
        private QuestionRevisionService $revisions,
        private QuestionMappingService $mappings
    ) {
    }

    public function available(): bool
    {
        return Schema::hasTable('question_review_batches')
            && Schema::hasTable('question_review_items')
            && $this->revisions->available();
    }

    // ─── Reading the file ───────────────────────────────────────────────────

    /**
     * Accepts the ZIP the export made, or the same parts as one JSON
     * document ({manifest, questions}).
     *
     * @return array{manifest: array, questions: array, checksum: string, file_name: ?string}
     */
    public function readUpload(UploadedFile $file): array
    {
        if ($file->getSize() > self::MAX_FILE_BYTES) {
            throw ValidationException::withMessages(['file' => ['The file is larger than 10 MB.']]);
        }
        $name = $file->getClientOriginalName();
        $path = $file->getRealPath();
        $head = (string) @file_get_contents($path, false, null, 0, 4);

        if ($head === "PK\x03\x04") {
            return $this->readZip($path, $name);
        }

        $raw = (string) file_get_contents($path);

        return $this->readDocument(json_decode($raw, true), $name);
    }

    /** @return array{manifest: array, questions: array, checksum: string, file_name: ?string} */
    public function readDocument($doc, ?string $fileName = null): array
    {
        if (! is_array($doc) || ! isset($doc['manifest']) || ! array_key_exists('questions', $doc)) {
            throw ValidationException::withMessages(['file' => ['This is not a question review package. Upload the ZIP from the export, or a JSON file with "manifest" and "questions".']]);
        }
        if (! is_array($doc['manifest']) || ! is_array($doc['questions'])) {
            throw ValidationException::withMessages(['file' => ['"manifest" must be an object and "questions" a list.']]);
        }
        $questionsJson = json_encode($doc['questions'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        return [
            'manifest' => $doc['manifest'],
            'questions' => array_values($doc['questions']),
            'checksum' => hash('sha256', (string) $questionsJson),
            'file_name' => $fileName,
        ];
    }

    private function readZip(string $path, ?string $name): array
    {
        if (! class_exists(\ZipArchive::class)) {
            throw ValidationException::withMessages(['file' => ['This server cannot open ZIP files. Upload the JSON form of the package instead.']]);
        }
        $zip = new \ZipArchive();
        if ($zip->open($path) !== true) {
            throw ValidationException::withMessages(['file' => ['The ZIP file could not be opened.']]);
        }
        try {
            $read = function (string $entry) use ($zip) {
                // Find the entry anywhere in the archive (some tools add a folder).
                $index = $zip->locateName($entry, \ZipArchive::FL_NOCASE | \ZipArchive::FL_NODIR);
                if ($index === false) {
                    throw ValidationException::withMessages(['file' => ["The ZIP has no {$entry}."]]);
                }
                $stat = $zip->statIndex($index);
                if (($stat['size'] ?? 0) > self::MAX_FILE_BYTES) {
                    throw ValidationException::withMessages(['file' => ["{$entry} is larger than 10 MB."]]);
                }

                return (string) $zip->getFromIndex($index);
            };
            $manifestRaw = $read('manifest.json');
            $questionsRaw = $read('questions.json');
        } finally {
            $zip->close();
        }

        $manifest = json_decode($manifestRaw, true);
        $questions = json_decode($questionsRaw, true);
        if (! is_array($manifest)) {
            throw ValidationException::withMessages(['file' => ['manifest.json is not valid JSON.']]);
        }
        if (! is_array($questions)) {
            throw ValidationException::withMessages(['file' => ['questions.json is not valid JSON: '.json_last_error_msg()]]);
        }

        return [
            'manifest' => $manifest,
            'questions' => array_values($questions),
            'checksum' => hash('sha256', $questionsRaw),
            'file_name' => $name,
        ];
    }

    // ─── Checking ───────────────────────────────────────────────────────────

    /**
     * Check a package without saving anything.
     *
     * @return array{file_errors: array, file_warnings: array, summary: array, items: array}
     */
    public function preview(Department $department, array $package): array
    {
        [$fileErrors, $fileWarnings] = $this->checkManifest($department, $package['manifest'], count($package['questions']));
        if ($fileErrors) {
            return ['file_errors' => $fileErrors, 'file_warnings' => $fileWarnings, 'summary' => null, 'items' => []];
        }

        $items = $this->checkQuestions($department, $package['questions']);
        $summary = [
            'questions_in_file' => count($package['questions']),
            'unchanged' => count(array_filter($items, fn ($i) => $i['unchanged'])),
            'to_review' => count(array_filter($items, fn ($i) => ! $i['unchanged'])),
            'with_errors' => count(array_filter($items, fn ($i) => ! $i['unchanged'] && $i['errors'])),
            'with_warnings' => count(array_filter($items, fn ($i) => ! $i['unchanged'] && $i['warnings'])),
            'stale' => count(array_filter($items, fn ($i) => $i['is_stale'])),
            'content_changes' => count(array_filter($items, fn ($i) => ! $i['errors'] && $i['changed_fields'])),
            'place_changes' => count(array_filter($items, fn ($i) => ! $i['errors'] && $i['places'])),
            'flags' => count(array_filter($items, fn ($i) => $i['action'] === Item::ACTION_FLAG)),
        ];

        return [
            'file_errors' => [],
            'file_warnings' => $fileWarnings,
            'summary' => $summary,
            'items' => array_map(fn ($i) => array_diff_key($i, ['snapshot' => true]), array_values(array_filter($items, fn ($i) => ! $i['unchanged']))),
        ];
    }

    /** @return array{0: array<string>, 1: array<string>} */
    private function checkManifest(Department $department, array $manifest, int $questionCount): array
    {
        $errors = [];
        $warnings = [];
        if (($manifest['type'] ?? null) !== QuestionReviewPackageService::PACKAGE_TYPE) {
            $errors[] = 'manifest.json is not from an Ofijan question review export.';
        }
        if ((string) ($manifest['schema_version'] ?? '') !== QuestionReviewPackageService::SCHEMA_VERSION) {
            $errors[] = 'This package uses schema version "'.($manifest['schema_version'] ?? 'none').'"; this server reads '.QuestionReviewPackageService::SCHEMA_VERSION.'.';
        }
        if ((int) ($manifest['department']['id'] ?? 0) !== (int) $department->id) {
            $errors[] = 'This package was exported for another department.';
        }
        $code = (string) ($manifest['batch_code'] ?? '');
        if (! preg_match('/^[A-Za-z0-9._-]{1,60}$/', $code)) {
            $errors[] = 'manifest.json needs a batch_code of up to 60 letters, digits, dots, dashes or underscores.';
        }
        if ($questionCount === 0) {
            $errors[] = 'questions.json has no questions.';
        }
        if ($questionCount > QuestionReviewPackageService::MAX_QUESTIONS_PER_FILE) {
            $errors[] = 'questions.json has '.$questionCount.' questions; the limit is '.QuestionReviewPackageService::MAX_QUESTIONS_PER_FILE.' per file.';
        }
        if (! $errors && isset($manifest['curriculum_checksum'])) {
            $index = $this->curriculum->curriculumIndex((int) $department->id);
            if (CurriculumVersionService::checksum($index['tree']) !== $manifest['curriculum_checksum']) {
                $warnings[] = 'The department curriculum changed after this package was exported. Curriculum ids are checked against the curriculum as it is now.';
            }
        }

        return [$errors, $warnings];
    }

    /**
     * One result per question in the file.
     *
     * @return array<int, array>
     */
    private function checkQuestions(Department $department, array $entries): array
    {
        $allowed = array_flip($this->curriculum->departmentQuestionIds((int) $department->id));
        $index = $this->curriculum->curriculumIndex((int) $department->id);

        $ids = [];
        foreach ($entries as $e) {
            if (is_array($e) && isset($e['question_id']) && is_numeric($e['question_id'])) {
                $ids[] = (int) $e['question_id'];
            }
        }
        $questions = collect();
        foreach (array_chunk(array_values(array_unique($ids)), 250) as $chunk) {
            $questions = $questions->merge(
                Question::query()->whereIn('id', $chunk)->with(['options', 'matchingPairs', 'blankAnswer', 'essayAnswer'])->get()->keyBy('id')
            );
        }
        $questions = $questions->keyBy('id');
        $currentPlaces = $this->mappings->locationsForQuestions($ids);

        $seen = [];
        $out = [];
        foreach ($entries as $position => $entry) {
            $result = [
                'position' => $position,
                'question_id' => null,
                'action' => null,
                'unchanged' => false,
                'errors' => [],
                'warnings' => [],
                'is_stale' => false,
                'base_content_hash' => null,
                'changed_fields' => [],
                'places' => [],
                'quality_flags' => [],
                'confidence' => null,
                'note' => null,
                'snapshot' => null,
            ];

            if (! is_array($entry) || ! isset($entry['question_id']) || ! is_numeric($entry['question_id'])) {
                $result['errors'][] = 'Entry '.($position + 1).' has no question_id.';
                $out[] = $result;
                continue;
            }
            $qid = (int) $entry['question_id'];
            $result['question_id'] = $qid;

            if (isset($seen[$qid])) {
                $result['errors'][] = 'Question '.$qid.' appears more than once in the file.';
                $out[] = $result;
                continue;
            }
            $seen[$qid] = true;

            $question = $questions[$qid] ?? null;
            if (! $question || ! isset($allowed[$qid])) {
                $result['errors'][] = 'Question '.$qid.' is not one of this department\'s questions.';
                $out[] = $result;
                continue;
            }

            $proposed = $entry['proposed'] ?? null;
            if ($proposed === null) {
                $result['unchanged'] = true;
                $out[] = $result;
                continue;
            }
            if (! is_array($proposed)) {
                $result['errors'][] = '"proposed" must be an object or null.';
                $out[] = $result;
                continue;
            }

            $current = $this->revisions->snapshot($question);
            $currentHash = QuestionRevisionService::contentHash($current);
            $result['base_content_hash'] = $currentHash;
            if (isset($entry['content_hash']) && $entry['content_hash'] !== $currentHash) {
                $result['is_stale'] = true;
                $result['warnings'][] = 'The question was edited after this package was exported. Check the comparison before approving.';
            }

            $action = $proposed['action'] ?? Item::ACTION_UPDATE;
            if (! in_array($action, Item::ACTIONS, true)) {
                $result['errors'][] = 'action must be update, flag or keep.';
                $action = Item::ACTION_UPDATE;
            }
            $result['action'] = $action;

            [$snapshot, $contentErrors, $contentWarnings] = $action === Item::ACTION_UPDATE
                ? $this->applyContent($current, $proposed)
                : [$current, [], []];
            $result['errors'] = array_merge($result['errors'], $contentErrors);
            $result['warnings'] = array_merge($result['warnings'], $contentWarnings);
            $result['changed_fields'] = QuestionRevisionService::changedFields($current, $snapshot);
            $result['snapshot'] = $snapshot;

            if ($action === Item::ACTION_UPDATE && isset($proposed['places'])) {
                [$places, $placeErrors] = $this->checkPlaces($proposed['places'], $index, $currentPlaces[$qid] ?? []);
                $result['places'] = $places;
                $result['errors'] = array_merge($result['errors'], $placeErrors);
            }

            [$flags, $flagWarnings] = $this->checkFlags($proposed['quality_flags'] ?? []);
            $result['quality_flags'] = $flags;
            $result['warnings'] = array_merge($result['warnings'], $flagWarnings);

            if (isset($proposed['confidence'])) {
                if (is_numeric($proposed['confidence']) && $proposed['confidence'] >= 0 && $proposed['confidence'] <= 1) {
                    $result['confidence'] = round((float) $proposed['confidence'], 4);
                } else {
                    $result['warnings'][] = 'confidence must be a number from 0 to 1; it was left out.';
                }
            }
            if (isset($proposed['note']) && is_string($proposed['note'])) {
                $note = trim($proposed['note']);
                if (mb_strlen($note) > 1000) {
                    $result['warnings'][] = 'The note was cut to 1,000 characters.';
                }
                $result['note'] = $note !== '' ? mb_substr($note, 0, 1000) : null;
            }

            if ($action === Item::ACTION_FLAG && ! $flags && ! $result['note']) {
                $result['errors'][] = 'A flag needs at least one quality_flag or a note.';
            }
            if ($action === Item::ACTION_UPDATE && ! $result['changed_fields'] && ! $result['places'] && ! $result['errors']) {
                $result['action'] = Item::ACTION_KEEP;
                $result['warnings'][] = 'Nothing would change; kept as "keep".';
            }
            if ($result['action'] === Item::ACTION_KEEP && ! $flags && ! $result['note'] && ! $result['errors'] && ! $result['is_stale']) {
                $result['unchanged'] = true;
            }

            $out[] = $result;
        }

        return $out;
    }

    /**
     * Merge suggested content into the current snapshot.
     *
     * @return array{0: array, 1: array<string>, 2: array<string>}
     */
    /**
     * AI files are untrusted. Question text is shown to students as HTML in
     * places, so refuse anything that could run script there.
     */
    public static function hasUnsafeMarkup(string $text): bool
    {
        return (bool) preg_match('/<\s*(script|iframe|object|embed|style|link|meta|form)\b|javascript\s*:|vbscript\s*:|data\s*:\s*text\/html|<[^>]*\son[a-z]+\s*=/i', $text);
    }

    private function applyContent(array $current, array $proposed): array
    {
        $errors = [];
        $warnings = [];
        $next = $current;

        foreach (['question_text', 'explanation'] as $field) {
            if (! array_key_exists($field, $proposed) || $proposed[$field] === null) {
                continue;
            }
            if (! is_string($proposed[$field]) || trim($proposed[$field]) === '') {
                $errors[] = "{$field} must be text, or null to keep it.";
                continue;
            }
            if (mb_strlen($proposed[$field]) > self::MAX_TEXT) {
                $errors[] = "{$field} is longer than ".self::MAX_TEXT.' characters.';
                continue;
            }
            if (self::hasUnsafeMarkup($proposed[$field])) {
                $errors[] = "{$field} contains script or event-handler markup, which is not allowed.";
                continue;
            }
            $next[$field] = $proposed[$field];
        }

        if (isset($proposed['difficulty'])) {
            $value = is_string($proposed['difficulty']) ? strtolower(trim($proposed['difficulty'])) : null;
            in_array($value, self::DIFFICULTIES, true)
                ? $next['difficulty'] = $value
                : $errors[] = 'difficulty must be easy, medium or hard.';
        }
        if (isset($proposed['bloom_level'])) {
            $value = is_string($proposed['bloom_level']) ? strtolower(trim($proposed['bloom_level'])) : null;
            in_array($value, self::BLOOM_LEVELS, true)
                ? $next['bloom_level'] = $value
                : $errors[] = 'bloom_level must be one of '.implode(', ', self::BLOOM_LEVELS).'.';
        }

        if (isset($proposed['options'])) {
            $options = $proposed['options'];
            $existing = $current['options'] ?? [];
            if (! is_array($options) || array_is_list($options) === false) {
                $errors[] = 'options must be a list.';
            } elseif (! $existing) {
                $errors[] = 'This question has no options to change.';
            } elseif (count($options) !== count($existing)) {
                $errors[] = 'options has '.count($options).' entries but the question has '.count($existing).'. Adding or removing options must be done by hand.';
            } else {
                $merged = [];
                $correct = 0;
                foreach ($options as $i => $o) {
                    $text = is_array($o) ? ($o['text'] ?? null) : null;
                    if (! is_string($text) || trim($text) === '') {
                        $errors[] = 'Option '.($i + 1).' has no text.';
                        continue;
                    }
                    if (mb_strlen($text) > 5000) {
                        $errors[] = 'Option '.($i + 1).' is longer than 5,000 characters.';
                        continue;
                    }
                    if (self::hasUnsafeMarkup($text)) {
                        $errors[] = 'Option '.($i + 1).' contains script or event-handler markup, which is not allowed.';
                        continue;
                    }
                    $isCorrect = filter_var($o['is_correct'] ?? false, FILTER_VALIDATE_BOOLEAN);
                    $correct += $isCorrect ? 1 : 0;
                    $merged[] = [
                        'id' => $existing[$i]['id'],
                        'label' => $existing[$i]['label'],
                        'text' => $text,
                        'is_correct' => $isCorrect,
                    ];
                }
                $type = (string) ($current['question_type'] ?? '');
                if (in_array($type, self::SINGLE_ANSWER_TYPES, true) && $correct !== 1) {
                    $errors[] = 'A '.str_replace('_', ' ', $type).' question needs exactly one correct option; this suggestion has '.$correct.'.';
                } elseif ($correct === 0) {
                    $errors[] = 'At least one option must be correct.';
                }
                if (count($merged) === count($existing)) {
                    $next['options'] = $merged;
                }
            }
        }

        foreach (array_keys($proposed) as $key) {
            if (in_array($key, ['matching_pairs', 'blank_answer', 'essay_reference', 'question_type', 'question_image'], true)) {
                $warnings[] = "{$key} can't be changed through a batch and was left as it is.";
            }
        }

        return [$next, $errors, $warnings];
    }

    /**
     * @return array{0: array, 1: array<string>}
     */
    private function checkPlaces($places, array $index, array $current): array
    {
        if (! is_array($places) || ! array_is_list($places)) {
            return [[], ['places must be a list.']];
        }
        if (count($places) > self::MAX_PLACES) {
            return [[], ['A question can have at most '.self::MAX_PLACES.' places.']];
        }
        $errors = [];
        $out = [];
        $keys = [];
        $primaries = 0;
        foreach ($places as $i => $p) {
            $n = $i + 1;
            if (! is_array($p)) {
                $errors[] = "Place {$n} is not an object.";
                continue;
            }
            $sub = isset($p['sub_topic_id']) ? (int) $p['sub_topic_id'] : null;
            $topic = isset($p['topic_id']) ? (int) $p['topic_id'] : null;
            if ($sub) {
                if (! isset($index['sub_topics'][$sub])) {
                    $errors[] = "Place {$n}: subtopic {$sub} is not in this department's curriculum.";
                    continue;
                }
                $parentTopic = $index['sub_topics'][$sub];
                if ($topic && $topic !== $parentTopic) {
                    $errors[] = "Place {$n}: subtopic {$sub} is not under topic {$topic}.";
                    continue;
                }
                $topic = $parentTopic;
            }
            if (! $topic) {
                $errors[] = "Place {$n} needs a topic_id.";
                continue;
            }
            if (! isset($index['topics'][$topic])) {
                $errors[] = "Place {$n}: topic {$topic} is not in this department's curriculum.";
                continue;
            }
            $chapter = $index['topics'][$topic];
            if (isset($p['chapter_id']) && (int) $p['chapter_id'] !== $chapter) {
                $errors[] = "Place {$n}: topic {$topic} is not under chapter ".(int) $p['chapter_id'].'.';
                continue;
            }
            $course = $index['chapters'][$chapter] ?? null;
            if (isset($p['course_id']) && (int) $p['course_id'] !== $course) {
                $errors[] = "Place {$n}: chapter {$chapter} is not under course ".(int) $p['course_id'].'.';
                continue;
            }
            $role = ($p['role'] ?? 'secondary') === 'primary' ? 'primary' : 'secondary';
            $primaries += $role === 'primary' ? 1 : 0;
            $key = QuestionCurriculumMapping::locationKey($course, $chapter, $topic, $sub);
            if (isset($keys[$key])) {
                continue;
            }
            $keys[$key] = true;
            $confidence = isset($p['confidence']) && is_numeric($p['confidence']) ? max(0, min(1, (float) $p['confidence'])) : null;
            $out[] = [
                'course_id' => $course,
                'chapter_id' => $chapter,
                'topic_id' => $topic,
                'sub_topic_id' => $sub,
                'role' => $role,
                'confidence' => $confidence,
            ];
        }
        if ($primaries > 1) {
            $errors[] = 'Only one place can be primary.';
        }

        // Drop places the question already has in the same role.
        $have = [];
        foreach ($current as $c) {
            $have[QuestionCurriculumMapping::locationKey($c['course_id'], $c['chapter_id'], $c['topic_id'], $c['sub_topic_id']).'|'.$c['role']] = true;
        }
        $out = array_values(array_filter($out, fn ($p) => ! isset($have[QuestionCurriculumMapping::locationKey($p['course_id'], $p['chapter_id'], $p['topic_id'], $p['sub_topic_id']).'|'.$p['role']])));

        return [$out, $errors];
    }

    /** @return array{0: array<string>, 1: array<string>} */
    private function checkFlags($flags): array
    {
        if (! is_array($flags)) {
            return [[], ['quality_flags must be a list; it was left out.']];
        }
        $known = array_values(array_unique(array_filter($flags, fn ($f) => is_string($f) && in_array($f, self::QUALITY_FLAGS, true))));
        $unknown = array_filter($flags, fn ($f) => ! is_string($f) || ! in_array($f, self::QUALITY_FLAGS, true));

        return [$known, $unknown ? ['Unknown quality flags were left out.'] : []];
    }

    // ─── Saving a batch ─────────────────────────────────────────────────────

    /**
     * Save the package as a batch of review items. Returns [batch, created?].
     *
     * @return array{0: Batch, 1: bool, 2: array}
     */
    public function import(Department $department, array $package, ?int $userId): array
    {
        if (! $this->available()) {
            throw new RuntimeException('The question review tables are not set up on this server yet.');
        }

        [$fileErrors, $fileWarnings] = $this->checkManifest($department, $package['manifest'], count($package['questions']));
        if ($fileErrors) {
            throw ValidationException::withMessages(['file' => $fileErrors]);
        }

        $code = (string) $package['manifest']['batch_code'];
        $existing = Batch::where('department_id', $department->id)->where('batch_code', $code)->first();
        if ($existing) {
            if (hash_equals($existing->file_checksum, $package['checksum'])) {
                return [$existing, false, $fileWarnings];
            }
            throw ValidationException::withMessages(['file' => ['Batch '.$code.' was already uploaded with a different file. Export a new package, or change batch_code in manifest.json.']]);
        }

        $items = $this->checkQuestions($department, $package['questions']);

        $batch = Batch::create([
            'department_id' => $department->id,
            'batch_code' => $code,
            'package_id' => isset($package['manifest']['package_id']) ? mb_substr((string) $package['manifest']['package_id'], 0, 36) : null,
            'file_checksum' => $package['checksum'],
            'file_name' => $package['file_name'] ? mb_substr($package['file_name'], 0, 191) : null,
            'source' => 'ai_file',
            'status' => Batch::STATUS_IN_REVIEW,
            'uploaded_by' => $userId,
        ]);

        $toSave = array_values(array_filter($items, fn ($i) => ! $i['unchanged'] && $i['question_id']));
        foreach (array_chunk($toSave, 100) as $chunk) {
            DB::transaction(function () use ($chunk, $batch, $userId) {
                $questions = Question::whereIn('id', array_column($chunk, 'question_id'))->get()->keyBy('id');
                foreach ($chunk as $i) {
                    $question = $questions[$i['question_id']] ?? null;
                    $revisionId = null;
                    if ($question && ! $i['errors'] && $i['changed_fields']) {
                        $revisionId = $this->revisions->createProposed(
                            $question,
                            $i['snapshot'],
                            $i['changed_fields'],
                            'ai',
                            $batch->id,
                            $userId,
                            $i['note']
                        )->id;
                    }
                    Item::create([
                        'batch_id' => $batch->id,
                        'question_id' => $i['question_id'],
                        'action' => $i['action'] ?? Item::ACTION_UPDATE,
                        'status' => $i['errors'] ? Item::STATUS_INVALID : Item::STATUS_PENDING,
                        'revision_id' => $revisionId,
                        'base_revision_id' => $question ? DB::table('questions')->where('id', $question->id)->value('current_revision_id') : null,
                        'base_content_hash' => $i['base_content_hash'],
                        'is_stale' => $i['is_stale'],
                        'changed_fields' => $i['changed_fields'] ?: null,
                        'places' => $i['places'] ?: null,
                        'quality_flags' => $i['quality_flags'] ?: null,
                        'confidence' => $i['confidence'],
                        'note' => $i['note'],
                        'errors' => $i['errors'] ?: null,
                        'warnings' => $i['warnings'] ?: null,
                    ]);
                }
            });
        }

        $batch->unchanged_items = count($items) - count($toSave);
        $batch->save();
        $this->refreshCounts($batch);

        return [$batch->fresh(), true, $fileWarnings];
    }

    // ─── Decisions ──────────────────────────────────────────────────────────

    /**
     * Approve, reject, skip or flag chosen items.
     *
     * @return array{done: int, refused: array<int, string>}
     */
    public function decide(Batch $batch, array $itemIds, string $decision, ?int $userId, bool $allowStale = false, ?string $note = null): array
    {
        if (! in_array($decision, ['approve', 'reject', 'skip', 'flag'], true)) {
            throw ValidationException::withMessages(['decision' => ['Use approve, reject, skip or flag.']]);
        }
        if ($batch->status === Batch::STATUS_CANCELLED) {
            throw ValidationException::withMessages(['batch' => ['This batch was cancelled.']]);
        }

        $done = 0;
        $refused = [];
        $ids = array_values(array_unique(array_map('intval', $itemIds)));
        foreach (array_chunk($ids, 50) as $chunk) {
            $items = Item::where('batch_id', $batch->id)->whereIn('id', $chunk)->get()->keyBy('id');
            foreach ($chunk as $id) {
                $item = $items[$id] ?? null;
                if (! $item) {
                    $refused[$id] = 'Not in this batch.';
                    continue;
                }
                $reason = $this->decideOne($item, $decision, $userId, $allowStale, $note);
                $reason === null ? $done++ : $refused[$id] = $reason;
            }
        }
        $this->refreshCounts($batch);

        return ['done' => $done, 'refused' => $refused];
    }

    /**
     * Approve every pending item that has no errors, is not stale and has
     * something to apply. Flags and stale items are left for one-by-one review.
     *
     * @return array{approved: int, left_for_review: int, failed: array<int, string>}
     */
    public function approveAllEligible(Batch $batch, ?int $userId): array
    {
        if ($batch->status === Batch::STATUS_CANCELLED) {
            throw ValidationException::withMessages(['batch' => ['This batch was cancelled.']]);
        }
        @set_time_limit(300);

        $approved = 0;
        $failed = [];
        Item::where('batch_id', $batch->id)
            ->where('status', Item::STATUS_PENDING)
            ->where('is_stale', false)
            ->where('action', Item::ACTION_UPDATE)
            ->whereNull('errors')
            ->orderBy('id')
            ->chunkById(50, function ($items) use ($userId, &$approved, &$failed) {
                foreach ($items as $item) {
                    $reason = $this->decideOne($item, 'approve', $userId, false, null);
                    $reason === null ? $approved++ : $failed[$item->id] = $reason;
                }
            });

        $this->refreshCounts($batch);
        $left = Item::where('batch_id', $batch->id)->whereIn('status', [Item::STATUS_PENDING, Item::STATUS_FLAGGED])->count();

        return ['approved' => $approved, 'left_for_review' => $left, 'failed' => $failed];
    }

    /** Mark everything still pending as skipped and close the batch. */
    public function cancel(Batch $batch, ?int $userId): void
    {
        Item::where('batch_id', $batch->id)->whereIn('status', [Item::STATUS_PENDING, Item::STATUS_FLAGGED])->orderBy('id')
            ->chunkById(100, function ($items) use ($userId) {
                foreach ($items as $item) {
                    $this->decideOne($item, 'skip', $userId, true, 'Batch cancelled');
                }
            });
        $this->refreshCounts($batch);
        $batch->forceFill(['status' => Batch::STATUS_CANCELLED, 'completed_at' => now()])->save();
    }

    /** Returns null when done, or why it was refused. */
    private function decideOne(Item $item, string $decision, ?int $userId, bool $allowStale, ?string $note): ?string
    {
        $open = [Item::STATUS_PENDING, Item::STATUS_FLAGGED];
        if (! in_array($item->status, $open, true) && ! ($item->status === Item::STATUS_INVALID && $decision !== 'approve')) {
            return 'Already '.$item->status.'.';
        }

        try {
            return DB::transaction(function () use ($item, $decision, $userId, $allowStale, $note) {
                $item = Item::whereKey($item->id)->lockForUpdate()->first();
                $revision = $item->revision_id ? QuestionRevision::find($item->revision_id) : null;
                $close = function (string $status) use ($item, $revision, $userId, $note) {
                    if ($revision) {
                        $this->revisions->closeProposed($revision, $status === Item::STATUS_FLAGGED ? QuestionRevision::STATUS_PROPOSED : $status, $userId);
                    }
                    $item->forceFill([
                        'status' => $status,
                        'review_note' => $note !== null ? mb_substr($note, 0, 500) : $item->review_note,
                        'reviewed_by' => $userId,
                        'reviewed_at' => now(),
                    ])->save();

                    return null;
                };

                if ($decision === 'reject') {
                    return $close(Item::STATUS_REJECTED);
                }
                if ($decision === 'skip') {
                    return $close(Item::STATUS_SKIPPED);
                }
                if ($decision === 'flag') {
                    return $close(Item::STATUS_FLAGGED);
                }

                // Approve.
                if ($item->errors) {
                    return 'It has errors and cannot be approved.';
                }
                if ($item->action === Item::ACTION_FLAG) {
                    return 'A flag has nothing to apply. Use flag, reject or skip.';
                }
                $question = Question::find($item->question_id);
                if (! $question) {
                    return 'The question no longer exists.';
                }
                $nowHash = QuestionRevisionService::contentHash($this->revisions->snapshot($question));
                $changedSinceUpload = $item->base_content_hash && $nowHash !== $item->base_content_hash;
                if (($item->is_stale || $changedSinceUpload) && ! $allowStale) {
                    return 'The question changed after export or upload. Compare it and approve it on its own.';
                }

                if ($revision && $revision->status === QuestionRevision::STATUS_PROPOSED) {
                    $this->applySnapshot($question, $revision->snapshot ?? []);
                    $this->revisions->markProposedApproved($revision, $question, $userId);
                }
                $this->applyPlaces($question->fresh(), $item->places ?? [], $userId, (int) $item->batch_id);

                $item->forceFill([
                    'status' => Item::STATUS_APPROVED,
                    'review_note' => $note !== null ? mb_substr($note, 0, 500) : $item->review_note,
                    'reviewed_by' => $userId,
                    'reviewed_at' => now(),
                ])->save();

                return null;
            });
        } catch (ValidationException $e) {
            return collect($e->errors())->flatten()->first() ?? 'Could not apply it.';
        } catch (\Throwable $e) {
            Log::warning('Question review decision failed', ['item_id' => $item->id, 'error' => $e->getMessage()]);

            return 'Could not apply it: '.$e->getMessage();
        }
    }

    /** Write a proposed snapshot's content to the question and its options. */
    private function applySnapshot(Question $question, array $snapshot): void
    {
        $question->loadMissing('options');
        $updates = [];
        foreach (['question_text', 'explanation', 'difficulty', 'bloom_level'] as $field) {
            if (array_key_exists($field, $snapshot) && $snapshot[$field] !== $question->{$field}) {
                $updates[$field] = $snapshot[$field];
            }
        }

        $options = $question->options->keyBy('id');
        $oldCorrect = $question->options->firstWhere('is_correct', true);
        foreach ($snapshot['options'] ?? [] as $o) {
            $option = $options[$o['id'] ?? 0] ?? null;
            if (! $option) {
                throw new RuntimeException('An option changed since the suggestion was made.');
            }
            if ($option->option_text !== $o['text'] || (bool) $option->is_correct !== (bool) $o['is_correct']) {
                $option->option_text = $o['text'];
                $option->is_correct = (bool) $o['is_correct'];
                $option->save();
            }
        }

        // Keep the answer column in step when it holds the correct option's label.
        $newCorrect = collect($snapshot['options'] ?? [])->firstWhere('is_correct', true);
        if ($oldCorrect && $newCorrect && $question->answer !== null
            && $oldCorrect->option_label && strcasecmp(trim((string) $question->answer), (string) $oldCorrect->option_label) === 0
            && $newCorrect['label']) {
            $updates['answer'] = $newCorrect['label'];
        }

        if ($updates) {
            $question->update($updates);
        }
    }

    private function applyPlaces(Question $question, array $places, ?int $userId, int $batchId): void
    {
        foreach ($places as $p) {
            if ($p['role'] === 'primary') {
                // Written directly so the mirrored mapping row is marked as coming from AI.
                DB::table('questions')->where('id', $question->id)->update([
                    'course_id' => $p['course_id'],
                    'chapter_id' => $p['chapter_id'],
                    'topic_id' => $p['topic_id'],
                    'sub_topic_id' => $p['sub_topic_id'],
                    'updated_at' => now(),
                ]);
                $this->mappings->syncPrimaryFromQuestions([$question->id], 'ai', $userId, $batchId);
                $question = $question->fresh() ?? $question;
                continue;
            }
            if (! $this->mappings->available()) {
                continue;
            }
            try {
                $this->mappings->add(
                    $question,
                    ['course_id' => $p['course_id'], 'chapter_id' => $p['chapter_id'], 'topic_id' => $p['topic_id'], 'sub_topic_id' => $p['sub_topic_id']],
                    $userId,
                    'ai',
                    QuestionCurriculumMapping::STATUS_APPROVED,
                    $p['confidence'] ?? null,
                    $batchId
                );
            } catch (ValidationException $e) {
                // Already there, or no longer valid: leave it out rather than fail the approval.
                Log::info('Skipped a suggested curriculum place', ['question_id' => $question->id, 'reason' => collect($e->errors())->flatten()->first()]);
            }
        }
    }

    public function refreshCounts(Batch $batch): void
    {
        $byStatus = Item::where('batch_id', $batch->id)->selectRaw('status, COUNT(*) as n')->groupBy('status')->pluck('n', 'status');
        $totals = Item::where('batch_id', $batch->id)->selectRaw(
            'COUNT(*) as total, SUM(CASE WHEN errors IS NOT NULL THEN 1 ELSE 0 END) as with_errors, '
            .'SUM(CASE WHEN warnings IS NOT NULL THEN 1 ELSE 0 END) as with_warnings, '
            .'SUM(CASE WHEN is_stale = 1 THEN 1 ELSE 0 END) as stale'
        )->first();

        $pending = (int) ($byStatus[Item::STATUS_PENDING] ?? 0);
        $batch->forceFill([
            'total_items' => (int) $totals->total,
            'error_items' => (int) $totals->with_errors,
            'warning_items' => (int) $totals->with_warnings,
            'stale_items' => (int) $totals->stale,
            'pending_items' => $pending,
            'approved_items' => (int) ($byStatus[Item::STATUS_APPROVED] ?? 0),
            'rejected_items' => (int) ($byStatus[Item::STATUS_REJECTED] ?? 0),
            'skipped_items' => (int) ($byStatus[Item::STATUS_SKIPPED] ?? 0),
            'flagged_items' => (int) ($byStatus[Item::STATUS_FLAGGED] ?? 0),
        ]);
        if ($batch->status === Batch::STATUS_IN_REVIEW && $pending === 0) {
            $batch->status = Batch::STATUS_COMPLETED;
            $batch->completed_at = now();
        }
        $batch->save();
    }
}
