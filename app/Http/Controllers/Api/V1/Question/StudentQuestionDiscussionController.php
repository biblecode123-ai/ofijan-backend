<?php

namespace App\Http\Controllers\Api\V1\Question;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\Question;
use App\Models\QuestionDiscussion;
use App\Models\QuestionDiscussionReport;
use App\Models\QuestionDiscussionVote;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class StudentQuestionDiscussionController extends BaseController
{
    private const CATEGORIES = ['discussion', 'question', 'explanation', 'alternative_solution', 'clarification'];
    private const REPORT_REASONS = ['spam', 'abuse', 'misinformation', 'other'];

    public function index(Request $request, int $questionId): JsonResponse
    {
        Question::query()->findOrFail($questionId);

        if ($locked = $this->testModeLock($request, $questionId)) {
            return $locked;
        }

        $validator = Validator::make($request->query(), [
            'sort' => 'nullable|in:helpful,newest,popular',
            'per_page' => 'nullable|integer|min:1|max:50',
        ]);
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $sort = $request->query('sort', 'helpful');
        $query = QuestionDiscussion::withTrashed()
            ->with('user:id,name,avatar')
            ->withCount(['votes', 'replies' => fn ($query) => $query->where('status', 'published')])
            ->where('question_id', $questionId)
            ->whereNull('parent_id')
            ->where('status', 'published')
            ->orderByDesc('is_pinned')
            ->orderByDesc('is_official_answer');

        if ($sort === 'newest') {
            $query->orderByDesc('created_at')->orderByDesc('id');
        } else {
            // "helpful" and "popular" both prioritize community votes. Helpful
            // also keeps official answers and moderator pins above ordinary posts.
            $query->orderByDesc('votes_count')->orderByDesc('created_at')->orderByDesc('id');
        }

        $page = $query->paginate(min((int) $request->query('per_page', 15), 50));
        $likedIds = QuestionDiscussionVote::query()
            ->where('user_id', $request->user()->id)
            ->whereIn('discussion_id', collect($page->items())->pluck('id'))
            ->pluck('discussion_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        return response()->json([
            'success' => true,
            'data' => collect($page->items())->map(fn ($discussion) => $this->present($discussion, in_array((int) $discussion->id, $likedIds, true)))->values(),
            'meta' => [
                'current_page' => $page->currentPage(),
                'last_page' => $page->lastPage(),
                'per_page' => $page->perPage(),
                'total' => $page->total(),
                'total_comments' => QuestionDiscussion::query()
                    ->where('question_id', $questionId)
                    ->where('status', 'published')
                    ->count(),
                'sort' => $sort,
            ],
        ]);
    }

    public function examIndex(Request $request, int $examId): JsonResponse
    {
        $exam = Exam::query()->findOrFail($examId);
        if ($locked = $this->examTestModeLock($request, $examId)) return $locked;
        $validator = Validator::make($request->query(), ['sort' => 'nullable|in:helpful,newest,popular', 'per_page' => 'nullable|integer|min:1|max:50']);
        if ($validator->fails()) return response()->json(['success' => false, 'errors' => $validator->errors()], 422);

        $sort = $request->query('sort', 'helpful');
        $query = QuestionDiscussion::withTrashed()
            ->join('exam_questions as discussion_exam_questions', 'discussion_exam_questions.question_id', '=', 'question_discussions.question_id')
            ->where('discussion_exam_questions.exam_id', $examId)
            ->select('question_discussions.*')
            ->addSelect('discussion_exam_questions.order_number as exam_question_order')
            ->with('user:id,name,avatar')
            ->withCount(['votes', 'replies' => fn ($query) => $query->where('status', 'published')])
            ->whereNull('question_discussions.parent_id')
            ->where('question_discussions.status', 'published')
            ->orderByDesc('question_discussions.is_pinned')
            ->orderByDesc('question_discussions.is_official_answer');

        if ($sort === 'newest') $query->orderByDesc('question_discussions.created_at')->orderByDesc('question_discussions.id');
        else $query->orderByDesc('votes_count')->orderByDesc('question_discussions.created_at')->orderByDesc('question_discussions.id');

        $page = $query->paginate(min((int) $request->query('per_page', 15), 50));
        $likedIds = QuestionDiscussionVote::query()->where('user_id', $request->user()->id)
            ->whereIn('discussion_id', collect($page->items())->pluck('id'))
            ->pluck('discussion_id')->map(fn ($id) => (int) $id)->all();
        $totalComments = QuestionDiscussion::query()
            ->join('exam_questions as discussion_exam_questions', 'discussion_exam_questions.question_id', '=', 'question_discussions.question_id')
            ->where('discussion_exam_questions.exam_id', $examId)
            ->where('question_discussions.status', 'published')->count();

        return response()->json([
            'success' => true,
            'data' => collect($page->items())->map(fn ($discussion) => $this->present($discussion, in_array((int) $discussion->id, $likedIds, true)))->values(),
            'meta' => ['current_page' => $page->currentPage(), 'last_page' => $page->lastPage(), 'per_page' => $page->perPage(), 'total' => $page->total(), 'total_comments' => $totalComments, 'sort' => $sort, 'exam_id' => (int) $exam->id],
        ]);
    }

    public function replies(Request $request, int $discussionId): JsonResponse
    {
        $parent = QuestionDiscussion::withTrashed()->whereNull('parent_id')->findOrFail($discussionId);
        if ($parent->status !== 'published') {
            return response()->json(['success' => false, 'message' => 'Discussion not found.'], 404);
        }
        if ($locked = $this->testModeLock($request, (int) $parent->question_id)) {
            return $locked;
        }

        $page = $parent->replies()
            ->where('status', 'published')
            ->with('user:id,name,avatar')
            ->withCount(['votes', 'replies'])
            ->orderBy('created_at')
            ->orderBy('id')
            ->paginate(30);

        $likedIds = QuestionDiscussionVote::query()
            ->where('user_id', $request->user()->id)
            ->whereIn('discussion_id', collect($page->items())->pluck('id'))
            ->pluck('discussion_id')->map(fn ($id) => (int) $id)->all();

        return response()->json([
            'success' => true,
            'data' => collect($page->items())->map(fn ($reply) => $this->present($reply, in_array((int) $reply->id, $likedIds, true)))->values(),
            'meta' => ['current_page' => $page->currentPage(), 'last_page' => $page->lastPage(), 'per_page' => $page->perPage(), 'total' => $page->total()],
        ]);
    }

    public function store(Request $request, int $questionId): JsonResponse
    {
        Question::query()->findOrFail($questionId);
        if ($locked = $this->testModeLock($request, $questionId)) {
            return $locked;
        }

        $validator = Validator::make($request->all(), [
            'body' => 'required|string|min:2|max:3000|regex:/\\S/',
            'category' => 'nullable|in:' . implode(',', self::CATEGORIES),
            'parent_id' => 'nullable|integer|exists:question_discussions,id',
        ]);
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $parentId = $request->input('parent_id');
        if ($parentId) {
            $parent = QuestionDiscussion::query()->findOrFail($parentId);
            if ((int) $parent->question_id !== $questionId || $parent->parent_id !== null || $parent->status !== 'published') {
                return response()->json(['success' => false, 'message' => 'Replies must belong to a visible top-level discussion for this question.'], 422);
            }
        }

        $discussion = QuestionDiscussion::create([
            'question_id' => $questionId,
            'user_id' => $request->user()->id,
            'parent_id' => $parentId,
            'body' => trim($request->input('body')),
            'category' => $request->input('category', 'discussion'),
            'status' => 'published',
        ]);
        $discussion->load('user:id,name,avatar')->loadCount(['votes', 'replies']);

        return response()->json(['success' => true, 'data' => $this->present($discussion, false)], 201);
    }

    public function update(Request $request, int $discussionId): JsonResponse
    {
        $discussion = QuestionDiscussion::query()->findOrFail($discussionId);
        if ((int) $discussion->user_id !== (int) $request->user()->id) {
            return response()->json(['success' => false, 'message' => 'You can only edit your own discussion.'], 403);
        }
        if ($locked = $this->testModeLock($request, (int) $discussion->question_id)) {
            return $locked;
        }

        $validator = Validator::make($request->all(), [
            'body' => 'required|string|min:2|max:3000|regex:/\\S/',
            'category' => 'nullable|in:' . implode(',', self::CATEGORIES),
        ]);
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $discussion->update([
            'body' => trim($request->input('body')),
            'category' => $request->input('category', $discussion->category),
        ]);
        $discussion->load('user:id,name,avatar')->loadCount(['votes', 'replies']);

        return response()->json(['success' => true, 'data' => $this->present($discussion, $discussion->votes()->where('user_id', $request->user()->id)->exists())]);
    }

    public function destroy(Request $request, int $discussionId): JsonResponse
    {
        $discussion = QuestionDiscussion::query()->findOrFail($discussionId);
        if ((int) $discussion->user_id !== (int) $request->user()->id) {
            return response()->json(['success' => false, 'message' => 'You can only delete your own discussion.'], 403);
        }
        if ($locked = $this->testModeLock($request, (int) $discussion->question_id)) {
            return $locked;
        }

        $discussion->delete();

        return response()->json(['success' => true, 'message' => 'Discussion deleted.']);
    }

    public function helpful(Request $request, int $discussionId): JsonResponse
    {
        $discussion = QuestionDiscussion::query()->where('status', 'published')->findOrFail($discussionId);
        if ($locked = $this->testModeLock($request, (int) $discussion->question_id)) {
            return $locked;
        }
        if ((int) $discussion->user_id === (int) $request->user()->id) {
            return response()->json(['success' => false, 'message' => 'You cannot vote for your own contribution.'], 422);
        }

        QuestionDiscussionVote::firstOrCreate([
            'discussion_id' => $discussion->id,
            'user_id' => $request->user()->id,
        ]);

        return response()->json([
            'success' => true,
            'data' => ['is_liked' => true, 'helpful_count' => $discussion->votes()->count()],
        ]);
    }

    public function removeHelpful(Request $request, int $discussionId): JsonResponse
    {
        $discussion = QuestionDiscussion::query()->where('status', 'published')->findOrFail($discussionId);
        if ($locked = $this->testModeLock($request, (int) $discussion->question_id)) {
            return $locked;
        }

        QuestionDiscussionVote::query()
            ->where('discussion_id', $discussion->id)
            ->where('user_id', $request->user()->id)
            ->delete();

        return response()->json([
            'success' => true,
            'data' => ['is_liked' => false, 'helpful_count' => $discussion->votes()->count()],
        ]);
    }

    public function report(Request $request, int $discussionId): JsonResponse
    {
        $discussion = QuestionDiscussion::query()->where('status', 'published')->findOrFail($discussionId);
        if ($locked = $this->testModeLock($request, (int) $discussion->question_id)) {
            return $locked;
        }
        if ((int) $discussion->user_id === (int) $request->user()->id) {
            return response()->json(['success' => false, 'message' => 'You cannot report your own contribution.'], 422);
        }

        $validator = Validator::make($request->all(), [
            'reason' => 'required|in:' . implode(',', self::REPORT_REASONS),
            'details' => 'nullable|string|max:1000',
        ]);
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $report = QuestionDiscussionReport::firstOrCreate(
            ['discussion_id' => $discussion->id, 'reported_by' => $request->user()->id],
            ['reason' => $request->input('reason'), 'details' => $request->input('details'), 'status' => 'pending']
        );

        return response()->json([
            'success' => true,
            'message' => $report->wasRecentlyCreated ? 'Report submitted.' : 'You have already reported this discussion.',
        ], $report->wasRecentlyCreated ? 201 : 200);
    }

    private function present(QuestionDiscussion $discussion, bool $isLiked): array
    {
        $deleted = $discussion->trashed();
        $author = $discussion->relationLoaded('user') ? $discussion->user : null;

        return [
            'id' => (int) $discussion->id,
            'question_id' => (int) $discussion->question_id,
            'question_number' => isset($discussion->exam_question_order) ? (int) $discussion->exam_question_order : null,
            'parent_id' => $discussion->parent_id ? (int) $discussion->parent_id : null,
            'body' => $deleted ? null : $discussion->body,
            'is_deleted' => $deleted,
            'category' => $discussion->category,
            'is_pinned' => (bool) $discussion->is_pinned,
            'is_official_answer' => (bool) $discussion->is_official_answer,
            'helpful_count' => (int) ($discussion->votes_count ?? 0),
            'replies_count' => (int) ($discussion->replies_count ?? 0),
            'is_liked' => $isLiked,
            'author' => $author ? [
                'id' => (int) $author->id,
                'name' => $author->name,
                'avatar' => $author->avatar,
            ] : null,
            'created_at' => optional($discussion->created_at)->toIso8601String(),
            'updated_at' => optional($discussion->updated_at)->toIso8601String(),
        ];
    }

    /**
     * Check that the authenticated student has submitted an answer to this
     * question in an active Study attempt for one of its exams.
     */
    /**
     * A logged-in student may discuss any question, except while that same
     * question belongs to one of their active Test or Real Exam attempts.
     * This server-side check prevents omitting an attempt_id to bypass the lock.
     */
    private function examTestModeLock(Request $request, int $examId): ?JsonResponse
    {
        $attempts = ExamAttempt::query()->with('examMode')
            ->where('user_id', $request->user()->id)->where('exam_id', $examId)
            ->whereIn('status', ['started', 'in_progress'])->get();
        foreach ($attempts as $attempt) {
            $mode = Exam::normalizeModeName($attempt->examMode?->name ?: $attempt->mode);
            if (in_array($mode, ['test', 'real_exam', 'real_state'], true)) {
                return response()->json(['success' => false, 'message' => 'Exam discussions unlock after you submit this test.', 'code' => 'DISCUSSIONS_LOCKED_DURING_TEST'], 423);
            }
        }
        return null;
    }

    private function testModeLock(Request $request, int $questionId): ?JsonResponse
    {
        $examIds = DB::table('exam_questions')
            ->where('question_id', $questionId)
            ->pluck('exam_id');

        if ($examIds->isEmpty()) {
            return null;
        }

        $attempts = ExamAttempt::query()
            ->with(['examMode', 'exam'])
            ->where('user_id', $request->user()->id)
            ->whereIn('exam_id', $examIds)
            ->whereIn('status', ['started', 'in_progress'])
            ->get();

        foreach ($attempts as $attempt) {
            // exam_mode_id is authoritative for legacy attempts. Earlier
            // releases could leave the enum mode column at its 'test' default
            // even when the FK correctly identified a Study attempt.
            $mode = Exam::normalizeModeName($attempt->examMode?->name ?: $attempt->mode);
            if (in_array($mode, ['test', 'real_exam', 'real_state'], true)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Question discussions unlock after you submit this test.',
                    'code' => 'DISCUSSIONS_LOCKED_DURING_TEST',
                ], 423);
            }
        }

        return null;
    }
}
