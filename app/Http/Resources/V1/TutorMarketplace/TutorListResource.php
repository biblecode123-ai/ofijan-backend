<?php

namespace App\Http\Resources\V1\TutorMarketplace;

use Illuminate\Http\Resources\Json\JsonResource;

class TutorListResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'bio' => $this->bio,
            'status' => $this->status,
            'teaching_mode' => $this->teaching_mode,
            'hourly_rate' => (float) $this->hourly_rate,
            'currency' => $this->currency,
            'average_rating' => (float) $this->average_rating,
            'total_reviews' => $this->total_reviews,
            'total_sessions' => $this->total_sessions,
            'years_experience' => $this->years_experience,
            'university' => $this->university,
            'education_level' => $this->education_level,
            'field_of_study' => $this->field_of_study,
            'gps_latitude' => $this->gps_latitude,
            'gps_longitude' => $this->gps_longitude,
            // Set by the marketplace controller when the student passes lat/lng.
            'distance_km' => $this->distance_km ?? null,
            'travel_radius_km' => $this->travel_radius_km,
            'country' => $this->country,
            'region' => $this->region,
            'city' => $this->city,
            'area' => $this->area,
            'date_of_birth' => $this->date_of_birth,
            'gender' => $this->gender,

            'user' => $this->whenLoaded('user', function () {
                return [
                    'id' => $this->user->id,
                    'name' => $this->user->name,
                    'avatar' => $this->user->avatar,
                ];
            }),

            'subjects' => $this->whenLoaded('subjects', function () {
                return $this->subjects->map(function ($subject) {
                    return [
                        'id' => $subject->id,
                        'subject_name' => $subject->subject_name,
                        'grade_levels' => $subject->grade_levels,
                        'region' => $subject->region,
                    ];
                });
            }),

            'availability' => $this->whenLoaded('availability', function () {
                return $this->availability->map(function ($slot) {
                    return [
                        'day' => $slot->day,
                        'start_time' => $slot->start_time,
                        'end_time' => $slot->end_time,
                    ];
                });
            }),

            'created_at' => $this->created_at,
        ];
    }
}
