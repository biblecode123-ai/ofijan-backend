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
            'exam_type' => $this->exam_type,
            'is_active' => $this->is_active ?? true,
            'total_time' => $this->total_time,
            'points_per_question' => $this->points_per_question ?? 1,
            'category_id' => $this->category_id,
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

            'creator' => $this->whenLoaded('creator', function () {
            return [
                    'id' => $this->creator->id,
                    'name' => $this->creator->name,
                    'email' => $this->creator->email,
                ];
        }),

            'exam_questions' => $this->whenLoaded('examQuestions', function () {
            return $this->examQuestions->map(function ($examQuestion) {
                    return [
                            'id' => $examQuestion->id,
                            'question_id' => $examQuestion->question_id,
                            'order_number' => $examQuestion->order_number,
                            'points' => $examQuestion->points ?? 1,
                            'question' => new QuestionResource($examQuestion->question),
                        ];
                }
                );
            }),
        ];
    }
}
