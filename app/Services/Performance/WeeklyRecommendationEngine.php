<?php

namespace App\Services\Performance;

use App\Models\RecommendationRule;
use App\Models\StudentRecommendation;
use App\Models\StudentWeeklyReport;
use App\Models\User;
use App\Services\ShortNote\ShortNoteFinder;
use Illuminate\Support\Facades\DB;

class WeeklyRecommendationEngine
{
    private const DIMENSIONS = [
        'course_accuracy' => ['course', 'course_id', 1],
        'chapter_accuracy' => ['chapter', 'chapter_id', 2],
        'topic_accuracy' => ['topic', 'topic_id', 3],
        'subtopic_accuracy' => ['subtopic', 'sub_topic_id', 4],
        'bloom_accuracy' => ['bloom', null, 0],
        'difficulty_accuracy' => ['difficulty', null, 0],
    ];

    public function evaluate(StudentWeeklyReport $report): int
    {
        $performance = data_get($report->payload, 'performance_report', []);
        $this->recordOutcomes($report, $performance);
        $candidates = [];

        foreach (RecommendationRule::query()->where('active', true)->orderBy('priority')->get() as $rule) {
            $metric = strtolower(trim($rule->metric));
            if ($metric === 'overall_score') {
                $summary = $performance['summary'] ?? [];
                $total = (int) ($summary['questions_shown'] ?? 0);
                $score = $summary['score'] ?? null;
                if ($score !== null && $total >= (int) $rule->minimum_questions
                    && $this->matches((float) $score, $rule->operator, (float) $rule->threshold)) {
                    $candidates[] = $this->candidate($rule, 'overall', 0, $total, (float) $score, $total - (int) ($summary['correct'] ?? 0), 0, null, 0);
                }
                continue;
            }

            if (! isset(self::DIMENSIONS[$metric])) {
                continue;
            }

            [$dimension, $areaType, $specificity] = self::DIMENSIONS[$metric];
            foreach (($performance['breakdown'][$dimension] ?? []) as $row) {
                $total = (int) ($row['total'] ?? 0);
                $score = $row['score'] ?? null;
                $areaId = $row['id'] ?? null;
                if ($total < (int) $rule->minimum_questions || $score === null) continue;
                if ($areaType !== null && ! $areaId) continue;
                if (! $this->matches((float) $score, $rule->operator, (float) $rule->threshold)) continue;

                $missed = (int) ($row['incorrect'] ?? 0) + (int) ($row['unanswered'] ?? 0);
                $candidates[] = $this->candidate(
                    $rule,
                    $areaType ?: $dimension,
                    $areaId ? (int) $areaId : crc32((string) ($row['label'] ?? $dimension)),
                    $total,
                    (float) $score,
                    $missed,
                    $specificity,
                    $row['label'] ?? null,
                    $this->blueprintWeight($studentId, $areaType ?: $dimension, $areaId ? (int) $areaId : null, $row['label'] ?? null)
                );
            }
        }

        usort($candidates, function ($a, $b) {
            return [$a['priority'], -$a['missed'], -$a['blueprint_weight'], -$a['specificity']]
                <=> [$b['priority'], -$b['missed'], -$b['blueprint_weight'], -$b['specificity']];
        });

        $selected = [];
        foreach ($candidates as $candidate) {
            $overlap = false;
            foreach ($selected as $index => $existing) {
                if ($existing['area_type'] === $candidate['area_type'] && $existing['area_id'] === $candidate['area_id']) {
                    $overlap = true;
                    break;
                }
                if ($this->isAncestor($existing, $candidate)) {
                    // Replace a broader recommendation with its more specific child.
                    unset($selected[$index]);
                    continue;
                }
                if ($this->isAncestor($candidate, $existing)) {
                    $overlap = true;
                    break;
                }
            }
            if ($overlap) continue;
            $selected[] = $candidate;
            if (count($selected) >= 5) break;
        }

        $created = 0;
        foreach ($selected as $candidate) {
            $action = $this->resolveAction($report->student_id, $candidate);
            $numbers = [
                'metric' => $candidate['metric'],
                'observed_score' => $candidate['score'],
                'threshold' => $candidate['threshold'],
                'questions' => $candidate['total'],
                'missed_questions' => $candidate['missed'],
                'blueprint_weight' => $candidate['blueprint_weight'],
                'area_label' => $candidate['area_label'],
                'message' => $this->renderMessage($candidate, $candidate['message_templates'] ?? []),
                'action' => $action,
            ];

            $recommendation = StudentRecommendation::firstOrCreate(
                [
                    'student_id' => $report->student_id,
                    'weekly_report_id' => $report->id,
                    'recommendation_rule_id' => $candidate['rule_id'],
                    'area_type' => $candidate['area_type'],
                    'area_id' => $candidate['area_id'],
                ],
                [
                    'numbers_used' => $numbers,
                    'status' => 'shown',
                    'score_before' => $candidate['score'],
                ]
            );
            if ($recommendation->wasRecentlyCreated) $created++;
            if (($action['available'] ?? false) && ($action['type'] ?? null) === 'practice_set' && empty($action['url'])) {
                $numbers['action']['url'] = '/student/recommendations/'.$recommendation->id.'/practice';
                $recommendation->update(['numbers_used' => $numbers]);
            }
        }

        return $created;
    }


