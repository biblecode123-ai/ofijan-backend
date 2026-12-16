<?php

namespace App\Http\Controllers;

use App\Http\Resources\StudentTestimonialResource;
use App\Models\StudentTestimonial;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudentTestimonialController extends Controller
{
    /**
     * Display a listing of approved testimonials.
     *
     * @param  Request  $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(Request $request): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        $query = StudentTestimonial::with(['student:id,name,avatar'])
            ->approved();

        // Filter by rating if specified
        if ($request->has('rating')) {
            $query->byRating($request->rating);
        }

        // Filter by course/exam if specified
        if ($request->has('course')) {
            $query->byCourse($request->course);
        }

        // Get featured testimonials first if requested
        if ($request->boolean('featured_first', false)) {
            $testimonials = $query->orderBy('is_featured', 'desc')
                ->orderBy('created_at', 'desc')
                ->paginate(StudentTestimonial::perPage($request->get('per_page'), 10));
        } else {
            $testimonials = $query->orderBy('created_at', 'desc')
                ->paginate(StudentTestimonial::perPage($request->get('per_page'), 10));
        }

        return StudentTestimonialResource::collection($testimonials);
    }

    /**
     * Store a newly created testimonial.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return StudentTestimonialResource|\Illuminate\Http\JsonResponse
     */
    public function store(Request $request): StudentTestimonialResource|\Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'testimonial' => 'required|string|min:10|max:1000',
            'rating' => 'required|integer|min:1|max:5',
            'student_name' => 'nullable|string|max:255',
            'student_avatar' => 'nullable|string|max:255',
            'course_or_exam' => 'nullable|string|max:255',
            'is_anonymous' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Only the validated fields are used. A student can never approve or
        // feature their own review; it waits for an admin.
        $testimonial = StudentTestimonial::createFromSubmission($request->user(), $validator->validated());

        return new StudentTestimonialResource($testimonial);
    }

    /**
     * Display the specified testimonial.
     *
     * @param  int  $id
     * @return StudentTestimonialResource|\Illuminate\Http\JsonResponse
     */
    public function show($id): StudentTestimonialResource|\Illuminate\Http\JsonResponse
    {
        $testimonial = StudentTestimonial::with(['student:id,name,avatar'])
            ->findOrFail($id);

        if (!$testimonial->is_approved) {
            return response()->json(['message' => 'Testimonial not found'], 404);
        }

        return new StudentTestimonialResource($testimonial);
    }

    /**
     * Update the specified testimonial (admin only).
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return StudentTestimonialResource|\Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id): StudentTestimonialResource|\Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'testimonial' => 'sometimes|string|min:10|max:1000',
            'rating' => 'sometimes|integer|min:1|max:5',
            'student_name' => 'nullable|string|max:255',
            'student_avatar' => 'nullable|string|max:255',
            'course_or_exam' => 'nullable|string|max:255',
            'is_approved' => 'boolean',
            'is_featured' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $testimonial = StudentTestimonial::findOrFail($id);
        $testimonial->update($validator->validated());

        return new StudentTestimonialResource($testimonial);
    }

    /**
     * Remove the specified testimonial (admin only).
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id): \Illuminate\Http\JsonResponse
    {
        $testimonial = StudentTestimonial::findOrFail($id);
        $testimonial->delete();

        return response()->json(['message' => 'Testimonial deleted successfully']);
    }

    /**
     * Get pending testimonials (admin only).
     *
     * @param  Request  $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function pending(Request $request): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        $testimonials = StudentTestimonial::with(['student:id,name,avatar'])
            ->pending()
            ->orderBy('created_at', 'desc')
            ->paginate(StudentTestimonial::perPage($request->get('per_page'), 20));

        return StudentTestimonialResource::collection($testimonials);
    }

    /**
     * Approve a testimonial (admin only).
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function approve($id): \Illuminate\Http\JsonResponse
    {
        $testimonial = StudentTestimonial::findOrFail($id);
        $testimonial->approve();

        return response()->json(['message' => 'Testimonial approved successfully']);
    }

    /**
     * Feature a testimonial (admin only).
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function feature($id): \Illuminate\Http\JsonResponse
    {
        $testimonial = StudentTestimonial::findOrFail($id);
        $testimonial->feature();

        return response()->json(['message' => 'Testimonial featured successfully']);
    }

    /**
     * Unfeature a testimonial (admin only).
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function unfeature($id): \Illuminate\Http\JsonResponse
    {
        $testimonial = StudentTestimonial::findOrFail($id);
        $testimonial->unfeature();

        return response()->json(['message' => 'Testimonial unfeatured successfully']);
    }

    /**
     * Get featured testimonials.
     *
     * @param  Request  $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function featured(Request $request): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        $testimonials = StudentTestimonial::with(['student:id,name,avatar'])
            ->approved()
            ->featured()
            ->orderBy('created_at', 'desc')
            ->paginate(StudentTestimonial::perPage($request->get('per_page'), 10));

        return StudentTestimonialResource::collection($testimonials);
    }

    /**
     * Get testimonials statistics (admin only).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function statistics(): \Illuminate\Http\JsonResponse
    {
        $total = StudentTestimonial::count();
        $approved = StudentTestimonial::approved()->count();
        $pending = StudentTestimonial::pending()->count();
        $featured = StudentTestimonial::featured()->count();

        $ratingStats = StudentTestimonial::approved()
            ->selectRaw('rating, COUNT(*) as count')
            ->groupBy('rating')
            ->orderBy('rating', 'desc')
            ->paginate(10);

        $averageRating = StudentTestimonial::approved()->avg('rating');

        return response()->json([
            'total_testimonials' => $total,
            'approved_testimonials' => $approved,
            'pending_testimonials' => $pending,
            'featured_testimonials' => $featured,
            'average_rating' => round($averageRating, 2),
            'rating_distribution' => $ratingStats,
        ]);
    }
}
