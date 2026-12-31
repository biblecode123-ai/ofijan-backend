<?php

namespace App\\Services;

use Carbon\\Carbon;
use Illuminate\\Support\\Collection;

/**
 * Derives a cautious learning-gap lifecycle from a student's graded answer
 * history. It does not mutate mastery records or count retries as new evidence.
 */
class LearningGapEngine
{
    public function build(Collection $events, Collection $questions, array $labels = []): array
    {
        $settings = config('learning_gaps', []);
        $minimum = max(3, (int) ($settings['minimum_detection_questions'] ?? 5));
        $weakThreshold = (float) ($settings['weak_accuracy_threshold'] ?? 60);
        $practiceMinimum = max(3, (int) ($settings['practice_questions_required'] ?? 5));
        $fixedThreshold = (float) ($settings['fixed_accuracy_threshold'] ?? 80);
        $confirmationDays = max(1, (int) ($settings['confirmation_delay_days'] ?? 7));

        $available = [];
        foreach ($questions as $question) {
            $objective = $this->objective(
                $question->topic_id ?? null,
                $question->sub_topic_id ?? null
            );
            if ($objective === null) {
                continue;
            }
            $available[$objective['key']][] = (int) $question->id;
        }

        $byObjective = [];
        foreach ($events as $event) {
            $objective = $this->objective(
                $event->topic_id ?? null,
                $event->sub_topic_id ?? null
            );
            if ($objective === null || empty($event->event_at) || !isset($event->question_id)) {
                continue;
            }
            $event->objective = $objective;
            $byObjective[$objective['key']][] = $event;
        }

        $gaps = [];
        $attemptedObjectives = 0;
        foreach ($byObjective as $key => $rows) {
            usort($rows, function ($a, $b) {
                $time = strcmp((string) $a->event_at, (string) $b->event_at);
                if ($time !== 0) return $time;
                $id = ((int) ($a->id ?? 0)) <=> ((int) ($b->id ?? 0));
                return $id !== 0 ? $id : (((int) ($a->source_order ?? 0)) <=> ((int) ($b->source_order ?? 0)));
            });

            // If any response for a question lacks revision metadata, collapse
            // that question to one legacy identity. This is conservative: an
            // unversioned retry must never earn credit as a "new" question.
            $hasLegacyVersion = [];
            foreach ($rows as $row) {
                if (empty($row->question_revision_id)) {
                    $hasLegacyVersion[(int) $row->question_id] = true;
                }
            }
            $unique = [];
            foreach ($rows as $row) {
                $questionId = (int) $row->question_id;
                $revision = $row->question_revision_id ?? null;
                $versionKey = $questionId . ':' . (!empty($hasLegacyVersion[$questionId]) ? 'legacy' : (int) $revision);
                if (!isset($unique[$versionKey])) {
                    $unique[$versionKey] = $row;
                }
            }
            $history = array_values($unique);
            if (count($history) < $minimum) {
                continue;
            }

            $attemptedObjectives++;
            $detection = $this->firstWindow($history, $minimum, $weakThreshold);
            if ($detection === null) {
                continue;
            }

            $detectedAt = $history[$detection['end_index']]->event_at;
            $practice = array_slice($history, $detection['end_index'] + 1);
            $practiceWindow = $this->firstWindow($practice, $practiceMinimum, $fixedThreshold);
            $status = count($practice) > 0 ? 'practising' : 'found';
            $qualifiedAt = null;
            $confirmationWindow = null;
            $confirmationDueAt = null;

            if ($practiceWindow !== null) {
                $qualifiedAt = $practice[$practiceWindow['end_index']]->event_at;
                $confirmationDueAt = Carbon::parse($qualifiedAt)->addDays($confirmationDays)->toIso8601String();
                $afterDue = array_values(array_filter($practice, function ($row) use ($confirmationDueAt) {
                    return Carbon::parse($row->event_at)->greaterThanOrEqualTo(Carbon::parse($confirmationDueAt));
                }));
                $confirmationWindow = $this->firstWindow($afterDue, $practiceMinimum, $fixedThreshold);
                if ($confirmationWindow !== null) {
                    $status = 'fixed';
                } else {
                    $status = 'practising';
                }
            }

            // A fixed objective can reopen when a later set of new questions
            // demonstrates a clear regression.
            $regression = null;
            if ($status === 'fixed') {
                $confirmedAt = $afterDue[$confirmationWindow['end_index']]->event_at;
                $afterFixed = array_values(array_filter($history, function ($row) use ($confirmedAt) {
                    return Carbon::parse($row->event_at)->greaterThan(Carbon::parse($confirmedAt));
                }));
                $regression = $this->firstWindow($afterFixed, $minimum, $weakThreshold);
                if ($regression !== null) {
                    $status = 'found';
                    $detectedAt = $afterFixed[$regression['end_index']]->event_at;
                    $practice = array_slice($afterFixed, $regression['end_index'] + 1);
                    $practiceWindow = $this->firstWindow($practice, $practiceMinimum, $fixedThreshold);
                    $qualifiedAt = null;
                    $confirmationDueAt = null;
                    $confirmationWindow = null;
                    if ($practiceWindow !== null) {
                        $qualifiedAt = $practice[$practiceWindow['end_index']]->event_at;
                        $confirmationDueAt = Carbon::parse($qualifiedAt)->addDays($confirmationDays)->toIso8601String();
                        $status = 'practising';
                    }
                }
            }

            $objective = $history[0]->objective;
            $labelKey = $objective['type'] === 'subtopic' ? 'subtopic' : 'topic';
            $objectiveName = $labels[$labelKey][$objective['id']] ?? ucfirst($objective['type']).' '.$objective['id'];
            $attemptedIds = array_values(array_unique(array_map(fn ($row) => (int) $row->question_id, $history)));
            $practiceQuestions = array_values(array_diff($available[$key] ?? [], $attemptedIds));

            $gap = [
                'objective_type' => $objective['type'],
                'objective_id' => $objective['id'],
                'objective_name' => $objectiveName,
                'status' => $status,
                'detected_at' => Carbon::parse($detectedAt)->toIso8601String(),
                'evidence' => [
                    'detection_questions' => $detection['count'],
                    'detection_correct' => $detection['correct'],
                    'detection_accuracy_percentage' => $detection['accuracy'],
                    'minimum_detection_questions' => $minimum,
                    'weak_accuracy_threshold' => $weakThreshold,
                ],
                'practice' => [
                    'new_questions_answered' => count($practice),
                    'questions_required' => $practiceMinimum,
                    'qualification_accuracy_percentage' => $practiceWindow['accuracy'] ?? null,
                    'qualified_at' => $qualifiedAt ? Carbon::parse($qualifiedAt)->toIso8601String() : null,
                    'confirmation_due_at' => $confirmationDueAt,
                    'confirmation_accuracy_percentage' => $confirmationWindow['accuracy'] ?? null,
                ],
                'recommended_question_ids' => array_slice($practiceQuestions, 0, 5),
            ];
            $gaps[] = $gap;
        }

        usort($gaps, function ($a, $b) {
            $rank = ['found' => 0, 'practising' => 1, 'fixed' => 2];
            return ($rank[$a['status']] ?? 3) <=> ($rank[$b['status']] ?? 3);
        });

        return [
            'status' => $gaps ? 'available' : 'no_confirmed_learning_gaps',
            'gap_count' => count($gaps),
            'found_count' => count(array_filter($gaps, fn ($gap) => $gap['status'] === 'found')),
            'practising_count' => count(array_filter($gaps, fn ($gap) => $gap['status'] === 'practising')),
            'fixed_count' => count(array_filter($gaps, fn ($gap) => $gap['status'] === 'fixed')),
            'minimum_questions_for_detection' => $minimum,
            'weak_accuracy_threshold_percentage' => $weakThreshold,
            'minimum_new_questions_to_qualify' => $practiceMinimum,
            'fixed_accuracy_threshold_percentage' => $fixedThreshold,
            'confirmation_delay_days' => $confirmationDays,
            'attempted_objectives_evaluated' => $attemptedObjectives,
            'method' => 'Topic/subtopic gaps are detected from a low-accuracy window of unique graded question versions. Fixing requires a separate set of new questions at the configured accuracy, followed by another new-question confirmation after the delay. Retries do not count as new questions.',
            'gaps' => array_slice($gaps, 0, 10),
        ];
    }

    private function objective($topicId, $subTopicId): ?array
    {
        if ($subTopicId) {
            return ['type' => 'subtopic', 'id' => (int) $subTopicId, 'key' => 'subtopic:'.(int) $subTopicId];
        }
        if ($topicId) {
            return ['type' => 'topic', 'id' => (int) $topicId, 'key' => 'topic:'.(int) $topicId];
        }
        return null;
    }

    private function firstWindow(array $rows, int $size, float $threshold): ?array
    {
        if (count($rows) < $size) return null;
        for ($end = $size - 1; $end < count($rows); $end++) {
            $window = array_slice($rows, $end - $size + 1, $size);
            $correct = count(array_filter($window, fn ($row) => (bool) $row->is_correct));
            $accuracy = round(($correct / $size) * 100, 1);
            if ($accuracy <= $threshold && $threshold < 80) {
                return ['end_index' => $end, 'count' => $size, 'correct' => $correct, 'accuracy' => $accuracy];
            }
            if ($accuracy >= $threshold && $threshold >= 80) {
                return ['end_index' => $end, 'count' => $size, 'correct' => $correct, 'accuracy' => $accuracy];
            }
        }
        return null;
    }
}
