<?php

namespace App\Services\DocxImport;

/**
 * Turns the ordered blocks of a DOCX document into structured Ofijan
 * questions, passages and sections.
 *
 * The parser is deterministic: it recognises the official Ofijan template
 * exactly, tolerates the common variations teachers actually use, and never
 * invents content. Anything it cannot classify with confidence is kept in the
 * output and flagged (status + issues) for review instead of being dropped.
 *
 * Recognised shapes
 * -----------------
 *   Questions   : "1. text", "1) text", "Question 1: text", "Q1. text"
 *   Options     : "A. text" (also a) / A) / A:), in strict A,B,C order,
 *                 separate paragraphs, one shared paragraph, or table cells
 *   Metadata    : Correct Answer / Answer / Points / Marks / Difficulty /
 *                 Question Type / Explanation / Expected Answer / Column A /
 *                 Column B / Correct Answers ("1 - C")
 *   Passages    : "PASSAGE 1: ..." and "Read the following passage ..."
 *   Sections    : "SECTION A: MULTIPLE CHOICE" and heading styles
 */
class QuestionSetExtractor
{
    private const RE_QUESTION_LABELLED = '/^(?:question|q)\s*\.?\s*(\d{1,3})\s*(?:[\.\):\-]\s*)?(.*)$/iu';
    private const RE_QUESTION_NUMBERED = '/^(\d{1,3})\s*[\.\)]\s*(.+)$/u';
    private const RE_OPTION = '/^\(?([A-Ha-h])[\.\)\-:]\s*(.+)$/u';
    // `\b` after "passage" keeps the plural heading "Reading passages" from
    // being read as a passage marker with the label "s".
    private const RE_PASSAGE = '/^(?:reading\s+)?passage\b\s*(\d{1,3}|[A-Z])?\s*[:.\-]?\s*(.*)$/iu';
    private const RE_PASSAGE_INSTRUCTION = '/^read\s+the\s+following\s+(?:short\s+)?passage.*$/iu';
    private const RE_SECTION = '/^(section|part)\s+([A-Z0-9]{1,3})\s*[:.\-]?\s*(.*)$/iu';
    private const RE_CAPTION = '/^(figure|fig\.?|diagram|chart|graph|image|picture|table|screenshot|illustration)\s*\d*\s*[:\-–—]\s*(.*)$/iu';
    private const RE_PAIR = '/(\d{1,3})\s*(?:-|–|—|=>|->|:)\s*([A-Ha-h])\b/u';

    private const TYPE_MAP = [
        'multiple choice' => 'multiple_choice',
        'multiple-choice' => 'multiple_choice',
        'multiplechoice' => 'multiple_choice',
        'mcq' => 'multiple_choice',
        'mcqs' => 'multiple_choice',
        'objective' => 'multiple_choice',
        'true/false' => 'true_false',
        'true or false' => 'true_false',
        'true-false' => 'true_false',
        'truefalse' => 'true_false',
        'true and false' => 'true_false',
        'matching' => 'matching',
        'match' => 'matching',
        'matching items' => 'matching',
        'fill in the blank' => 'blank',
        'fill in the blanks' => 'blank',
        'fill-in-the-blank' => 'blank',
        'fill-in-the-blanks' => 'blank',
        'fill in blank' => 'blank',
        'blank' => 'blank',
        'blanks' => 'blank',
        'completion' => 'blank',
        'essay' => 'essay',
        'essay question' => 'essay',
        'long answer' => 'essay',
        'long answer question' => 'essay',
        'discussion' => 'essay',
    ];

    private const SECTION_TYPE_HINTS = [
        'multiple choice' => 'multiple_choice',
        'multiple-choice' => 'multiple_choice',
        'mcq' => 'multiple_choice',
        'objective' => 'multiple_choice',
        'true/false' => 'true_false',
        'true or false' => 'true_false',
        'matching' => 'matching',
        'fill in the blank' => 'blank',
        'fill in the blanks' => 'blank',
        'essay' => 'essay',
    ];

    /** @var array<int, array<string, mixed>> */
    private array $questions = [];

    /** @var array<string, array<string, mixed>> */
    private array $passages = [];

    /** @var array<int, array<string, mixed>> */
    private array $sections = [];

    /** @var array<int, string> */
    private array $warnings = [];

    /** @var array<string, int> normalised text => first question position */
    private array $fingerprints = [];

    /** @var array<int, array<string, mixed>> */
    private array $orphanTables = [];

    /** @var array<int, string> */
    private array $preamble = [];

    private ?string $documentTitle = null;

    private ?array $current = null;
    private ?string $passageKey = null;
    private ?string $section = null;
    private ?string $sectionType = null;

    /** Where continuation text goes: stem|option|explanation|expected|matching_a|matching_b|passage */
    private string $mode = 'idle';

    /** @var array{target: string, index: int}|null */
    private ?array $lastImage = null;

    /** @var array<string, array<string, mixed>> */
    private array $media = [];

    private int $passageCounter = 0;
    private int $sectionCounter = 0;

    /**
     * @param  array<int, array<string, mixed>>  $blocks
     * @param  array<string, array<string, mixed>>  $media
     * @param  array<int, string>  $readerWarnings
     * @return array<string, mixed>
     */
    public function extract(array $blocks, array $media = [], array $readerWarnings = []): array
    {
        $this->questions = [];
        $this->passages = [];
        $this->sections = [];
        $this->warnings = $readerWarnings;
        $this->fingerprints = [];
        $this->orphanTables = [];
        $this->preamble = [];
        $this->documentTitle = null;
        $this->current = null;
        $this->passageKey = null;
        $this->section = null;
        $this->sectionType = null;
        $this->mode = 'idle';
        $this->lastImage = null;
        $this->media = $media;
        $this->passageCounter = 0;
        $this->sectionCounter = 0;

        foreach ($blocks as $block) {
            if (($block['type'] ?? null) === 'table') {
                $this->consumeTable($block);
                continue;
            }

            if (($block['type'] ?? null) !== 'paragraph') {
                continue;
            }

            $this->consumeImages($block);
            $text = trim((string) ($block['text'] ?? ''));

            if ($text === '') {
                continue;
            }

            if ($this->consumeCaption($text)) {
                continue;
            }

            if ($this->consumeFrontMatter($text, $block)) {
                continue;
            }

            if ($this->consumeSectionHeading($text, $block)) {
                continue;
            }

            if ($this->consumePassageHeading($text)) {
                continue;
            }

            $this->consumeLine($text, $block);
        }

        $this->flushQuestion();

        $questions = array_map(fn ($question) => $this->finalise($question), $this->questions);
        $passages = $this->finalisePassages($questions);
        $questions = $this->attachPassageSummaries($questions, $passages);

        return [
            'document_title' => $this->documentTitle,
            'preamble' => $this->preamble,
            'summary' => $this->summarise($questions, $passages),
            'sections' => $this->sections,
            'passages' => $passages,
            'questions' => $questions,
            'tables_outside_questions' => $this->orphanTables,
            'warnings' => array_values(array_unique($this->warnings)),
        ];
    }

