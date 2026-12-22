<?php

namespace App\Services;

use App\Models\ExamAttempt;
use Illuminate\Support\Str;

class GatReadinessService
{
    private const MIN_TIMED_ATTEMPTS = 3;
    private const MIN_ANSWERED_QUESTIONS = 30;

    /**
     * Summarize a student's completed, timed NGAT/GAT practice attempts.
     * Section analysis is based on the actual ExamSection -> Question mapping;
     * it never guesses a section from the exam title.
     */
    public function forStudent(int $studentId): array
    {
        $attempts = ExamAttempt::query()
            ->where('user_id', $studentId)
            ->where('status', 'completed')
            ->where('mode', 'test')
            ->whereHas('exam', function ($query) {
                $gatCategoryId = (int) config('exam_categories.gat_category_id', 7);
                $query->where('category_id', $gatCategoryId)
                    // Legacy NGAT records were sometimes saved under Exit Exam
                    // but assigned to a department explicitly named for GAT.
                    // Keep those attempts visible until their category is fixed.
                    ->orWhereHas('department', fn ($department) => $department
                        ->whereRaw('LOWER(name) LIKE ?', ['%graduate admission test%']));
            })
            ->with([
                'exam:id,exam_title,category_id,total_time',
                'exam.category:id,slug,time_limit_unit_seconds',
                'exam.sections:id,exam_id,title,order',
                'exam.sections.questions:id',
                'studentAnswers:id,attempt_id,question_id,is_correct',
            ])
            ->orderByDesc('completed_at')
            ->orderByDesc('end_time')
            ->limit(20)
            ->get();

        $correctAnswers = 0;
        $answeredQuestions = 0;
        $timedAttempts = 0;
        $withinTimeLimit = 0;
        $timeUsedPercentages = [];
        $scores = [];
        $sectionTotals = [];
        $recentAttempts = [];

        foreach ($attempts as $attempt) {
            $answerCorrect = $attempt->studentAnswers->where('is_correct', true)->count();
            $answerWrong = $attempt->studentAnswers->where('is_correct', false)->count();
            $attemptCorrect = $attempt->correct_answers !== null
                ? (int) $attempt->correct_answers
                : $answerCorrect;
            $attemptWrong = $attempt->wrong_answers !== null
                ? (int) $attempt->wrong_answers
                : $answerWrong;

            if ($attemptCorrect + $attemptWrong === 0) {
                $attemptCorrect = $answerCorrect;
                $attemptWrong = $answerWrong;
            }

            $correctAnswers += $attemptCorrect;
            $answeredQuestions += $attemptCorrect + $attemptWrong;

            if ($attempt->score !== null) {
                $scores[] = (float) $attempt->score;
            }

            $durationSeconds = (int) ($attempt->exam?->getDurationSeconds() ?? 0);
            $actualSeconds = (int) ($attempt->time_taken ?? 0);
            if ($actualSeconds <= 0 && $attempt->start_time && ($attempt->completed_at || $attempt->end_time)) {
                $actualSeconds = max(
                    0,
                    $attempt->start_time->diffInSeconds($attempt->completed_at ?? $attempt->end_time)
                );
            }

            if ($durationSeconds > 0 && $actualSeconds > 0) {
                $timedAttempts++;
                if ($actualSeconds <= $durationSeconds) {
                    $withinTimeLimit++;
                }
                $timeUsedPercentages[] = ($actualSeconds / $durationSeconds) * 100;
            }

            foreach (($attempt->exam?->sections ?? collect()) as $section) {
                $questionIds = $section->questions->pluck('id');
                if ($questionIds->isEmpty()) {
                    continue;
                }

                $sectionAnswers = $attempt->studentAnswers->whereIn('question_id', $questionIds);
                if ($sectionAnswers->isEmpty()) {
                    continue;
                }

                $key = $this->sectionKey((string) $section->title);
                if (!isset($sectionTotals[$key])) {
                    $sectionTotals[$key] = [
                        'section_key' => $key,
                        'section_name' => $this->sectionLabel($key, (string) $section->title),
                        'questions_attempted' => 0,
                        'correct_answers' => 0,
                        'attempt_ids' => [],
                    ];
                }

                $sectionTotals[$key]['questions_attempted'] += $sectionAnswers->count();
                $sectionTotals[$key]['correct_answers'] += $sectionAnswers
                    ->filter(fn ($answer) => (bool) $answer->is_correct)
                    ->count();
                $sectionTotals[$key]['attempt_ids'][(int) $attempt->id] = true;
            }

            if (count($recentAttempts) < 5) {
                $recentAttempts[] = [
                    'attempt_id' => (int) $attempt->id,
                    'exam_title' => $attempt->exam?->exam_title ?? 'GAT practice test',
                    'score' => $attempt->score !== null ? round((float) $attempt->score, 1) : null,
                    'completed_at' => optional($attempt->completed_at ?? $attempt->end_time)->toISOString(),
                    'time_taken_seconds' => $actualSeconds > 0 ? $actualSeconds : null,
                    'time_limit_seconds' => $durationSeconds > 0 ? $durationSeconds : null,
                    'within_time_limit' => $durationSeconds > 0 && $actualSeconds > 0
                        ? $actualSeconds <= $durationSeconds
                        : null,
                ];
            }
        }

        $accuracy = $answeredQuestions > 0
            ? round(($correctAnswers / $answeredQuestions) * 100, 1)
            : null;

        $averageScore = count($scores) > 0 ? round(array_sum($scores) / count($scores), 1) : null;
        $latestScore = count($scores) > 0 ? round($scores[0], 1) : null;
        $recentScores = array_slice($scores, 0, 3);
        $previousScores = array_slice($scores, 3, 3);
        $scoreChange = count($recentScores) === 3 && count($previousScores) === 3
            ? round((array_sum($recentScores) / max(1, count($recentScores))) - (array_sum($previousScores) / 3), 1)
            : null;
        $scoreTrend = $scoreChange === null
            ? 'not_available'
            : ($scoreChange >= 3 ? 'improving' : ($scoreChange <= -3 ? 'declining' : 'stable'));

        $sections = collect($sectionTotals)
            ->map(function ($row) {
                $attempted = (int) $row['questions_attempted'];
                return [
                    'section_key' => $row['section_key'],
                    'section_name' => $row['section_name'],
                    'questions_attempted' => $attempted,
                    'correct_answers' => (int) $row['correct_answers'],
                    'accuracy' => $attempted > 0
                        ? round(((int) $row['correct_answers'] / $attempted) * 100, 1)
                        : null,
                    'attempt_count' => count($row['attempt_ids']),
                ];
            })
            ->sort(function ($left, $right) {
                $accuracyOrder = ($left['accuracy'] ?? 0) <=> ($right['accuracy'] ?? 0);
                return $accuracyOrder !== 0
                    ? $accuracyOrder
                    : strcmp($left['section_name'], $right['section_name']);
            })
            ->values()
            ->all();

        $hasEnoughEvidence = $timedAttempts >= self::MIN_TIMED_ATTEMPTS
            && $answeredQuestions >= self::MIN_ANSWERED_QUESTIONS
            && $accuracy !== null;

        if (!$hasEnoughEvidence) {
            $missing = [];
            if ($timedAttempts < self::MIN_TIMED_ATTEMPTS) {
                $missing[] = 'at least ' . self::MIN_TIMED_ATTEMPTS . ' completed timed GAT practice tests';
            }
            if ($answeredQuestions < self::MIN_ANSWERED_QUESTIONS) {
                $missing[] = 'at least ' . self::MIN_ANSWERED_QUESTIONS . ' answered questions';
            }

            $readiness = [
                'status' => 'insufficient_evidence',
                'label' => 'Building GAT practice evidence',
                'score' => null,
                'reason' => 'Complete ' . implode(' and ', $missing) . ' to unlock a measured practice-readiness signal.',
            ];
        } else {
            $status = $accuracy < 65
                ? 'needs_improvement'
                : ($accuracy >= 80 ? 'strong_practice' : 'developing');
            $readiness = [
                'status' => $status,
                'label' => $status === 'strong_practice'
                    ? 'Strong practice performance'
                    : ($status === 'needs_improvement' ? 'More targeted practice needed' : 'Developing practice performance'),
                'score' => $accuracy,
                'reason' => 'Based on completed timed GAT practice attempts and answered questions. This is not a guaranteed admission outcome or pass probability.',
            ];
        }

        return [
            'category' => 'gat',
            'attempt_count' => $attempts->count(),
            'timed_attempts' => $timedAttempts,
            'questions_attempted' => $answeredQuestions,
            'correct_answers' => $correctAnswers,
            'accuracy' => $accuracy,
            'average_score' => $averageScore,
            'latest_score' => $latestScore,
            'score_trend' => $scoreTrend,
            'score_change' => $scoreChange,
            'time_limit_adherence_percentage' => $timedAttempts > 0
                ? round(($withinTimeLimit / $timedAttempts) * 100, 1)
                : null,
            'average_time_used_percentage' => count($timeUsedPercentages) > 0
                ? round(array_sum($timeUsedPercentages) / count($timeUsedPercentages), 1)
                : null,
            'sections' => $sections,
            'recent_attempts' => $recentAttempts,
            'readiness' => $readiness + [
                'minimum_timed_attempts' => self::MIN_TIMED_ATTEMPTS,
                'minimum_answered_questions' => self::MIN_ANSWERED_QUESTIONS,
                'timed_attempts' => $timedAttempts,
                'questions_attempted' => $answeredQuestions,
            ],
        ];
    }

    private function sectionKey(string $title): string
    {
        $normalized = Str::lower($title);
        if (Str::contains($normalized, ['verbal', 'reading', 'vocabulary', 'analogy', 'language'])) {
            return 'verbal_reasoning';
        }
        if (Str::contains($normalized, ['quantitative', 'numerical', 'mathematical', 'math'])) {
            return 'quantitative_reasoning';
        }
        if (Str::contains($normalized, ['analytical', 'logic', 'logical', 'reasoning'])) {
            return 'analytical_reasoning';
        }

        return Str::slug($title) ?: 'other';
    }

    private function sectionLabel(string $key, string $fallback): string
    {
        return match ($key) {
            'verbal_reasoning' => 'Verbal reasoning',
            'quantitative_reasoning' => 'Quantitative reasoning',
            'analytical_reasoning' => 'Analytical reasoning',
            default => trim($fallback) ?: 'Exam section',
        };
    }
}
