<?php

namespace App\Http\Controllers;

use App\Models\Template;
use App\Models\TemplateCategory;
use App\Models\TemplateDownload;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

/**
 * Template Controller
 * 
 * Manages PPT templates with premium access control.
 * Only premium users can download premium templates.
 */
class TemplateController extends Controller
{
    /**
     * List all templates (public access)
     * Returns template details without file paths
     */
    public function index(): JsonResponse
    {
        $templates = Template::with('category')
            ->select('id', 'title', 'description', 'category_id', 'preview_images', 'is_premium', 'downloads_count', 'created_at')
            ->get()
            ->map(function ($template) {
                return [
                    'id' => $template->id,
                    'title' => $template->title,
                    'description' => $template->description,
                    'category' => $template->category ? $template->category->name : 'Uncategorized',
                    'preview_images' => $template->getPreviewImagesArray(),
                    'is_premium' => $template->is_premium,
                    'downloads_count' => $template->downloads_count,
                    'created_at' => $template->created_at,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $templates,
        ]);
    }

    /**
     * Get single template details (public access)
     */
    public function show(int $id): JsonResponse
    {
        $template = Template::with('category')->find($id);

        if (!$template) {
            return response()->json([
                'success' => false,
                'message' => 'Template not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $template->id,
                'title' => $template->title,
                'description' => $template->description,
                'category' => [
                    'id' => $template->category->id,
                    'name' => $template->category->name,
                ],
                'preview_images' => $template->getPreviewImagesArray(),
                'is_premium' => $template->is_premium,
                'downloads_count' => $template->downloads_count,
                'created_at' => $template->created_at,
            ],
        ]);
    }

    /**
     * Get templates by category (public access)
     */
    public function getByCategory(int $categoryId): JsonResponse
    {
        $category = TemplateCategory::find($categoryId);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Category not found',
            ], 404);
        }

        $templates = Template::where('category_id', $categoryId)
            ->select('id', 'title', 'description', 'preview_images', 'is_premium', 'downloads_count', 'created_at')
            ->get()
            ->map(function ($template) {
                return [
                    'id' => $template->id,
                    'title' => $template->title,
                    'description' => $template->description,
                    'preview_images' => $template->getPreviewImagesArray(),
                    'is_premium' => $template->is_premium,
                    'downloads_count' => $template->downloads_count,
                    'created_at' => $template->created_at,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => [
                'category' => [
                    'id' => $category->id,
                    'name' => $category->name,
                ],
                'templates' => $templates,
            ],
        ]);
    }

    /**
     * Download template (premium check required)
     * Only premium users can download premium templates
     */
    public function download(int $id): JsonResponse
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Authentication required',
            ], 401);
        }

        $template = Template::find($id);

        if (!$template) {
            return response()->json([
                'success' => false,
                'message' => 'Template not found',
            ], 404);
        }

        // Check if template is premium
        if ($template->is_premium) {
            // Check if user has premium subscription
            if (!$user->isPremium()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Premium subscription required',
                    'error' => 'This is a premium template. Please upgrade your subscription to download.',
                ], 403);
            }
        }

        // Check if file exists
        $filePath = $template->file_path;
        if (!Storage::exists($filePath)) {
            return response()->json([
                'success' => false,
                'message' => 'Template file not found',
            ], 404);
        }

        // Record download
        try {
            TemplateDownload::create([
                'user_id' => $user->id,
                'template_id' => $template->id,
                'downloaded_at' => now(),
            ]);

            // Increment download count
            $template->incrementDownloads();

        } catch (\Illuminate\Database\UniqueConstraintViolationException $e) {
            // User already downloaded this template, that's fine
        }

        // Return secure download response
        return response()->json([
            'success' => true,
            'message' => 'Download ready',
            'data' => [
                'template_id' => $template->id,
                'title' => $template->title,
                'file_url' => route('templates.download.file', ['id' => $template->id]),
            ],
        ]);
    }

    /**
     * Serve file download securely
     * Uses signed URL or controller-based file serving
     */
    public function downloadFile(int $id)
    {
        $user = Auth::user();

        if (!$user) {
            abort(401, 'Authentication required');
        }

        $template = Template::find($id);

        if (!$template) {
            abort(404, 'Template not found');
        }

        // Verify premium access for premium templates
        if ($template->is_premium && !$user->isPremium()) {
            abort(403, 'Premium subscription required');
        }

        // Check if user has download record (validated they attempted download)
        $hasDownloaded = TemplateDownload::where('user_id', $user->id)
            ->where('template_id', $id)
            ->exists();

        if (!$hasDownloaded) {
            abort(403, 'Download not authorized. Use the download endpoint first.');
        }

        $filePath = $template->file_path;

        if (!Storage::exists($filePath)) {
            abort(404, 'File not found');
        }

        // Serve file securely
        return Storage::download($filePath, $template->title . '.pptx');
    }

    /**
     * Get user's downloaded templates
     */
    public function getUserDownloads(): JsonResponse
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Authentication required',
            ], 401);
        }

        $downloads = TemplateDownload::with('template.category')
            ->where('user_id', $user->id)
            ->orderBy('downloaded_at', 'desc')
            ->get()
            ->map(function ($download) {
                return [
                    'template_id' => $download->template_id,
                    'title' => $download->template->title,
                    'category' => $download->template->category->name,
                    'preview_images' => $download->template->getPreviewImagesArray(),
                    'downloaded_at' => $download->downloaded_at,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $downloads,
        ]);
    }

    /**
     * Store new template
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:template_categories,id',
            'is_premium' => 'boolean',
            'file' => 'required|file|max:20480', // 20MB max
            'preview_images' => 'nullable|array',
            'preview_images.*' => 'image|max:5120',
        ]);

        $data = $request->except(['file', 'preview_images']);

        // Handle PPTX file upload
        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('templates', 'public');
            $data['file_path'] = $path;
        }

        // Handle preview images
        $previewPaths = [];
        if ($request->hasFile('preview_images')) {
            foreach ($request->file('preview_images') as $image) {
                $previewPaths[] = $image->store('templates/previews', 'public');
            }
        }
        $data['preview_images'] = $previewPaths;

        $template = Template::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Template uploaded successfully',
            'data' => $template,
        ], 201);
    }

    /**
     * Update template
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $template = Template::find($id);

        if (!$template) {
            return response()->json([
                'success' => false,
                'message' => 'Template not found',
            ], 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'sometimes|required|exists:template_categories,id',
            'is_premium' => 'boolean',
            'file' => 'nullable|file|max:20480',
            'preview_images' => 'nullable|array',
            'preview_images.*' => 'image|max:5120',
        ]);

        $data = $request->except(['file', 'preview_images']);

        // Handle PPTX file update
        if ($request->hasFile('file')) {
            // Delete old file
            if ($template->file_path) {
                Storage::disk('public')->delete($template->file_path);
            }
            $data['file_path'] = $request->file('file')->store('templates', 'public');
        }

        // Handle preview images update
        if ($request->hasFile('preview_images')) {
            // Delete old previews
            if ($template->preview_images) {
                foreach ($template->preview_images as $oldPath) {
                    Storage::disk('public')->delete($oldPath);
                }
            }
            
            $previewPaths = [];
            foreach ($request->file('preview_images') as $image) {
                $previewPaths[] = $image->store('templates/previews', 'public');
            }
            $data['preview_images'] = $previewPaths;
        }

        $template->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Template updated successfully',
            'data' => $template,
        ]);
    }

    /**
     * Delete template
     */
    public function destroy(int $id): JsonResponse
    {
        $template = Template::find($id);

        if (!$template) {
            return response()->json([
                'success' => false,
                'message' => 'Template not found',
            ], 404);
        }

        // Delete files
        if ($template->file_path) {
            Storage::disk('public')->delete($template->file_path);
        }

        if ($template->preview_images) {
            foreach ($template->preview_images as $path) {
                Storage::disk('public')->delete($path);
            }
        }

        $template->delete();

        return response()->json([
            'success' => true,
            'message' => 'Template deleted successfully',
        ]);
    }
}
