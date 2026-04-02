<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\Question;
use App\Models\QuestionStatistic;
use App\Models\OptionStatistic;
use App\Models\StudentAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuestionStatisticsController extends Controller
{
    /**
     * Get detailed statistics for a specific question.
     * Shows correct/wrong/skipped counts and difficulty classification.
     */
    public function getQuestionStats(Request $request, $questionId)
    {
        $user = $request->user();

        $question = Question::with(['options', 'topic'])->findOrFail($questionId);

        // Teachers can only see stats for their own exam questions
        if ($user->role === 'teacher') {
            $hasAccess = Exam::where('created_by', $user->id)
                ->whereHas('examQuestions', function ($q) use ($questionId) {
                    $q->where('question_id', $questionId);
                })
                ->exists();

            if (!$hasAccess) {
                return response()->json(['message' => 'Unauthorized access to question statistics'], 403);
            }
        }

        // Get statistics across all exams this question appears in
        $statistics = QuestionStatistic::where('question_id', $questionId)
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

        // Get option-level statistics
        $optionStats = OptionStatistic::where('question_id', $questionId)
            ->with(['option:id,option_text,is_correct'])
            ->get()
            ->map(function ($stat) {
                return [
                    'option_id' => $stat->option_id,
                    'option_text' => $stat->option->option_text,
                    'is_correct' => $stat->option->is_correct,
                    'selected_count' => $stat->selected_count,
                ];
            ]);

        return response()->json([
            'question' => [
                'id' => $question->id,
                'question_text' => $question->question_text,
                'question_type' => $question->question_type,
                'topic' => $question->topic?->topic_name,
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
                    'exam_title' => $stat->exam->exam_title ?? 'N/A',
                    'total_attempts' => $stat->total_attempts,
                    'correct_answers' => $stat->correct_answers,
                    'wrong_answers' => $stat->wrong_answers,
                    'skipped_answers' => $stat->skipped_answers,
                    'difficulty_index' => $stat->difficulty_index,
                    'difficulty_label' => $this->getDifficultyLabel($stat->difficulty_index),
                ];
            }),
            'option_breakdown' => $optionStats,
        ]);
    }

    /**
     * Get statistics for all questions in an exam.
     */
    public function getExamQuestionStats(Request $request, $examId)
    {
        $user = $request->user();

        $exam = Exam::findOrFail($examId);

        if ($user->role === 'teacher' && $exam->created_by !== $user->id) {
            return response()->json(['message' => 'Unauthorized access'], 403);
        }

        $statistics = QuestionStatistic::where('exam_id', $examId)
            ->with(['question:id,question_text,question_type,topic_id', 'question.topic:id,topic_name'])
            ->get();

        $questions = $statistics->map(function ($stat) {
            $difficultyIndex = $stat->total_attempts > 0
                ? round($stat->correct_answers / $stat->total_attempts, 4)
                : 0;

            return [
                'question_id' => $stat->question_id,
                'question_text' => $stat->question->question_text ?? 'N/A',
                'question_type' => $stat->question->question_type ?? 'N/A',
                'topic' => $stat->question->topic?->topic_name ?? 'N/A',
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

        // Summary statistics
        $totalQuestions = $questions->count();
        $easyCount = $questions->filter(fn($q) => $q['difficulty_index'] >= 0.60)->count();
        $mediumCount = $questions->filter(fn($q) => $q['difficulty_index'] >= 0.40 && $q['difficulty_index'] < 0.60)->count();
        $difficultCount = $questions->filter(fn($q) => $q['difficulty_index'] >= 0.20 && $q['difficulty_index'] < 0.40)->count();
        $veryDifficultCount = $questions->filter(fn($q) => $q['difficulty_index'] < 0.20 && $q['total_attempts'] > 0)->count();

        return response()->json([
            'exam' => $exam->only(['id', 'exam_title', 'total_time']),
            'summary' => [
                'total_questions' => $totalQuestions,
                'easy' => $easyCount,
                'medium' => $mediumCount,
                'difficult' => $difficultCount,
                'very_difficult' => $veryDifficultCount,
                'no_data' => $questions->filter(fn($q) => $q['total_attempts'] === 0)->count(),
            ],
            'questions' => $questions,
        ]);
    }

    /**
     * Get difficulty distribution across all exams created by the teacher.
     */
    public function getDifficultyOverview(Request $request)
    {
        $teacher = $request->user();

        $examIds = Exam::where('created_by', $teacher->id)->pluck('id');

        $statistics = QuestionStatistic::whereIn('exam_id', $examIds)
            ->with(['question:id,question_text,question_type'])
            ->get();

        $questionStats = $statistics->groupBy('question_id')->map(function ($stats, $questionId) {
            $totalAttempts = $stats->sum('total_attempts');
            $totalCorrect = $stats->sum('correct_answers');
            $difficultyIndex = $totalAttempts > 0 ? round($totalCorrect / $totalAttempts, 4) : 0;

            return [
                'question_id' => $questionId,
                'question_text' => $stats->first()->question->question_text ?? 'N/A',
                'total_attempts' => $totalAttempts,
                'correct_answers' => $totalCorrect,
                'difficulty_index' => $difficultyIndex,
                'difficulty_label' => $this->getDifficultyLabel($difficultyIndex),
            ];
        })->values();

        return response()->json([
            'total_questions' => $questionStats->count(),
            'easy' => $questionStats->filter(fn($q) => $q['difficulty_index'] >= 0.60)->values(),
            'medium' => $questionStats->filter(fn($q) => $q['difficulty_index'] >= 0.40 && $q['difficulty_index'] < 0.60)->values(),
            'difficult' => $questionStats->filter(fn($q) => $q['difficulty_index'] >= 0.20 && $q['difficulty_index'] < 0.40)->values(),
            'very_difficult' => $questionStats->filter(fn($q) => $q['difficulty_index'] < 0.20 && $q['total_attempts'] > 0)->values(),
        ]);
    }

    /**
     * Get how students answered a specific question (who got it right, who got it wrong).
     */
    public function getQuestionStudentAnswers(Request $request, $examId, $questionId)
    {
        $user = $request->user();

        $exam = Exam::findOrFail($examId);

        if ($user->role === 'teacher' && $exam->created_by !== $user->id) {
            return response()->json(['message' => 'Unauthorized access'], 403);
        }

        $answers = StudentAnswer::where('question_id', $questionId)
            ->whereHas('attempt', function ($q) use ($examId) {
                $q->where('exam_id', $examId);
            })
            ->with(['attempt:id,student_id', 'attempt.student:id,name,email', 'selectedOption:id,option_text'])
            ->get();

        $correct = $answers->where('is_correct', true)->map(function ($a) {
            return [
                'student_id' => $a->attempt->student_id,
                'student_name' => $a->attempt->student->name ?? 'N/A',
                'student_email' => $a->attempt->student->email ?? 'N/A',
                'selected_option' => $a->selectedOption?->option_text ?? $a->selected_option,
                'answered_at' => $a->answered_at,
            ];
        });

        $wrong = $answers->where('is_correct', false)->map(function ($a) {
            return [
                'student_id' => $a->attempt->student_id,
                'student_name' => $a->attempt->student->name ?? 'N/A',
                'student_email' => $a->attempt->student->email ?? 'N/A',
                'selected_option' => $a->selectedOption?->option_text ?? $a->selected_option,
                'answered_at' => $a->answered_at,
            ];
        });

        return response()->json([
            'question_id' => $questionId,
            'exam_id' => $examId,
            'total_answers' => $answers->count(),
            'correct_count' => $correct->count(),
            'wrong_count' => $wrong->count(),
            'correct_students' => $correct->values(),
            'wrong_students' => $wrong->values(),
        ]);
    }

    /**
     * Classify difficulty based on correct answer rate.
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
