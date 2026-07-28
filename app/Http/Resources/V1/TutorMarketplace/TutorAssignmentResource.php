<?php

namespace App\Http\Resources\V1\TutorMarketplace;

use App\Http\Resources\UserResource;
use Illuminate\Http\Resources\Json\JsonResource;

class TutorAssignmentResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'tutor_request_id' => $this->tutor_request_id,
            'tutor_profile_id' => $this->tutor_profile_id,
            'agreed_hourly_rate' => (float) $this->agreed_hourly_rate,
            'estimated_hours' => (float) $this->estimated_hours,
            'start_date' => $this->start_date,
            'status' => $this->status,
            'notes' => $this->notes,

            'request' => $this->whenLoaded('request', function () {
                return [
                    'id' => $this->request->id,
                    'requester_full_name' => $this->request->requester_full_name,
                    'requester_phone' => $this->request->requester_phone,
                    'subject' => $this->request->subject,
                    'grade_level' => $this->request->grade_level,
                    'teaching_mode' => $this->request->teaching_mode,
                    'city' => $this->request->city,
                    'area' => $this->request->area,
                    'status' => $this->request->status,
                ];
            }),

            'tutor' => $this->whenLoaded('tutorProfile', function () {
                $tutor = $this->tutorProfile;
                return [
                    'id' => $tutor->id,
                    'bio' => $tutor->bio,
                    'hourly_rate' => (float) $tutor->hourly_rate,
                    'average_rating' => (float) $tutor->average_rating,
                    'total_reviews' => $tutor->total_reviews,
                    'years_experience' => $tutor->years_experience,
                    'teaching_mode' => $tutor->teaching_mode,
                    'city' => $tutor->city,
                    'area' => $tutor->area,
                    'user' => $tutor->user ? [
                        'id' => $tutor->user->id,
                        'name' => $tutor->user->name,
                        'email' => $tutor->user->email,
                        'phone' => $tutor->user->phone_number,
                        'avatar' => $tutor->user->avatar,
                    ] : null,
                    'subjects' => $tutor->whenLoaded('subjects', function () use ($tutor) {
                        return $tutor->subjects->pluck('subject_name');
                    }),
                ];
            }),

            'assigned_by' => $this->whenLoaded('assigner', function () {
                return [
                    'id' => $this->assigner->id,
                    'name' => $this->assigner->name,
                ];
            }),

            'sessions' => $this->whenLoaded('sessions', function () {
                return $this->sessions->map(function ($session) {
                    return [
                        'id' => $session->id,
                        'scheduled_at' => $session->scheduled_at,
                        'started_at' => $session->started_at,
                        'ended_at' => $session->ended_at,
                        'duration_minutes' => $session->duration_minutes,
                        'mode' => $session->mode,
                        'status' => $session->status,
                    ];
                });
            }),

            'payments' => $this->whenLoaded('payments', function () {
                return $this->payments->map(function ($payment) {
                    return [
                        'id' => $payment->id,
                        'amount' => (float) $payment->amount,
                        'currency' => $payment->currency,
                        'status' => $payment->status,
                        'paid_at' => $payment->paid_at,
                    ];
                });
            }),

            'reassigned_from' => $this->whenLoaded('reassignedFrom', function () {
                return [
                    'id' => $this->reassignedFrom->id,
                    'tutor_profile_id' => $this->reassignedFrom->tutor_profile_id,
                    'status' => $this->reassignedFrom->status,
                ];
            }),

            'cancelled_at' => $this->cancelled_at,
            'cancellation_reason' => $this->cancellation_reason,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
