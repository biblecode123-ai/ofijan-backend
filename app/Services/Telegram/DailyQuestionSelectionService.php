<?php

namespace App\Services\Telegram;

use App\Models\Department;
use App\Models\Question;
use App\Models\TelegramDailyPost;
use Illuminate\Support\Collection;

class DailyQuestionSelectionService
{
    /**
     * Selects eligible questions for a department.
     */
    public function selectQuestions(Department $department, int $count, string $selectionMode = 'blueprint'): Collection
    {
        // 1. Get previously sent questions for this department to avoid duplicates
        $excludedQuestionIds = TelegramDailyPost::where('department_id', $department->id)
            ->whereHas('questions')
            ->with('questions')
            ->get()
            ->pluck('questions')
            ->flatten()
            ->pluck('question_id')
            ->unique();

        // 2. Query for eligible questions
        $query = Question::query()
            ->whereHas('topic.chapter.course.departments', function ($q) use ($department) {
                $q->where('departments.id', $department->id);
            })
            ->where('is_active', true) // Assuming active/published flag
            ->whereNotIn('id', $excludedQuestionIds);

        // 3. Selection Strategy
        $questions = $query->inRandomOrder()->limit($count)->get();

        // 4. Fallback if not enough questions (use oldest sent questions)
        if ($questions->count() < $count) {
            $needed = $count - $questions->count();
            $fallbackQuestions = Question::query()
                ->whereHas('topic.chapter.course.departments', function ($q) use ($department) {
                    $q->where('departments.id', $department->id);
                })
                ->whereIn('id', $excludedQuestionIds)
                ->orderBy('updated_at', 'asc') // Simple oldest logic
                ->limit($needed)
                ->get();
            
            $questions = $questions->merge($fallbackQuestions);
        }

        return $questions;
    }
}
