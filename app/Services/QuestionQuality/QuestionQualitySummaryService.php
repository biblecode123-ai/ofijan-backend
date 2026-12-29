<?php

namespace App\Services\QuestionQuality;

use App\Models\Question;
use App\Models\QuestionCurriculumMapping as Mapping;
use App\Services\QuestionReview\QuestionReviewImportService;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Question bank quality numbers for the CMS dashboard.
 *
 * Everything is worked out on the server. The questions in scope are read in
 * chunks of 1,000 with only small columns (never the full text), and each
 * chunk's options, places, review items and student reports are counted with
 * grouped queries. Memory stays flat however large the bank is, and the
 * result is cached for five minutes per filter set.
 *
 * Definitions (also returned in "definitions" so the CMS can show them):
 * - valid options: choice questions with at least 2 options, none blank, and
 *   exactly one correct answer for single-answer types (multiple_choice, mcq,
 *   true_false) or at least one for other choice types; matching questions
 *   with at least 2 pairs. Blank and essay questions have no options.
 * - has answer: a correct option, a matching pair, a blank answer; essay and
 *   free-text questions do not need one and are counted as "not needed".
 * - fully mapped: at least one valid place down to topic level (from the
 *   question's own columns or an approved place). Partially mapped: a course
 *   or chapter but no topic. Unmapped: none.
 * - invalid place: a topic that is not in the given chapter, a chapter not in
 *   the given course, or a subtopic not under the topic (or a missing record).
 * - verified answer: an admin approved an AI review of the question.
 */
class QuestionQualitySummaryService
{
    public const SINGLE_ANSWER_TYPES = ['multiple_choice', 'mcq', 'true_false'];
    public const NO_ANSWER_TYPES = ['essay', 'text'];
    public const SHORT_EXPLANATION = 40;
    private const CHUNK = 1000;

    public const METRICS = [
        'missing_text', 'invalid_options', 'missing_answer', 'missing_explanation', 'short_explanation', 'missing_difficulty', 'missing_bloom_level',
        'fully_mapped', 'partially_mapped', 'unmapped', 'multiple_places', 'invalid_places', 'places_awaiting_review', 'underfilled_subtopic',
        'verified_answer', 'unverified_answer', 'answer_needs_correction', 'needs_academic_review',
        'review_pending', 'review_flagged', 'review_approved', 'review_rejected', 'review_skipped', 'review_invalid',
    ];

    private array $columns = [];
    private ?array $topics = null;
    private ?array $chapters = null;
    private ?array $subtopics = null;

    /** @param array<string, mixed> $filters */
    public function summary(array $filters, bool $fresh = false): array
    {
        $key = 'question-quality:summary:v2:'.sha1(json_encode($this->normaliseFilters($filters)));
        if ($fresh) {
            Cache::forget($key);
        }

        return Cache::remember($key, 300, function () use ($filters) {
            $t = $this->emptyTally();
            $this->walk($filters, function (array $row) use (&$t) {
                $this->count($t, $row);
            });

            return $this->present($t, $filters);
        });
    }

    /**
     * Questions that match one metric, for drilling down from the dashboard.
     *
     * @return array{data: array<int, array>, current_page: int, last_page: int, per_page: int, total: int}
     */
    public function questions(array $filters, string $metric, int $page = 1, int $perPage = 25): array
    {
        $ids = [];
        $this->walk($filters, function (array $row) use (&$ids, $metric) {
            if ($row['metrics'][$metric] ?? false) {
                $ids[] = $row['id'];
            }
        });

        $total = count($ids);
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, $page), $lastPage);
        $slice = array_slice($ids, ($page - 1) * $perPage, $perPage);

        $data = [];
        if ($slice) {
            $columns = ['id', 'question_text', 'question_type', 'course_id', 'chapter_id', 'topic_id'];
            $columns[] = $this->has('sub_topic_id') ? 'sub_topic_id' : DB::raw('NULL as sub_topic_id');
            $columns[] = $this->has('difficulty') ? 'difficulty' : DB::raw('NULL as difficulty');
            $columns[] = $this->has('bloom_level') ? 'bloom_level' : DB::raw('NULL as bloom_level');
            $questions = Question::query()->whereIn('id', $slice)->get($columns)->keyBy('id');
            foreach ($slice as $id) {
                $q = $questions[$id] ?? null;
                if (! $q) {
                    continue;
                }
                $text = trim(preg_replace('/\s+/', ' ', strip_tags((string) $q->question_text)));
                $data[] = [
                    'id' => (int) $q->id,
                    'preview' => mb_strlen($text) > 160 ? mb_substr($text, 0, 157).'...' : $text,
                    'question_type' => $q->question_type,
                    'course_id' => $q->course_id ? (int) $q->course_id : null,
                    'chapter_id' => $q->chapter_id ? (int) $q->chapter_id : null,
                    'topic_id' => $q->topic_id ? (int) $q->topic_id : null,
                    'difficulty' => $q->difficulty,
                    'bloom_level' => $q->bloom_level,
                    'sub_topic_id' => $q->sub_topic_id ? (int) $q->sub_topic_id : null,
                ];
            }
        }

        return ['data' => $data, 'current_page' => $page, 'last_page' => $lastPage, 'per_page' => $perPage, 'total' => $total];
    }

    // ─── Reading the bank ───────────────────────────────────────────────────

    /** Run $each once per question in scope, with its facts and metric flags. */
    private function walk(array $filters, callable $each): void
    {
        $subtopicCounts = $this->subtopicCounts($filters);
        $query = $this->scope($filters)->select([
            'q.id', 'q.question_type', 'q.course_id', 'q.chapter_id', 'q.topic_id',
            $this->has('sub_topic_id') ? 'q.sub_topic_id' : DB::raw('NULL as sub_topic_id'),
            $this->has('difficulty') ? 'q.difficulty' : DB::raw('NULL as difficulty'),
            $this->has('bloom_level') ? 'q.bloom_level' : DB::raw('NULL as bloom_level'),
            DB::raw("CASE WHEN (q.question_text IS NULL OR TRIM(q.question_text) = '')".
                ($this->has('question_image') ? " AND (q.question_image IS NULL OR TRIM(q.question_image) = '')" : '').
                ' THEN 0 ELSE 1 END as has_text'),
            DB::raw('COALESCE(LENGTH(TRIM(q.explanation)), 0) as explanation_length'),
        ]);

        $query->orderBy('q.id')->chunkById(self::CHUNK, function ($rows) use ($each, $filters, $subtopicCounts) {
            $ids = $rows->pluck('id')->map(fn ($v) => (int) $v)->all();
            $facts = $this->chunkFacts($ids, $filters);
            foreach ($rows as $r) {
                $each($this->describe($r, $facts, $subtopicCounts));
            }
        }, 'q.id', 'id');
    }

    /**
     * Count distinct questions per subtopic in the current scope. Direct
     * question tags and approved curriculum mappings are combined without
     * double-counting the same question/subtopic pair.
     */
    private function subtopicCounts(array $filters): array
    {
        if (! Schema::hasTable('sub_topics')) {
            return [];
        }

        $scoped = $this->scope($filters)->select('q.id');
        $pairs = null;

        if ($this->has('sub_topic_id')) {
            $pairs = DB::table('questions as q')
                ->joinSub(clone $scoped, 'scoped_questions', 'scoped_questions.id', '=', 'q.id')
                ->whereNotNull('q.sub_topic_id')
                ->selectRaw('q.id as question_id, q.sub_topic_id as sub_topic_id');
        }

        if ($this->mappingsAvailable() && $this->hasColumn('question_curriculum_mappings', 'sub_topic_id')) {
            $mapped = DB::table('question_curriculum_mappings as m')
                ->joinSub(clone $scoped, 'scoped_questions', 'scoped_questions.id', '=', 'm.question_id')
                ->where('m.status', Mapping::STATUS_APPROVED)
                ->whereNotNull('m.sub_topic_id')
                ->selectRaw('m.question_id as question_id, m.sub_topic_id as sub_topic_id');
            if ($this->hasColumn('question_curriculum_mappings', 'deleted_at')) {
                $mapped->whereNull('m.deleted_at');
            }
            $pairs = $pairs ? $pairs->union($mapped) : $mapped;
        }

        if (! $pairs) {
            return [];
        }

        return DB::query()
            ->fromSub($pairs, 'question_subtopics')
            ->select('sub_topic_id', DB::raw('COUNT(DISTINCT question_id) as question_count'))
            ->groupBy('sub_topic_id')
            ->pluck('question_count', 'sub_topic_id')
            ->map(fn ($count) => (int) $count)
            ->all();
    }

    /** The questions the filters select, as a query on `questions q`. */
    private function scope(array $f): Builder
    {
        $q = DB::table('questions as q');
        if ($this->has('deleted_at')) {
            $q->whereNull('q.deleted_at');
        }

        if (! empty($f['department_id'])) {
            $d = (int) $f['department_id'];
            $examsHaveDeletedAt = $this->hasColumn('exams', 'deleted_at');
            $q->where(function ($w) use ($d, $examsHaveDeletedAt) {
                $w->whereIn('q.course_id', fn ($s) => $s->select('course_id')->from('course_department')->where('department_id', $d))
                    ->orWhereIn('q.id', function ($s) use ($d, $examsHaveDeletedAt) {
                        $s->select('eq.question_id')->from('exam_questions as eq')
                            ->join('exams as e', 'e.id', '=', 'eq.exam_id')
                            ->where('e.department_id', $d);
                        if ($examsHaveDeletedAt) {
                            $s->whereNull('e.deleted_at');
                        }
                    });
            });
        }

        $mappings = $this->mappingsAvailable();
        foreach (['course_id', 'chapter_id', 'topic_id', 'sub_topic_id'] as $col) {
            if (empty($f[$col]) || ($col === 'sub_topic_id' && ! $this->has('sub_topic_id') && ! $mappings)) {
                continue;
            }
            $v = (int) $f[$col];
            $q->where(function ($w) use ($col, $v, $mappings) {
                if ($col !== 'sub_topic_id' || $this->has('sub_topic_id')) {
                    $w->where("q.{$col}", $v);
                }
                if ($mappings) {
                    $w->orWhereIn('q.id', fn ($s) => $s->select('question_id')->from('question_curriculum_mappings')
                        ->where($col, $v)->where('status', Mapping::STATUS_APPROVED));
                }
            });
        }

        if (! empty($f['exam_id'])) {
            $q->whereIn('q.id', fn ($s) => $s->select('question_id')->from('exam_questions')->where('exam_id', (int) $f['exam_id']));
        }

        if (! empty($f['question_type'])) {
            $f['question_type'] === 'unset'
                ? $q->where(fn ($w) => $w->whereNull('q.question_type')->orWhere('q.question_type', ''))
                : $q->where('q.question_type', $f['question_type']);
        }

        if ((! empty($f['batch_id']) || ! empty($f['review_status'])) && $this->reviewAvailable()) {
            $q->whereIn('q.id', function ($s) use ($f) {
                $s->select('question_id')->from('question_review_items');
                if (! empty($f['batch_id'])) {
                    $s->where('batch_id', (int) $f['batch_id']);
                }
                if (! empty($f['review_status'])) {
                    $s->where('status', $f['review_status']);
                }
            });
        }

        return $q;
    }

    /** Options, places, review items and reports for one chunk of questions. */
    private function chunkFacts(array $ids, array $filters): array
    {
        $facts = ['options' => [], 'pairs' => [], 'blank' => [], 'places' => [], 'items' => [], 'reports' => []];

        $opt = DB::table('question_options')->whereIn('question_id', $ids);
        if ($this->hasColumn('question_options', 'deleted_at')) {
            $opt->whereNull('deleted_at');
        }
        foreach ($opt->groupBy('question_id')->get([
            'question_id',
            DB::raw('COUNT(*) as n'),
            DB::raw('SUM(CASE WHEN is_correct = 1 THEN 1 ELSE 0 END) as correct'),
            DB::raw("SUM(CASE WHEN option_text IS NULL OR TRIM(option_text) = '' THEN 1 ELSE 0 END) as blank"),
        ]) as $r) {
            $facts['options'][(int) $r->question_id] = ['n' => (int) $r->n, 'correct' => (int) $r->correct, 'blank' => (int) $r->blank];
        }

        if (Schema::hasTable('matching_pairs')) {
            $mp = DB::table('matching_pairs')->whereIn('question_id', $ids);
            if ($this->hasColumn('matching_pairs', 'deleted_at')) {
                $mp->whereNull('deleted_at');
            }
            foreach ($mp->groupBy('question_id')->get(['question_id', DB::raw('COUNT(*) as n')]) as $r) {
                $facts['pairs'][(int) $r->question_id] = (int) $r->n;
            }
        }
        if (Schema::hasTable('blank_answers')) {
            $ba = DB::table('blank_answers')->whereIn('question_id', $ids)
                ->whereNotNull('correct_answer')->whereRaw("TRIM(correct_answer) <> ''");
            if ($this->hasColumn('blank_answers', 'deleted_at')) {
                $ba->whereNull('deleted_at');
            }
            foreach ($ba->distinct()->pluck('question_id') as $qid) {
                $facts['blank'][(int) $qid] = true;
            }
        }

        if ($this->mappingsAvailable()) {
            foreach (DB::table('question_curriculum_mappings')->whereIn('question_id', $ids)
                ->whereIn('status', [Mapping::STATUS_APPROVED, Mapping::STATUS_SUGGESTED])
                ->get(['question_id', 'status', 'course_id', 'chapter_id', 'topic_id', 'sub_topic_id']) as $m) {
                $facts['places'][(int) $m->question_id][] = $m;
            }
        }

        if ($this->reviewAvailable()) {
            $items = DB::table('question_review_items')->whereIn('question_id', $ids);
            if (! empty($filters['batch_id'])) {
                $items->where('batch_id', (int) $filters['batch_id']);
            }
            foreach ($items->get(['question_id', 'status', 'changed_fields', 'quality_flags', 'places']) as $i) {
                $facts['items'][(int) $i->question_id][] = [
                    'status' => $i->status,
                    'changed' => json_decode((string) $i->changed_fields, true) ?: [],
                    'flags' => json_decode((string) $i->quality_flags, true) ?: [],
                    'places' => ! empty(json_decode((string) $i->places, true)),
                ];
            }
        }

        if (Schema::hasTable('question_feedback')) {
            $fb = DB::table('question_feedback')->whereIn('question_id', $ids);
            if ($this->hasColumn('question_feedback', 'status')) {
                $fb->whereIn('status', ['pending', 'open', 'in_review']);
            }
            foreach ($fb->get(['question_id', 'feedback_type']) as $r) {
                $facts['reports'][(int) $r->question_id][] = (string) $r->feedback_type;
            }
        }

        return $facts;
    }

    /** One question's facts and the metrics it counts towards. */
    private function describe(object $r, array $facts, array $subtopicCounts = []): array
    {
        $id = (int) $r->id;
        $type = $r->question_type ?: null;
        $opt = $facts['options'][$id] ?? null;
        $pairs = $facts['pairs'][$id] ?? 0;

        $kind = match (true) {
            in_array($type, self::NO_ANSWER_TYPES, true) => 'free',
            $type === 'matching' => 'matching',
            $type === 'blank' => 'blank',
            default => 'choice',
        };

        $answerNeeded = $kind !== 'free';
        $hasAnswer = match ($kind) {
            'choice' => ($opt['correct'] ?? 0) > 0,
            'matching' => $pairs > 0,
            'blank' => isset($facts['blank'][$id]),
            default => false,
        };
        $optionsApply = in_array($kind, ['choice', 'matching'], true);
        $validOptions = match ($kind) {
            'choice' => $opt !== null && $opt['n'] >= 2 && $opt['blank'] === 0
                && (in_array($type, self::SINGLE_ANSWER_TYPES, true) ? $opt['correct'] === 1 : $opt['correct'] >= 1),
            'matching' => $pairs >= 2,
            default => true,
        };

        // Places: the question's own columns plus approved places.
        $places = [];
        $invalid = 0;
        if ($r->course_id || $r->chapter_id || $r->topic_id) {
            $places[] = ['course' => $r->course_id, 'chapter' => $r->chapter_id, 'topic' => $r->topic_id, 'sub' => $r->sub_topic_id];
        }
        $approved = 0;
        $suggested = 0;
        foreach ($facts['places'][$id] ?? [] as $m) {
            if ($m->status === Mapping::STATUS_SUGGESTED) {
                $suggested++;
                continue;
            }
            $approved++;
            $places[] = ['course' => $m->course_id, 'chapter' => $m->chapter_id, 'topic' => $m->topic_id, 'sub' => $m->sub_topic_id];
        }
        $topicLevel = false;
        $anyLevel = false;
        foreach ($places as $p) {
            $ok = $this->chainValid($p);
            if (! $ok) {
                $invalid++;
                continue;
            }
            $anyLevel = $anyLevel || $p['course'] || $p['chapter'] || $p['topic'];
            $topicLevel = $topicLevel || (bool) $p['topic'];
        }
        // A question's own columns and its primary place are the same place;
        // count distinct places so the primary isn't counted twice.
        $distinct = count(array_unique(array_map(fn ($p) => implode('-', [(int) $p['course'], (int) $p['chapter'], (int) $p['topic'], (int) $p['sub']]), $places)));

        $items = $facts['items'][$id] ?? [];
        $statuses = array_column($items, 'status');
        $reports = $facts['reports'][$id] ?? [];
        $verified = in_array('approved', $statuses, true);
        $open = array_values(array_filter($items, fn ($i) => in_array($i['status'], ['pending', 'flagged'], true)));
        $answerFix = in_array('wrong_answer', $reports, true);
        $academic = in_array('flagged', $statuses, true) || $reports !== [];
        foreach ($open as $i) {
            $answerFix = $answerFix || in_array('wrong_answer_key', $i['flags'], true)
                || array_intersect(['options', 'answer', 'blank_answer', 'matching_pairs'], $i['changed']) !== [];
            $academic = $academic || array_intersect(['ambiguous_wording', 'outdated', 'duplicate', 'other'], $i['flags']) !== [];
        }
        $placesWaiting = $suggested > 0 || array_filter($open, fn ($i) => $i['places']) !== [];

        $explanation = (int) $r->explanation_length;
        $subtopicIds = [];
        if (! empty($r->sub_topic_id)) {
            $subtopicIds[] = (int) $r->sub_topic_id;
        }
        foreach ($facts['places'][$id] ?? [] as $place) {
            if ($place->status === Mapping::STATUS_APPROVED && ! empty($place->sub_topic_id)) {
                $subtopicIds[] = (int) $place->sub_topic_id;
            }
        }
        $underfilledSubtopic = false;
        $subtopicQuestionCounts = [];
        foreach (array_unique($subtopicIds) as $subtopicId) {
            $subtopicQuestionCounts[$subtopicId] = (int) ($subtopicCounts[$subtopicId] ?? 0);
            if ($subtopicQuestionCounts[$subtopicId] < 10) {
                $underfilledSubtopic = true;
            }
        }

        return [
            'subtopic_question_counts' => $subtopicQuestionCounts,
            'id' => $id,
            'type' => $type ?? 'unset',
            'difficulty' => $r->difficulty ?: 'unset',
            'bloom_level' => $r->bloom_level ?: 'unset',
            'course_id' => $r->course_id ? (int) $r->course_id : null,
            'answer_needed' => $answerNeeded,
            'options_apply' => $optionsApply,
            'metrics' => [
                'missing_text' => ! $r->has_text,
                'invalid_options' => $optionsApply && ! $validOptions,
                'missing_answer' => $answerNeeded && ! $hasAnswer,
                'missing_explanation' => $explanation === 0,
                'short_explanation' => $explanation > 0 && $explanation < self::SHORT_EXPLANATION,
                'missing_difficulty' => trim((string) ($r->difficulty ?? '')) === '',
                'missing_bloom_level' => trim((string) ($r->bloom_level ?? '')) === '',
                'underfilled_subtopic' => $underfilledSubtopic,
                'fully_mapped' => $topicLevel,
                'partially_mapped' => ! $topicLevel && $anyLevel,
                'unmapped' => ! $topicLevel && ! $anyLevel,
                'multiple_places' => $distinct > 1,
                'invalid_places' => $invalid > 0,
                'places_awaiting_review' => $placesWaiting,
                'verified_answer' => $answerNeeded && $verified,
                'unverified_answer' => $answerNeeded && ! $verified,
                'answer_needs_correction' => $answerFix,
                'needs_academic_review' => $academic,
                'review_pending' => in_array('pending', $statuses, true),
                'review_flagged' => in_array('flagged', $statuses, true),
                'review_approved' => $verified,
                'review_rejected' => in_array('rejected', $statuses, true),
                'review_skipped' => in_array('skipped', $statuses, true),
                'review_invalid' => in_array('invalid', $statuses, true),
            ],
            'item_statuses' => $statuses,
        ];
    }

    private function chainValid(array $p): bool
    {
        $this->loadCurriculum();
        if ($p['sub']) {
            $topic = $this->subtopics[(int) $p['sub']] ?? null;
            if ($topic === null || ($p['topic'] && $topic !== (int) $p['topic'])) {
                return false;
            }
        }
        if ($p['topic']) {
            $chapter = $this->topics[(int) $p['topic']] ?? null;
            if ($chapter === null || ($p['chapter'] && $chapter !== (int) $p['chapter'])) {
                return false;
            }
            $p['chapter'] = $p['chapter'] ?: $chapter;
        }
        if ($p['chapter']) {
            $course = $this->chapters[(int) $p['chapter']] ?? null;
            if ($course === null || ($p['course'] && $course !== (int) $p['course'])) {
                return false;
            }
        }

        return true;
    }

    private function loadCurriculum(): void
    {
        if ($this->topics !== null) {
            return;
        }
        $live = fn (string $table) => DB::table($table)->when($this->hasColumn($table, 'deleted_at'), fn ($q) => $q->whereNull('deleted_at'));
        $this->chapters = $live('chapters')->pluck('course_id', 'id')->map(fn ($v) => (int) $v)->all();
        $this->topics = $live('topics')->pluck('chapter_id', 'id')->map(fn ($v) => (int) $v)->all();
        $this->subtopics = Schema::hasTable('sub_topics')
            ? $live('sub_topics')->pluck('topic_id', 'id')->map(fn ($v) => (int) $v)->all()
            : [];
    }

    // ─── Counting ───────────────────────────────────────────────────────────

    private function emptyTally(): array
    {
        return [
            'total' => 0, 'answer_needed' => 0, 'options_apply' => 0,
            'metrics' => array_fill_keys(self::METRICS, 0),
            'by_course' => [], 'by_type' => [], 'by_difficulty' => [],
            'review_items' => [],
            'underfilled_subtopics' => [],
        ];
    }

    private function count(array &$t, array $row): void
    {
        $t['total']++;
        $t['answer_needed'] += $row['answer_needed'] ? 1 : 0;
        $t['options_apply'] += $row['options_apply'] ? 1 : 0;
        foreach ($row['metrics'] as $k => $on) {
            $t['metrics'][$k] += $on ? 1 : 0;
        }
        foreach ($row['item_statuses'] as $s) {
            $t['review_items'][$s] = ($t['review_items'][$s] ?? 0) + 1;
        }
        foreach ($row['subtopic_question_counts'] ?? [] as $subtopicId => $questionCount) {
            if ($questionCount < 10) {
                $t['underfilled_subtopics'][(int) $subtopicId] = (int) $questionCount;
            }
        }

        $t['by_type'][$row['type']] = ($t['by_type'][$row['type']] ?? 0) + 1;
        $t['by_difficulty'][$row['difficulty']] = ($t['by_difficulty'][$row['difficulty']] ?? 0) + 1;

        $c = $row['course_id'] ?? 0;
        $t['by_course'][$c] ??= ['total' => 0, 'missing_answer' => 0, 'missing_explanation' => 0, 'fully_mapped' => 0, 'needs_academic_review' => 0];
        $t['by_course'][$c]['total']++;
        foreach (['missing_answer', 'missing_explanation', 'fully_mapped', 'needs_academic_review'] as $k) {
            $t['by_course'][$c][$k] += $row['metrics'][$k] ? 1 : 0;
        }
    }

    private function present(array $t, array $filters): array
    {
        $m = $t['metrics'];
        $total = $t['total'];

        $courseNames = DB::table('courses')->whereIn('id', array_filter(array_keys($t['by_course'])))->pluck('name', 'id');
        $byCourse = [];
        foreach ($t['by_course'] as $id => $row) {
            $byCourse[] = ['course_id' => $id ?: null, 'course_name' => $id ? ($courseNames[$id] ?? "Course {$id}") : 'No course'] + $row;
        }
        usort($byCourse, fn ($a, $b) => $b['total'] <=> $a['total']);

        arsort($t['by_type']);
        arsort($t['by_difficulty']);

        $underfilledSubtopics = [];
        if ($t['underfilled_subtopics'] !== []) {
            $names = Schema::hasTable('sub_topics')
                ? DB::table('sub_topics')->whereIn('id', array_keys($t['underfilled_subtopics']))->pluck('name', 'id')
                : collect();
            foreach ($t['underfilled_subtopics'] as $id => $questionCount) {
                $underfilledSubtopics[] = [
                    'id' => (int) $id,
                    'name' => $names[$id] ?? "Subtopic {$id}",
                    'question_count' => (int) $questionCount,
                ];
            }
            usort($underfilledSubtopics, fn ($a, $b) => $a['question_count'] <=> $b['question_count'] ?: strcmp($a['name'], $b['name']));
        }

        return [
            'filters' => $this->normaliseFilters($filters),
            'generated_at' => now()->toIso8601String(),
            'total' => $total,
            'underfilled_subtopics' => $underfilledSubtopics,
            'completeness' => [
                'with_text' => $total - $m['missing_text'],
                'missing_text' => $m['missing_text'],
                'options_apply' => $t['options_apply'],
                'with_valid_options' => $t['options_apply'] - $m['invalid_options'],
                'invalid_options' => $m['invalid_options'],
                'answer_needed' => $t['answer_needed'],
                'with_answer' => $t['answer_needed'] - $m['missing_answer'],
                'missing_answer' => $m['missing_answer'],
                'answer_not_needed' => $total - $t['answer_needed'],
                'with_explanation' => $total - $m['missing_explanation'],
                'missing_explanation' => $m['missing_explanation'],
                'missing_difficulty' => $m['missing_difficulty'],
                'missing_bloom_level' => $m['missing_bloom_level'],
                'underfilled_subtopic' => $m['underfilled_subtopic'],
            ],
            'classification' => [
                'fully_mapped' => $m['fully_mapped'],
                'partially_mapped' => $m['partially_mapped'],
                'unmapped' => $m['unmapped'],
                'multiple_places' => $m['multiple_places'],
                'invalid_places' => $m['invalid_places'],
                'places_awaiting_review' => $m['places_awaiting_review'],
            ],
            'verification' => [
                'verified_answer' => $m['verified_answer'],
                'unverified_answer' => $m['unverified_answer'],
                'answer_needs_correction' => $m['answer_needs_correction'],
                'complete_explanation' => $total - $m['missing_explanation'] - $m['short_explanation'],
                'short_explanation' => $m['short_explanation'],
                'needs_academic_review' => $m['needs_academic_review'],
            ],
            'workflow' => $this->workflow($t, $filters),
            'by_course' => $byCourse,
            'by_type' => $t['by_type'],
            'by_difficulty' => $t['by_difficulty'],
            'definitions' => [
                'valid_options' => 'Choice questions: at least 2 options, none blank, exactly one correct for single-answer types. Matching: at least 2 pairs.',
                'answer_not_needed' => 'Essay and free-text questions have no fixed answer.',
                'fully_mapped' => 'At least one valid curriculum place down to topic level.',
                'invalid_places' => 'A place whose topic, chapter or subtopic does not sit under the one above it, or no longer exists.',
                'verified_answer' => 'An admin approved an AI review of this question.',
                'short_explanation' => 'Explanation shorter than '.self::SHORT_EXPLANATION.' characters (protected real-exam text is stored encrypted, so it is never counted as short).',
                'missing_difficulty' => 'Question has no difficulty classification.',
                'missing_bloom_level' => 'Question has no Bloom taxonomy level.',
                'underfilled_subtopic' => 'Question belongs to a subtopic with fewer than 10 questions in the selected department/filter scope.',
                'workflow' => 'Question counts can add up to more than the total when a question was in several batches.',
            ],
        ];
    }

    private function workflow(array $t, array $filters): array
    {
        $exports = ['packages' => 0, 'questions' => 0];
        if (Schema::hasTable('question_review_exports')) {
            $q = DB::table('question_review_exports');
            if (! empty($filters['department_id'])) {
                $q->where('department_id', (int) $filters['department_id']);
            }
            $row = $q->selectRaw('COUNT(*) as packages, COALESCE(SUM(question_count), 0) as questions')->first();
            $exports = ['packages' => (int) $row->packages, 'questions' => (int) $row->questions];
        }

        $batches = [];
        if ($this->reviewAvailable()) {
            $q = DB::table('question_review_batches');
            if (! empty($filters['department_id'])) {
                $q->where('department_id', (int) $filters['department_id']);
            }
            if (! empty($filters['batch_id'])) {
                $q->where('id', (int) $filters['batch_id']);
            }
            $batches = $q->selectRaw('status, COUNT(*) as n')->groupBy('status')->pluck('n', 'status')->map(fn ($v) => (int) $v)->all();
        }

        $items = $t['review_items'];

        return [
            'exported_packages' => $exports['packages'],
            'exported_questions' => $exports['questions'],
            'imported_questions' => array_sum($items),
            'awaiting_approval' => ($items['pending'] ?? 0) + ($items['flagged'] ?? 0),
            'flagged' => $items['flagged'] ?? 0,
            'approved' => $items['approved'] ?? 0,
            'rejected' => $items['rejected'] ?? 0,
            'skipped' => $items['skipped'] ?? 0,
            'failed_validation' => $items['invalid'] ?? 0,
            'batches' => [
                'in_review' => $batches['in_review'] ?? 0,
                'completed' => $batches['completed'] ?? 0,
                'cancelled' => $batches['cancelled'] ?? 0,
            ],
        ];
    }

    // ─── Helpers ────────────────────────────────────────────────────────────

    public function normaliseFilters(array $f): array
    {
        $out = [];
        foreach (['department_id', 'course_id', 'chapter_id', 'topic_id', 'sub_topic_id', 'exam_id', 'batch_id'] as $k) {
            if (! empty($f[$k])) {
                $out[$k] = (int) $f[$k];
            }
        }
        foreach (['question_type', 'review_status'] as $k) {
            if (! empty($f[$k])) {
                $out[$k] = (string) $f[$k];
            }
        }
        ksort($out);

        return $out;
    }

    private function mappingsAvailable(): bool
    {
        return Schema::hasTable('question_curriculum_mappings');
    }

    private function reviewAvailable(): bool
    {
        return app(QuestionReviewImportService::class)->available();
    }

    private function has(string $column): bool
    {
        return $this->hasColumn('questions', $column);
    }

    private function hasColumn(string $table, string $column): bool
    {
        return $this->columns["{$table}.{$column}"] ??= Schema::hasTable($table) && Schema::hasColumn($table, $column);
    }
}
