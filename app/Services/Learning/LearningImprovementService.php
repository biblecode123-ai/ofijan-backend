<?php

namespace App\Services\Learning;

use App\Models\User;
use App\Services\Question\QuestionMappingService;
use App\Services\ShortNote\ShortNoteFinder;
use App\Services\ShortNote\ShortNoteWorkflowService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * "My Learning Improvement": one student's results across their finished
 * attempts, by department, course, chapter, topic, subtopic, exam and date.
 *
 * Counting rules:
 * - Each question counts once in overall totals, judged by its latest
 *   answer. Retries never add to the totals.
 * - A question filed under several curriculum places counts in each of
 *   those places, but still once in the overall totals and once per place
 *   (two places in the same course count once for that course).
 * - Unanswered is kept apart from incorrect: a question is unanswered only
 *   if the student never answered it in any attempt.
 * - Only questions an attempt was allowed to show count (capped attempts).
 * - One wrong answer never makes an area weak. An area is "needs work"
 *   only when it has at least MIN_ANSWERED answered questions with accuracy
 *   below WEAK_ACCURACY, or two or more questions each missed in two or
 *   more attempts.
 *
 * Read-only. Nothing here is shown to anyone but the student.
 */
class LearningImprovementService
{
    public const MIN_ANSWERED = 3;
    public const WEAK_ACCURACY = 60.0;
    public const STRONG_ACCURACY = 80.0;
    private const MAX_ATTEMPTS = 1000;
    private const LEVELS = ['course' => 'course_id', 'chapter' => 'chapter_id', 'topic' => 'topic_id', 'subtopic' => 'sub_topic_id'];

    public function __construct(
        private QuestionMappingService $mappings,
        private ShortNoteWorkflowService $notes,
        private ShortNoteFinder $finder,
    ) {
    }

    /**
     * Allowed filters: department_id, course_id, chapter_id, topic_id,
     * sub_topic_id, exam_id, from (Y-m-d), to (Y-m-d).
     */
    public function summary(User $user, array $filters = []): array
    {
        $data = $this->collect($user, $filters);
        $questions = $data['questions'];

        $overall = $this->stats(array_keys($questions), $questions);
        $levels = [];
        foreach (self::LEVELS as $level => $field) {
            $levels[$level] = $this->levelRows($data['nodes'][$level], $questions, $level);
        }

        return [
            'filters' => $data['filters'],
            'rules' => [
                'counted_once' => true,
                'min_answered_for_weak' => self::MIN_ANSWERED,
                'weak_below_accuracy' => self::WEAK_ACCURACY,
                'strong_from_accuracy' => self::STRONG_ACCURACY,
            ],
            'overall' => $overall,
            'progress' => $this->progress($questions),
            'by_level' => $levels,
            'by_exam' => $this->byExam($data['attempts'], $data['events']),
            'timeline' => $this->timeline($data['attempts'], $data['events']),
            'recommendations' => $this->recommendations($levels, $data['nodes'], $questions, $user),
        ];
    }

    /**
     * Question history, one row per question, newest activity first.
     * Extra filter: status = correct | incorrect | unanswered | repeated | improved.
     */
    public function history(User $user, array $filters = [], int $page = 1, int $perPage = 25): array
    {
        $data = $this->collect($user, $filters);
        $questions = $data['questions'];
        $status = $filters['status'] ?? null;

        $rows = array_filter($questions, function ($q) use ($status) {
            return match ($status) {
                'correct', 'incorrect', 'unanswered' => $q['latest'] === $status,
                'repeated' => $q['times_wrong'] >= 2,
                'improved' => $q['first'] === 'incorrect' && $q['latest'] === 'correct',
                default => true,
            };
        });
        usort($rows, fn ($a, $b) => [$b['last_seen_at'], $b['id']] <=> [$a['last_seen_at'], $a['id']]);

        $total = count($rows);
        $perPage = max(1, min(100, $perPage));
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = max(1, min($page, $lastPage));
        $slice = array_slice($rows, ($page - 1) * $perPage, $perPage);

        $ids = array_column($slice, 'id');
        $texts = $ids ? DB::table('questions')->whereIn('id', $ids)->pluck('question_text', 'id') : collect();
        $placeRows = [];
        foreach ($slice as $q) {
            foreach ($q['places'] as $i => $p) {
                $placeRows[] = $p + ['_q' => $q['id'], '_i' => $i];
            }
        }
        $labels = [];
        foreach ($this->notes->withNames($placeRows) as $p) {
            $labels[$p['_q']][] = ['role' => $p['role'], 'label' => $p['label']];
        }

        return [
            'items' => array_map(fn ($q) => [
                'question_id' => $q['id'],
                'question_excerpt' => $this->excerpt($texts[$q['id']] ?? null),
                'latest_status' => $q['latest'],
                'first_status' => $q['first'],
                'times_seen' => $q['times_seen'],
                'times_answered' => $q['times_answered'],
                'times_wrong' => $q['times_wrong'],
                'first_seen_at' => $q['first_seen_at'],
                'last_seen_at' => $q['last_seen_at'],
                'last_attempt_id' => $q['last_attempt_id'],
                'places' => $labels[$q['id']] ?? [],
            ], $slice),
            'total' => $total,
            'current_page' => $page,
            'last_page' => $lastPage,
            'per_page' => $perPage,
        ];
    }