    private function recordOutcomes(StudentWeeklyReport $report, array $performance): void
    {
        $previous = StudentRecommendation::query()
            ->with('rule')
            ->where('student_id', $report->student_id)
            ->whereNull('score_after')
            ->whereHas('weeklyReport', fn ($query) => $query->where('period_end', '<', $report->period_start))
            ->get();

        foreach ($previous as $recommendation) {
            $metric = strtolower((string) data_get($recommendation->numbers_used, 'metric'));
            $score = null;
            if ($metric === 'overall_score') {
                $score = data_get($performance, 'summary.score');
            } elseif (isset(self::DIMENSIONS[$metric])) {
                [$dimension] = self::DIMENSIONS[$metric];
                $areaId = (int) $recommendation->area_id;
                $groups = collect($performance['breakdown'][$dimension] ?? []);
                $row = in_array($dimension, ['bloom', 'difficulty'], true)
                    ? $groups->firstWhere('label', data_get($recommendation->numbers_used, 'area_label'))
                    : $groups->firstWhere('id', $areaId);
                $score = $row['score'] ?? null;
            }
            if ($score !== null) {
                $recommendation->forceFill(['score_after' => (float) $score])->save();
            }
        }
    }

    private function candidate($rule, string $areaType, int $areaId, int $total, float $score, int $missed, int $specificity, ?string $label = null, float $blueprintWeight = 0): array
    {
        return [
            'rule_id' => (int) $rule->id,
            'metric' => $rule->metric,
            'threshold' => (float) $rule->threshold,
            'priority' => (int) $rule->priority,
            'action_type' => $rule->action_type,
            'area_type' => $areaType,
            'area_id' => $areaId,
            'area_label' => $label,
            'message_templates' => (array) ($rule->message_templates ?? []),
            'total' => $total,
            'score' => $score,
            'missed' => $missed,
            'specificity' => $specificity,
            'blueprint_weight' => $blueprintWeight,
        ];
    }


    private function renderMessage(array $candidate, array $templates): string
    {
        $template = $templates['en'] ?? $templates['am'] ?? $templates['om'] ?? 'Focus on this learning area next week.';
        return strtr($template, [
            '{area}' => (string) ($candidate['area_label'] ?? $candidate['area_type']),
            '{score}' => number_format((float) $candidate['score'], 1),
            '{questions}' => (string) $candidate['total'],
            '{missed}' => (string) $candidate['missed'],
            '{threshold}' => number_format((float) $candidate['threshold'], 1),
        ]);
    }

    private function matches(float $value, string $operator, float $threshold): bool
    {
        return match ($operator) {
            '<' => $value < $threshold,
            '<=' => $value <= $threshold,
            '=' => abs($value - $threshold) < 0.0001,
            '>=' => $value >= $threshold,
            '>' => $value > $threshold,
            default => false,
        };
    }

    private function isAncestor(array $possibleAncestor, array $child): bool
    {
        if ($possibleAncestor['specificity'] >= $child['specificity']) return false;
        if ($possibleAncestor['area_type'] === 'course') {
            if ($child['area_type'] === 'chapter') {
                return DB::table('chapters')->where('id', $child['area_id'])->value('course_id') == $possibleAncestor['area_id'];
            }
            if ($child['area_type'] === 'topic') {
                return DB::table('topics as topic')
                    ->join('chapters as chapter', 'chapter.id', '=', 'topic.chapter_id')
                    ->where('topic.id', $child['area_id'])
                    ->value('chapter.course_id') == $possibleAncestor['area_id'];
            }
            if ($child['area_type'] === 'subtopic') {
                return DB::table('sub_topics as subtopic')
                    ->join('topics as topic', 'topic.id', '=', 'subtopic.topic_id')
                    ->join('chapters as chapter', 'chapter.id', '=', 'topic.chapter_id')
                    ->where('subtopic.id', $child['area_id'])
                    ->value('chapter.course_id') == $possibleAncestor['area_id'];
            }
        }
        if ($possibleAncestor['area_type'] === 'chapter' && $child['area_type'] === 'topic') {
            return DB::table('topics')->where('id', $child['area_id'])->value('chapter_id') == $possibleAncestor['area_id'];
        }
        if ($possibleAncestor['area_type'] === 'chapter' && $child['area_type'] === 'subtopic') {
            $topicId = DB::table('sub_topics')->where('id', $child['area_id'])->value('topic_id');
            return $topicId && DB::table('topics')->where('id', $topicId)->value('chapter_id') == $possibleAncestor['area_id'];
        }
        if ($possibleAncestor['area_type'] === 'topic' && $child['area_type'] === 'subtopic') {
            return DB::table('sub_topics')->where('id', $child['area_id'])->value('topic_id') == $possibleAncestor['area_id'];
        }
        return false;
    }


