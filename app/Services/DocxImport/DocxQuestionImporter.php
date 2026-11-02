<?php

namespace App\Services\DocxImport;

use App\Models\DocxImport;
use App\Models\Exam;
use App\Models\ExamSection;
use App\Models\MatchingPair;
use App\Models\Passage;
use App\Models\Question;
use App\Models\QuestionImage;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Writes one approved draft into the examination.
 *
 * Everything a manually created question would produce is produced here, in one
 * database transaction: the question row, the exam pivot, the section pivot, its
 * answer options, its matching rows, its passage and its images. Nothing is
 * invented — every value comes from the reviewed payload — and a failure rolls
 * the whole question back so no orphaned rows survive.
 */
class DocxQuestionImporter
{
    public const TYPES = DocxDraftFactory::TYPES;

    /**
     * @param  array<string, mixed>  $options  approve, create_sections, topic_id
     * @param  array<string, bool>  $existingFingerprints  normalised stem => true for the exam
     * @param  array<int, Question>  $created  questions created in this run (for duplicate reporting)
     */
    public function import(
        DocxImport $import,
        array $payload,
        User $actor,
        array $options = [],
        array $existingFingerprints = [],
    ): Question {
        $payload = $this->validate($payload);

        $exam = $import->exam;
        if (! $exam instanceof Exam) {
            throw new DocxImportException('The examination this import belongs to no longer exists.');
        }

        $fingerprint = $this->fingerprint($payload['question_text']);
        if ($fingerprint !== '' && isset($existingFingerprints[$fingerprint])) {
            throw new DocxImportException(
                'An identical question already exists in this examination.',
                ['This question repeats one that is already in the examination.'],
                true,
            );
        }

        return DB::transaction(function () use ($import, $payload, $actor, $options, $exam) {
            $topicId = $this->resolveTopicId($options['topic_id'] ?? null);

            $passage = $this->resolvePassage($payload, $actor);

            $order = (int) DB::table('exam_questions')
                ->where('exam_id', $exam->id)
                ->max('order_number');

            $attributes = [
                'exam_id' => $exam->id,
                'question_text' => $payload['question_text'],
                'question_type' => $payload['question_type'],
                'points' => $payload['points'],
                'created_by' => $actor->id,
                'topic_id' => $topicId,
                'order_number' => $order + 1,
                'approved' => (bool) ($options['approve'] ?? false),
            ];

            if ($payload['difficulty'] !== null) {
                $attributes['difficulty'] = $payload['difficulty'];
            }

            $explanation = $payload['explanation'];
            if ($explanation === null && $payload['question_type'] === 'essay') {
                $explanation = $payload['expected_answer'];
            }
            if ($explanation !== null) {
                $attributes['explanation'] = $explanation;
            }

            if ($passage !== null) {
                $attributes['passage_id'] = $passage->id;
            }

            if ($payload['question_type'] === 'matching') {
                $attributes['matching_data'] = $this->matchingData($payload);
                $attributes['answer'] = $this->matchingAnswer($payload);
            } elseif (in_array($payload['question_type'], ['true_false', 'blank'], true)) {
                $attributes['answer'] = $payload['answer'];
            }

            $question = Question::create($attributes);

            $this->writeOptions($question, $payload);
            $this->writeMatchingPairs($question, $payload);
            $this->writeImages($question, $payload);
            $this->placeInSection($exam, $question, $payload, (bool) ($options['create_sections'] ?? true));

            return $question->fresh(['options', 'images', 'passage', 'matchingPairs']);
        });
    }

