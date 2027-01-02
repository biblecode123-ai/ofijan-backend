<?php

namespace App\Services;

use App\Services\Analytics\ValidAnswers;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Empirical question difficulty and student-specific performance.
 *
 * Difficulty is assigned from all students' first valid attempts. Personal
 * performance uses the logged-in student's latest valid answer per question.
 */
class StudentDifficultyInsightService
{
    private const LEVELS = ['Easy', 'Medium', 'Difficult'];

    public function studentByDifficulty(int $studentId): array
    {
        $report = $this->studentReport($studentId);
        return $report['summary'];
    }

    /**
     * Build the complete difficulty-tab payload from empirical question
     * classifications and this student's latest answer per question.
     */
    public function studentReport(int $studentId): array
    {
        $classifications = $this->questionDifficulty();
        $latest = app(StudentMasteryInsightService::class)->latestAnswersForStudent($studentId);

        $summary = collect(self::LEVELS)->mapWithKeys(fn ($level) => [
            $level => ['answered' => 0, 'correct' => 0, 'accuracy' => null],
        ])->all();

        $courseRows = [];
        $monthlyRows = [];
        $easyMissed = [];
        $difficultSolved = [];
        $levelQuestionIds = ['Easy' => [], 'Medium' => [], 'Difficult' => []];
        $ratedQuestionIds = ['Easy' => [], 'Medium' => [], 'Difficult' => []];
        foreach ($classifications as $questionId => $classification) {
            $level = $classification['level'] ?? null;
            if (in_array($level, self::LEVELS, true)) {
                $ratedQuestionIds[$level][] = (int) $questionId;
            }
        }
        $notRated = 0;

        foreach ($latest as $answer) {
            $questionId = (int) ($answer['question_id'] ?? 0);
            $classification = $classifications->get($questionId);
            $level = $classification['level'] ?? 'Not rated';

            if (!in_array($level, self::LEVELS, true)) {
                $notRated++;
                continue;
            }

            $correct = (bool) ($answer['is_correct'] ?? false);
            $levelQuestionIds[$level][] = $questionId;
            $summary[$level]['answered']++;
            if ($correct) {
                $summary[$level]['correct']++;
            }

            $courseId = isset($answer['course_id']) ? (int) $answer['course_id'] : 0;
            if ($courseId > 0) {
                if (!isset($courseRows[$courseId])) {
                    $courseRows[$courseId] = [
                        'course_id' => $courseId,
                        'course_name' => null,
                        'levels' => collect(self::LEVELS)->mapWithKeys(fn ($item) => [
                            $item => ['answered' => 0, 'correct' => 0, 'accuracy' => null],
                        ])->all(),
                    ];
                }
                $courseRows[$courseId]['levels'][$level]['answered']++;
                if ($correct) $courseRows[$courseId]['levels'][$level]['correct']++;
            }

            $answeredAt = $answer['answered_at'] ?? null;
            if ($answeredAt) {
                $month = Carbon::parse($answeredAt)->setTimezone(config('insights.timezone', 'Africa/Addis_Ababa'))->format('Y-m');
                if (!isset($monthlyRows[$month])) {
                    $monthlyRows[$month] = collect(self::LEVELS)->mapWithKeys(fn ($item) => [
                        $item => ['answered' => 0, 'correct' => 0, 'accuracy' => null],
                    ])->all();
                }
                $monthlyRows[$month][$level]['answered']++;
                if ($correct) $monthlyRows[$month][$level]['correct']++;
            }

            if ($level === 'Easy' && !$correct) $easyMissed[] = $questionId;
            if ($level === 'Difficult' && $correct) $difficultSolved[] = $questionId;
        }

        foreach (self::LEVELS as $level) {
            $summary[$level]['accuracy'] = $this->accuracy($summary[$level]['answered'], $summary[$level]['correct']);
        }

        $ratedAnswered = array_sum(array_column($summary, 'answered'));
        foreach (self::LEVELS as $level) {
            $summary[$level]['practice_balance_percentage'] = $ratedAnswered > 0
                ? round(($summary[$level]['answered'] / $ratedAnswered) * 100, 1)
                : null;
        }

        $courseIds = array_keys($courseRows);
        $courseNames = $courseIds
            ? DB::table('courses')->whereIn('id', $courseIds)->pluck('name', 'id')->all()
            : [];
        foreach ($courseRows as $id => &$course) {
            $course['course_name'] = $courseNames[$id] ?? 'Course '.$id;
            foreach (self::LEVELS as $level) {
                $course['levels'][$level]['accuracy'] = $this->accuracy(
                    $course['levels'][$level]['answered'],
                    $course['levels'][$level]['correct']
                );
            }
        }
        unset($course);

        ksort($monthlyRows);

        foreach ($monthlyRows as &$month) {
            foreach (self::LEVELS as $level) {
                $month[$level]['accuracy'] = $this->accuracy($month[$level]['answered'], $month[$level]['correct']);
            }
        }
        unset($month);

        $minAnswers = (int) config('insights.thresholds.mastery_min_questions', 10);
        $easy = $summary['Easy'];
        $medium = $summary['Medium'];
        if ($easy['answered'] >= $minAnswers && (float) $easy['accuracy'] < (float) config('insights.difficulty.easy_practice_below', 70)) {
            $nextStep = ['level' => 'Easy', 'reason' => 'Build confidence with easy questions.', 'question_ids' => array_slice($easyMissed, 0, 60)];
        } elseif ($medium['answered'] >= $minAnswers && (float) $medium['accuracy'] < (float) config('insights.difficulty.medium_practice_below', 60)) {
            $nextStep = ['level' => 'Medium', 'reason' => 'Strengthen your understanding with medium questions.', 'question_ids' => array_slice($ratedQuestionIds['Medium'], 0, 60)];
        } else {
            $nextStep = ['level' => 'Difficult', 'reason' => 'You are ready to challenge yourself with difficult questions.', 'question_ids' => array_slice($ratedQuestionIds['Difficult'], 0, 60)];
        }

        return [
            'summary' => $summary,
            'practice_balance' => collect(self::LEVELS)->map(fn ($level) => [
                'level' => $level,
                'answered' => $summary[$level]['answered'],
                'percentage' => $summary[$level]['practice_balance_percentage'],
            ])->values()->all(),
            'by_course' => array_values($courseRows),
            'monthly_trend' => collect($monthlyRows)->map(fn ($levels, $month) => ['month' => $month, 'levels' => $levels])->values()->all(),
            'easy_missed' => ['count' => count($easyMissed), 'question_ids' => array_slice($easyMissed, 0, 60)],
            'practice_question_ids' => array_map(fn ($ids) => array_slice($ids, 0, 60), $ratedQuestionIds),
            'difficult_solved' => ['count' => count($difficultSolved), 'question_ids' => $difficultSolved],
            'level_question_ids' => array_map(fn ($ids) => array_slice($ids, 0, 60), $ratedQuestionIds),
            'not_rated_answered' => $notRated,
            'rated_answered' => $ratedAnswered,
            'next_step' => $nextStep,
            'minimum_answers_for_accuracy' => $minAnswers,
            'difficulty_rules' => [
                'minimum_first_attempts' => (int) config('insights.thresholds.difficulty_min_first_attempts', 30),
                'easy_at' => (int) config('insights.difficulty.easy_at', 70),
                'medium_at' => (int) config('insights.difficulty.medium_at', 40),
            ],
        ];
    }

