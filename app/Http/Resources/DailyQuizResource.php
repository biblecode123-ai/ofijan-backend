<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DailyQuizResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'quiz_date' => $this->quiz_date,
            'number_of_questions' => $this->number_of_questions,
            'category_id' => $this->category_id,
            'topic_id' => $this->topic_id,
            'created_by' => $this->created_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            
            // Include relationships when loaded
            'category' => $this->whenLoaded('category', function () {
                return [
                    'id' => $this->category->id,
                    'name' => $this->category->name,
                    'description' => $this->category->description,
                ];
            }),
            
            'topic' => $this->whenLoaded('topic', function () {
                return $this->topic ? [
                    'id' => $this->topic->id,
                    'subject' => $this->topic->subject,
                    'topic_name' => $this->topic->topic_name,
                ] : null;
            }),
            
            'creator' => $this->whenLoaded('creator', function () {
                return [
                    'id' => $this->creator->id,
                    'name' => $this->creator->name,
                    'email' => $this->creator->email,
                ];
            }),
            
            'daily_quiz_questions' => $this->whenLoaded('dailyQuizQuestions', function () {
                return $this->dailyQuizQuestions->map(function ($quizQuestion) {
                    return [
                        'id' => $quizQuestion->id,
                        'question_id' => $quizQuestion->question_id,
                        'question' => $quizQuestion->question ? [
                            'id' => $quizQuestion->question->id,
                            'question_text' => $quizQuestion->question->question_text,
                            'question_type' => $quizQuestion->question->question_type,
                        ] : null,
                    ];
                });
            }),
        ];
    }
}