    /**
     * Re-shape and check one draft. Only the checks that protect database
     * integrity and answer keys live here; softer concerns are review warnings.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function validate(array $payload): array
    {
        $type = (string) ($payload['question_type'] ?? '');
        if (! in_array($type, self::TYPES, true)) {
            throw new DocxImportException('This question type is not supported by the examination.');
        }

        $text = trim((string) ($payload['question_text'] ?? ''));
        if ($text === '') {
            throw new DocxImportException('The question has no text.', ['Add the question text before importing.']);
        }

        $points = (int) ($payload['points'] ?? 1);
        if ($points < 1) {
            throw new DocxImportException('The question needs at least one point.');
        }

        $payload['question_text'] = $text;
        $payload['points'] = $points;
        $payload['options'] = $this->cleanOptions($payload['options'] ?? []);

        if (in_array($type, ['multiple_choice', 'true_false'], true)) {
            if (count($payload['options']) < 2) {
                throw new DocxImportException('Answer options are incomplete.', ['At least two answer options are required.']);
            }
            $correct = array_values(array_filter($payload['options'], fn ($option) => $option['is_correct']));
            if (count($correct) !== 1) {
                throw new DocxImportException(
                    'The correct answer is not unambiguous.',
                    [count($correct) === 0 ? 'No option is marked correct.' : 'More than one option is marked correct.'],
                );
            }
        }

        if ($type === 'true_false' && ! in_array($payload['answer'] ?? null, ['True', 'False'], true)) {
            throw new DocxImportException('The True/False answer is missing.', ['Choose True or False.']);
        }

        if ($type === 'blank' && trim((string) ($payload['answer'] ?? '')) === '') {
            throw new DocxImportException('The fill-in-the-blank answer is missing.', ['Provide the expected answer text.']);
        }

        if ($type === 'matching') {
            $matching = is_array($payload['matching'] ?? null) ? $payload['matching'] : [];
            $columnA = array_values(array_filter(array_map('strval', $matching['column_a'] ?? []), fn ($item) => trim($item) !== ''));
            $columnB = array_values(array_filter(array_map('strval', $matching['column_b'] ?? []), fn ($item) => trim($item) !== ''));
            $pairs = is_array($matching['pairs'] ?? null) ? $matching['pairs'] : [];

            if (count($columnA) < 2 || count($columnB) < 2) {
                throw new DocxImportException('The matching columns are incomplete.', ['Column A and Column B each need at least two items.']);
            }
            if ($pairs === []) {
                throw new DocxImportException('No correct matches were found.', ['Provide the 1-A, 1-B … matches.']);
            }
            foreach ($pairs as $pair) {
                $left = (int) ($pair['left'] ?? 0);
                $right = (string) ($pair['right'] ?? '');
                if (! isset($columnA[$left - 1])) {
                    throw new DocxImportException('A match points at a Column A item that does not exist.');
                }
                if (! isset($columnB[ord($right) - ord('A')])) {
                    throw new DocxImportException('A match points at a Column B item that does not exist.');
                }
            }

            $payload['matching'] = ['column_a' => $columnA, 'column_b' => $columnB, 'pairs' => $pairs];
        }

        return $payload;
    }

    /**
     * @param  array<int, array<string, mixed>>  $options
     * @return array<int, array{label: string, text: string, is_correct: bool}>
     */
    private function cleanOptions(array $options): array
    {
        $clean = [];

        foreach ($options as $option) {
            $text = trim((string) ($option['text'] ?? ''));
            if ($text === '') {
                continue;
            }
            $clean[] = [
                'label' => (string) ($option['label'] ?? chr(ord('A') + count($clean))),
                'text' => $text,
                'is_correct' => (bool) ($option['is_correct'] ?? false),
            ];
        }

        return $clean;
    }

    private function resolveTopicId(mixed $requested): int
    {
        if ($requested && Topic::whereKey($requested)->exists()) {
            return (int) $requested;
        }

        return (int) Topic::firstOrCreate(
            ['topic_name' => 'General'],
            ['subject' => null, 'description' => null, 'is_active' => true],
        )->id;
    }

    /**
     * Reuse an identical passage this teacher already owns instead of creating a
     * second copy on a repeated import.
     *
     * @param  array<string, mixed>  $payload
     */
    private function resolvePassage(array $payload, User $actor): ?Passage
    {
        $passage = $payload['passage'] ?? null;
        if (! is_array($passage)) {
            return null;
        }

        $content = trim((string) ($passage['content'] ?? ''));
        if ($content === '') {
            return null;
        }

        $title = trim((string) ($passage['title'] ?? ''));
        $query = Passage::query()->where('content', $content)->where('created_by', $actor->id);
        $title === '' ? $query->whereNull('title') : $query->where('title', $title);
        $existing = $query->first();

        if ($existing) {
            return $existing;
        }

        return Passage::create([
            'title' => $title === '' ? null : $title,
            'content' => $content,
            'created_by' => $actor->id,
        ]);
    }

    private function writeOptions(Question $question, array $payload): void
    {
        foreach ($payload['options'] as $option) {
            $question->options()->create([
                'option_label' => $option['label'],
                'option_text' => $option['text'],
                'is_correct' => $option['is_correct'],
            ]);
        }
    }

    private function writeMatchingPairs(Question $question, array $payload): void
    {
        if ($payload['question_type'] !== 'matching') {
            return;
        }

        foreach ($this->pairMap($payload) as $left => $right) {
            MatchingPair::create([
                'question_id' => $question->id,
                'left_item' => $left,
                'right_item' => $right,
            ]);
        }
    }