    /* ------------------------------------------------------------------ */

    /**
     * Load the student's finished attempts and build, per question, the
     * timeline of what happened to it, plus the curriculum nodes it counts in.
     */
    private function collect(User $user, array $filters): array
    {
        $f = $this->cleanFilters($filters);

        $attempts = DB::table('exam_attempts')
            ->where('user_id', $user->id)
            ->where('status', 'completed')
            ->when($f['exam_id'], fn ($q, $id) => $q->where('exam_id', $id))
            ->when($f['from'], fn ($q, $d) => $q->where('completed_at', '>=', $d . ' 00:00:00'))
            ->when($f['to'], fn ($q, $d) => $q->where('completed_at', '<=', $d . ' 23:59:59'))
            ->orderByDesc('completed_at')->orderByDesc('id')
            ->limit(self::MAX_ATTEMPTS)
            ->get(['id', 'exam_id', 'completed_at', 'access_question_ids'])
            ->reverse()->values();

        $empty = ['filters' => $f, 'attempts' => [], 'events' => [], 'questions' => [], 'nodes' => array_fill_keys(array_keys(self::LEVELS), [])];
        if ($attempts->isEmpty()) {
            return $empty;
        }

        $examIds = $attempts->pluck('exam_id')->unique()->values()->all();
        $examQuestions = DB::table('exam_questions')->whereIn('exam_id', $examIds)->get(['exam_id', 'question_id'])
            ->groupBy('exam_id')->map(fn ($rows) => $rows->pluck('question_id')->map(fn ($v) => (int) $v)->unique()->values()->all());

        $answerCols = array_values(array_intersect(
            ['id', 'attempt_id', 'question_id', 'selected_option_id', 'selected_option', 'answer_text', 'is_correct', 'answered_at'],
            Schema::getColumnListing('student_answers')
        ));
        $answers = [];
        foreach ($attempts->pluck('id')->chunk(500) as $chunk) {
            $rows = DB::table('student_answers')->whereIn('attempt_id', $chunk->all())
                ->when(Schema::hasColumn('student_answers', 'deleted_at'), fn ($q) => $q->whereNull('deleted_at'))
                ->orderBy('id')->get($answerCols);
            foreach ($rows as $r) {
                // The last row for a question in an attempt is its answer.
                $answers[(int) $r->attempt_id][(int) $r->question_id] = $r;
            }
        }

        // What each attempt showed and how each question went in it.
        $events = [];
        $attemptRows = [];
        foreach ($attempts as $a) {
            $shown = $examQuestions[$a->exam_id] ?? [];
            $cap = $a->access_question_ids ? json_decode($a->access_question_ids, true) : null;
            if (is_array($cap) && $cap) {
                $allowed = array_flip(array_map('intval', $cap));
                $shown = array_values(array_filter($shown, fn ($id) => isset($allowed[$id])));
            }
            $at = $a->completed_at ? (string) $a->completed_at : null;
            $attemptRows[] = ['id' => (int) $a->id, 'exam_id' => (int) $a->exam_id, 'completed_at' => $at];
            foreach ($shown as $qid) {
                $row = $answers[(int) $a->id][$qid] ?? null;
                $status = (! $row || \App\Services\Performance\LatestAnswerSelector::isUnanswered($row))
                    ? 'unanswered'
                    : ($row->is_correct ? 'correct' : 'incorrect');
                $events[$qid][] = ['attempt_id' => (int) $a->id, 'exam_id' => (int) $a->exam_id, 'at' => $at, 'status' => $status];
            }
        }

        if (! $events) {
            return ['attempts' => $attemptRows] + $empty;
        }

        $places = $this->mappings->locationsForQuestions(array_keys($events));
        $deptCourses = $f['department_id']
            ? array_flip(DB::table('course_department')->where('department_id', $f['department_id'])->pluck('course_id')->map(fn ($v) => (int) $v)->all())
            : null;

        $questions = [];
        $nodes = array_fill_keys(array_keys(self::LEVELS), []);
        foreach ($events as $qid => $list) {
            $kept = array_values(array_filter($places[$qid] ?? [], fn ($p) => $this->placeMatches($p, $f, $deptCourses)));
            $filtered = $f['department_id'] || $f['course_id'] || $f['chapter_id'] || $f['topic_id'] || $f['sub_topic_id'];
            if ($filtered && ! $kept) {
                continue;
            }

            $answered = array_values(array_filter($list, fn ($e) => $e['status'] !== 'unanswered'));
            $last = end($list);
            $questions[$qid] = [
                'id' => $qid,
                'places' => $kept,
                'latest' => $answered ? end($answered)['status'] : 'unanswered',
                'first' => $answered ? $answered[0]['status'] : 'unanswered',
                'times_seen' => count($list),
                'times_answered' => count($answered),
                'times_wrong' => count(array_filter($answered, fn ($e) => $e['status'] === 'incorrect')),
                'first_seen_at' => $list[0]['at'],
                'last_seen_at' => $last['at'],
                'last_attempt_id' => $last['attempt_id'],
            ];

            // Count the question once in every node any of its places reach.
            foreach ($kept as $p) {
                foreach (self::LEVELS as $level => $field) {
                    if (empty($p[$field])) {
                        break;
                    }
                    $key = $this->nodeKey($p, $level);
                    $nodes[$level][$key]['place'] = $this->nodePlace($p, $level);
                    $nodes[$level][$key]['questions'][$qid] = true;
                }
            }
        }

        return ['filters' => $f, 'attempts' => $attemptRows, 'events' => $events, 'questions' => $questions, 'nodes' => $nodes];
    }

