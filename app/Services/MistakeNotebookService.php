<?php

namespace App\Services;

use App\Models\StudentAnswer;

class MistakeNotebookService
{
    /**
     * Return one notebook entry per question the student has answered
     * incorrectly. The most recent wrong response supplies the review context,
     * while the grouped count highlights recurring mistakes.
     */
    public function forStudent(
        int $studentId,
        int $page = 1,
        int $perPage = 20,
        bool $repeatOnly = false
    ): array {
        $attemptScope = function ($query) use ($studentId) {
            $query->where('user_id', $studentId)
                ->where(function ($status) {
                    $status->whereIn('status', ['completed', 'submitted', 'graded'])
                        ->orWhereIn('attempt_status', ['completed', 'submitted', 'graded']);
                });
        };

        $groups = StudentAnswer::query()
            ->selectRaw('question_id, COUNT(*) as times_wrong, MAX(answered_at) as last_wrong_at')
            ->where('is_correct', false)
            ->whereHas('attempt', $attemptScope)
            ->groupBy('question_id')
            ->when($repeatOnly, fn ($query) => $query->havingRaw('COUNT(*) >= 2'))
            ->orderByDesc('last_wrong_at')
            ->paginate(
                min(50, max(1, $perPage)),
                ['*'],
                'page',
                max(1, $page)
            );

        $questionIds = $groups->getCollection()->pluck('question_id')->all();
        $latestAnswers = empty($questionIds)
            ? collect()
            : StudentAnswer::query()
                ->whereIn('question_id', $questionIds)
                ->where('is_correct', false)
                ->whereHas('attempt', $attemptScope)
                ->with([
                    'question.options',
                    'question.topic',
                    'attempt.exam',
                    'selectedOption',
                ])
                ->orderByDesc('answered_at')
                ->get()
                ->unique('question_id')
                ->keyBy('question_id');

        $items = $groups->getCollection()->map(function ($group) use ($latestAnswers) {
            $answer = $latestAnswers->get((int) $group->question_id);
            $question = $answer?->question;
            $options = $question?->options ?? collect();
            $correctOption = $options->firstWhere('is_correct', true);
            $selectedAnswer = $answer?->selectedOption?->option_text;
            if (!$selectedAnswer && $answer?->selected_option) {
                $selectedAnswer = $options->firstWhere('option_label', $answer->selected_option)?->option_text
                    ?? $answer->selected_option;
            }
            $selectedAnswer = $selectedAnswer ?? $answer?->answer_text;

            return [
                'question_id' => (int) $group->question_id,
                'question_text' => $question?->question_text
                    ?? ($answer?->question_snapshot['question_text'] ?? 'Question unavailable'),
                'question_type' => $question?->question_type,
                'explanation' => $question?->explanation
                    ?? ($answer?->question_snapshot['explanation'] ?? null),
                'options' => $options->map(fn ($option) => [
                    'option_label' => $option->option_label,
                    'option_text' => $option->option_text,
                    'is_correct' => (bool) $option->is_correct,
                ])->values()->all(),
                'selected_answer' => $selectedAnswer,
                'correct_answer' => $correctOption?->option_text ?? $question?->answer,
                'topic_id' => $question?->topic_id,
                'topic_name' => $question?->topic?->topic_name ?? $question?->topic?->name,
                'exam_id' => $answer?->attempt?->exam_id,
                'exam_title' => $answer?->attempt?->exam?->exam_title ?? 'Practice exam',
                'attempt_id' => $answer?->attempt_id,
                'times_wrong' => (int) $group->times_wrong,
                'last_wrong_at' => $group->last_wrong_at,
                'review_priority' => (int) $group->times_wrong >= 3 ? 'high' : 'normal',
            ];
        })->values();

        return [
            'data' => $items,
            'pagination' => [
                'current_page' => $groups->currentPage(),
                'last_page' => $groups->lastPage(),
                'per_page' => $groups->perPage(),
                'total' => $groups->total(),
            ],
            'repeat_only' => $repeatOnly,
        ];
    }
}
