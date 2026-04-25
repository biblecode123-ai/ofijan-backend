<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ExamCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $data = [
            'id'          => $this->id,
            'name'        => $this->name,
            'slug'        => $this->slug,
            'description' => $this->description,
            'created_at'  => $this->created_at,
            'updated_at'  => $this->updated_at,
            
            // Include optional stats if available
            'question_count' => $this->when(isset($this->question_count), $this->question_count),
            'exam_count' => $this->when(isset($this->exam_count), $this->exam_count),
            'active_exams' => $this->when(isset($this->active_exams), $this->active_exams),
            
            // Include relationships when loaded
            'topics' => $this->whenLoaded('topics', function () {
                return $this->topics->map(function ($topic) {
                    return [
                        'id' => $topic->id,
                        'subject' => $topic->subject,
                        'topic_name' => $topic->topic_name,
                    ];
                });
            }),
            
            'exams' => $this->whenLoaded('exams', function () {
                return $this->exams->map(function ($exam) {
                    return [
                        'id' => $exam->id,
                        'exam_title' => $exam->exam_title,
                        'total_time' => $exam->total_time,
                        'is_active' => $exam->is_active ?? true,
                    ];
                });
            }),
        ];

        return $data;
    }
}
