<?php

namespace App\Observers;

use App\Models\Question;
use App\Models\Topic;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class QuestionObserver
{
    /**
     * Handle the Question "creating" event.
     * Validates that each question belongs to both a topic and an exam.
     */
    public function creating(Question $question): void
    {
        // Validate that exam_id is provided
        if (empty($question->exam_id)) {
            throw ValidationException::withMessages([
                'exam_id' => 'Each question must belong to an exam.',
            ]);
        }

        // Validate that topic_id is provided
        if (empty($question->topic_id)) {
            throw ValidationException::withMessages([
                'topic_id' => 'Each question must belong to a topic.',
            ]);
        }

        // Validate that the topic exists
        if (!Topic::where('id', $question->topic_id)->exists()) {
            throw ValidationException::withMessages([
                'topic_id' => 'The specified topic does not exist.',
            ]);
        }

        Log::info("Creating question for exam {$question->exam_id}, topic {$question->topic_id}");
    }

    /**
     * Handle the Question "created" event.
     * Logs the creation for audit purposes.
     */
    public function created(Question $question): void
    {
        Log::info("Question {$question->id} created successfully in topic {$question->topic_id}, exam {$question->exam_id}");
    }

    /**
     * Handle the Question "updating" event.
     * Validates that question relationships cannot be removed.
     */
    public function updating(Question $question): void
    {
        // Prevent removing exam_id
        if (empty($question->exam_id) && $question->getOriginal('exam_id')) {
            throw ValidationException::withMessages([
                'exam_id' => 'Cannot remove exam association from a question.',
            ]);
        }

        // Prevent removing topic_id
        if (empty($question->topic_id) && $question->getOriginal('topic_id')) {
            throw ValidationException::withMessages([
                'topic_id' => 'Cannot remove topic association from a question.',
            ]);
        }
    }

    /**
     * Handle the Question "deleting" event.
     * Validates business rules before allowing deletion.
     */
    public function deleting(Question $question): void
    {
        // Check if this is the last question in the topic
        $topicQuestionCount = Question::where('topic_id', $question->topic_id)
            ->where('id', '!=', $question->id)
            ->count();

        if ($topicQuestionCount === 0) {
            // This is the last question - topic will become empty
            // With cascade delete, the topic can remain but will have no questions
            // This is logged for monitoring purposes
            Log::warning("Deleting last question ({$question->id}) in topic {$question->topic_id}. Topic will have no questions.");
        }

        Log::info("Deleting question {$question->id} from topic {$question->topic_id}, exam {$question->exam_id}");
    }

    /**
     * Handle the Question "deleted" event.
     */
    public function deleted(Question $question): void
    {
        Log::info("Question {$question->id} deleted successfully");
    }
}
