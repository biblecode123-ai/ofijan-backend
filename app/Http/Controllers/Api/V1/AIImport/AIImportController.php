<?php

namespace App\Http\Controllers\Api\V1\AIImport;

use App\Http\Controllers\Api\V1\BaseController;
use App\Http\Requests\V1\AIImport\UploadDocumentRequest;
use App\Jobs\ProcessChunkJob;
use App\Jobs\ProcessDocumentJob;
use App\Models\DocumentChunk;
use App\Models\SourceDocument;
use App\Services\AIImport\AIImportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AIImportController extends BaseController
{
    public function upload(UploadDocumentRequest $request): JsonResponse
    {
        try {
            $file = $request->file('file');

            if (!$file || !$file->isValid()) {
                return $this->errorResponse('File upload failed. Please try again.', 422);
            }

            $disk = Storage::disk('public');
            $dir = 'ai-import';
            if (!$disk->exists($dir)) {
                $disk->makeDirectory($dir);
            }

            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs($dir, $filename, 'public');

            $document = SourceDocument::create([
                'filename' => $filename,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
                'storage_path' => $filePath,
                'uploaded_by' => Auth::id(),
                'status' => 'uploaded',
                'import_mode' => $request->input('import_mode', 'extraction'),
                'language' => $request->input('language', 'en'),
                'settings' => array_filter([
                    'question_type' => $request->input('question_type'),
                    'difficulty' => $request->input('difficulty'),
                    'bloom_level' => $request->input('bloom_level'),
                    'department' => $request->input('department'),
                    'course' => $request->input('course'),
                    'chapter' => $request->input('chapter'),
                    'topic' => $request->input('topic'),
                ]),
            ]);

            if ($request->has('exam_id')) {
                $document->update(['settings' => array_merge($document->settings ?? [], ['exam_id' => $request->input('exam_id')])]);
            }

            ProcessDocumentJob::dispatch($document->id);

            return $this->createdResponse($document, 'Document uploaded successfully. Processing started.');
        } catch (\Throwable $e) {
            Log::error('AI Import upload failed: ' . $e->getMessage(), [
                'exception' => $e,
                'request_url' => $request->fullUrl(),
            ]);
            return $this->serverErrorResponse(
                config('app.debug') ? 'Upload failed: ' . $e->getMessage() : 'Failed to upload document'
            );
        }
    }

    public function index(Request $request): JsonResponse
    {
        try {
            $query = SourceDocument::with('uploader')
                ->where('uploaded_by', Auth::id())
                ->latest();

            if ($request->has('status')) {
                $query->where('status', $request->status);
            }

            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('original_name', 'like', "%{$search}%")
                      ->orWhere('status', 'like', "%{$search}%");
                });
            }

            $documents = $query->paginate($request->input('per_page', 15));

            return $this->paginatedResponse($documents, 'Documents retrieved successfully');
        } catch (\Throwable $e) {
            return $this->serverErrorResponse('Failed to retrieve documents', $e);
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            $document = SourceDocument::with(['uploader', 'chunks'])
                ->findOrFail($id);

            $data = $document->toArray();
            $data['progress'] = $document->progress;
            $data['size_formatted'] = $document->size_formatted;

            return $this->successResponse($data, 'Document retrieved successfully');
        } catch (\Throwable $e) {
            return $this->notFoundResponse('Document not found');
        }
    }

    public function process(int $id): JsonResponse
    {
        try {
            $document = SourceDocument::findOrFail($id);

            if (in_array($document->status, ['imported'])) {
                return $this->errorResponse('This document has already been imported.', 400);
            }

            if ($document->status === 'extracted' || $document->status === 'processing') {
                $chunks = $document->chunks()->where('status', 'pending')->get();
                foreach ($chunks as $chunk) {
                    ProcessChunkJob::dispatch($chunk->id);
                }
                $document->update(['status' => 'processing']);
                return $this->successResponse($document, 'Processing resumed.');
            }

            ProcessDocumentJob::dispatch($document->id);
            return $this->successResponse($document, 'Processing started.');
        } catch (\Throwable $e) {
            return $this->serverErrorResponse('Failed to process document', $e);
        }
    }

    public function preview(int $id): JsonResponse
    {
        try {
            $document = SourceDocument::findOrFail($id);

            $service = new AIImportService();
            $preview = $service->getPreviewData($document);

            return $this->successResponse($preview, 'Preview generated successfully');
        } catch (\Throwable $e) {
            return $this->serverErrorResponse('Failed to generate preview', $e);
        }
    }

    public function import(int $id, Request $request): JsonResponse
    {
        try {
            $document = SourceDocument::findOrFail($id);

            if ($document->status === 'imported') {
                return $this->errorResponse('This document has already been imported.', 400);
            }

            if (!in_array($document->status, ['processed', 'failed'])) {
                return $this->errorResponse('Document must be processed before importing.', 400);
            }

            $examId = $request->input('exam_id') ?? ($document->settings['exam_id'] ?? null);

            $service = new AIImportService();
            $result = $service->importValidatedQuestions($document, $examId);

            return $this->successResponse(array_merge($result, [
                'document' => $document->fresh(),
            ]), "Successfully imported {$result['imported']} questions");
        } catch (\Throwable $e) {
            Log::error("Import failed for document {$id}: " . $e->getMessage());
            return $this->serverErrorResponse('Failed to import questions', $e);
        }
    }

    public function retry(int $id): JsonResponse
    {
        try {
            $document = SourceDocument::findOrFail($id);

            $failedChunks = $document->chunks()->where('status', 'failed')->get();
            foreach ($failedChunks as $chunk) {
                $chunk->update(['status' => 'pending', 'retry_count' => 0, 'error' => null]);
                ProcessChunkJob::dispatch($chunk->id);
            }

            $document->update(['status' => 'processing']);
            return $this->successResponse($document, "Retrying {$failedChunks->count()} failed chunks");
        } catch (\Throwable $e) {
            return $this->serverErrorResponse('Failed to retry processing', $e);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $document = SourceDocument::findOrFail($id);

            if ($document->storage_path) {
                Storage::disk('public')->delete($document->storage_path);
            }

            $document->delete();

            return $this->noContentResponse('Document deleted successfully');
        } catch (\Throwable $e) {
            return $this->serverErrorResponse('Failed to delete document', $e);
        }
    }

    public function history(Request $request): JsonResponse
    {
        try {
            $query = SourceDocument::with('uploader')
                ->whereIn('status', ['imported', 'processed'])
                ->latest();

            if ($request->has('search')) {
                $search = $request->search;
                $query->where('original_name', 'like', "%{$search}%");
            }

            $documents = $query->paginate($request->input('per_page', 20));

            return $this->paginatedResponse($documents, 'Import history retrieved');
        } catch (\Throwable $e) {
            return $this->serverErrorResponse('Failed to retrieve history', $e);
        }
    }
}
