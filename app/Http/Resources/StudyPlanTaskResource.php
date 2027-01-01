<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudyPlanTaskResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'study_plan_id' => $this->study_plan_id,
            'study_plan_target_id' => $this->study_plan_target_id,
            'title' => $this->title,
            'description' => $this->description,
            'task_type' => $this->task_type,
            'blueprint_weight' => $this->blueprint_weight,
            'scheduled_date' => $this->status === 'unscheduled' ? null : ($this->scheduled_date ? $this->scheduled_date->toDateString() : null),
            'start_time' => $this->status === 'unscheduled' ? null : $this->start_time,
            'end_time' => $this->status === 'unscheduled' ? null : $this->end_time,
            'status' => $this->status,
            'sort_order' => $this->sort_order,
            'completed_at' => $this->completed_at ? $this->completed_at->toIso8601String() : null,
            'planned_minutes' => $this->planned_minutes,
            'target' => $this->relationLoaded('target') ? new StudyPlanTargetResource($this->target) : null,
            'created_at' => $this->created_at ? $this->created_at->toIso8601String() : null,
            'updated_at' => $this->updated_at ? $this->updated_at->toIso8601String() : null,
        ];
    }
}
