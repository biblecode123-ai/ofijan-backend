<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Question;
use App\Models\QuestionReviewBatch as Batch;
use App\Models\QuestionReviewItem as Item;
use App\Models\QuestionRevision;
use App\Services\Question\QuestionMappingService;
use App\Services\Question\QuestionRevisionService;
use App\Services\QuestionReview\QuestionReviewImportService;
use App\Services\QuestionReview\QuestionReviewPackageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use RuntimeException;

/**
 * Department question review: export a package for an AI tool, upload the
 * filled package, and approve, reject, skip or flag each suggestion.
 * Admin only; nothing here is reachable by students.
 */
class QuestionReviewController extends Controller
{
    public function __construct(
        private QuestionReviewPackageService $packages,
        private QuestionReviewImportService $imports,
        private QuestionRevisionService $revisions,
        private QuestionMappingService $mappings
    ) {
    }

    private function exportFilters(Request $request): array
    {
        $data = $request->validate([
            'scope' => ['nullable', Rule::in(['all', 'unmapped'])],
            'course_id' => 'nullable|integer|min:1',
            'include_protected' => 'nullable|boolean',
            'page' => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:1|max:'.QuestionReviewPackageService::MAX_QUESTIONS_PER_FILE,
            'format' => ['nullable', Rule::in(['zip', 'json'])],
        ]);
        $data['include_protected'] = $request->boolean('include_protected');

        return $data;
    }

    /** How many questions and pages an export would have. */
    public function exportSummary(Request $request, int $department): JsonResponse
    {
        $department = Department::findOrFail($department);
        $filters = $this->exportFilters($request);
        $selection = $this->packages->questionIds($department, $filters);
        $perPage = (int) ($filters['per_page'] ?? QuestionReviewPackageService::MAX_QUESTIONS_PER_FILE);

        return response()->json(['success' => true, 'data' => [
            'department' => ['id' => $department->id, 'name' => $department->name],
            'questions' => count($selection['ids']),
            'protected_questions_left_out' => $selection['excluded_protected'],
            'per_page' => $perPage,
            'pages' => max(1, (int) ceil(count($selection['ids']) / $perPage)),
        ]]);
    }