    // ---------------------------------------------------------------------
    // Line-level classification
    // ---------------------------------------------------------------------

    private function consumeLine(string $text, ?array $block = null): void
    {
        if ($this->current !== null) {
            if ($this->consumeMatchingLine($text)) {
                return;
            }
            if ($this->consumeMetadata($text)) {
                return;
            }
            if ($this->consumeOption($text)) {
                return;
            }
            if ($this->consumeQuestionStart($text)) {
                return;
            }
            $this->consumeContinuation($text, $block);

            return;
        }

        if ($this->consumeQuestionStart($text)) {
            return;
        }

        if ($this->passageKey !== null) {
            $this->appendPassageContent($text);

            return;
        }

        $this->warnings[] = 'Text outside any question or passage was not imported: ' . $this->shorten($text);
    }

    private function consumeQuestionStart(string $text): bool
    {
        if (preg_match(self::RE_QUESTION_LABELLED, $text, $matches)) {
            $this->startQuestion((int) $matches[1], trim($matches[2]));

            return true;
        }

        if (preg_match(self::RE_QUESTION_NUMBERED, $text, $matches)) {
            // "1. CPU Scheduler" inside Column A is a matching item, not a question.
            if ($this->current !== null && $this->mode === 'matching_a') {
                return false;
            }
            $this->startQuestion((int) $matches[1], trim($matches[2]));

            return true;
        }

        return false;
    }

    private function startQuestion(?int $number, string $stem): void
    {
        $this->flushQuestion();

        $this->current = [
            'source_number' => $number,
            'reference' => $number === null ? null : 'Q' . $number,
            'section' => $this->section,
            'passage_key' => null,
            'passage_link' => null,
            'question_text' => '',
            'declared_type' => null,
            'section_type' => $this->sectionType,
            'options' => [],
            'answer' => null,
            'answer_lines' => [],
            'blank_answers' => [],
            'matching' => ['column_a' => [], 'column_b' => [], 'pairs' => [], 'pairs_text' => [], 'active' => null],
            'explanation' => null,
            'expected_answer' => null,
            'points' => null,
            'difficulty' => null,
            'images' => [],
            'tables' => [],
            'issues' => [],
            'position' => count($this->questions) + 1,
        ];

        $this->mode = 'stem';

        foreach ($this->splitInlineOptions($stem) as $segment) {
            if ($segment['kind'] === 'stem') {
                $this->appendToStem($segment['text']);
            } else {
                $this->mode = 'option';
                $this->current['options'][] = [
                    'label' => $segment['label'],
                    'text' => $segment['text'],
                    'is_correct' => false,
                ];
            }
        }

        if ($this->passageKey !== null) {
            $this->linkPassage($this->current);
        }
    }

    /**
     * Split "Stem A. one B. two C. three" into a stem plus options.
     *
     * @return array<int, array{kind: string, label?: string, text: string}>
     */
    private function splitInlineOptions(string $text, int $minimum = 3): array
    {
        if (!preg_match_all('/(?<![A-Za-z0-9])([A-H])[\.\)]\s+/u', $text, $matches, PREG_OFFSET_CAPTURE)) {
            return [['kind' => 'stem', 'text' => $text]];
        }

        $expected = 0;
        $marks = [];
        foreach ($matches[1] as $index => [$label, $offset]) {
            if ($label !== chr(ord('A') + $expected)) {
                continue;
            }
            $expected++;
            $marks[] = ['label' => $label, 'offset' => $offset];
        }

        if (count($marks) < max(2, $minimum)) {
            return [['kind' => 'stem', 'text' => $text]];
        }

        $segments = [];
        $stem = trim(substr($text, 0, $marks[0]['offset']));
        if ($stem !== '') {
            $segments[] = ['kind' => 'stem', 'text' => $stem];
        }

        foreach ($marks as $index => $mark) {
            $start = $mark['offset'] + 2;
            $end = $marks[$index + 1]['offset'] ?? strlen($text);
            $segments[] = [
                'kind' => 'option',
                'label' => $mark['label'],
                'text' => trim(substr($text, $start, $end - $start)),
            ];
        }

        return $segments;
    }

    private function consumeOption(string $text): bool
    {
        if (!preg_match(self::RE_OPTION, $text, $matches)) {
            return false;
        }

        $label = strtoupper($matches[1]);

        if ($this->mode === 'matching_b') {
            return false; // handled as a Column B entry
        }

        $expected = chr(ord('A') + count($this->current['options']));
        if ($label !== $expected) {
            return false;
        }

        // Several options written on one line: "A. one B. two C. three".
        $segments = $this->splitInlineOptions($label . '. ' . trim($matches[2]), 2);
        $inlineOptions = array_values(array_filter($segments, fn ($segment) => $segment['kind'] === 'option'));

        if (count($inlineOptions) >= 2 && $inlineOptions[0]['label'] === $label) {
            foreach ($inlineOptions as $segment) {
                $nextExpected = chr(ord('A') + count($this->current['options']));
                if ($segment['label'] !== $nextExpected) {
                    break;
                }
                $this->current['options'][] = [
                    'label' => $segment['label'],
                    'text' => $segment['text'],
                    'is_correct' => false,
                ];
            }
            $this->mode = 'option';

            return true;
        }

        $this->current['options'][] = [
            'label' => $label,
            'text' => trim($matches[2]),
            'is_correct' => false,
        ];
        $this->mode = 'option';

        return true;
    }

