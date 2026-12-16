<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Question;
use App\Models\StudyMaterial;
use App\Models\StudyMaterialPlace;
use App\Models\StudyMaterialRevision as Revision;
use App\Services\ShortNote\ShortNotePackageService;
use App\Services\ShortNote\ShortNoteWorkflowService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

/**
 * Short note review workflow, curriculum places, revision history and
 * JSON import/export. Staff routes; publishing, sending back, archiving,
 * applying revisions and importing are admin only (see routes).
 */
class ShortNoteWorkflowController extends Controller
{
    public function __construct(
        private ShortNoteWorkflowService $workflow,
        private ShortNotePackageService $packages,
    ) {
    }

    private function note(int $id): StudyMaterial
    {
        return StudyMaterial::where('type', 'short_note')->findOrFail($id);
    }

    private function unavailable(): ?JsonResponse
    {
        return $this->workflow->available() ? null : response()->json([
            'success' => false,
            'message' => 'The short note review tables are not set up yet. Run the Short Notes step of the deployment SQL.',
        ], 503);
    }

    /** Notes by workflow state, for the review queue. */
    public function queue(Request $request): JsonResponse
    {
        if ($r = $this->unavailable()) {
            return $r;
        }
        $data = $request->validate([
            'status' => ['nullable', Rule::in(array_merge(ShortNoteWorkflowService::STATUSES, ['proposed']))],
            'department_id' => 'nullable|integer|min:1',
            'course_id' => 'nullable|integer|min:1',
            'search' => 'nullable|string|max:100',
            'per_page' => 'nullable|integer|min:1|max:100',
        ]);

        $proposed = Revision::select('study_material_id', DB::raw('count(*) as n'))
            ->where('status', Revision::STATUS_PROPOSED)->groupBy('study_material_id');

        $query = StudyMaterial::query()
            ->where('type', 'short_note')
            ->leftJoinSub($proposed, 'p', 'p.study_material_id', '=', 'study_materials.id')
            ->select('study_materials.id', 'title', 'status', 'department_id', 'course_id', 'chapter_id', 'topic_id', 'sub_topic_id',
                'revision_number', 'submitted_by', 'submitted_at', 'reviewed_by', 'reviewed_at', 'review_note', 'created_by',
                'study_materials.updated_at', 'is_active', DB::raw('coalesce(p.n, 0) as proposed_revisions'))
            ->with(['department:id,name', 'course:id,name'])
            ->when($data['department_id'] ?? null, fn ($q, $d) => $q->where('department_id', $d))
            ->when($data['course_id'] ?? null, fn ($q, $c) => $q->where('course_id', $c))
            ->when($data['search'] ?? null, fn ($q, $s) => $q->where('title', 'like', '%' . str_replace(['%', '_'], ['\%', '\_'], $s) . '%'));

        $status = $data['status'] ?? ShortNoteWorkflowService::IN_REVIEW;
        if ($status === 'proposed') {
            $query->where('p.n', '>', 0);
        } elseif ($status === ShortNoteWorkflowService::PUBLISHED) {
            $query->where(fn ($q) => $q->where('status', $status)->orWhereNull('status'));
        } else {
            $query->where('status', $status);
        }

        $page = $query->orderByDesc('study_materials.updated_at')->paginate($data['per_page'] ?? 25);
        $counts = StudyMaterial::where('type', 'short_note')
            ->when($data['department_id'] ?? null, fn ($q, $d) => $q->where('department_id', $d))
            ->select(DB::raw("coalesce(status, 'published') as s"), DB::raw('count(*) as n'))->groupBy('s')->pluck('n', 's');

        return response()->json([
            'success' => true,
            'data' => [
                'items' => $page->items(),
                'total' => $page->total(),
                'current_page' => $page->currentPage(),
                'last_page' => $page->lastPage(),
                'counts' => $counts,
                'proposed_notes' => (clone $proposed)->get()->count(),
            ],
        ]);
    }