    private function blueprintWeight(int $studentId, string $areaType, ?int $areaId, ?string $label): float
    {
        $departmentId = User::query()->whereKey($studentId)->value('department_id');
        if (! $departmentId) return 0.0;

        $blueprintId = DB::table('blueprints')
            ->where('department_id', $departmentId)
            ->where('is_active', true)
            ->orderByDesc('academic_year_ec')
            ->value('id');
        if (! $blueprintId) return 0.0;

        if ($areaType === 'course' && $areaId) {
            return (float) DB::table('blueprint_areas')
                ->where('blueprint_id', $blueprintId)
                ->where('course_id', $areaId)
                ->sum('weight_percentage');
        }

        if (in_array($areaType, ['chapter', 'topic', 'subtopic'], true) && $areaId) {
            $query = DB::table('blueprint_competencies as competency')
                ->join('blueprint_areas as area', 'area.id', '=', 'competency.blueprint_area_id')
                ->where('area.blueprint_id', $blueprintId);
            if ($areaType === 'chapter') {
                $query->where('competency.chapter_id', $areaId);
            } elseif ($areaType === 'topic') {
                $query->where('competency.topic_id', $areaId);
            } else {
                $topicId = DB::table('sub_topics')->where('id', $areaId)->value('topic_id');
                if (! $topicId) return 0.0;
                $query->where('competency.topic_id', $topicId);
            }

            return (float) $query->sum('competency.question_count');
        }

        return 0.0;
    }

    private function resolveAction(int $studentId, array $candidate): array
    {
        if ($candidate['action_type'] === 'practice_set') {
            $query = DB::table('questions')
                ->where('approved', true)
                ->whereRaw('(SELECT COUNT(*) FROM question_options WHERE question_options.question_id = questions.id) >= 2')
                ->whereRaw('(SELECT COUNT(*) FROM question_options WHERE question_options.question_id = questions.id AND question_options.is_correct = 1) = 1');

            $field = match ($candidate['area_type']) {
                'course' => 'course_id',
                'chapter' => 'chapter_id',
                'topic' => 'topic_id',
                'subtopic' => 'sub_topic_id',
                'bloom' => 'bloom_level',
                'difficulty' => 'difficulty',
                default => null,
            };
            if (! $field) return ['type' => 'practice_set', 'available' => false, 'reason' => 'No question filter is available for this area.'];
            $query->where($field, in_array($candidate['area_type'], ['bloom', 'difficulty'], true) ? $candidate['area_label'] : $candidate['area_id']);

            $seen = DB::table('student_answers as answer')
                ->join('exam_attempts as attempt', 'attempt.id', '=', 'answer.attempt_id')
                ->where('attempt.user_id', $studentId)
                ->whereNull('answer.deleted_at')
                ->select('answer.question_id')
                ->union(DB::table('study_quiz_answers as study_answer')
                    ->join('study_quizzes as study_quiz', 'study_quiz.id', '=', 'study_answer.study_quiz_id')
                    ->where('study_quiz.student_id', $studentId)
                    ->select('study_answer.question_id'));

            $unseenIds = (clone $query)->whereNotIn('id', $seen)->inRandomOrder()->limit(15)->pluck('id')->map(fn ($id) => (int) $id);
            $ids = $unseenIds;
            if ($ids->count() < 15) {
                $seenIds = (clone $query)->whereIn('id', $seen)->whereNotIn('id', $ids)->inRandomOrder()
                    ->limit(15 - $ids->count())->pluck('id')->map(fn ($id) => (int) $id);
                $ids = $ids->concat($seenIds)->values();
            }

            return $ids->count() === 15
                ? ['type' => 'practice_set', 'available' => true, 'question_count' => 15, 'unseen_count' => $unseenIds->count(), 'question_ids' => $ids->all()]
                : ['type' => 'practice_set', 'available' => false, 'reason' => 'Fewer than 15 approved questions are available for this area.'];
        }

        if ($candidate['action_type'] !== 'short_note' || ! in_array($candidate['area_type'], ['course', 'chapter', 'topic', 'subtopic'], true)) {
            return ['type' => $candidate['action_type'], 'available' => false, 'reason' => 'A supported action is not available for this area yet.'];
        }

        $user = User::query()->find($studentId);
        if (! $user) return ['type' => 'short_note', 'available' => false];

        $field = match ($candidate['area_type']) {
            'course' => 'course_id',
            'chapter' => 'chapter_id',
            'topic' => 'topic_id',
            'subtopic' => 'sub_topic_id',
        };
        $matches = app(ShortNoteFinder::class)->forPlaceSets([
            'recommendation' => [[ $field => $candidate['area_id'] ]],
        ], $user, 1);
        $note = $matches['recommendation'][0] ?? null;

        return $note
            ? ['type' => 'short_note', 'available' => true, 'note_id' => $note['id'], 'title' => $note['title'], 'url' => '/short-notes/'.$note['id']]
            : ['type' => 'short_note', 'available' => false, 'reason' => 'No published short note is available for this area.'];
    }
}