    /**
     * New matching format used by the editor, with the legacy pair rows written
     * alongside it for backward compatibility.
     *
     * @param  array<string, mixed>  $payload
     * @return array{left_items: array<int, array{text: string, correct_option_id: int}>, right_options: array<int, array{text: string}>}
     */
    private function matchingData(array $payload): array
    {
        $matching = $payload['matching'];
        $leftItems = [];
        $answers = $this->pairLetters($payload);

        foreach ($matching['column_a'] as $index => $text) {
            $letter = $answers[$index + 1] ?? null;
            $leftItems[] = [
                'text' => $text,
                'correct_option_id' => $letter === null ? 0 : (ord($letter) - ord('A')),
            ];
        }

        $rightOptions = array_map(fn ($text) => ['text' => $text], $matching['column_b']);

        return ['left_items' => $leftItems, 'right_options' => $rightOptions];
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function matchingAnswer(array $payload): ?string
    {
        $map = $this->pairMap($payload);

        return $map === [] ? null : json_encode($map, JSON_UNESCAPED_UNICODE);
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, string> left text => right text
     */
    private function pairMap(array $payload): array
    {
        $matching = $payload['matching'];
        $map = [];

        foreach ($this->pairLetters($payload) as $leftPosition => $letter) {
            $left = $matching['column_a'][$leftPosition - 1] ?? null;
            $right = $matching['column_b'][ord($letter) - ord('A')] ?? null;
            if ($left !== null && $right !== null) {
                $map[$left] = $right;
            }
        }

        return $map;
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<int, string> Column A position => Column B letter
     */
    private function pairLetters(array $payload): array
    {
        $letters = [];

        foreach ($payload['matching']['pairs'] as $pair) {
            $letters[(int) $pair['left']] = strtoupper((string) $pair['right']);
        }

        return $letters;
    }

    private function writeImages(Question $question, array $payload): void
    {
        $stored = [];
        $position = 0;

        foreach ($payload['images'] ?? [] as $image) {
            $source = is_string($image['source'] ?? null) ? $image['source'] : null;
            if ($source === null || ! Storage::disk('public')->exists($source)) {
                continue;
            }

            $extension = strtolower(pathinfo($source, PATHINFO_EXTENSION) ?: 'png');
            $target = 'questions/' . $question->id . '/' . Str::uuid() . '.' . $extension;

            Storage::disk('public')->put($target, Storage::disk('public')->get($source));
            QuestionImage::create([
                'question_id' => $question->id,
                'image_url' => $target,
            ]);
            $stored[] = $target;
            $position++;
        }

        if ($stored !== []) {
            $question->update(['question_image' => $stored[0]]);
        }
    }

    /**
     * Attach the question to the section its heading named (creating the section
     * only when the exam has none yet and the caller allows it), and to the
     * exam's flat question list.
     */
    private function placeInSection(Exam $exam, Question $question, array $payload, bool $createSections): void
    {
        $title = trim((string) ($payload['section']['title'] ?? ''));
        if ($title === '') {
            return;
        }

        $section = ExamSection::where('exam_id', $exam->id)
            ->whereRaw('LOWER(title) = ?', [mb_strtolower($title)])
            ->first();

        if (! $section) {
            if (! $createSections) {
                return;
            }

            $section = ExamSection::create([
                'exam_id' => $exam->id,
                'heading_style' => 'section',
                'numbering_style' => 'none',
                'title' => Str::limit($title, 250, ''),
                'order' => (int) ExamSection::where('exam_id', $exam->id)->max('order') + 1,
            ]);
        }

        $position = (int) DB::table('section_questions')->where('section_id', $section->id)->max('order');

        DB::table('section_questions')->insertOrIgnore([
            'section_id' => $section->id,
            'question_id' => $question->id,
            'order' => $position + 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Keep `exam_questions.order_number` contiguous after a batch import.
     * Called once per run so a 300-question document stays linear, not O(n²).
     */
    public function resequence(Exam $exam): void
    {
        $rows = DB::table('exam_questions')
            ->where('exam_id', $exam->id)
            ->orderBy('order_number')
            ->orderBy('id')
            ->get(['id']);

        foreach ($rows as $index => $row) {
            DB::table('exam_questions')->where('id', $row->id)->update(['order_number' => $index + 1]);
        }
    }

    public function fingerprint(string $text): string
    {
        $normalised = preg_replace('/\s+/u', ' ', mb_strtolower(trim($text))) ?? '';

        return $normalised === '' ? '' : hash('sha256', $normalised);
    }
}