    private function consumeMetadata(string $text): bool
    {
        if (!preg_match('~^([a-z][a-z /&.\-]*?)\s*[:\-]\s*(.*)$~iu', $text, $matches)) {
            return false;
        }

        $key = strtolower(trim(preg_replace('/\s+/', ' ', $matches[1])));
        $value = trim($matches[2]);

        return match (true) {
            in_array($key, ['correct answer', 'correct answers', 'answer', 'answer key', 'correct option', 'correct options'], true)
                => $this->setAnswer($value),
            in_array($key, ['points', 'point', 'marks', 'mark', 'score', 'weight'], true)
                => $this->setPoints($value),
            in_array($key, ['difficulty', 'difficulty level'], true)
                => $this->setDifficulty($value),
            in_array($key, ['question type', 'type', 'question format'], true)
                => $this->setDeclaredType($value),
            in_array($key, ['explanation', 'rationale', 'solution', 'why'], true)
                => $this->setExplanation($value),
            in_array($key, ['expected answer', 'model answer', 'marking guide', 'marking scheme', 'expected response', 'guidance'], true)
                => $this->setExpectedAnswer($value),
            in_array($key, ['column a', 'column b'], true)
                => $this->startMatchingColumn($key === 'column a' ? 'a' : 'b'),
            in_array($key, ['correct matches', 'correct match', 'correct pairing', 'correct pairs', 'matches', 'matching answers'], true)
                => $this->setMatchingPairs($value),
            in_array($key, ['section', 'part'], true)
                => $this->setSectionFromMetadata($value),
            default => false,
        };
    }

    private function setAnswer(string $value): bool
    {
        if ($this->current === null) {
            return false;
        }

        if ($this->isMatching()) {
            $this->setMatchingPairs($value);
            return true;
        }

        if ($value === '' && $this->mode !== 'matching_b') {
            $this->current['answer_lines'][] = '';
            $this->mode = 'answer';

            return true;
        }

        $this->current['answer'] = $value;
        $this->current['answer_lines'][] = $value;
        $this->mode = 'answer';

        return true;
    }

    private function setPoints(string $value): bool
    {
        if ($this->current === null) {
            return false;
        }

        if (preg_match('/(\d+(?:\.\d+)?)/', $value, $matches)) {
            $this->current['points'] = (float) $matches[1];
            $this->mode = 'idle';

            return true;
        }

        $this->current['issues'][] = $this->issue('invalid_structure', 'The points value could not be read: ' . $this->shorten($value));

        return true;
    }

    private function setDifficulty(string $value): bool
    {
        if ($this->current === null) {
            return false;
        }

        $normalised = strtolower(trim($value));
        $map = [
            'easy' => 'easy', 'simple' => 'easy', 'beginner' => 'easy', 'basic' => 'easy', 'low' => 'easy',
            'medium' => 'medium', 'moderate' => 'medium', 'intermediate' => 'medium', 'average' => 'medium', 'normal' => 'medium',
            'hard' => 'hard', 'difficult' => 'hard', 'advanced' => 'hard', 'challenging' => 'hard', 'high' => 'hard',
        ];

        $this->current['difficulty'] = $map[$normalised] ?? null;
        $this->current['difficulty_source'] = $value;
        if ($this->current['difficulty'] === null) {
            $this->current['issues'][] = $this->issue(
                'needs_review',
                'The difficulty "' . $this->shorten($value) . '" is not one of easy, medium or hard.',
            );
        }
        $this->mode = 'idle';

        return true;
    }

    private function setDeclaredType(string $value): bool
    {
        if ($this->current === null) {
            return false;
        }

        $key = strtolower(trim(preg_replace('/\s+/', ' ', $value)));
        $type = self::TYPE_MAP[$key] ?? null;

        if ($type === null) {
            $this->current['issues'][] = $this->issue(
                'needs_review',
                'The question type "' . $this->shorten($value) . '" is not supported by Ofijan; the type was inferred from the content.',
            );
        }

        $this->current['declared_type'] = $type;
        $this->mode = 'idle';

        return true;
    }

    private function setExplanation(string $value): bool
    {
        if ($this->current === null) {
            return false;
        }

        $this->current['explanation'] = $value;
        $this->mode = 'explanation';

        return true;
    }

    private function setExpectedAnswer(string $value): bool
    {
        if ($this->current === null) {
            return false;
        }

        $this->current['expected_answer'] = $value;
        $this->mode = 'expected';

        return true;
    }

    private function setSectionFromMetadata(string $value): bool
    {
        if ($value === '') {
            return false;
        }

        $this->section = $value;
        $this->sectionType = $this->typeHintFromText($value);

        return true;
    }

    // ---------------------------------------------------------------------
    // Matching questions
    // ---------------------------------------------------------------------

    private function isMatching(): bool
    {
        if ($this->current === null) {
            return false;
        }

        if ($this->current['declared_type'] === 'matching') {
            return true;
        }

        return $this->current['matching']['column_a'] !== []
            || $this->current['matching']['column_b'] !== []
            || $this->mode === 'matching_a'
            || $this->mode === 'matching_b';
    }

    private function startMatchingColumn(string $column): bool
    {
        if ($this->current === null) {
            return false;
        }

        $this->current['declared_type'] = 'matching';
        $this->current['matching']['active'] = $column;
        $this->mode = $column === 'a' ? 'matching_a' : 'matching_b';

        return true;
    }