    public function export(Request $request, int $department)
    {
        $department = Department::findOrFail($department);
        $filters = $this->exportFilters($request);
        @set_time_limit(300);

        if (($filters['format'] ?? 'zip') === 'json' || ! class_exists(\ZipArchive::class)) {
            $doc = $this->packages->buildDocument($department, $filters, $request->user()?->id);
            $name = sprintf('ofijan-question-review-d%d-%s-p%d.json', $department->id, now()->format('Ymd-His'), $doc['manifest']['page']['number']);

            return response()->json($doc, 200, ['Content-Disposition' => 'attachment; filename="'.$name.'"'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        try {
            $zip = $this->packages->buildZip($department, $filters, $request->user()?->id);
        } catch (RuntimeException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }

        return response()->download($zip['path'], $zip['filename'], ['Content-Type' => 'application/zip'])->deleteFileAfterSend(true);
    }

    private function readPackage(Request $request): array
    {
        if ($request->hasFile('file')) {
            $request->validate(['file' => 'file|max:'.(QuestionReviewImportService::MAX_FILE_BYTES / 1024)]);

            return $this->imports->readUpload($request->file('file'));
        }

        return $this->imports->readDocument($request->json()->all() ?: null);
    }

    /** Check a filled package without saving anything. */
    public function preview(Request $request, int $department): JsonResponse
    {
        $department = Department::findOrFail($department);
        @set_time_limit(300);
        $package = $this->readPackage($request);
        $result = $this->imports->preview($department, $package);

        // File problems are part of the answer (file_errors), not a failed request.
        return response()->json(['success' => true, 'data' => $result]);
    }

    /** Save a filled package as a batch. Uploading the same file again returns the same batch. */
    public function import(Request $request, int $department): JsonResponse
    {
        $department = Department::findOrFail($department);
        if (! $this->imports->available()) {
            return $this->unavailable();
        }
        @set_time_limit(300);
        $package = $this->readPackage($request);
        [$batch, $created, $warnings] = $this->imports->import($department, $package, $request->user()?->id);

        return response()->json([
            'success' => true,
            'message' => $created ? 'Batch saved for review.' : 'This file was already uploaded; here is its batch.',
            'data' => ['batch' => $batch, 'created' => $created, 'file_warnings' => $warnings],
        ], $created ? 201 : 200);
    }

    public function batches(Request $request): JsonResponse
    {
        if (! $this->imports->available()) {
            return $this->unavailable();
        }
        $data = $request->validate([
            'department_id' => 'nullable|integer|min:1',
            'status' => ['nullable', Rule::in([Batch::STATUS_IN_REVIEW, Batch::STATUS_COMPLETED, Batch::STATUS_CANCELLED])],
            'per_page' => 'nullable|integer|min:1|max:100',
        ]);
        $page = Batch::query()
            ->when($data['department_id'] ?? null, fn ($q, $d) => $q->where('department_id', $d))
            ->when($data['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->with('department:id,name')
            ->orderByDesc('id')
            ->paginate($data['per_page'] ?? 20);

        return response()->json(['success' => true, 'data' => $page]);
    }

    public function show(int $batch): JsonResponse
    {
        if (! $this->imports->available()) {
            return $this->unavailable();
        }
        $row = Batch::with('department:id,name')->findOrFail($batch);
        $actions = Item::where('batch_id', $row->id)->selectRaw('action, COUNT(*) as n')->groupBy('action')->pluck('n', 'action');

        return response()->json(['success' => true, 'data' => $row->toArray() + ['actions' => $actions]]);
    }

    public function items(Request $request, int $batch): JsonResponse
    {
        if (! $this->imports->available()) {
            return $this->unavailable();
        }
        $row = Batch::findOrFail($batch);
        $data = $request->validate([
            'status' => ['nullable', Rule::in([Item::STATUS_PENDING, Item::STATUS_APPROVED, Item::STATUS_REJECTED, Item::STATUS_SKIPPED, Item::STATUS_FLAGGED, Item::STATUS_INVALID])],
            'action' => ['nullable', Rule::in(Item::ACTIONS)],
            'stale' => 'nullable|boolean',
            'with_warnings' => 'nullable|boolean',
            'per_page' => 'nullable|integer|min:1|max:200',
        ]);
        $page = Item::where('batch_id', $row->id)
            ->when($data['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->when($data['action'] ?? null, fn ($q, $a) => $q->where('action', $a))
            ->when($request->has('stale'), fn ($q) => $q->where('is_stale', $request->boolean('stale')))
            ->when($request->boolean('with_warnings'), fn ($q) => $q->whereNotNull('warnings'))
            ->orderBy('id')
            ->paginate($data['per_page'] ?? 50);

        // A short preview of each question for the list (no answers or proposed text).
        $texts = Question::whereIn('id', collect($page->items())->pluck('question_id'))->get(['id', 'question_text', 'question_type'])
            ->mapWithKeys(fn ($q) => [$q->id => [
                'preview' => mb_substr(trim(strip_tags((string) $q->question_text)), 0, 160),
                'type' => $q->question_type,
            ]]);
        $page->getCollection()->transform(fn ($i) => $i->toArray() + ['question' => $texts[$i->question_id] ?? null]);

        return response()->json(['success' => true, 'data' => $page]);
    }

    /** One item with the question as it is now and as suggested, side by side. */
    public function item(int $batch, int $item): JsonResponse
    {
        if (! $this->imports->available()) {
            return $this->unavailable();
        }
        $row = Item::where('batch_id', $batch)->findOrFail($item);
        $question = Question::find($row->question_id);
        $current = $question ? $this->revisions->snapshot($question) : null;
        $revision = $row->revision_id ? QuestionRevision::find($row->revision_id) : null;
        $proposed = $revision?->snapshot;
        $nowHash = $current ? QuestionRevisionService::contentHash($current) : null;

        return response()->json(['success' => true, 'data' => [
            'item' => $row,
            'current' => $current,
            'proposed' => $proposed,
            'proposed_revision' => $revision ? ['id' => $revision->id, 'revision_number' => $revision->revision_number, 'status' => $revision->status] : null,
            'changed_fields' => $current && $proposed ? QuestionRevisionService::changedFields($current, $proposed) : [],
            'changed_since_upload' => $row->base_content_hash && $nowHash && $row->base_content_hash !== $nowHash,
            'current_places' => $question ? ($this->mappings->locationsForQuestions([$question->id])[$question->id] ?? []) : [],
            'proposed_places' => $row->places ?? [],
        ]]);
    }

    public function decide(Request $request, int $batch): JsonResponse
    {
        if (! $this->imports->available()) {
            return $this->unavailable();
        }
        $row = Batch::findOrFail($batch);
        $data = $request->validate([
            'item_ids' => 'required|array|min:1|max:500',
            'item_ids.*' => 'integer|min:1',
            'decision' => ['required', Rule::in(['approve', 'reject', 'skip', 'flag'])],
            'allow_stale' => 'nullable|boolean',
            'note' => 'nullable|string|max:500',
        ]);
        // Approving something that changed since export is a one-by-one choice.
        $allowStale = $request->boolean('allow_stale') && count($data['item_ids']) === 1;
        @set_time_limit(300);
        $result = $this->imports->decide($row, $data['item_ids'], $data['decision'], $request->user()?->id, $allowStale, $data['note'] ?? null);

        return response()->json(['success' => true, 'data' => $result + ['batch' => $row->fresh()]]);
    }

    public function approveAll(Request $request, int $batch): JsonResponse
    {
        if (! $this->imports->available()) {
            return $this->unavailable();
        }
        $row = Batch::findOrFail($batch);
        $result = $this->imports->approveAllEligible($row, $request->user()?->id);

        return response()->json(['success' => true, 'data' => $result + ['batch' => $row->fresh()]]);
    }

    public function cancel(Request $request, int $batch): JsonResponse
    {
        if (! $this->imports->available()) {
            return $this->unavailable();
        }
        $row = Batch::findOrFail($batch);
        if ($row->status !== Batch::STATUS_IN_REVIEW) {
            return response()->json(['success' => false, 'message' => 'Only a batch in review can be cancelled.'], 422);
        }
        $this->imports->cancel($row, $request->user()?->id);

        return response()->json(['success' => true, 'data' => $row->fresh()]);
    }

    private function unavailable(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Question review batches are not set up on this server yet (the question_review tables are missing).',
        ], 503);
    }
}
