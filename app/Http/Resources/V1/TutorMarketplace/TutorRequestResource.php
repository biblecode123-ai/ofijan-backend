<?php

namespace App\Http\Resources\V1\TutorMarketplace;

use Illuminate\Http\Resources\Json\JsonResource;

class TutorRequestResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'requester_full_name' => $this->requester_full_name,
            'requester_phone' => $this->requester_phone,
            'requester_email' => $this->requester_email,
            'subject' => $this->subject,
            'grade_level' => $this->grade_level,
            'learning_goal' => $this->learning_goal,
            'learning_goal_other' => $this->learning_goal_other,
            'teaching_mode' => $this->teaching_mode,
            'gps_latitude' => $this->gps_latitude,
            'gps_longitude' => $this->gps_longitude,
            'country' => $this->country,
            'region' => $this->region,
            'city' => $this->city,
            'area' => $this->area,
            'address' => $this->address,
            'preferred_days' => $this->preferred_days,
            'preferred_start_time' => $this->preferred_start_time,
            'preferred_end_time' => $this->preferred_end_time,
            'hours_per_week' => $this->hours_per_week,
            'min_budget_hour' => (float) $this->min_budget_hour,
            'max_budget_hour' => (float) $this->max_budget_hour,
            'additional_notes' => $this->additional_notes,
            'status' => $this->status,
            'admin_notes' => $this->admin_notes,

            'recommendations' => $this->whenLoaded('recommendations', function () {
                return $this->recommendations->map(function ($rec) {
                    return [
                        'id' => $rec->id,
                        'tutor_profile_id' => $rec->tutor_profile_id,
                        'distance_km' => $rec->distance_km,
                        'overall_score' => (float) $rec->overall_score,
                        'subject_match_score' => (float) $rec->subject_match_score,
                        'grade_match_score' => (float) $rec->grade_match_score,
                        'rating_score' => (float) $rec->rating_score,
                        'experience_score' => (float) $rec->experience_score,
                        'hourly_rate_fit_score' => (float) $rec->hourly_rate_fit_score,
                        'hourly_rate' => (float) $rec->hourly_rate,
                        'tutor_rating' => (float) $rec->tutor_rating,
                        'years_experience' => $rec->years_experience,
                        'is_preferred_by_requester' => $rec->is_preferred_by_requester,
                        'is_assigned' => $rec->is_assigned,
                        'tutor' => $rec->whenLoaded('tutorProfile', function () use ($rec) {
                            $tutor = $rec->tutorProfile;
                            return [
                                'id' => $tutor->id,
                                'bio' => $tutor->bio,
                                'teaching_mode' => $tutor->teaching_mode,
                                'hourly_rate' => (float) $tutor->hourly_rate,
                                'average_rating' => (float) $tutor->average_rating,
                                'total_reviews' => $tutor->total_reviews,
                                'years_experience' => $tutor->years_experience,
                                'city' => $tutor->city,
                                'area' => $tutor->area,
                                'user' => $tutor->user ? [
                                    'id' => $tutor->user->id,
                                    'name' => $tutor->user->name,
                                    'avatar' => $tutor->user->avatar,
                                ] : null,
                                'subjects' => $tutor->whenLoaded('subjects', function () use ($tutor) {
                                    return $tutor->subjects->pluck('subject_name');
                                }),
                            ];
                        }),
                    ];
                });
            }),

            'active_assignment' => $this->whenLoaded('activeAssignment', function () {
                return [
                    'id' => $this->activeAssignment->id,
                    'tutor_profile_id' => $this->activeAssignment->tutor_profile_id,
                    'agreed_hourly_rate' => (float) $this->activeAssignment->agreed_hourly_rate,
                    'status' => $this->activeAssignment->status,
                    'start_date' => $this->activeAssignment->start_date,
                    'tutor' => $this->activeAssignment->tutorProfile ? [
                        'name' => $this->activeAssignment->tutorProfile->user->name ?? 'Unknown',
                    ] : null,
                ];
            }),

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
