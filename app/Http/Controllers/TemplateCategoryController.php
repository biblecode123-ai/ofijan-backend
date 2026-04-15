<?php

namespace App\Http\Controllers;

use App\Models\TemplateCategory;
use Illuminate\Http\JsonResponse;

/**
 * Template Category Controller
 * 
 * Manages template categories (public access)
 */
class TemplateCategoryController extends Controller
{
    /**
     * List all template categories
     */
    public function index(): JsonResponse
    {
        $categories = TemplateCategory::withCount('templates')
            ->get()
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'description' => $category->description,
                    'templates_count' => $category->templates_count,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $categories,
        ]);
    }

    /**
     * Get single category
     */
    public function show(int $id): JsonResponse
    {
        $category = TemplateCategory::withCount('templates')->find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Category not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'description' => $category->description,
                'templates_count' => $category->templates_count,
            ],
        ]);
    }
}
