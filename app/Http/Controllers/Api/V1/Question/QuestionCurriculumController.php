<?php

namespace App\Http\Controllers\Api\V1\Question;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\QuestionCurriculumMapping as Mapping;
use App\Models\QuestionRevision;
use App\Services\Question\QuestionMappingService;
use App\Services\Question\QuestionRevisionService;
use App\Services\Question\QuestionAuthorizationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Staff-only (admin, encoder, teacher): a question's curriculum places and
 * its revision history. Nothing here is exposed to students.
 */
class QuestionCurriculumController extends Controller
{
    public function __construct(
        private QuestionMappingService $mappings,
        private QuestionRevisionService $revisions,
    ) {
    }

    /** GET /questions/{id}/curriculum-mappings[?include_removed=1] */
    public function index(Request $request, int $id): JsonResponse
    {
        $question = Question::findOrFail($id);
        if ($denial = $this->authorizeQuestion($request, $question)) {
            return $denial;
        }
        if (! $this->mappings->available()) {
            return $this->unavailable('question_curriculum_mappings');
        }

        $this->mappings->syncPrimaryFromQuestions([$question->id], 'legacy', $request->user()?->id);

        $query = Mapping::where('question_id', $question->id)
            ->orderByRaw("CASE WHEN role = 'primary' THEN 0 ELSE 1 END")
            ->orderBy('id');
        if (! $request->boolean('include_removed')) {
            $query->whereIn('status', [Mapping::STATUS_APPROVED, Mapping::STATUS_SUGGESTED]);
        }

        return response()->json(['success' => true, 'data' => $this->withNames($query->get())]);
    }

    /** POST /questions/{id}/curriculum-mappings  {topic_id, sub_topic_id?, department_id?, note?} */
    public function store(Request $request, int $id): JsonResponse
    {
        $question = Question::findOrFail($id);
        if ($denial = $this->authorizeQuestion($request, $question)) {
            return $denial;
        }
        if (! $this->mappings->available()) {
            return $this->unavailable('question_curriculum_mappings');
        }
        $data = $request->validate([
            'department_id' => 'nullable|integer|min:1',
            'course_id' => 'nullable|integer|min:1',
            'chapter_id' => 'nullable|integer|min:1',
            'topic_id' => 'nullable|integer|min:1',
            'sub_topic_id' => 'nullable|integer|min:1',
            'note' => 'nullable|string|max:500',
        ]);

        $mappingStatus = $request->user()?->hasRole('teacher') ? Mapping::STATUS_SUGGESTED : Mapping::STATUS_APPROVED;
        $row = $this->mappings->add($question, $data, $request->user()?->id, 'manual', $mappingStatus, null, null, $data['note'] ?? null);

        return response()->json(['success' => true, 'data' => $this->withNames(collect([$row]))[0]], 201);
    }

    /** PATCH /questions/{id}/curriculum-mappings/{mappingId}  {role?: primary, status?, note?} */
    public function update(Request $request, int $id, int $mappingId): JsonResponse
    {
        $question = Question::findOrFail($id);
        if ($denial = $this->authorizeQuestion($request, $question)) {
            return $denial;
        }
        if (! $this->mappings->available()) {
            return $this->unavailable('question_curriculum_mappings');
        }
        $mapping = Mapping::where('question_id', $id)->findOrFail($mappingId);
        $data = $request->validate([
            'role' => ['nullable', Rule::in([Mapping::ROLE_PRIMARY])],
            'status' => ['nullable', Rule::in(Mapping::STATUSES)],
            'note' => 'nullable|string|max:500',
        ]);

        if ($request->user()?->hasRole('teacher')) {
            if (array_key_exists('role', $data) || (isset($data['status']) && $data['status'] !== Mapping::STATUS_SUGGESTED)) {
                return response()->json(['success' => false, 'message' => 'Teachers may submit mapping suggestions but cannot approve, remove or promote mappings.'], 403);
            }
        }

        $row = $this->mappings->update($mapping, array_filter($data, fn ($v, $k) => $v !== null || $k === 'note', ARRAY_FILTER_USE_BOTH), $request->user()?->id);

        return response()->json(['success' => true, 'data' => $this->withNames(collect([$row]))[0]]);
    }