    /** Everything the review screen needs about one note. */
    public function show(int $note): JsonResponse
    {
        if ($r = $this->unavailable()) {
            return $r;
        }
        $material = $this->note($note);

        $revisions = Revision::where('study_material_id', $material->id)->orderByDesc('revision_number')
            ->get(['id', 'revision_number', 'status', 'note_status', 'title', 'content_hash', 'source', 'reason', 'created_by', 'decided_by', 'decided_at', 'created_at']);
        $userIds = $revisions->pluck('created_by')->merge($revisions->pluck('decided_by'))
            ->merge([$material->created_by, $material->submitted_by, $material->reviewed_by])->filter()->unique();
        $users = DB::table('users')->whereIn('id', $userIds)->pluck('name', 'id');

        return response()->json([
            'success' => true,
            'data' => [
                'note' => [
                    'id' => $material->id, 'title' => $material->title, 'description' => $material->description,
                    'learning_objectives' => $material->learning_objectives, 'content' => $material->content,
                    'status' => $this->workflow->currentStatus($material), 'is_active' => (bool) $material->is_active,
                    'department_id' => $material->department_id, 'revision_number' => (int) $material->revision_number,
                    'author' => ['id' => $material->created_by, 'name' => $users[$material->created_by] ?? null],
                    'submitted_by' => ['id' => $material->submitted_by, 'name' => $users[$material->submitted_by] ?? null],
                    'submitted_at' => $material->submitted_at,
                    'reviewer' => ['id' => $material->reviewed_by, 'name' => $users[$material->reviewed_by] ?? null],
                    'reviewed_at' => $material->reviewed_at, 'review_note' => $material->review_note,
                    'has_file' => (bool) $material->file_path,
                ],
                'places' => $this->workflow->placesFor($material),
                'revisions' => $revisions->map(fn ($r) => $r->toArray() + [
                    'created_by_name' => $users[$r->created_by] ?? null,
                    'decided_by_name' => $users[$r->decided_by] ?? null,
                ]),
                'related_question_count' => $this->relatedQuestionQuery($material)?->count() ?? 0,
            ],
        ]);
    }

    public function revision(int $note, int $revision): JsonResponse
    {
        $material = $this->note($note);
        $rev = Revision::where('study_material_id', $material->id)->findOrFail($revision);

        return response()->json([
            'success' => true,
            'data' => $rev->toArray() + [
                'places' => $this->workflow->withNames($rev->places ?? []),
                'current' => $this->workflow->snapshot($material),
            ],
        ]);
    }

    public function setPlaces(Request $request, int $note): JsonResponse
    {
        if ($r = $this->unavailable()) {
            return $r;
        }
        $material = $this->note($note);
        $data = $request->validate([
            'places' => 'required|array|min:1|max:30',
            'places.*.course_id' => 'nullable|integer|min:1',
            'places.*.chapter_id' => 'nullable|integer|min:1',
            'places.*.topic_id' => 'nullable|integer|min:1',
            'places.*.sub_topic_id' => 'nullable|integer|min:1',
            'places.*.role' => ['nullable', Rule::in([StudyMaterialPlace::ROLE_PRIMARY, StudyMaterialPlace::ROLE_SECONDARY])],
        ]);
        $this->guardPublishedEdit($request, $material);

        $places = $this->workflow->setPlaces($material, $data['places'], $request->user()?->id);

        return response()->json(['success' => true, 'message' => 'Curriculum places saved.', 'data' => ['places' => $places]]);
    }

    public function submit(Request $request, int $note): JsonResponse
    {
        $data = $request->validate(['note' => 'nullable|string|max:2000']);
        $material = $this->workflow->submit($this->note($note), (int) $request->user()->id, $data['note'] ?? null);

        return $this->stateResponse($material, 'Sent for review.');
    }

    public function publish(Request $request, int $note): JsonResponse
    {
        $data = $request->validate(['note' => 'nullable|string|max:2000']);
        $material = $this->workflow->publish($this->note($note), (int) $request->user()->id, $data['note'] ?? null);

        return $this->stateResponse($material, 'Published. Students can now see this note.');
    }

    public function returnForChanges(Request $request, int $note): JsonResponse
    {
        $data = $request->validate(['note' => 'required|string|max:2000']);
        $material = $this->workflow->returnForChanges($this->note($note), (int) $request->user()->id, $data['note']);

        return $this->stateResponse($material, 'Sent back to the author.');
    }

    public function archive(Request $request, int $note): JsonResponse
    {
        $data = $request->validate(['note' => 'nullable|string|max:2000']);
        $material = $this->workflow->archive($this->note($note), (int) $request->user()->id, $data['note'] ?? null);

        return $this->stateResponse($material, 'Archived. Students no longer see this note.');
    }

    public function applyRevision(Request $request, int $note, int $revision): JsonResponse
    {
        $material = $this->note($note);
        $rev = Revision::where('study_material_id', $material->id)->findOrFail($revision);
        $material = $this->workflow->applyRevision($material, $rev, (int) $request->user()->id);

        return $this->stateResponse($material, "Revision {$rev->revision_number} applied.");
    }

    public function rejectRevision(Request $request, int $note, int $revision): JsonResponse
    {
        $data = $request->validate(['note' => 'nullable|string|max:250']);
        $material = $this->note($note);
        $rev = Revision::where('study_material_id', $material->id)->findOrFail($revision);
        $this->workflow->rejectRevision($rev, (int) $request->user()->id, $data['note'] ?? null);

        return response()->json(['success' => true, 'message' => 'Proposed change turned down.']);
    }

