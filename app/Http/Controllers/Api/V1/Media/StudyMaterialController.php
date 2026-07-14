<?php

namespace App\Http\Controllers\Api\V1\Media;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\StudyMaterial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class StudyMaterialController extends BaseController
{
    public function index(Request $request): JsonResponse
    {
        $query = StudyMaterial::with(['department', 'creator'])->where('is_active', true);

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        if ($request->has('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $materials = $query->latest()->paginate(15);

        return $this->paginatedResponse($materials);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:blueprint,short_note,book,other',
            'department_id' => 'nullable|exists:departments,id',
            'file' => 'required|file|mimes:pdf,doc,docx,ppt,pptx,txt,zip|max:51200',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors());
        }

        $file = $request->file('file');

        $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $filePath = $file->storeAs('study_materials', $fileName, 'public');

        $material = StudyMaterial::create([
            'title' => $request->title,
            'description' => $request->description,
            'type' => $request->type,
            'file_path' => $filePath,
            'original_filename' => $file->getClientOriginalName(),
            'file_extension' => $file->getClientOriginalExtension(),
            'file_size' => $file->getSize(),
            'department_id' => $request->department_id,
            'created_by' => auth()->id() ?? 1,
            'is_active' => true,
        ]);

        return $this->createdResponse($material, 'Study material uploaded successfully');
    }

    public function show(StudyMaterial $studyMaterial): JsonResponse
    {
        if (!$studyMaterial->is_active) {
            return $this->notFoundResponse('Material not found or inactive');
        }

        $studyMaterial->load(['department', 'creator']);

        return $this->resourceResponse($studyMaterial);
    }

    public function download(StudyMaterial $studyMaterial)
    {
        if (!$studyMaterial->is_active) {
            return $this->notFoundResponse('Material not found or inactive');
        }

        if (!Storage::disk('public')->exists($studyMaterial->file_path)) {
            return $this->notFoundResponse('File not found on server');
        }

        $studyMaterial->increment('download_count');

        return Storage::disk('public')->download(
            $studyMaterial->file_path,
            $studyMaterial->original_filename ?? 'download.' . $studyMaterial->file_extension
        );
    }

    public function update(Request $request, StudyMaterial $studyMaterial): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'type' => 'sometimes|in:blueprint,short_note,book,other',
            'department_id' => 'nullable|exists:departments,id',
            'is_active' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors());
        }

        $studyMaterial->update($validator->validated());

        return $this->successResponse($studyMaterial, 'Study material updated successfully');
    }

    public function destroy(StudyMaterial $studyMaterial): JsonResponse
    {
        if (Storage::disk('public')->exists($studyMaterial->file_path)) {
            Storage::disk('public')->delete($studyMaterial->file_path);
        }

        $studyMaterial->delete();

        return $this->noContentResponse('Study material deleted successfully');
    }
}
