<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\StudentTestimonial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * Admin > Student Testimonials (ofijan-cms).
 *
 * Moderates the reviews students submit on ofijan.com. This is separate from
 * exam feedback (question and exam reports), which has its own page.
 *
 * Status:   pending  = not approved, not rejected
 *           approved = may appear publicly
 *           rejected = not approved, rejected_at set
 * Featured: approved reviews an admin picked for the homepage, at most
 *           StudentTestimonial::HOMEPAGE_LIMIT, Exit Exam or GAT only.
 */
class StudentTestimonialAdminController extends BaseController
{
    public function index(Request $request): JsonResponse
    {
        $validator = Validator::make($request->query(), [
            'status' => 'nullable|in:pending,approved,rejected,all',
            'featured' => 'nullable|in:0,1,true,false',
            'search' => 'nullable|string|max:100',
            'page' => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:1',
        ]);
        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $query = StudentTestimonial::query()
            ->with(['student:id,name,avatar,department_id', 'student.department:id,name']);

        switch ($request->query('status')) {
            case 'pending':
                $query->pending();
                break;
            case 'approved':
                $query->approved();
                break;
            case 'rejected':
                $query->rejected();
                break;
        }

        if ($request->filled('featured')) {
            $query->where('is_featured', filter_var($request->query('featured'), FILTER_VALIDATE_BOOLEAN));
        }

        if ($request->filled('search')) {
            $term = '%' . str_replace(['%', '_'], ['\\%', '\\_'], trim((string) $request->query('search'))) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('testimonial', 'like', $term)
                    ->orWhere('student_name', 'like', $term)
                    ->orWhere('course_or_exam', 'like', $term)
                    ->orWhereHas('student', fn ($s) => $s->where('name', 'like', $term));
            });
        }

        $page = $query->orderByDesc('created_at')->orderByDesc('id')
            ->paginate(StudentTestimonial::perPage($request->query('per_page'), 20));

        return response()->json([
            'success' => true,
            'data' => collect($page->items())->map(fn ($t) => $this->present($t))->values(),
            'meta' => [
                'current_page' => $page->currentPage(),
                'last_page' => $page->lastPage(),
                'per_page' => $page->perPage(),
                'total' => $page->total(),
            ],
        ]);
    }

    public function stats(): JsonResponse
    {
        return $this->successResponse([
            'total' => StudentTestimonial::count(),
            'pending' => StudentTestimonial::pending()->count(),
            'approved' => StudentTestimonial::approved()->count(),
            'rejected' => StudentTestimonial::rejected()->count(),
            'featured' => StudentTestimonial::approved()->where('is_featured', true)->count(),
            'featured_limit' => StudentTestimonial::HOMEPAGE_LIMIT,
            'on_homepage' => StudentTestimonial::homepageSelection()->pluck('id')->values(),
        ]);
    }

    public function show($id): JsonResponse
    {
        $t = StudentTestimonial::with(['student:id,name,avatar,department_id', 'student.department:id,name'])->findOrFail($id);

        return $this->successResponse($this->present($t));
    }

    public function approve(Request $request, $id): JsonResponse
    {
        return $this->transition($request, $id, function (StudentTestimonial $t) {
            $this->fill($t, ['is_approved' => true, 'rejected_at' => null]);
        });
    }

    public function reject(Request $request, $id): JsonResponse
    {
        return $this->transition($request, $id, function (StudentTestimonial $t) {
            // A rejected review can't stay featured or public.
            $this->fill($t, ['is_approved' => false, 'is_featured' => false, 'rejected_at' => now()]);
        });
    }

    public function feature(Request $request, $id): JsonResponse
    {
        return $this->transition($request, $id, function (StudentTestimonial $t) {
            if ($t->is_featured) {
                return null; // already featured: nothing to do
            }
            if (! $t->is_approved) {
                return 'Approve this review before featuring it.';
            }
            if (! $t->isAboutExitExamOrGat()) {
                return 'Only Exit Exam and GAT reviews can be featured on the homepage.';
            }
            $featured = StudentTestimonial::approved()->where('is_featured', true)->lockForUpdate()->count();
            if ($featured >= StudentTestimonial::HOMEPAGE_LIMIT) {
                return 'The homepage already has ' . StudentTestimonial::HOMEPAGE_LIMIT . ' featured reviews. Unfeature one first.';
            }
            $this->fill($t, ['is_featured' => true]);
        });
    }

    public function unfeature(Request $request, $id): JsonResponse
    {
        return $this->transition($request, $id, function (StudentTestimonial $t) {
            $this->fill($t, ['is_featured' => false]);
        });
    }

    /**
     * Edit the wording, name, exam or rating. The student's original words are
     * kept the first time the text changes, with who edited it and when.
     */
    public function update(Request $request, $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'testimonial' => 'sometimes|string|min:10|max:1000',
            'student_name' => 'sometimes|nullable|string|max:255',
            'course_or_exam' => 'sometimes|nullable|string|max:255',
            'rating' => 'sometimes|integer|min:1|max:5',
        ]);
        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }
        $data = $validator->validated();
        if ($data === []) {
            return $this->validationErrorResponse(['testimonial' => ['Nothing to change.']]);
        }

        return DB::transaction(function () use ($request, $id, $data) {
            $t = StudentTestimonial::lockForUpdate()->findOrFail($id);

            $textChanged = array_key_exists('testimonial', $data) && trim($data['testimonial']) !== $t->testimonial;
            if ($textChanged && StudentTestimonial::hasModerationColumns() && $t->original_testimonial === null) {
                $t->original_testimonial = $t->testimonial;
            }
            $t->forceFill($data);
            if (StudentTestimonial::hasModerationColumns()) {
                $t->edited_by = $request->user()->id;
                $t->edited_at = now();
            }
            // A featured review that is no longer about the Exit Exam or GAT
            // comes off the homepage.
            if ($t->is_featured && ! $t->isAboutExitExamOrGat()) {
                $t->is_featured = false;
            }
            $t->save();

            return $this->successResponse($this->present($t->fresh(['student.department'])), 'Review updated');
        });
    }

    public function destroy($id): JsonResponse
    {
        $t = StudentTestimonial::findOrFail($id);
        $t->delete(); // soft delete: the row is kept and can be restored

        return $this->successResponse(null, 'Review deleted');
    }

    /** Run a status change inside a transaction with the row locked. */
    private function transition(Request $request, $id, callable $change): JsonResponse
    {
        return DB::transaction(function () use ($request, $id, $change) {
            $t = StudentTestimonial::lockForUpdate()->findOrFail($id);
            $error = $change($t);
            if (is_string($error)) {
                return $this->errorResponse($error, 422);
            }
            if (StudentTestimonial::hasModerationColumns()) {
                $t->reviewed_by = $request->user()->id;
                $t->reviewed_at = now();
            }
            $t->save();

            return $this->successResponse($this->present($t->fresh(['student.department'])));
        });
    }

    /** Set attributes, skipping moderation columns the database doesn't have yet. */
    private function fill(StudentTestimonial $t, array $values): void
    {
        if (! StudentTestimonial::hasModerationColumns()) {
            unset($values['rejected_at']);
        }
        $t->forceFill($values);
    }

    private function present(StudentTestimonial $t): array
    {
        $student = $t->relationLoaded('student') ? $t->student : null;
        $hasMod = StudentTestimonial::hasModerationColumns();

        return [
            'id' => $t->id,
            'testimonial' => $t->testimonial,
            'original_testimonial' => $hasMod ? $t->original_testimonial : null,
            'rating' => $t->rating,
            'student_name' => $t->student_name ?: ($student->name ?? null),
            'student_avatar' => $t->student_avatar ?: ($student->avatar ?? null),
            'course_or_exam' => $t->course_or_exam,
            'department' => $student && $student->relationLoaded('department') && $student->department
                ? $student->department->name : null,
            'status' => $t->moderation_status,
            'is_approved' => (bool) $t->is_approved,
            'is_featured' => (bool) $t->is_featured,
            'can_be_featured' => (bool) $t->is_approved && $t->isAboutExitExamOrGat(),
            'account' => $student ? ['id' => $student->id, 'name' => $student->name] : null,
            'created_at' => optional($t->created_at)->toIso8601String(),
            'reviewed_at' => $hasMod ? optional($t->reviewed_at)->toIso8601String() : null,
            'edited_at' => $hasMod ? optional($t->edited_at)->toIso8601String() : null,
        ];
    }
}