    private function cleanFilters(array $filters): array
    {
        $int = fn ($k) => isset($filters[$k]) && is_numeric($filters[$k]) && (int) $filters[$k] > 0 ? (int) $filters[$k] : null;
        $date = fn ($k) => isset($filters[$k]) && is_string($filters[$k]) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $filters[$k]) ? $filters[$k] : null;

        return [
            'department_id' => $int('department_id'),
            'course_id' => $int('course_id'),
            'chapter_id' => $int('chapter_id'),
            'topic_id' => $int('topic_id'),
            'sub_topic_id' => $int('sub_topic_id'),
            'exam_id' => $int('exam_id'),
            'from' => $date('from'),
            'to' => $date('to'),
        ];
    }

    private function placeMatches(array $p, array $f, ?array $deptCourses): bool
    {
        if ($deptCourses !== null && ! isset($deptCourses[(int) $p['course_id']])) {
            return false;
        }
        foreach (['course_id', 'chapter_id', 'topic_id', 'sub_topic_id'] as $k) {
            if ($f[$k] && (int) ($p[$k] ?? 0) !== $f[$k]) {
                return false;
            }
        }

        return true;
    }

    private function nodeKey(array $p, string $level): string
    {
        $parts = [];
        foreach (self::LEVELS as $l => $field) {
            $parts[] = (int) ($p[$field] ?? 0);
            if ($l === $level) {
                break;
            }
        }

        return implode('-', $parts);
    }

    private function nodePlace(array $p, string $level): array
    {
        $out = ['course_id' => null, 'chapter_id' => null, 'topic_id' => null, 'sub_topic_id' => null];
        foreach (self::LEVELS as $l => $field) {
            $out[$field] = $p[$field] ?? null;
            if ($l === $level) {
                break;
            }
        }

        return $out;
    }

    /** Totals for a set of questions, each counted once by its latest answer. */
    private function stats(array $ids, array $questions): array
    {
        $c = ['questions' => 0, 'correct' => 0, 'incorrect' => 0, 'unanswered' => 0, 'first_correct' => 0, 'first_answered' => 0, 'repeated_mistakes' => 0, 'improved' => 0, 'slipped' => 0];
        foreach ($ids as $id) {
            $q = $questions[$id] ?? null;
            if (! $q) {
                continue;
            }
            $c['questions']++;
            $c[$q['latest']]++;
            if ($q['first'] !== 'unanswered') {
                $c['first_answered']++;
                $c['first_correct'] += $q['first'] === 'correct' ? 1 : 0;
            }
            $c['repeated_mistakes'] += $q['times_wrong'] >= 2 ? 1 : 0;
            if ($q['times_answered'] >= 2) {
                $c['improved'] += ($q['first'] === 'incorrect' && $q['latest'] === 'correct') ? 1 : 0;
                $c['slipped'] += ($q['first'] === 'correct' && $q['latest'] === 'incorrect') ? 1 : 0;
            }
        }
        $answered = $c['correct'] + $c['incorrect'];
        $accuracy = $answered ? round($c['correct'] * 100 / $answered, 1) : null;
        $firstAccuracy = $c['first_answered'] ? round($c['first_correct'] * 100 / $c['first_answered'], 1) : null;

        return [
            'questions' => $c['questions'],
            'answered' => $answered,
            'correct' => $c['correct'],
            'incorrect' => $c['incorrect'],
            'unanswered' => $c['unanswered'],
            'accuracy' => $accuracy,
            'first_try_accuracy' => $firstAccuracy,
            'repeated_mistakes' => $c['repeated_mistakes'],
            'improved' => $c['improved'],
            'slipped' => $c['slipped'],
            'state' => $this->state($answered, $accuracy, $firstAccuracy, $c['repeated_mistakes']),
        ];
    }

    /**
     * not_enough_data | needs_work | improving | on_track | strong.
     * One wrong answer never makes an area "needs_work".
     */
    private function state(int $answered, ?float $accuracy, ?float $firstAccuracy, int $repeated): string
    {
        if ($answered < self::MIN_ANSWERED && $repeated < 1) {
            return 'not_enough_data';
        }
        if ($repeated >= 2 || ($answered >= self::MIN_ANSWERED && $accuracy !== null && $accuracy < self::WEAK_ACCURACY)) {
            return 'needs_work';
        }
        if ($accuracy !== null && $firstAccuracy !== null && $accuracy - $firstAccuracy >= 10) {
            return 'improving';
        }
        if ($accuracy !== null && $accuracy >= self::STRONG_ACCURACY && $answered >= self::MIN_ANSWERED) {
            return 'strong';
        }

        return $answered >= self::MIN_ANSWERED ? 'on_track' : 'not_enough_data';
    }

    private function levelRows(array $nodes, array $questions, string $level): array
    {
        if (! $nodes) {
            return [];
        }
        $places = [];
        foreach ($nodes as $key => $node) {
            $places[] = $node['place'] + ['role' => 'primary', '_k' => $key];
        }
        $named = [];
        foreach ($this->notes->withNames($places) as $p) {
            $named[$p['_k']] = $p;
        }

        $rows = [];
        foreach ($nodes as $key => $node) {
            $n = $named[$key] ?? [];
            $field = self::LEVELS[$level];
            $nameField = ['course' => 'course_name', 'chapter' => 'chapter_name', 'topic' => 'topic_name', 'subtopic' => 'sub_topic_name'][$level];
            $rows[] = [
                'key' => $level . ':' . $key,
                'level' => $level,
                'id' => $node['place'][$field],
                'name' => $n[$nameField] ?? null,
                'label' => $n['label'] ?? null,
                'place' => $node['place'],
            ] + $this->stats(array_keys($node['questions']), $questions);
        }
        usort($rows, fn ($a, $b) => [$a['accuracy'] ?? 101, $b['answered']] <=> [$b['accuracy'] ?? 101, $a['answered']]);

        return $rows;
    }

    private function progress(array $questions): array
    {
        $s = $this->stats(array_keys($questions), $questions);
        $retried = count(array_filter($questions, fn ($q) => $q['times_answered'] >= 2));

        return [
            'retried_questions' => $retried,
            'improved' => $s['improved'],
            'slipped' => $s['slipped'],
            'still_wrong' => count(array_filter($questions, fn ($q) => $q['times_answered'] >= 2 && $q['first'] === 'incorrect' && $q['latest'] === 'incorrect')),
            'repeated_mistakes' => $s['repeated_mistakes'],
            'first_try_accuracy' => $s['first_try_accuracy'],
            'latest_accuracy' => $s['accuracy'],
        ];
    }

    private function attemptScores(array $attempts, array $events): array
    {
        $per = [];
        foreach ($events as $list) {
            foreach ($list as $e) {
                $a = &$per[$e['attempt_id']];
                $a['shown'] = ($a['shown'] ?? 0) + 1;
                $a[$e['status']] = ($a[$e['status']] ?? 0) + 1;
                unset($a);
            }
        }
        $out = [];
        foreach ($attempts as $a) {
            $p = $per[$a['id']] ?? [];
            $shown = $p['shown'] ?? 0;
            $out[$a['id']] = [
                'shown' => $shown,
                'correct' => $p['correct'] ?? 0,
                'incorrect' => $p['incorrect'] ?? 0,
                'unanswered' => $p['unanswered'] ?? 0,
                'score_percent' => $shown ? round(($p['correct'] ?? 0) * 100 / $shown, 1) : null,
            ];
        }

        return $out;
    }

    private function byExam(array $attempts, array $events): array
    {
        if (! $attempts) {
            return [];
        }
        $scores = $this->attemptScores($attempts, $events);
        $titles = DB::table('exams')->whereIn('id', array_unique(array_column($attempts, 'exam_id')))->pluck('exam_title', 'id');
        $groups = [];
        foreach ($attempts as $a) {
            $groups[$a['exam_id']][] = $a + $scores[$a['id']];
        }
        $rows = [];
        foreach ($groups as $examId => $list) {
            $first = $list[0];
            $last = end($list);
            $best = max(array_map(fn ($x) => $x['score_percent'] ?? 0, $list));
            $rows[] = [
                'exam_id' => $examId,
                'exam_title' => $titles[$examId] ?? null,
                'attempts' => count($list),
                'first_score_percent' => $first['score_percent'],
                'latest_score_percent' => $last['score_percent'],
                'best_score_percent' => $best,
                'first_at' => $first['completed_at'],
                'latest_at' => $last['completed_at'],
                'latest_attempt_id' => $last['id'],
            ];
        }
        usort($rows, fn ($a, $b) => strcmp((string) $b['latest_at'], (string) $a['latest_at']));

        return $rows;
    }

    private function timeline(array $attempts, array $events): array
    {
        if (! $attempts) {
            return [];
        }
        $scores = $this->attemptScores($attempts, $events);
        $titles = DB::table('exams')->whereIn('id', array_unique(array_column($attempts, 'exam_id')))->pluck('exam_title', 'id');

        return array_values(array_map(fn ($a) => [
            'attempt_id' => $a['id'],
            'exam_id' => $a['exam_id'],
            'exam_title' => $titles[$a['exam_id']] ?? null,
            'completed_at' => $a['completed_at'],
        ] + $scores[$a['id']], array_slice($attempts, -60)));
    }

    /**
     * Up to five areas to work on, the most specific weak areas first, each
     * with the published notes this student may open for it.
     */
    private function recommendations(array $levels, array $nodes, array $questions, User $user): array
    {
        $picked = [];
        $coveredQuestions = [];
        foreach (['subtopic', 'topic', 'chapter', 'course'] as $level) {
            foreach ($levels[$level] as $row) {
                if ($row['state'] !== 'needs_work') {
                    continue;
                }
                $ids = array_keys($nodes[$level][substr($row['key'], strlen($level) + 1)]['questions'] ?? []);
                // A broader area adds nothing when a narrower one already covers its misses.
                $wrong = array_values(array_filter($ids, fn ($id) => ($questions[$id]['latest'] ?? null) === 'incorrect' || ($questions[$id]['times_wrong'] ?? 0) >= 2));
                if (! array_diff($wrong, $coveredQuestions)) {
                    continue;
                }
                $coveredQuestions = array_merge($coveredQuestions, $wrong);
                $picked[] = [
                    'key' => $row['key'],
                    'level' => $level,
                    'label' => $row['label'],
                    'place' => $row['place'],
                    'reason' => $row['repeated_mistakes'] >= 2 ? 'repeated_mistakes' : 'low_accuracy',
                    'answered' => $row['answered'],
                    'incorrect' => $row['incorrect'],
                    'accuracy' => $row['accuracy'],
                    'repeated_mistakes' => $row['repeated_mistakes'],
                    'practice_question_ids' => array_slice($wrong, 0, 20),
                ];
                if (count($picked) >= 5) {
                    break 2;
                }
            }
        }
        if (! $picked) {
            return [];
        }

        $sets = [];
        foreach ($picked as $i => $r) {
            $sets[$i] = [$r['place']];
        }
        $notes = [];
        try {
            $notes = $this->finder->forPlaceSets($sets, $user, 3);
        } catch (\Throwable $e) {
            report($e);
        }
        foreach ($picked as $i => &$r) {
            $r['notes'] = array_map(fn ($n) => ['id' => $n['id'], 'title' => $n['title'], 'match_level' => $n['match_level']], $notes[$i] ?? []);
        }

        return $picked;
    }

    private function excerpt(?string $html): ?string
    {
        if ($html === null) {
            return null;
        }
        $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8')));

        return mb_strlen($text) > 200 ? mb_substr($text, 0, 197) . '…' : $text;
    }
}
