<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class UniversityProgramResource extends JsonResource
{
    // No type hints / return type — parent JsonResource::toArray($request) has
    // neither; adding them is a PHP 8 fatal "must be compatible with" error.
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'university_id' => $this->university_id,
            'campus_id' => $this->campus_id,
            'campus' => $this->relationLoaded('campus') ? $this->campus?->campus_name : null,
            'name' => $this->name,
            'college' => $this->college,
            'degree_level' => $this->degree_level,
            'study_modes' => $this->study_modes ?? [],
            'duration_years' => $this->duration_years,
            'description' => $this->description,
            'admission_requirements' => $this->admission_requirements,
            'is_active' => (bool) $this->is_active,
            'sort_order' => $this->sort_order,
        ];
    }
}
