<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\QuestionFeedback;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * Admin > Exam feedback (ofijan-cms).
 *
 * The question reports students send from an exam or practice screen
 * ("wrong answer", "unclear", "typo", ...), stored in question_feedback by
 * POST /student/questions/feedback. Reviews of the site itself are a separate
 * thing (Admin > Student Testimonials).
 *
 * Status: pending until an admin marks the report resolved. Needs the
 * 2026_12_16_000002 migration; before it, every report reads as pending.
 *
 * Exam: taken from the report's exam attempt. Reports sent from the study or
 * practice screens carry no attempt, so for those the exam is the one the
 * question belongs to (exam.via = "question").
 */
class QuestionFeedbackAdminController extends BaseController
{
    public function index(Request $request): JsonResponse
    {
        $validator = Validator::make($request->query(), [
            'status' => 'nullable|in:pending,resolved,all',
            'type' => 'nullable|in:' . implode(',', QuestionFeedback::TYPES),
            'question_id' => 'nullable|integer|min:1',
            'search' => 'nullable|string|max:100',
            'page' => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:1',
        ]);
        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $query = QuestionFeedback::query()->with([
            'user:id,name,email',
            'question:id,question_text',
            'examAttempt:id,exam_id',
            'examAttempt.exam:id,exam_title',
        ]);

        $status = $request->query('status');
        if ($status === 'pending' || $status === 'resolved') {
            if (QuestionFeedback::hasReviewColumns()) {
                $query->where('status', $status);
            } elseif ($status === 'resolved') {
                // Nothing can be resolved before the migration has run.
                $query->whereRaw('1 = 0');
            }
        }

        if ($request->filled('type')) {
            $query->where('feedback_type', $request->query('type'));
        }

        if ($request->filled('question_id')) {
            $query->where('question_id', (int) $request->query('question_id'));
        }

        if ($request->filled('search')) {
            $term = '%' . str_replace(['%', '_'], ['\\%', '\\_'], trim((string) $request->query('search'))) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('comment', 'like', $term)
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $term))
                    ->orWhereHas('question', fn ($qq) => $qq->where('question_text', 'like', $term));
            });
        }

        $perPage = min(max((int) ($request->query('per_page') ?: 20), 1), 100);
        $page = $query->orderByDesc('created_at')->orderByDesc('id')->paginate($perPage);
        $items = collect($page->items());
        $questionExams = $this->questionExams($items);

        return response()->json([
            'success' => true,
            'data' => $items->map(fn ($f) => $this->present($f, $questionExams))->values(),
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
        $hasReview = QuestionFeedback::hasReviewColumns();
        $total = QuestionFeedback::count();
        $resolved = $hasReview ? QuestionFeedback::where('status', 'resolved')->count() : 0;

        $byType = QuestionFeedback::query()
            ->selectRaw('feedback_type, COUNT(*) as aggregate')
            ->groupBy('feedback_type')
            ->pluck('aggregate', 'feedback_type');

        return $this->successResponse([
            'total' => $total,
            'pending' => $total - $resolved,
            'resolved' => $resolved,
            'by_type' => collect(QuestionFeedback::TYPES)
                ->mapWithKeys(fn ($type) => [$type => (int) ($byType[$type] ?? 0)]),
            'can_resolve' => $hasReview,
        ]);
    }

    /** Mark a report resolved or pending again, with an optional note. */
    public function update(Request $request, $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:' . implode(',', QuestionFeedback::STATUSES),
            'admin_notes' => 'nullable|string|max:2000',
        ]);
        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        if (! QuestionFeedback::hasReviewColumns()) {
            return $this->errorResponse(
                'Exam feedback can\'t be marked resolved until the latest backend migration has run.',
                409
            );
        }

        $feedback = QuestionFeedback::findOrFail($id);
        $resolved = $request->input('status') === 'resolved';
        $feedback->forceFill([
            'status' => $request->input('status'),
            'resolved_at' => $resolved ? now() : null,
            'resolved_by' => $resolved ? $request->user()->id : null,
        ]);
        if ($request->has('admin_notes')) {
            $feedback->admin_notes = $request->input('admin_notes');
        }
        $feedback->save();

        $feedback = $feedback->fresh(['user', 'question', 'examAttempt.exam']);

        return $this->successResponse(
            $this->present($feedback, $this->questionExams(collect([$feedback]))),
            $resolved ? 'Marked as resolved' : 'Marked as pending'
        );
    }

    public function destroy($id): JsonResponse
    {
        QuestionFeedback::findOrFail($id)->delete();

        return $this->successResponse(null, 'Feedback deleted');
    }

    /**
     * For reports with no exam attempt (study / practice screens): the first
     * exam each question belongs to, keyed by question id. One query per page.
     */
    private function questionExams(Collection $items): Collection
    {
        $questionIds = $items
            ->filter(fn (QuestionFeedback $f) => ! optional($f->examAttempt)->exam)
            ->pluck('question_id')
            ->filter()
            ->unique()
            ->values();

        if ($questionIds->isEmpty()) {
            return collect();
        }

        return DB::table('exam_questions')
            ->join('exams', 'exams.id', '=', 'exam_questions.exam_id')
            ->whereIn('exam_questions.question_id', $questionIds)
            ->whereNull('exams.deleted_at')
            ->orderBy('exam_questions.id')
            ->get(['exam_questions.question_id', 'exams.id', 'exams.exam_title'])
            ->groupBy('question_id')
            ->map(fn ($rows) => $rows->first());
    }

    private function present(QuestionFeedback $f, ?Collection $questionExams = null): array
    {
        $hasReview = QuestionFeedback::hasReviewColumns();
        $user = $f->relationLoaded('user') ? $f->user : null;
        $question = $f->relationLoaded('question') ? $f->question : null;
        $attempt = $f->relationLoaded('examAttempt') ? $f->examAttempt : null;
        $exam = $attempt && $attempt->relationLoaded('exam') ? $attempt->exam : null;

        return [
            'id' => $f->id,
            'feedback_type' => $f->feedback_type,
            'comment' => $f->comment,
            'status' => $hasReview ? ($f->status ?: 'pending') : 'pending',
            'admin_notes' => $hasReview ? $f->admin_notes : null,
            'resolved_at' => $hasReview ? optional($f->resolved_at)->toIso8601String() : null,
            'question' => $question ? ['id' => $question->id, 'text' => $question->question_text] : ['id' => $f->question_id, 'text' => null],
            'exam' => $this->examFor($f, $exam, $questionExams),
            'exam_attempt_id' => $f->exam_attempt_id,
            'user' => $user ? ['id' => $user->id, 'name' => $user->name, 'email' => $user->email] : null,
            'created_at' => optional($f->created_at)->toIso8601String(),
        ];
    }

    private function examFor(QuestionFeedback $f, $attemptExam, ?Collection $questionExams): ?array
    {
        if ($attemptExam) {
            return ['id' => $attemptExam->id, 'title' => $attemptExam->exam_title, 'via' => 'attempt'];
        }

        $row = $questionExams ? $questionExams->get($f->question_id) : null;

        return $row ? ['id' => (int) $row->id, 'title' => $row->exam_title, 'via' => 'question'] : null;
    }
}