    /** Questions that share a curriculum place with the note (staff only). */
    public function relatedQuestions(Request $request, int $note): JsonResponse
    {
        $material = $this->note($note);
        $perPage = min(50, max(1, (int) $request->query('per_page', 20)));
        $query = $this->relatedQuestionQuery($material);
        if (! $query) {
            return response()->json(['success' => true, 'data' => ['items' => [], 'total' => 0]]);
        }
        $page = $query->orderBy('id')->paginate($perPage, ['id']);
        $questions = Question::whereIn('id', collect($page->items())->pluck('id'))->get()->keyBy('id');

        return response()->json([
            'success' => true,
            'data' => [
                'items' => collect($page->items())->map(function ($row) use ($questions) {
                    $q = $questions[$row->id] ?? null;

                    return [
                        'id' => (int) $row->id,
                        'question_type' => $q?->question_type,
                        'question_text' => $q ? mb_strimwidth(trim(strip_tags((string) $q->question_text)), 0, 200, '…') : null,
                        'topic_id' => $q?->topic_id,
                        'sub_topic_id' => $q?->sub_topic_id,
                    ];
                })->values(),
                'total' => $page->total(),
                'current_page' => $page->currentPage(),
                'last_page' => $page->lastPage(),
            ],
        ]);
    }

    /**
     * Question ids in the note's places: by the question's own columns or an
     * approved curriculum place, at the same level or below the note's place.
     */
    private function relatedQuestionQuery(StudyMaterial $material)
    {
        $places = $this->workflow->placesFor($material);
        if (! $places) {
            return null;
        }
        $hasMappings = Schema::hasTable('question_curriculum_mappings');

        return DB::table('questions')->select('questions.id')->where(function ($outer) use ($places, $hasMappings) {
            foreach ($places as $p) {
                $field = $p['sub_topic_id'] ? 'sub_topic_id' : ($p['topic_id'] ? 'topic_id' : ($p['chapter_id'] ? 'chapter_id' : 'course_id'));
                $value = $p[$field];
                $outer->orWhere("questions.{$field}", $value);
                if ($hasMappings) {
                    $outer->orWhereIn('questions.id', fn ($s) => $s->select('question_id')->from('question_curriculum_mappings')
                        ->where('status', 'approved')->where($field, $value));
                }
            }
        });
    }

    public function export(Request $request, int $department): JsonResponse
    {
        if ($r = $this->unavailable()) {
            return $r;
        }
        $department = Department::findOrFail($department);
        $filters = $request->validate([
            'status' => ['nullable', Rule::in(ShortNoteWorkflowService::STATUSES)],
            'course_id' => 'nullable|integer|min:1',
        ]);
        $doc = $this->packages->export($department, $filters);

        return response()->json($doc, 200, [
            'Content-Disposition' => sprintf('attachment; filename="ofijan-short-notes-d%d-%s.json"', $department->id, now()->format('Ymd-His')),
        ]);
    }

    private function readFile(Request $request)
    {
        if ($request->hasFile('file')) {
            $request->validate(['file' => 'file|max:10240']);
            $decoded = json_decode((string) file_get_contents($request->file('file')->getRealPath()), true);

            return is_array($decoded) ? $decoded : null;
        }

        return $request->json()->all() ?: null;
    }

    public function preview(Request $request, int $department): JsonResponse
    {
        if ($r = $this->unavailable()) {
            return $r;
        }
        $department = Department::findOrFail($department);
        $result = $this->packages->preview($department, $this->readFile($request));
        unset($result['_rows']);

        return response()->json(['success' => true, 'data' => $result]);
    }

    public function import(Request $request, int $department): JsonResponse
    {
        if ($r = $this->unavailable()) {
            return $r;
        }
        $department = Department::findOrFail($department);
        $payload = $this->readFile($request);
        $preview = $this->packages->preview($department, $payload);
        if (! $preview['ok']) {
            unset($preview['_rows']);

            return response()->json(['success' => false, 'message' => 'Fix the problems in the file first.', 'data' => $preview], 422);
        }
        $result = $this->packages->import($department, $payload, (int) $request->user()->id);

        return response()->json([
            'success' => true,
            'message' => sprintf('%d added as drafts, %d changed, %d waiting for an admin, %d unchanged.',
                count($result['created']), count($result['updated']), count($result['proposed']), $result['unchanged']),
            'data' => $result,
        ]);
    }

    /**
     * Only an admin changes what students see: other staff can't move places
     * on a published note.
     */
    private function guardPublishedEdit(Request $request, StudyMaterial $material): void
    {
        if ($this->workflow->currentStatus($material) === ShortNoteWorkflowService::PUBLISHED && ! $request->user()?->hasRole('admin')) {
            abort(response()->json(['success' => false, 'message' => 'Only an admin can change a published note.'], 403));
        }
    }

    private function stateResponse(StudyMaterial $material, string $message): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => [
                'id' => $material->id,
                'status' => $this->workflow->currentStatus($material),
                'revision_number' => (int) $material->revision_number,
                'reviewed_at' => $material->reviewed_at,
                'review_note' => $material->review_note,
            ],
        ]);
    }
}
