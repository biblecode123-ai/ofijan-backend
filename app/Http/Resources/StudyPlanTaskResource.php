<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudyPlanTaskResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                   => $this->id,
            'study_plan_id'        => $this->study_plan_id,
            'study_plan_target_id' => $this->study_plan_target_id,
            'title'                => $this->title,
            'description'          => $this->description,
            'scheduled_date'       => $this->scheduled_date?->toDateString(),
            'start_time'           => $this->start_time,
            'end_time'             => $this->end_time,
            'status'               => $this->status,
            'order'                => $this->order,
            'target'               => new StudyPlanTargetResource($this->whenLoaded('target')),
            'created_at'           => $this->created_at,
            'updated_at'           => $this->updated_at,
        ];
    }
}
