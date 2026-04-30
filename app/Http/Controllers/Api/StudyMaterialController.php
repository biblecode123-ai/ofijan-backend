<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\StudyMaterial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class StudyMaterialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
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

        return response()->json([
            'success' => true,
            'data' => $materials
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:blueprint,short_note,book,other',
            'department_id' => 'nullable|exists:departments,id',
            'file' => 'required|file|mimes:pdf,doc,docx,ppt,pptx,txt,zip|max:51200', // max 50MB
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $file = $request->file('file');
        
        // Ensure standard unique naming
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
            'created_by' => auth()->id() ?? 1, // Fallback to 1 if not authenticated (for testing)
            'is_active' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Study material uploaded successfully',
            'data' => $material
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(StudyMaterial $studyMaterial)
    {
        if (!$studyMaterial->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Material not found or inactive'
            ], 404);
        }

        $studyMaterial->load(['department', 'creator']);

        return response()->json([
            'success' => true,
            'data' => $studyMaterial
        ]);
    }

    /**
     * Download the specified resource file.
     */
    public function download(StudyMaterial $studyMaterial)
    {
        if (!$studyMaterial->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Material not found or inactive'
            ], 404);
        }

        if (!Storage::disk('public')->exists($studyMaterial->file_path)) {
            return response()->json([
                'success' => false,
                'message' => 'File not found on server'
            ], 404);
        }

        // Increment download count
        $studyMaterial->increment('download_count');

        // Return file download
        return Storage::disk('public')->download(
            $studyMaterial->file_path, 
            $studyMaterial->original_filename ?? 'download.' . $studyMaterial->file_extension
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, StudyMaterial $studyMaterial)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'type' => 'sometimes|in:blueprint,short_note,book,other',
            'department_id' => 'nullable|exists:departments,id',
            'is_active' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $studyMaterial->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Study material updated successfully',
            'data' => $studyMaterial
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StudyMaterial $studyMaterial)
    {
        if (Storage::disk('public')->exists($studyMaterial->file_path)) {
            Storage::disk('public')->delete($studyMaterial->file_path);
        }

        $studyMaterial->delete();

        return response()->json([
            'success' => true,
            'message' => 'Study material deleted successfully'
        ]);
    }
}
