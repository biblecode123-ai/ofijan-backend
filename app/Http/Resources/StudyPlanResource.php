<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudyPlanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'student_id' => $this->student_id,
            'purpose' => $this->purpose,
            'department_id' => $this->department_id,
            'stream' => $this->stream,
            'exam_date' => $this->exam_date ? $this->exam_date->format('Y-m-d') : null,
            'status' => $this->status,
            'created_at' => $this->created_at ? $this->created_at->toIso8601String() : null,
            'updated_at' => $this->updated_at ? $this->updated_at->toIso8601String() : null,
            
            // Relationships
            'targets' => StudyPlanTargetResource::collection($this->whenLoaded('targets')),
            'availabilities' => StudyPlanAvailabilityResource::collection($this->whenLoaded('availabilities')),
            'department' => $this->whenLoaded('department'),
            'student' => $this->whenLoaded('student'),
        ];
    }
}
