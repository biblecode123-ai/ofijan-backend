<?php

namespace App\Services;

use App\Models\QuestionStat;
use App\Models\StudentQuestionAnalytics;
use App\Models\StudentAnswer;
use App\Models\ExamAttempt;
use Illuminate\Support\Facades\DB;

class QuestionStatisticsService
{
    /**
     * Process all answers from an exam submission and update statistics.
     * Called once per completed exam attempt.
     */
    public function processExamSubmission(ExamAttempt $attempt, array $answers): void
    {
        DB::transaction(function () use ($attempt, $answers) {
            $examId = $attempt->exam_id;
            $userId = $attempt->user_id;
            $attemptId = $attempt->id;

            foreach ($answers as $answerData) {
                $questionId = $answerData['question_id'] ?? null;
                if (!$questionId) continue;

                $selectedOption = $answerData['selected_option'] ?? null;
                $selectedOptionId = $answerData['selected_option_id'] ?? null;
                $answerText = $answerData['answer_text'] ?? null;
                $timeTaken = $answerData['time_taken'] ?? 0;
                $isSkipped = !$selectedOptionId && !$answerText;

                $studentAnswer = StudentAnswer::where('attempt_id', $attemptId)
                    ->where('question_id', $questionId)
                    ->first();

                $isCorrect = $studentAnswer?->is_correct ?? false;

                $this->updateQuestionStat($examId, $questionId, $isCorrect, $isSkipped, $userId, (int) $timeTaken);
                $this->recordStudentAnalytics($userId, $questionId, $attemptId, $selectedOption, $isCorrect, (int) $timeTaken);
            }
        });
    }

    /**
     * Update aggregated question statistics.
     */
    public function updateQuestionStat(
        int $examId,
        int $questionId,
        bool $isCorrect,
        bool $isSkipped,
        ?int $userId = null,
        int $timeTaken = 0
    ): void {
        $stat = QuestionStat::firstOrNew([
            'exam_id' => $examId,
            'question_id' => $questionId,
        ]);

        $stat->recordAnswer($isCorrect, $isSkipped, $timeTaken);

        if ($userId) {
            $alreadyAnswered = StudentAnswer::where('question_id', $questionId)
                ->where('attempt_id', '!=', null)
                ->whereHas('attempt', function ($q) use ($examId, $userId) {
                    $q->where('exam_id', $examId)->where('user_id', $userId)->where('status', 'completed');
                })
                ->exists();

            if (!$alreadyAnswered) {
                $stat->increment('unique_users_count');
            }
        }
    }

    /**
     * Record per-student analytics for a single question.
     */
    public function recordStudentAnalytics(
        int $studentId,
        int $questionId,
        ?int $attemptId,
        ?string $selectedOption,
        bool $isCorrect,
        int $timeTaken = 0
    ): void {
        StudentQuestionAnalytics::updateOrCreate(
            [
                'student_id' => $studentId,
                'question_id' => $questionId,
                'exam_attempt_id' => $attemptId,
            ],
            [
                'selected_option' => $selectedOption,
                'is_correct' => $isCorrect,
                'time_taken' => $timeTaken,
                'attempted_at' => now(),
            ]
        );
    }

    /**
     * Get student-facing question stats (no internal fields exposed).
     */
    public function getStudentStats(int $questionId, int $studentId): ?array
    {
        $stat = QuestionStat::where('question_id', $questionId)->first();
        if (!$stat) return null;

        $studentAnalytics = StudentQuestionAnalytics::where('question_id', $questionId)
            ->where('student_id', $studentId)
            ->orderByDesc('attempted_at')
            ->get();

        $totalAttempts = $studentAnalytics->count();
        $correctAttempts = $studentAnalytics->where('is_correct', true)->count();

        // Option selection breakdown from StudentQuestionAnalytics
        $optionStatsRaw = StudentQuestionAnalytics::where('question_id', $questionId)
            ->whereNotNull('selected_option')
            ->select('selected_option', \DB::raw('COUNT(*) as count'))
            ->groupBy('selected_option')
            ->get();

        $optionBreakdown = $optionStatsRaw->map(function ($row) {
            return [
                'option' => $row->selected_option,
                'count' => (int) $row->count,
            ];
        })->toArray();

        return [
            'difficulty' => $stat->difficulty_level,
            'difficulty_score' => $stat->difficulty_score,
            'success_rate' => $stat->difficulty_score,
            'average_time' => round($stat->average_time_seconds),
            'confidence' => $stat->confidence_score,
            'your_attempts' => $totalAttempts,
            'your_best_time' => $studentAnalytics->where('is_correct', true)->min('time_taken'),
            'your_last_result' => $studentAnalytics->first()?->is_correct ? 'Correct' : 'Incorrect',
            'bookmarked' => $studentAnalytics->contains('bookmarked', true),
            'option_breakdown' => $optionBreakdown,
        ];
    }

    /**
     * Get admin-facing question stats (full detail).
     */
    public function getAdminStats(int $questionId): ?array
    {
        $stat = QuestionStat::where('question_id', $questionId)
            ->with(['exam:id,exam_title', 'question:id,question_text,topic_id', 'question.topic:id,topic_name'])
            ->first();

        if (!$stat) return null;

        return [
            'question_id' => $stat->question_id,
            'question_text' => $stat->question?->question_text,
            'topic' => $stat->question?->topic?->topic_name,
            'total_attempts' => $stat->total_attempts,
            'correct_attempts' => $stat->correct_answers,
            'wrong_attempts' => $stat->wrong_answers,
            'skipped_attempts' => $stat->skipped_answers,
            'difficulty_score' => $stat->difficulty_score,
            'difficulty_level' => $stat->difficulty_level,
            'confidence' => $stat->confidence_score,
            'average_time' => round($stat->average_time_seconds),
            'hint_count' => $stat->hint_used_count,
            'ai_count' => $stat->ai_explanation_count,
            'bookmarks' => $stat->bookmark_count,
            'reports' => $stat->report_count,
            'unique_users' => $stat->unique_users_count,
            'last_attempted_at' => $stat->last_attempted_at,
        ];
    }

    /**
     * Increment hint usage for a question.
     */
    public function trackHintUsage(int $questionId, int $examId): void
    {
        $stat = QuestionStat::where('question_id', $questionId)->where('exam_id', $examId)->first();
        if ($stat) {
            $stat->incrementHintUsage();
        }
    }

    /**
     * Increment AI explanation usage for a question.
     */
    public function trackAiExplanation(int $questionId, int $examId): void
    {
        $stat = QuestionStat::where('question_id', $questionId)->where('exam_id', $examId)->first();
        if ($stat) {
            $stat->incrementAiExplanation();
        }
    }

    /**
     * Increment bookmark count for a question.
     */
    public function trackBookmark(int $questionId, int $examId): void
    {
        $stat = QuestionStat::where('question_id', $questionId)->where('exam_id', $examId)->first();
        if ($stat) {
            $stat->incrementBookmark();
        }
    }

    /**
     * Increment report count for a question.
     */
    public function trackReport(int $questionId, int $examId): void
    {
        $stat = QuestionStat::where('question_id', $questionId)->where('exam_id', $examId)->first();
        if ($stat) {
            $stat->incrementReport();
        }
    }
}