    /**
     * First attempts from distinct students, one per student per question.
     * Returns question_id => first_attempts, correct, rate, level, reliable.
     */
    public function questionDifficulty(): Collection
    {
        $minimum = max(1, (int) config('insights.thresholds.difficulty_min_first_attempts', 30));
        $easyAt = (float) config('insights.difficulty.easy_at', 70);
        $mediumAt = (float) config('insights.difficulty.medium_at', 40);

        return app(ValidAnswers::class)->firstAnswerTotals()->keyBy('question_id')->map(function ($row) use ($minimum, $easyAt, $mediumAt) {
            $students = (int) $row->students;
            $correct = (int) $row->correct;
            $rate = $students > 0 ? round($correct / $students * 100, 2) : null;
            $level = $this->classifyRate($students, $correct, $minimum, $easyAt, $mediumAt);

            return [
                'first_attempts' => $students,
                'correct' => $correct,
                'rate' => $rate,
                'level' => $level,
                'reliable' => $students >= $minimum,
            ];
        });
    }

    public function classifyRate(int $students, int $correct, ?int $minimum = null, ?float $easyAt = null, ?float $mediumAt = null): string
    {
        $minimum = $minimum ?? (int) config('insights.thresholds.difficulty_min_first_attempts', 30);
        $easyAt = $easyAt ?? (float) config('insights.difficulty.easy_at', 70);
        $mediumAt = $mediumAt ?? (float) config('insights.difficulty.medium_at', 40);
        if ($students < $minimum || $students <= 0) return 'Not rated';
        $rate = ($correct / $students) * 100;
        return $rate >= $easyAt ? 'Easy' : ($rate >= $mediumAt ? 'Medium' : 'Difficult');
    }

    public function accuracyForSample(int $answered, int $correct, ?int $minimum = null): ?float
    {
        $minimum = $minimum ?? (int) config('insights.thresholds.mastery_min_questions', 10);
        return $answered >= $minimum ? round(($correct / $answered) * 100, 1) : null;
    }

    private function accuracy(int $answered, int $correct): ?float
    {
        return $this->accuracyForSample($answered, $correct);
    }
}