    private function consumeMatchingLine(string $text): bool
    {
        if ($this->current === null) {
            return false;
        }

        if (preg_match('/^column\s*([ab])\s*[:\-]?\s*(.*)$/iu', $text, $matches)) {
            $this->startMatchingColumn(strtolower($matches[1]) === 'a' ? 'a' : 'b');
            $rest = trim($matches[2]);
            if ($rest !== '') {
                $this->appendMatchingEntry($rest);
            }

            return true;
        }

        if ($this->mode === 'matching_pairs' && preg_match(self::RE_PAIR, $text)) {
            $this->collectPairs($text);

            return true;
        }

        if ($this->mode === 'matching_a') {
            if (preg_match('/^(?:\d{1,3}\s*[\.\)]|\(?[a-z]\))\s*(.+)$/u', $text, $matches)) {
                $this->appendMatchingEntry(trim($matches[1]));

                return true;
            }

            if (preg_match('/^([A-H])\s*[\.\)]\s*(.+)$/u', $text, $matches)) {
                // A letter-labelled entry while Column A is open: treat as the
                // matching right-hand entry only if Column B was announced.
                return false;
            }
        }

        if ($this->mode === 'matching_b' && preg_match('/^([A-Ha-h])\s*[\.\)\-:]\s*(.+)$/u', $text, $matches)) {
            $this->appendMatchingEntry(trim($matches[2]));

            return true;
        }

        return false;
    }

    private function appendMatchingEntry(string $text): void
    {
        if ($this->current === null) {
            return;
        }

        $text = trim($text);
        if ($text === '') {
            return;
        }

        if ($this->mode === 'matching_b') {
            $this->current['matching']['column_b'][] = $text;

            return;
        }

        $this->current['matching']['column_a'][] = $text;
        $this->mode = 'matching_a';
    }

    /**
     * Remove the enumeration a teacher typed into a matching cell:
     * "1. HTTP" -> "HTTP", "(A) Router" -> "Router".
     */
    private function stripMatchingLabel(string $text): string
    {
        $stripped = preg_replace('/^\s*(?:\d{1,3}\s*[\.\)]|\(?[A-Za-z]\)?\s*[\.\)])\s*/u', '', $text);

        return trim($stripped === null ? $text : $stripped);
    }

    private function setMatchingPairs(string $value): bool
    {
        if ($this->current === null) {
            return false;
        }

        $this->current['declared_type'] = 'matching';
        $this->mode = 'matching_pairs';

        if (trim($value) !== '') {
            $this->collectPairs($value);
        }

        return true;
    }

    private function collectPairs(string $text): void
    {
        if ($this->current === null) {
            return;
        }

        if (preg_match_all(self::RE_PAIR, $text, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $this->current['matching']['pairs'][] = [
                    'left' => (int) $match[1],
                    'right' => strtoupper($match[2]),
                ];
            }
            $this->mode = 'matching_pairs';

            return;
        }

        $this->current['matching']['pairs_text'][] = $text;
    }

    // ---------------------------------------------------------------------
    // Passages and sections
    // ---------------------------------------------------------------------

    /**
     * Cover-page text (title, duration, instructions) is kept as preamble
     * instead of being reported as unattached content.
     */
    private function consumeFrontMatter(string $text, array $block): bool
    {
        if ($this->questions !== [] || $this->sections !== [] || $this->passages !== [] || $this->current !== null || $this->passageKey !== null) {
            return false;
        }

        if (preg_match(self::RE_SECTION, $text) || preg_match(self::RE_PASSAGE, $text) || preg_match(self::RE_PASSAGE_INSTRUCTION, $text)) {
            return false;
        }

        $looksLikeQuestion = preg_match(self::RE_QUESTION_LABELLED, $text)
            || preg_match(self::RE_QUESTION_NUMBERED, $text)
            || preg_match(self::RE_OPTION, $text);

        $isTitleStyle = strtolower((string) ($block['style'] ?? '')) === 'title';

        if (!$looksLikeQuestion && $this->documentTitle === null && $isTitleStyle) {
            $this->documentTitle = $text;

            return true;
        }

        if ($looksLikeQuestion || ($block['heading_level'] ?? null) !== null) {
            return false;
        }

        $this->preamble[] = $text;

        return true;
    }

    private function consumePassageHeading(string $text): bool
    {
        $isInstruction = (bool) preg_match(self::RE_PASSAGE_INSTRUCTION, $text);
        $matchesPassage = (bool) preg_match(self::RE_PASSAGE, $text, $matches);

        // "Read the following passage ..." is only a passage start while one
        // is already open when it carries no passage marker of its own.
        if (!$matchesPassage && !$isInstruction) {
            return false;
        }

        if ($matchesPassage && !$isInstruction && preg_match(self::RE_QUESTION_LABELLED, $text)) {
            return false;
        }

        $this->flushQuestion();
        $this->passageCounter++;
        $key = 'P' . $this->passageCounter;

        $number = null;
        $remainder = '';
        if ($matchesPassage) {
            $number = $matches[1] !== '' ? $matches[1] : null;
            $remainder = trim($matches[2]);
        }

        $instruction = null;
        $title = null;

        if ($isInstruction) {
            $instruction = $text;
        } elseif ($remainder !== '') {
            if (preg_match(self::RE_PASSAGE_INSTRUCTION, $remainder)) {
                $instruction = $remainder;
            } else {
                $title = $remainder;
            }
        }

        $range = $this->parseQuestionRange($instruction ?? $title ?? '');
        if ($range === null) {
            $range = $this->parseQuestionRange($text);
        }

        $this->passages[$key] = [
            'key' => $key,
            'source_number' => $number,
            'title' => $title,
            'instruction' => $instruction,
            'content' => '',
            'declared_range' => $range,
            'confirmed' => $range !== null,
            'section' => $this->section,
            'images' => [],
            'tables' => [],
            'question_indexes' => [],
            'position' => count($this->passages) + 1,
        ];

        $this->passageKey = $key;
        $this->mode = 'passage';

        return true;
    }

    /**
     * @return array{from: int, to: int}|null
     */
    private function parseQuestionRange(string $text): ?array
    {
        if (preg_match('/questions?\s*(\d{1,3})\s*(?:[-–—]|to|through|and)\s*(\d{1,3})/iu', $text, $matches)) {
            $from = min((int) $matches[1], (int) $matches[2]);
            $to = max((int) $matches[1], (int) $matches[2]);

            return ['from' => $from, 'to' => $to];
        }

        if (preg_match('/questions?\s*(\d{1,3})\b/iu', $text, $matches)) {
            $number = (int) $matches[1];

            return ['from' => $number, 'to' => $number];
        }

        return null;
    }

