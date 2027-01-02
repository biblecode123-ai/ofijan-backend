<?php

namespace App\Http\Controllers\Api\V1\Question;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\Exam;
use App\Models\Question;
use App\Models\QuestionStat;
use App\Models\OptionStatistic;
use App\Models\StudentAnswer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QuestionStatisticsController extends BaseController
{
    /**
     * Get statistics for a specific question.
     */
    public function getQuestionStats(Request $request, $questionId): JsonResponse
    {
        $user = $request->user();

        try {
            $question = Question::with(['options', 'topic'])->findOrFail($questionId);
        } catch (\Exception $e) {
            return $this->notFoundResponse('Question not found');
        }

        $ownedExamIds = Exam::where('created_by', $user->id)
            ->whereHas('questions', function ($query) use ($questionId) {
                $query->where('questions.id', $questionId);
            })
            ->pluck('id');

        if ($ownedExamIds->isEmpty()) {
            return $this->forbiddenResponse('Unauthorized access to question statistics');
        }

        // Question-level statistics are global by default. Teachers must see
        // only the exams they own, not another teacher's use of a shared item.
        $statistics = QuestionStat::where('question_id', $questionId)
            ->whereIn('exam_id', $ownedExamIds)
            ->with(['exam:id,exam_title'])
            ->get();

        $totalAttempts = $statistics->sum('total_attempts');
        $totalCorrect = $statistics->sum('correct_answers');
        $totalWrong = $statistics->sum('wrong_answers');
        $totalSkipped = $statistics->sum('skipped_answers');
        $uniqueUsers = $statistics->sum('unique_users_count');

        $difficultyIndex = $totalAttempts > 0
            ? round($totalCorrect / $totalAttempts, 4)
            : 0;

        // OptionStatistic is aggregated across all exams and cannot be used
        // for teacher views. Recompute from completed attempts in owned exams.
        $optionStats = StudentAnswer::where('question_id', $questionId)
            ->whereNotNull('selected_option_id')
            ->whereHas('attempt', function ($query) use ($ownedExamIds) {
                $query->whereIn('exam_id', $ownedExamIds)
                    ->where('status', 'completed');
            })
            ->selectRaw('selected_option_id as option_id, COUNT(*) as selected_count')
            ->groupBy('selected_option_id')
            ->with(['selectedOption:id,option_text,is_correct'])
            ->get()
            ->map(function ($stat) {
                return [
                    'option_id' => $stat->option_id,
                    'option_text' => $stat->selectedOption?->option_text,
                    'is_correct' => (bool) ($stat->selectedOption?->is_correct ?? false),
                    'selected_count' => (int) $stat->selected_count,
                ];
            });

        return $this->successResponse([
            'question' => [
                'id' => $question->id,
                'question_text' => $question->question_text,
                'question_type' => $question->question_type,
                'topic' => $question->topic ? $question->topic->topic_name : null,
                'options' => $question->options->map(function ($opt) {
                    return [
                        'id' => $opt->id,
                        'option_text' => $opt->option_text,
                        'is_correct' => $opt->is_correct,
                    ];
                }),
            ],
            'statistics' => [
                'total_attempts' => $totalAttempts,
                'correct_answers' => $totalCorrect,
                'wrong_answers' => $totalWrong,
                'skipped_answers' => $totalSkipped,
                'unique_users' => $uniqueUsers,
                'difficulty_index' => $difficultyIndex,
                'difficulty_label' => $this->getDifficultyLabel($difficultyIndex),
                'correct_percentage' => $totalAttempts > 0
                    ? round(($totalCorrect / $totalAttempts) * 100, 2)
                    : 0,
            ],
            'per_exam' => $statistics->map(function ($stat) {
                return [
                    'exam_id' => $stat->exam_id,
                    'exam_title' => $stat->exam ? $stat->exam->exam_title : 'N/A',
                    'total_attempts' => $stat->total_attempts,
                    'correct_answers' => $stat->correct_answers,
                    'wrong_answers' => $stat->wrong_answers,
                    'skipped_answers' => $stat->skipped_answers,
                    'difficulty_index' => $stat->difficulty_index,
                    'difficulty_label' => $this->getDifficultyLabel($stat->difficulty_index),
                ];
            }),
            'option_breakdown' => $optionStats,
        ], 'Question statistics retrieved successfully');
    }

    /**
     * Get question statistics for an exam.
     */
    public function getExamQuestionStats(Request $request, $examId): JsonResponse
    {
        $user = $request->user();

        try {
            $exam = Exam::findOrFail($examId);
        } catch (\Exception $e) {
            return $this->notFoundResponse('Exam not found');
        }

        if ($user->role()?->first()?->slug === 'teacher' && $exam->created_by !== $user->id) {
            return $this->forbiddenResponse('Unauthorized access');
        }

        $statistics = QuestionStat::where('exam_id', $examId)
            ->with(['question:id,question_text,question_type,topic_id', 'question.topic:id,topic_name'])
            ->get();

        $questions = $statistics->map(function ($stat) {
            $difficultyIndex = $stat->total_attempts > 0
                ? round($stat->correct_answers / $stat->total_attempts, 4)
                : 0;

            return [
                'question_id' => $stat->question_id,
                'question_text' => $stat->question ? $stat->question->question_text : 'N/A',
                'question_type' => $stat->question ? $stat->question->question_type : 'N/A',
                'topic' => ($stat->question && $stat->question->topic) ? $stat->question->topic->topic_name : 'N/A',
                'total_attempts' => $stat->total_attempts,
                'correct_answers' => $stat->correct_answers,
                'wrong_answers' => $stat->wrong_answers,
                'skipped_answers' => $stat->skipped_answers,
                'difficulty_index' => $difficultyIndex,
                'difficulty_label' => $this->getDifficultyLabel($difficultyIndex),
                'correct_percentage' => $stat->total_attempts > 0
                    ? round(($stat->correct_answers / $stat->total_attempts) * 100, 2)
                    : 0,
            ];
        });

        $totalQuestions = $questions->count();
        $easyCount = $questions->filter(function ($q) { return $q['difficulty_index'] >= 0.60; })->count();
        $mediumCount = $questions->filter(function ($q) { return $q['difficulty_index'] >= 0.40 && $q['difficulty_index'] < 0.60; })->count();
        $difficultCount = $questions->filter(function ($q) { return $q['difficulty_index'] >= 0.20 && $q['difficulty_index'] < 0.40; })->count();
        $veryDifficultCount = $questions->filter(function ($q) { return $q['difficulty_index'] < 0.20 && $q['total_attempts'] > 0; })->count();

        return $this->successResponse([
            'exam' => $exam->only(['id', 'exam_title', 'total_time']),
            'summary' => [
                'total_questions' => $totalQuestions,
                'easy' => $easyCount,
                'medium' => $mediumCount,
                'difficult' => $difficultCount,
                'very_difficult' => $veryDifficultCount,
                'no_data' => $questions->filter(function ($q) { return $q['total_attempts'] === 0; })->count(),
            ],
            'questions' => $questions,
        ], 'Exam question statistics retrieved successfully');
    }

    /**
     * Get difficulty overview for teacher's exams.
     */
    public function getDifficultyOverview(Request $request): JsonResponse
    {
        $teacher = $request->user();

        $examIds = Exam::where('created_by', $teacher->id)->pluck('id');

        $statistics = QuestionStat::whereIn('exam_id', $examIds)
            ->with(['question:id,question_text,question_type'])
            ->get();

        $questionStats = $statistics->groupBy('question_id')->map(function ($stats, $questionId) {
            $totalAttempts = $stats->sum('total_attempts');
            $totalCorrect = $stats->sum('correct_answers');
            $difficultyIndex = $totalAttempts > 0 ? round($totalCorrect / $totalAttempts, 4) : 0;

            return [
                'question_id' => $questionId,
                'question_text' => $stats->first()->question ? $stats->first()->question->question_text : 'N/A',
                'total_attempts' => $totalAttempts,
                'correct_answers' => $totalCorrect,
                'difficulty_index' => $difficultyIndex,
                'difficulty_label' => $this->getDifficultyLabel($difficultyIndex),
            ];
        })->values();

        return $this->successResponse([
            'total_questions' => $questionStats->count(),
            'easy' => $questionStats->filter(function ($q) { return $q['difficulty_index'] >= 0.60; })->values(),
            'medium' => $questionStats->filter(function ($q) { return $q['difficulty_index'] >= 0.40 && $q['difficulty_index'] < 0.60; })->values(),
            'difficult' => $questionStats->filter(function ($q) { return $q['difficulty_index'] >= 0.20 && $q['difficulty_index'] < 0.40; })->values(),
            'very_difficult' => $questionStats->filter(function ($q) { return $q['difficulty_index'] < 0.20 && $q['total_attempts'] > 0; })->values(),
        ], 'Difficulty overview retrieved successfully');
    }

    /**
     * Get student answers for a specific question in an exam.
     */
    public function getQuestionStudentAnswers(Request $request, $examId, $questionId): JsonResponse
    {
        $user = $request->user();

        try {
            $exam = Exam::findOrFail($examId);
        } catch (\Exception $e) {
            return $this->notFoundResponse('Exam not found');
        }

        if ($user->role()?->first()?->slug === 'teacher' && $exam->created_by !== $user->id) {
            return $this->forbiddenResponse('Unauthorized access');
        }

        $questionBelongsToExam = \Illuminate\Support\Facades\DB::table('exam_questions')
            ->where('exam_id', $examId)
            ->where('question_id', $questionId)
            ->exists();
        if (! $questionBelongsToExam) {
            return $this->notFoundResponse('Question is not part of this exam');
        }

        $linkedStudentIds = \Illuminate\Support\Facades\DB::table('teacher_students')
            ->where('teacher_id', $user->id)
            ->pluck('student_id');

        $answers = StudentAnswer::where('question_id', $questionId)
            ->whereHas('attempt', function ($query) use ($examId, $linkedStudentIds) {
                $query->where('exam_id', $examId)
                    ->where('status', 'completed')
                    ->whereIn('user_id', $linkedStudentIds)
                    ->whereExists(function ($assignment) {
                        $assignment->select(\Illuminate\Support\Facades\DB::raw(1))
                            ->from('exam_students')
                            ->whereColumn('exam_students.student_id', 'exam_attempts.user_id')
                            ->whereColumn('exam_students.exam_id', 'exam_attempts.exam_id')
                            ->where('exam_students.is_active', true);
                    });
            })
            ->with(['attempt:id,user_id', 'attempt.user:id,name,email', 'selectedOption:id,option_text'])
            ->get();

        $correct = $answers->where('is_correct', true)->map(function ($a) {
            return [
                'user_id' => $a->attempt->user_id,
                'user_name' => $a->attempt->user ? $a->attempt->user->name : 'N/A',
                'user_email' => $a->attempt->user ? $a->attempt->user->email : 'N/A',
                'selected_option' => $a->selectedOption ? $a->selectedOption->option_text : $a->selected_option,
                'answered_at' => $a->answered_at,
            ];
        });

        $wrong = $answers->where('is_correct', false)->map(function ($a) {
            return [
                'user_id' => $a->attempt->user_id,
                'user_name' => $a->attempt->user ? $a->attempt->user->name : 'N/A',
                'user_email' => $a->attempt->user ? $a->attempt->user->email : 'N/A',
                'selected_option' => $a->selectedOption ? $a->selectedOption->option_text : $a->selected_option,
                'answered_at' => $a->answered_at,
            ];
        });

        return $this->successResponse([
            'question_id' => $questionId,
            'exam_id' => $examId,
            'total_answers' => $answers->count(),
            'correct_count' => $correct->count(),
            'wrong_count' => $wrong->count(),
            'correct_students' => $correct->values(),
            'wrong_students' => $wrong->values(),
        ], 'Student answers retrieved successfully');
    }

    /**
     * Get difficulty label based on index.
     */
    private function getDifficultyLabel(float $index): string
    {
        if ($index >= 0.80) return 'very easy';
        if ($index >= 0.60) return 'easy';
        if ($index >= 0.40) return 'medium';
        if ($index >= 0.20) return 'difficult';
        return 'very difficult';
    }
}