    /** GET /questions/{id}/revisions */
    public function revisions(Request $request, int $id): JsonResponse
    {
        $question = Question::findOrFail($id);
        if ($denial = $this->authorizeQuestion($request, $question)) {
            return $denial;
        }
        if (! $this->revisions->available()) {
            return $this->unavailable('question_revisions');
        }

        $rows = QuestionRevision::where('question_id', $question->id)
            ->orderByDesc('revision_number')
            ->get(['id', 'question_id', 'revision_number', 'status', 'source', 'batch_id', 'reason', 'changed_fields', 'submitted_by', 'reviewed_by', 'reviewed_at', 'created_at']);

        $currentId = DB::table('questions')->where('id', $question->id)->value('current_revision_id');

        return response()->json([
            'success' => true,
            'data' => $rows->map(fn ($r) => $r->toArray() + ['is_current' => (int) $r->id === (int) $currentId])->values(),
        ]);
    }

    /** GET /questions/{id}/revisions/{revisionId} (with the full content) */
    public function showRevision(Request $request, int $id, int $revisionId): JsonResponse
    {
        $question = Question::findOrFail($id);
        if ($denial = $this->authorizeQuestion($request, $question)) {
            return $denial;
        }
        if (! $this->revisions->available()) {
            return $this->unavailable('question_revisions');
        }
        $revision = QuestionRevision::where('question_id', $id)->findOrFail($revisionId);

        return response()->json(['success' => true, 'data' => $revision->makeVisible('snapshot')]);
    }

    /** GET /questions/{id}/revisions/compare?from={revisionId}&to={revisionId|current} */
    public function compare(Request $request, int $id): JsonResponse
    {
        $question = Question::findOrFail($id);
        if ($denial = $this->authorizeQuestion($request, $question)) {
            return $denial;
        }
        if (! $this->revisions->available()) {
            return $this->unavailable('question_revisions');
        }
        $data = $request->validate(['from' => 'required|integer|min:1', 'to' => 'required|string|max:20']);

        $from = QuestionRevision::where('question_id', $id)->findOrFail((int) $data['from']);
        if ($data['to'] === 'current') {
            $toSnapshot = $this->revisions->snapshot($question);
            $toMeta = ['id' => null, 'revision_number' => null, 'label' => 'The question as it is now'];
        } elseif (ctype_digit($data['to'])) {
            $to = QuestionRevision::where('question_id', $id)->findOrFail((int) $data['to']);
            $toSnapshot = $to->snapshot ?? [];
            $toMeta = ['id' => $to->id, 'revision_number' => $to->revision_number, 'label' => null];
        } else {
            throw ValidationException::withMessages(['to' => ['Use a revision id or "current".']]);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'from' => ['id' => $from->id, 'revision_number' => $from->revision_number, 'snapshot' => $from->snapshot],
                'to' => $toMeta + ['snapshot' => $toSnapshot],
                'changed_fields' => QuestionRevisionService::changedFields($from->snapshot ?? [], $toSnapshot),
            ],
        ]);
    }

    private function authorizeQuestion(Request $request, Question $question): ?JsonResponse
    {
        $user = $request->user();
        if (! $user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        if (! app(QuestionAuthorizationService::class)->canManage($user, $question)) {
            return response()->json(['message' => 'You are not allowed to access this question.'], 403);
        }

        return null;
    }

    private function withNames($rows): array
    {
        $courseIds = $rows->pluck('course_id')->filter()->unique()->all();
        $chapterIds = $rows->pluck('chapter_id')->filter()->unique()->all();
        $topicIds = $rows->pluck('topic_id')->filter()->unique()->all();
        $subIds = $rows->pluck('sub_topic_id')->filter()->unique()->all();

        $courses = $courseIds ? DB::table('courses')->whereIn('id', $courseIds)->pluck('name', 'id') : collect();
        $chapters = $chapterIds ? DB::table('chapters')->whereIn('id', $chapterIds)->pluck('name', 'id') : collect();
        $topics = $topicIds ? DB::table('topics')->whereIn('id', $topicIds)->pluck('topic_name', 'id') : collect();
        $subs = $subIds ? DB::table('sub_topics')->whereIn('id', $subIds)->get(['id', 'name', 'title'])->keyBy('id') : collect();

        return $rows->map(function ($r) use ($courses, $chapters, $topics, $subs) {
            $sub = $r->sub_topic_id ? ($subs[$r->sub_topic_id] ?? null) : null;

            return $r->toArray() + [
                'course_name' => $r->course_id ? ($courses[$r->course_id] ?? null) : null,
                'chapter_name' => $r->chapter_id ? ($chapters[$r->chapter_id] ?? null) : null,
                'topic_name' => $r->topic_id ? ($topics[$r->topic_id] ?? null) : null,
                'sub_topic_name' => $sub ? ($sub->name ?: $sub->title) : null,
            ];
        })->values()->all();
    }

    private function unavailable(string $table): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => "This feature is not set up on this server yet (the {$table} table is missing).",
        ], 503);
    }
}