    private function consumeSectionHeading(string $text, array $block): bool
    {
        $isHeadingStyle = ($block['heading_level'] ?? null) !== null && $block['heading_level'] <= 2;
        $matchesSection = (bool) preg_match(self::RE_SECTION, $text, $matches);

        if (!$matchesSection && !$isHeadingStyle) {
            return false;
        }

        if ($matchesSection && preg_match(self::RE_QUESTION_LABELLED, $text)) {
            return false;
        }

        $this->flushQuestion();
        $this->sectionCounter++;

        if ($matchesSection) {
            $label = trim($matches[1] . ' ' . $matches[2]);
            $rest = trim($matches[3]);
            $title = trim($label . ($rest !== '' ? ': ' . $rest : ''));
        } else {
            $title = $text;
        }

        $this->section = $title;
        $this->sectionType = $this->typeHintFromText($text);
        $this->passageKey = null;
        $this->mode = 'idle';

        $this->sections[] = [
            'title' => $title,
            'position' => $this->sectionCounter,
            'question_type_hint' => $this->sectionType,
            'question_indexes' => [],
        ];

        return true;
    }

    private function typeHintFromText(string $text): ?string
    {
        $normalised = strtolower($text);
        foreach (self::SECTION_TYPE_HINTS as $needle => $type) {
            if (str_contains($normalised, $needle)) {
                return $type;
            }
        }

        return null;
    }

    private function appendPassageContent(string $text): void
    {
        if ($this->passageKey === null) {
            return;
        }

        $existing = $this->passages[$this->passageKey]['content'];
        $this->passages[$this->passageKey]['content'] = $existing === ''
            ? $text
            : $existing . "\n" . $text;
        $this->mode = 'passage';
    }

    // ---------------------------------------------------------------------
    // Images and tables
    // ---------------------------------------------------------------------

    private function consumeImages(array $block): void
    {
        foreach ($block['images'] ?? [] as $image) {
            $this->attachImage($image);
        }
    }

    private function attachImage(array $image): void
    {
        $relationshipId = $image['relationship_id'] ?? null;
        $media = $relationshipId === null ? null : ($this->media[$relationshipId] ?? null);

        $record = [
            'relationship_id' => $relationshipId,
            'filename' => $media['filename'] ?? null,
            'entry' => $media['entry'] ?? null,
            'exists' => (bool) ($media['exists'] ?? false),
            'external' => (bool) ($media['external'] ?? false),
            'content_type' => $media['content_type'] ?? null,
            'size' => $media['size'] ?? 0,
            'sha256' => $media['sha256'] ?? null,
            'path' => $media['path'] ?? null,
            'alt' => $image['alt'] ?? null,
            'title' => $image['title'] ?? null,
            'caption' => null,
        ];

        if ($this->current !== null) {
            $this->current['images'][] = $record;
            $this->lastImage = ['target' => 'question', 'index' => count($this->current['images']) - 1];
        } elseif ($this->passageKey !== null) {
            $this->passages[$this->passageKey]['images'][] = $record;
            $this->lastImage = ['target' => 'passage', 'index' => count($this->passages[$this->passageKey]['images']) - 1];
        } else {
            $this->warnings[] = 'An image appears outside any question or passage and was not attached.';
            $this->lastImage = null;

            return;
        }

        if ($media === null || !($media['exists'] ?? false)) {
            $this->addIssue($relationshipId === null ? 'missing_media' : 'missing_media', 'An image could not be read from the document package.');
        }
    }

    private function consumeCaption(string $text): bool
    {
        if (!preg_match(self::RE_CAPTION, $text, $matches)) {
            return false;
        }

        if ($this->lastImage === null) {
            return false;
        }

        if ($this->lastImage['target'] === 'question' && $this->current !== null) {
            $index = $this->lastImage['index'];
            if (isset($this->current['images'][$index])) {
                $this->current['images'][$index]['caption'] = trim($matches[2]) !== '' ? trim($text) : trim($text);
            }
        } elseif ($this->lastImage['target'] === 'passage' && $this->passageKey !== null) {
            $index = $this->lastImage['index'];
            if (isset($this->passages[$this->passageKey]['images'][$index])) {
                $this->passages[$this->passageKey]['images'][$index]['caption'] = trim($text);
            }
        }

        $this->lastImage = null;

        return true;
    }

    private function consumeTable(array $table): void
    {
        if ($this->current !== null) {
            $this->current['tables'][] = $table;
            $this->mode = 'stem';
        } elseif ($this->passageKey !== null) {
            $this->passages[$this->passageKey]['tables'][] = $table;
        } else {
            $this->orphanTables[] = $table;
        }

        foreach ($table['images'] ?? [] as $image) {
            $this->attachImage($image);
        }

        $rows = $table['rows'] ?? [];

        if ($this->isMatchingTable($rows) && $this->current !== null) {
            $this->consumeMatchingTable($rows);

            return;
        }

        foreach ($rows as $row) {
            foreach ($row['cells'] ?? [] as $cell) {
                foreach ($cell['blocks'] ?? [] as $block) {
                    if (($block['type'] ?? null) === 'paragraph') {
                        $text = trim((string) ($block['text'] ?? ''));
                        if ($text !== '') {
                            $this->consumeLine($text, $block);
                        }
                    } elseif (($block['type'] ?? null) === 'table') {
                        $this->consumeTable($block);
                    }
                }
            }
        }
    }

    private function isMatchingTable(array $rows): bool
    {
        if ($rows === []) {
            return false;
        }

        $header = implode(' ', array_map(
            fn ($cell) => strtolower(trim((string) ($cell['text'] ?? ''))),
            $rows[0]['cells'] ?? [],
        ));

        return str_contains($header, 'column a') && str_contains($header, 'column b');
    }

