<?php

namespace App\Http\Resources\V1\Exam;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\V1\Question\QuestionResource;

class PassageResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'content' => $this->content,
            'instructions' => $this->whenLoaded('instructions', function () {
                return $this->instructions
                    ->where('is_active', true)
                    ->sortBy('order_index')
                    ->pluck('content')
                    ->filter()
                    ->values();
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            'questions' => QuestionResource::collection($this->whenLoaded('questions')),
            'questions_count' => $this->questions_count ?? $this->whenLoaded('questions', function() {
                return $this->questions->count();
            }),
        ];
    }
}
