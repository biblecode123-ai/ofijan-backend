<?php

namespace App\Http\Resources\V1\TutorMarketplace;

use App\Http\Resources\UserResource;
use Illuminate\Http\Resources\Json\JsonResource;

class TutorApplicationResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'full_name' => $this->full_name,
            'phone' => $this->phone,
            'email' => $this->email,
            'gender' => $this->gender,
            'date_of_birth' => $this->date_of_birth,
            'university' => $this->university,
            'education_level' => $this->education_level,
            'field_of_study' => $this->field_of_study,
            'graduation_year' => $this->graduation_year,
            'subjects' => $this->subjects,
            'grade_levels' => $this->grade_levels,
            'teaching_mode' => $this->teaching_mode,
            'gps_latitude' => $this->gps_latitude,
            'gps_longitude' => $this->gps_longitude,
            'country' => $this->country,
            'region' => $this->region,
            'city' => $this->city,
            'area' => $this->area,
            'travel_radius_km' => $this->travel_radius_km,
            'availability' => $this->availability,
            'hourly_rate' => (float) $this->hourly_rate,
            'currency' => $this->currency,
            'min_session_duration_minutes' => $this->min_session_duration_minutes,
            'admin_notes' => $this->admin_notes,

            'user' => $this->whenLoaded('user', function () {
                return new UserResource($this->user);
            }),

            'reviewer' => $this->whenLoaded('reviewer', function () {
                return [
                    'id' => $this->reviewer->id,
                    'name' => $this->reviewer->name,
                ];
            }),

            'tutor_profile' => $this->whenLoaded('tutorProfile', function () {
                return [
                    'id' => $this->tutorProfile->id,
                    'status' => $this->tutorProfile->status,
                ];
            }),

            'reviewed_at' => $this->reviewed_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
