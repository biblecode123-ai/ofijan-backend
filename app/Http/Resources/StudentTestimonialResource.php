<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\StudentTestimonial
 */
class StudentTestimonialResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        // student_id and the linked account are only for staff; the public
        // lists show the name the student chose and nothing that identifies
        // their account.
        $viewer = $request ? $request->user() : null;
        $isAdmin = $viewer && method_exists($viewer, 'hasRole') && $viewer->hasRole('admin');

        return [
            'id' => $this->id,
            'student_id' => $this->when($isAdmin, $this->student_id),
            'testimonial' => $this->testimonial,
            'rating' => $this->rating,
            'formatted_rating' => $this->formatted_rating,
            'is_approved' => $this->is_approved,
            'is_featured' => $this->is_featured,
            'student_name' => $this->display_name,
            'student_avatar' => $this->display_avatar,
            'course_or_exam' => $this->course_or_exam,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'student' => $this->when(
                $isAdmin && $this->resource->relationLoaded('student') && $this->student,
                function () {
                    return [
                        'id' => $this->student->id,
                        'name' => $this->student->name,
                        'avatar' => $this->student->avatar,
                    ];
                }
            ),
        ];
    }
}
