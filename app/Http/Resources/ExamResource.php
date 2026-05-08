<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\QuestionResource;

class ExamResource extends JsonResource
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
            'exam_title' => $this->exam_title,
            'has_password' => $this->password ? true : false,
            'is_active' => $this->is_active ?? true,
            'total_time' => $this->total_time,
            'category_id' => $this->category_id,
            'created_by' => $this->created_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'questions_count' => $this->questions_count,

            // Time limit and countdown information
            'is_time_limited_quiz' => $this->isTimeLimitedQuiz(),
            'effective_time_limit' => $this->getEffectiveTimeLimit(),
            'has_countdown' => $this->hasCountdownEnabled(),
            'remaining_time_seconds' => $this->getRemainingTimeSeconds(),
            'is_time_expired' => $this->isTimeExpired(),

            // Include relationships when loaded
            'category' => $this->whenLoaded('category', function () {
                return [
                    'id' => $this->category->id,
                    'name' => $this->category->name,
                    'category_name' => $this->category->category_name ?? $this->category->name,
                    'slug' => $this->category->slug,
                    'description' => $this->category->description,
                ];
            }),

            'department' => $this->whenLoaded('department', function () {
                return [
                    'id' => $this->department->id,
                    'name' => $this->department->name,
                    'college_id' => $this->department->college_id,
                    'college' => $this->department->college ? [
                        'id' => $this->department->college->id,
                        'name' => $this->department->college->name,
                        'abbreviation' => $this->department->college->abbreviation,
                    ] : null,
                ];
            }),

            'creator' => $this->whenLoaded('creator', function () {
                return [
                    'id' => $this->creator->id,
                    'name' => $this->creator->name,
                    'email' => $this->creator->email,
                ];
            }),

            'questions' => $this->whenLoaded('questions', function () {
                return QuestionResource::collection($this->questions);
            }),

            // Backward compatibility: maintain the structure of 'exam_questions' but pull from 'questions'
            'exam_questions' => $this->whenLoaded('questions', function () {
                return $this->questions->map(function ($question) {
                    return [
                        'id' => $question->id, // Question ID as proxy for bridge record ID
                        'question_id' => $question->id,
                        'order_number' => $question->order_number,
                        'points' => $question->points ?? 1,
                        'question' => new QuestionResource($question),
                    ];
                });
            }),
        ];
    }
}
