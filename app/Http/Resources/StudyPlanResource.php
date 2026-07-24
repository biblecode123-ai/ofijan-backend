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
        ];
    }
}