    private function consumeMatchingTable(array $rows): void
    {
        if ($this->current === null) {
            return;
        }

        $this->current['declared_type'] = 'matching';
        $this->current['matching']['active'] = 'a';
        $this->mode = 'matching_a';

        foreach (array_slice($rows, 1) as $row) {
            $cells = $row['cells'] ?? [];
            $left = $this->stripMatchingLabel((string) ($cells[0]['text'] ?? ''));
            $right = $this->stripMatchingLabel((string) ($cells[1]['text'] ?? ''));

            if ($left !== '') {
                $this->appendMatchingEntry($left);
            }

            if ($right !== '') {
                $previousMode = $this->mode;
                $this->mode = 'matching_b';
                $this->appendMatchingEntry($right);
                $this->mode = $previousMode;
            }
        }
    }

    // ---------------------------------------------------------------------
    // Question completion
    // ---------------------------------------------------------------------

    private function consumeContinuation(string $text, ?array $block): void
    {
        if ($this->current === null && $this->passageKey !== null) {
            $this->appendPassageContent($text);

            return;
        }

        if ($this->current === null) {
            return;
        }

        switch ($this->mode) {
            case 'option':
                $index = count($this->current['options']) - 1;
                if ($index >= 0) {
                    $this->current['options'][$index]['text'] = $this->join(
                        $this->current['options'][$index]['text'],
                        $text,
                    );
                } else {
                    $this->appendToStem($text);
                }
                break;

            case 'explanation':
                $this->current['explanation'] = $this->join($this->current['explanation'] ?? '', $text);
                break;

            case 'expected':
                $this->current['expected_answer'] = $this->join($this->current['expected_answer'] ?? '', $text);
                break;

            case 'answer':
                $this->current['answer_lines'][] = $text;
                $this->current['answer'] = $this->join($this->current['answer'] ?? '', $text);
                break;

            case 'matching_a':
                $index = count($this->current['matching']['column_a']) - 1;
                if ($index >= 0) {
                    $this->current['matching']['column_a'][$index] = $this->join(
                        $this->current['matching']['column_a'][$index],
                        $text,
                    );
                }
                break;

            case 'matching_b':
                $index = count($this->current['matching']['column_b']) - 1;
                if ($index >= 0) {
                    $this->current['matching']['column_b'][$index] = $this->join(
                        $this->current['matching']['column_b'][$index],
                        $text,
                    );
                }
                break;

            case 'matching_pairs':
                $this->current['matching']['pairs_text'][] = $text;
                break;

            default:
                $this->appendToStem($text);
        }
    }

    private function appendToStem(string $text): void
    {
        if ($this->current === null) {
            return;
        }

        $this->current['question_text'] = $this->join($this->current['question_text'], $text);
        $this->mode = 'stem';
    }

    private function flushQuestion(): void
    {
        if ($this->current === null) {
            return;
        }

        if ($this->current['explanation'] === '') {
            $this->current['explanation'] = null;
        }

        $this->questions[] = $this->current;
        $this->current = null;
        $this->mode = $this->passageKey !== null ? 'passage' : 'idle';
        $this->lastImage = null;
    }

    private function linkPassage(array &$question): void
    {
        $passage = $this->passages[$this->passageKey];
        $range = $passage['declared_range'];
        $number = $question['source_number'];
        $referencesPassage = (bool) preg_match('/\b(passage|paragraph|author|the text|above)\b/iu', $question['question_text'] ?? '');

        if ($range !== null) {
            if ($number === null || $number < $range['from'] || $number > $range['to']) {
                if ($referencesPassage) {
                    $question['issues'][] = $this->issue(
                        'unresolved_relationship',
                        'The question refers to ' . $this->passageKey . ', but it falls outside the range that passage declares.',
                    );
                }

                return;
            }

            $question['passage_key'] = $this->passageKey;
            $question['passage_link'] = 'declared_range';

            return;
        }

        $question['passage_key'] = $this->passageKey;
        $question['passage_link'] = $referencesPassage ? 'explicit_reference' : 'proximity';

        if (!$referencesPassage) {
            $question['issues'][] = $this->issue(
                'needs_review',
                'This question follows ' . $this->passageKey . ' but does not name it; confirm that the passage is shared.',
            );
        }
    }

    // ---------------------------------------------------------------------
    // Finalisation
    // ---------------------------------------------------------------------

    private function finalise(array $question): array
    {
        $stem = trim((string) $question['question_text']);
        $declared = $question['declared_type'];
        $options = $question['options'];
        $matching = $question['matching'];
        $answer = $question['answer'] === null ? null : trim((string) $question['answer']);
        if ($answer === '') {
            $answer = null;
        }

        $type = $declared
            ?? ($this->hasMatchingData($matching) ? 'matching' : null)
            ?? (count($options) >= 2 ? 'multiple_choice' : null)
            ?? ($this->looksTrueFalse($answer) ? 'true_false' : null)
            ?? ($this->hasBlanks($stem) ? 'blank' : null)
            ?? 'essay';

        $inferred = $declared === null;

        $question['question_type'] = $type;
        $question['type_source'] = $inferred ? 'inferred' : 'declared';
        $question['question_text'] = $stem;
        $question['options'] = $options;
        $question['answer'] = $answer;
        $question['blank_answers'] = [];
        $question['matching_data'] = null;

        switch ($type) {
            case 'multiple_choice':
                $question = $this->finaliseMultipleChoice($question, $answer);
                break;

            case 'true_false':
                $question = $this->finaliseTrueFalse($question, $answer);
                break;

            case 'matching':
                $question = $this->finaliseMatching($question);
                break;

            case 'blank':
                $question = $this->finaliseBlank($question, $answer);
                break;

            case 'essay':
                $question = $this->finaliseEssay($question);
                break;
        }

        if ($stem === '') {
            $question['issues'][] = $this->issue('invalid_structure', 'No question text was found.');
        }

        if ($inferred && $type !== 'essay') {
            $question['issues'][] = $this->issue(
                'needs_review',
                'The question type was not stated; it was inferred as ' . str_replace('_', ' ', $type) . '.',
            );
        }

        if ($inferred && $type === 'essay' && !$this->hasBlanks($stem)) {
            $question['issues'][] = $this->issue(
                'needs_review',
                'No answer key was found; the question was treated as an essay.',
            );
        }

        $fingerprint = $this->fingerprint($stem);
        if ($fingerprint !== '' && isset($this->fingerprints[$fingerprint])) {
            $question['issues'][] = $this->issue(
                'possible_duplicate',
                'This question repeats question ' . $this->fingerprints[$fingerprint] . ' in the same document.',
            );
        } elseif ($fingerprint !== '') {
            $this->fingerprints[$fingerprint] = $question['position'];
        }

        foreach ($question['images'] as $image) {
            if (!$image['exists']) {
                $question['issues'][] = $this->issue('missing_media', 'An attached image is missing from the document package.');
                break;
            }
        }

        $question['status'] = $this->statusFor($question['issues']);

        if ($question['passage_key'] !== null && isset($this->passages[$question['passage_key']])) {
            $question['passage'] = [
                'key' => $question['passage_key'],
                'title' => $this->passages[$question['passage_key']]['title'],
                'link' => $question['passage_link'],
            ];
        } else {
            $question['passage'] = null;
        }

        unset(
            $question['declared_type'],
            $question['section_type'],
            $question['passage_link'],
            $question['matching']['active'],
            $question['matching']['pairs_text'],
            $question['answer_lines'],
        );

        return $question;
    }

