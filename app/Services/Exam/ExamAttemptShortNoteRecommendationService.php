<?php

namespace App\Services\Exam;

use App\Models\ExamAttempt;
use App\Models\StudyMaterial;
use App\Services\ShortNoteProtectionService;
use Illuminate\Support\Facades\Auth;

class ExamAttemptShortNoteRecommendationService
{
    public function getRecommendations(int $examAttemptId): array
    {
        $attempt = ExamAttempt::with(['studentAnswers.question'])->findOrFail($examAttemptId);
        
        // Authorization check: student can only access their own attempt
        if ($attempt->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $incorrectQuestions = $attempt->studentAnswers
            ->filter(fn ($answer) => !$answer->is_correct)
            ->map(fn ($answer) => $answer->question);

        if ($incorrectQuestions->isEmpty()) {
            return [];
        }

        // Each wrong question's places: its own columns plus approved extra places.
        $placeSets = [];
        $mappedPlaces = app(\App\Services\Question\QuestionMappingService::class)
            ->locationsForQuestions($incorrectQuestions->filter()->pluck('id')->all());
        foreach ($incorrectQuestions->filter() as $question) {
            $placeSets[$question->id] = $mappedPlaces[$question->id] ?? [];
        }
        $matches = app(\App\Services\ShortNote\ShortNoteFinder::class)->forPlaceSets($placeSets, Auth::user(), 1);

        $recommendations = [];
        $notes = StudyMaterial::with(['course', 'chapter', 'topic', 'subTopic'])
            ->whereIn('id', collect($matches)->flatten(1)->pluck('id')->unique())->get()->keyBy('id');

        foreach ($matches as $questionNotes) {
            // The finder already checked publication, department and plan access.
            $note = isset($questionNotes[0]) ? ($notes[$questionNotes[0]['id']] ?? null) : null;
            if ($note) {
                $noteId = $note->id;
                if (!isset($recommendations[$noteId])) {
                    $recommendations[$noteId] = [
                        'note' => $note,
                        'related_incorrect_questions' => 0
                    ];
                }
                $recommendations[$noteId]['related_incorrect_questions']++;
            }
        }

        return array_values(array_map(function ($item) {
            $note = $item['note'];
            return [
                'id' => $note->id,
                'title' => $note->title,
                'description' => $note->description,
                'course' => ['id' => $note->course_id, 'name' => $note->course->name ?? ''],
                'chapter' => ['id' => $note->chapter_id, 'name' => $note->chapter->name ?? ''],
                'topic' => ['id' => $note->topic_id, 'name' => $note->topic->topic_name ?? ''],
                'subtopic' => ['id' => $note->sub_topic_id, 'name' => $note->subTopic->name ?? $note->subTopic->title ?? ''],
                'related_incorrect_question_count' => $item['related_incorrect_questions'],
                'access' => ['allowed' => true] // Access is already verified by ShortNoteProtectionService
            ];
        }, $recommendations));
    }
}
