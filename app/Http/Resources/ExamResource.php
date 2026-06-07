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
            'is_premium' => $this->is_premium ?? false,
            'total_time' => $this->total_time,
            'category_id' => $this->category_id,
            'created_by' => $this->created_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'questions_count' => $this->questions_count,

            'is_time_limited_quiz' => $this->when($this->category, function () {
                try {
                    return $this->isTimeLimitedQuiz();
                } catch (\Exception $e) {
                    return false;
                }
            }, false),
            'effective_time_limit' => $this->when($this->category, function () {
                try {
                    return $this->getEffectiveTimeLimit();
                } catch (\Exception $e) {
                    return null;
                }
            }, null),
            'has_countdown' => $this->when($this->category, function () {
                try {
                    return $this->hasCountdownEnabled();
                } catch (\Exception $e) {
                    return false;
                }
            }, false),
            'remaining_time_seconds' => $this->when($this->category, function () {
                try {
                    return $this->getRemainingTimeSeconds();
                } catch (\Exception $e) {
                    return null;
                }
            }, null),
            'is_time_expired' => $this->when($this->category, function () {
                try {
                    return $this->isTimeExpired();
                } catch (\Exception $e) {
                    return false;
                }
            }, false),

            'category' => $this->whenLoaded('category', function () {
                if (!$this->category) return null;
                return [
                    'id' => $this->category->id,
                    'name' => $this->category->name,
                    'category_name' => $this->category->category_name ?? $this->category->name,
                    'slug' => $this->category->slug,
                    'description' => $this->category->description,
                ];
            }),

            'department' => $this->whenLoaded('department', function () {
                if (!$this->department) return null;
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
                if (!$this->creator) return null;
                return [
                    'id' => $this->creator->id,
                    'name' => $this->creator->name,
                    'email' => $this->creator->email,
                ];
            }),

            'questions' => $this->whenLoaded('questions', function () {
                return QuestionResource::collection($this->questions);
            }),

            'exam_questions' => $this->whenLoaded('questions', function () {
                try {
                    return $this->questions->map(function ($question) {
                        return [
                            'id' => $question->pivot->id ?? $question->id,
                            'question_id' => $question->id,
                            'order_number' => $question->pivot->order_number ?? 0,
                            'points' => $question->pivot->points ?? 1,
                            'question' => new QuestionResource($question),
                        ];
                    });
                } catch (\Exception $e) {
                    return [];
                }
            }),
        ];
    }
}