    private function finaliseMultipleChoice(array $question, ?string $answer): array
    {
        $options = $question['options'];

        if ($answer !== null) {
            $letters = $this->answerLetters($answer);
            if ($letters === []) {
                $question['issues'][] = $this->issue(
                    'missing_answer',
                    'The correct answer "' . $this->shorten($answer) . '" does not match any answer option.',
                );
            }

            foreach ($options as $index => $option) {
                $options[$index]['is_correct'] = in_array($option['label'], $letters, true);
            }
        } elseif (!array_filter($options, fn ($option) => $option['is_correct'])) {
            $question['issues'][] = $this->issue('missing_answer', 'No correct answer is marked for this multiple-choice question.');
        }

        if (count($options) < 2) {
            $question['issues'][] = $this->issue('invalid_structure', 'A multiple-choice question needs at least two answer options.');
        }

        $question['options'] = $options;

        return $question;
    }

    private function finaliseTrueFalse(array $question, ?string $answer): array
    {
        $normalised = $answer === null ? null : strtolower(trim($answer));
        $value = match (true) {
            in_array($normalised, ['true', 't', 'yes', 'correct', '1'], true) => 'True',
            in_array($normalised, ['false', 'f', 'no', 'incorrect', '0'], true) => 'False',
            default => null,
        };

        if ($value === null) {
            $question['issues'][] = $this->issue(
                'missing_answer',
                $answer === null
                    ? 'No True/False answer was found.'
                    : 'The answer "' . $this->shorten($answer) . '" is neither True nor False.',
            );
        }

        $question['answer'] = $value;
        if ($question['options'] === []) {
            $question['options'] = [
                ['label' => 'A', 'text' => 'True', 'is_correct' => $value === 'True'],
                ['label' => 'B', 'text' => 'False', 'is_correct' => $value === 'False'],
            ];
        } else {
            foreach ($question['options'] as $index => $option) {
                $question['options'][$index]['is_correct'] = strtolower($option['text']) === strtolower((string) $value);
            }
        }

        return $question;
    }

    private function finaliseMatching(array $question): array
    {
        $matching = $question['matching'];
        $columnA = array_values(array_filter($matching['column_a'], fn ($item) => trim((string) $item) !== ''));
        $columnB = array_values(array_filter($matching['column_b'], fn ($item) => trim((string) $item) !== ''));
        $pairs = $matching['pairs'];

        if ($columnA === []) {
            $question['issues'][] = $this->issue('invalid_structure', 'No Column A items were found for this matching question.');
        }

        if ($columnB === []) {
            $question['issues'][] = $this->issue('invalid_structure', 'No Column B items were found for this matching question.');
        }

        if ($pairs === []) {
            $question['issues'][] = $this->issue('missing_answer', 'No correct matches were found for this matching question.');
        }

        foreach ($pairs as $pair) {
            if (!isset($columnA[$pair['left'] - 1])) {
                $question['issues'][] = $this->issue(
                    'invalid_structure',
                    'The match "' . $pair['left'] . ' - ' . $pair['right'] . '" points at a Column A item that does not exist.',
                );
            }
            $letterIndex = ord($pair['right']) - ord('A');
            if (!isset($columnB[$letterIndex])) {
                $question['issues'][] = $this->issue(
                    'invalid_structure',
                    'The match "' . $pair['left'] . ' - ' . $pair['right'] . '" points at a Column B item that does not exist.',
                );
            }
        }

        if (count($columnB) > count($columnA) && $columnB !== [] && $columnA !== []) {
            // Distractors are legitimate in matching questions: no issue raised.
        }

        $question['matching_data'] = [
            'column_a' => $columnA,
            'column_b' => $columnB,
            'pairs' => $pairs,
        ];
        $question['options'] = [];
        $question['answer'] = $pairs === [] ? null : implode(', ', array_map(
            fn ($pair) => $pair['left'] . '-' . $pair['right'],
            $pairs,
        ));

        return $question;
    }

    private function finaliseBlank(array $question, ?string $answer): array
    {
        $answers = [];
        if ($answer !== null) {
            $answers = array_values(array_filter(array_map(
                fn ($part) => trim($part),
                preg_split('/[|;]|\s+or\s+|\s*\/\s*/iu', $answer) ?: [],
            ), fn ($part) => $part !== ''));
        }

        if ($answers === []) {
            $question['issues'][] = $this->issue('missing_answer', 'No answer was supplied for this fill-in-the-blank question.');
        }

        $question['blank_answers'] = $answers;
        $question['answer'] = $answers === [] ? null : $answers[0];
        $question['options'] = [];

        if (!$this->hasBlanks((string) $question['question_text'])) {
            $question['issues'][] = $this->issue(
                'needs_review',
                'The question is typed as fill in the blank but contains no blank line (______).',
            );
        }

        return $question;
    }

