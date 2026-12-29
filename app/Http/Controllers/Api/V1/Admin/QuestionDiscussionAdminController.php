<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\QuestionDiscussion;
use App\Models\QuestionDiscussionReport;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class QuestionDiscussionAdminController extends BaseController
{
    public function index(Request $request): JsonResponse
    {
        $validator = Validator::make($request->query(), [
            'status' => 'nullable|in:published,hidden,deleted,all',
            'question_id' => 'nullable|integer|min:1',
            'department_id' => 'nullable|integer|min:1',
            'search' => 'nullable|string|max:120',
            'page' => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:1|max:100',
        ]);
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $query = QuestionDiscussion::withTrashed()
            ->with(['user:id,name,email,avatar', 'question:id,question_text,course_id,chapter_id,topic_id'])
            ->withCount(['votes', 'replies', 'reports']);

        $status = $request->query('status', 'all');
        if ($status === 'published' || $status === 'hidden') {
            $query->where('status', $status)->whereNull('deleted_at');
        } elseif ($status === 'deleted') {
            $query->whereNotNull('deleted_at');
        }

        if ($request->filled('question_id')) {
            $query->where('question_id', (int) $request->query('question_id'));
        }
        if ($request->filled('department_id')) {
            $departmentId = (int) $request->query('department_id');
            $query->whereHas('question.exams', fn ($exam) => $exam->where('department_id', $departmentId));
        }
        if ($request->filled('search')) {
            $term = '%' . str_replace(['%', '_'], ['\\%', '\\_'], trim((string) $request->query('search'))) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('body', 'like', $term)
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $term)->orWhere('email', 'like', $term))
                    ->orWhereHas('question', fn ($question) => $question->where('question_text', 'like', $term));
            });
        }

        $page = $query->orderByDesc('is_pinned')->orderByDesc('created_at')->orderByDesc('id')
            ->paginate(min((int) $request->query('per_page', 25), 100));

        return response()->json([
            'success' => true,
            'data' => collect($page->items())->map(fn ($discussion) => $this->present($discussion))->values(),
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
        return response()->json([
            'success' => true,
            'data' => [
                'total' => QuestionDiscussion::withTrashed()->count(),
                'published' => QuestionDiscussion::query()->where('status', 'published')->count(),
                'hidden' => QuestionDiscussion::query()->where('status', 'hidden')->count(),
                'deleted' => QuestionDiscussion::onlyTrashed()->count(),
                'replies' => QuestionDiscussion::query()->whereNotNull('parent_id')->count(),
                'official_answers' => QuestionDiscussion::query()->where('is_official_answer', true)->count(),
                'pending_reports' => QuestionDiscussionReport::query()->where('status', 'pending')->count(),
            ],
        ]);
    }

    public function showReports(int $discussionId): JsonResponse
    {
        $discussion = QuestionDiscussion::withTrashed()->findOrFail($discussionId);
        $reports = $discussion->reports()
            ->with(['reporter:id,name,email', 'reviewer:id,name'])
            ->orderByDesc('created_at')
            ->paginate(25);

        return response()->json([
            'success' => true,
            'data' => $reports->items(),
            'meta' => [
                'current_page' => $reports->currentPage(),
                'last_page' => $reports->lastPage(),
                'per_page' => $reports->perPage(),
                'total' => $reports->total(),
            ],
        ]);
    }

    public function update(Request $request, int $discussionId): JsonResponse
    {
        $discussion = QuestionDiscussion::withTrashed()->findOrFail($discussionId);
        $validator = Validator::make($request->all(), [
            'status' => 'nullable|in:published,hidden',
            'is_pinned' => 'nullable|boolean',
            'is_official_answer' => 'nullable|boolean',
            'restore' => 'nullable|boolean',
        ]);
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }
        if ($discussion->trashed() && ! $request->boolean('restore') && ($request->has('is_pinned') || $request->boolean('is_official_answer'))) {
            return response()->json(['success' => false, 'message' => 'Restore this discussion before pinning or marking it official.'], 422);
        }
        if (! $request->hasAny(['status', 'is_pinned', 'is_official_answer', 'restore'])) {
            return response()->json(['success' => false, 'message' => 'No moderation changes were supplied.'], 422);
        }
        if ($request->boolean('is_official_answer') && $request->input('status') === 'hidden') {
            return response()->json(['success' => false, 'message' => 'A hidden discussion cannot be an official answer.'], 422);
        }

        DB::transaction(function () use ($request, $discussion) {
            if ($request->boolean('restore')) {
                $discussion->restore();
            }
            if ($request->input('status') === 'hidden') {
                $discussion->is_official_answer = false;
            }
            if ($request->has('status')) {
                $discussion->status = $request->input('status');
            }
            if ($request->has('is_pinned')) {
                $discussion->is_pinned = $request->boolean('is_pinned');
            }
            if ($request->has('is_official_answer')) {
                $discussion->is_official_answer = $request->boolean('is_official_answer');
            }
            if ($discussion->is_official_answer) {
                QuestionDiscussion::query()
                    ->where('question_id', $discussion->question_id)
                    ->where('id', '<>', $discussion->id)
                    ->update(['is_official_answer' => false]);
                $discussion->status = 'published';
            }
            $discussion->save();
        });

        $discussion->refresh()->load(['user:id,name,email,avatar', 'question:id,question_text'])->loadCount(['votes', 'replies', 'reports']);

        return response()->json(['success' => true, 'data' => $this->present($discussion)]);
    }

    public function updateReport(Request $request, int $reportId): JsonResponse
    {
        $report = QuestionDiscussionReport::findOrFail($reportId);
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,reviewed,dismissed',
            'admin_notes' => 'nullable|string|max:2000',
        ]);
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $status = $request->input('status');
        $report->forceFill([
            'status' => $status,
            'reviewed_by' => $status === 'pending' ? null : $request->user()->id,
            'reviewed_at' => $status === 'pending' ? null : now(),
            'admin_notes' => $request->input('admin_notes', $report->admin_notes),
        ])->save();

        $report->load(['reporter:id,name,email', 'reviewer:id,name']);

        return response()->json(['success' => true, 'data' => $report]);
    }

    private function present(QuestionDiscussion $discussion): array
    {
        $author = $discussion->relationLoaded('user') ? $discussion->user : null;
        $question = $discussion->relationLoaded('question') ? $discussion->question : null;

        return [
            'id' => (int) $discussion->id,
            'question_id' => (int) $discussion->question_id,
            'parent_id' => $discussion->parent_id ? (int) $discussion->parent_id : null,
            'body' => $discussion->trashed() ? null : $discussion->body,
            'is_deleted' => $discussion->trashed(),
            'category' => $discussion->category,
            'status' => $discussion->status,
            'is_pinned' => (bool) $discussion->is_pinned,
            'is_official_answer' => (bool) $discussion->is_official_answer,
            'helpful_count' => (int) ($discussion->votes_count ?? 0),
            'replies_count' => (int) ($discussion->replies_count ?? 0),
            'reports_count' => (int) ($discussion->reports_count ?? 0),
            'author' => $author ? ['id' => (int) $author->id, 'name' => $author->name, 'email' => $author->email, 'avatar' => $author->avatar] : null,
            'question' => $question ? ['id' => (int) $question->id, 'text' => $question->question_text] : ['id' => (int) $discussion->question_id, 'text' => null],
            'created_at' => optional($discussion->created_at)->toIso8601String(),
            'updated_at' => optional($discussion->updated_at)->toIso8601String(),
            'deleted_at' => optional($discussion->deleted_at)->toIso8601String(),
        ];
    }
}
