<?php

namespace App\Services;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamQuestion;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\StudentAnswer;
use Illuminate\Support\Facades\DB;

class AnswerKeyCorrectionService
{
    /**
     * Correct the answer key for a question and recalculate affected attempts.
     *
     * @param int $questionId
     * @param array $correctOptionIds
     * @param string|null $reason
     * @return array
     */
    public function correct(int $questionId, array $correctOptionIds, ?string $reason = null): array
    {
        $question = Question::findOrFail($questionId);

        $correctOptionIds = array_values(array_unique(array_map('intval', $correctOptionIds)));

        DB::transaction(function () use ($question, $correctOptionIds) {
            // Reset all options
            QuestionOption::where('question_id', $question->id)->update(['is_correct' => false]);
            if (! empty($correctOptionIds)) {
                QuestionOption::whereIn('id', $correctOptionIds)
                    ->where('question_id', $question->id)
                    ->update(['is_correct' => true]);
            }
        });

        $recalculatedAttempts = 0;
        $recalculatedAnswers = 0;

        // Recalculate StudentAnswer rows for this question
        $answers = StudentAnswer::where('question_id', $questionId)->get();
        foreach ($answers as $sa) {
            $isCorrect = $this->evaluateStudentAnswer($sa, $question);
            $sa->is_correct = $isCorrect;
            $sa->points = $isCorrect ? (float) ($question->points ?? 1) : 0.0;
            $sa->save();
            $recalculatedAnswers++;
        }

        // Recalculate affected exam attempts
        $attemptIds = StudentAnswer::where('question_id', $questionId)->distinct()->pluck('exam_attempt_id');
        foreach ($attemptIds as $attemptId) {
            if ($this->recalculateExamAttempt((int) $attemptId)) {
                $recalculatedAttempts++;
            }
        }

        return [
            'question_id' => $questionId,
            'correct_option_ids' => $correctOptionIds,
            'recalculated_answers' => $recalculatedAnswers,
            'recalculated_attempts' => $recalculatedAttempts,
            'reason' => $reason,
        ];
    }

    protected function evaluateStudentAnswer(StudentAnswer $sa, Question $question): bool
    {
        $selected = $sa->selected_option_id;
        if ($selected === null) {
            return false;
        }
        $opt = QuestionOption::find($selected);
        return $opt ? (bool) $opt->is_correct : false;
    }

    protected function recalculateExamAttempt(int $attemptId): bool
    {
        $attempt = ExamAttempt::find($attemptId);
        if (! $attempt) return false;

        $exam = Exam::find($attempt->exam_id);
        if (! $exam) return false;

        // Determine allowed question ids
        $examQuestionIds = ExamQuestion::where('exam_id', $exam->id)->pluck('question_id')->map(fn ($v) => (int) $v)->all();
        if (! empty($attempt->access_question_ids) && is_array($attempt->access_question_ids)) {
            $allowed = array_flip(array_map('intval', $attempt->access_question_ids));
            $examQuestionIds = array_values(array_filter($examQuestionIds, fn ($q) => isset($allowed[$q])));
        }

        $answersByQuestion = StudentAnswer::where('exam_attempt_id', $attemptId)
            ->get()
            ->keyBy('question_id');

        $correct = 0;
        $wrong = 0;
        $skipped = 0;
        $totalScore = 0.0;
        foreach ($examQuestionIds as $qid) {
            $sa = $answersByQuestion->get($qid);
            if (! $sa) {
                $skipped++;
                continue;
            }
            if ($sa->is_correct) {
                $correct++;
                $totalScore += (float) $sa->points;
            } elseif ($sa->selected_option_id === null && $sa->answer_text === null) {
                $skipped++;
            } else {
                $wrong++;
            }
        }

        $attempt->score = $totalScore;
        $attempt->correct_answers = $correct;
        $attempt->wrong_answers = $wrong;
        $attempt->skipped_answers = $skipped;
        $attempt->total_questions = count($examQuestionIds);
        $attempt->save();

        return true;
    }
}
