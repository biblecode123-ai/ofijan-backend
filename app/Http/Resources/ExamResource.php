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

            // Include relationships when loaded
            'category' => $this->whenLoaded('category', function () {
                return $this->category ? [
                    'id' => $this->category->id,
                    'name' => $this->category->name,
                    'slug' => $this->category->slug,
                    'description' => $this->category->description,
                ] : null;
            }),

            'creator' => $this->whenLoaded('creator', function () {
            return $this->creator ? [
                    'id' => $this->creator->id,
                    'name' => $this->creator->name,
                    'email' => $this->creator->email,
                ] : null;
        }),

            'exam_questions' => $this->whenLoaded('examQuestions', function () {
            return $this->examQuestions->map(function ($examQuestion) {
                    return [
                            'id' => $examQuestion->id,
                            'question_id' => $examQuestion->question_id,
                            'order_number' => $examQuestion->order_number,
                            'points' => $examQuestion->points ?? 1,
                            'question' => $examQuestion->question ? new QuestionResource($examQuestion->question) : null,
                        ];
                }
                );
            }),
        ];
    }
}