    private function finaliseEssay(array $question): array
    {
        $question['options'] = [];
        $question['answer'] = null;

        if (($question['expected_answer'] ?? null) === '' || $question['expected_answer'] === null) {
            $question['expected_answer'] = null;
        }

        return $question;
    }

    private function statusFor(array $issues): string
    {
        $codes = array_column($issues, 'code');

        foreach (['invalid_structure', 'missing_answer', 'missing_media', 'unresolved_relationship', 'possible_duplicate', 'needs_review'] as $code) {
            if (in_array($code, $codes, true)) {
                return $code;
            }
        }

        return 'valid';
    }

    /**
     * @param  array<int, array<string, mixed>>  $questions
     * @param  array<string, array<string, mixed>>  $passages
     * @return array<string, array<string, mixed>>
     */
    private function finalisePassages(array $questions): array
    {
        foreach ($questions as $index => $question) {
            $key = $question['passage_key'];
            if ($key !== null && isset($this->passages[$key])) {
                $this->passages[$key]['question_indexes'][] = $index + 1;
            }
        }

        foreach ($this->passages as $key => $passage) {
            $this->passages[$key]['content'] = trim($passage['content']);
            $questionCount = count($passage['question_indexes']);
            $this->passages[$key]['question_count'] = $questionCount;
            $this->passages[$key]['status'] = $questionCount === 0
                ? 'orphaned'
                : ($passage['confirmed'] ? 'valid' : 'needs_review');
        }

        // Sections collect their question positions for the review UI.
        foreach ($questions as $index => $question) {
            foreach ($this->sections as $sectionIndex => $section) {
                if ($section['title'] === $question['section']) {
                    $this->sections[$sectionIndex]['question_indexes'][] = $index + 1;
                }
            }
        }

        return $this->passages;
    }

    private function attachPassageSummaries(array $questions, array $passages): array
    {
        foreach ($questions as $index => $question) {
            $key = $question['passage_key'];
            if ($key === null || !isset($passages[$key])) {
                continue;
            }

            $questions[$index]['passage'] = [
                'key' => $key,
                'title' => $passages[$key]['title'],
                'instruction' => $passages[$key]['instruction'],
                'link' => $question['passage']['link'] ?? null,
                'shared_with' => array_values(array_diff($passages[$key]['question_indexes'], [$index + 1])),
            ];
        }

        return $questions;
    }

    /**
     * @param  array<int, array<string, mixed>>  $questions
     * @param  array<string, array<string, mixed>>  $passages
     * @return array<string, mixed>
     */
    private function summarise(array $questions, array $passages): array
    {
        $counts = [
            'valid' => 0,
            'needs_review' => 0,
            'missing_answer' => 0,
            'invalid_structure' => 0,
            'missing_media' => 0,
            'unresolved_relationship' => 0,
            'possible_duplicate' => 0,
        ];

        $points = 0.0;
        $images = 0;
        $tables = 0;
        $byType = [];

        foreach ($questions as $question) {
            $counts[$question['status']] = ($counts[$question['status']] ?? 0) + 1;
            $points += (float) ($question['points'] ?? 0);
            $images += count($question['images']);
            $tables += count($question['tables']);
            $byType[$question['question_type']] = ($byType[$question['question_type']] ?? 0) + 1;
        }

        $passageImages = array_sum(array_map(fn ($passage) => count($passage['images']), $passages));

        return [
            'total_questions' => count($questions),
            'by_status' => $counts,
            'by_type' => $byType,
            'valid' => $counts['valid'],
            'needs_review' => count($questions) - $counts['valid'],
            'missing_answers' => $counts['missing_answer'],
            'invalid_structures' => $counts['invalid_structure'],
            'possible_duplicates' => $counts['possible_duplicate'],
            'total_points' => $points,
            'passages' => count($passages),
            'images' => $images + $passageImages,
            'tables' => $tables,
            'sections' => count($this->sections),
        ];
    }

    // ---------------------------------------------------------------------
    // Helpers
    // ---------------------------------------------------------------------

    private function hasMatchingData(array $matching): bool
    {
        return $matching['column_a'] !== []
            || $matching['column_b'] !== []
            || $matching['pairs'] !== [];
    }

    private function hasBlanks(string $text): bool
    {
        return (bool) preg_match('/_{3,}|\.{4,}|…{2,}/u', $text);
    }

    private function looksTrueFalse(?string $answer): bool
    {
        if ($answer === null) {
            return false;
        }

        return in_array(strtolower(trim($answer)), ['true', 'false', 't', 'f', 'yes', 'no'], true);
    }

    /**
     * @return array<int, string>
     */
    private function answerLetters(?string $answer): array
    {
        if ($answer === null) {
            return [];
        }

        $letters = [];
        if (preg_match_all('/\b([A-H])\b/u', strtoupper($answer), $matches)) {
            $letters = array_values(array_unique($matches[1]));
        }

        // "an option like 'Option C'" is covered by the word-boundary match.
        sort($letters);

        return $letters;
    }

    private function join(string $existing, string $addition): string
    {
        $existing = trim($existing);
        $addition = trim($addition);
        if ($existing === '') {
            return $addition;
        }
        if ($addition === '') {
            return $existing;
        }

        return $existing . ' ' . $addition;
    }

    private function fingerprint(string $text): string
    {
        $normalised = strtolower(preg_replace('/[^a-z0-9]+/u', ' ', $text) ?? '');

        return trim($normalised);
    }

    private function shorten(string $text, int $limit = 60): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', $text) ?? '');

        return mb_strlen($text) > $limit ? mb_substr($text, 0, $limit - 1) . '…' : $text;
    }

    private function issue(string $code, string $message): array
    {
        return ['code' => $code, 'message' => $message];
    }

    private function addIssue(string $code, string $message): void
    {
        if ($this->current !== null) {
            $this->current['issues'][] = $this->issue($code, $message);
        }
    }
}
