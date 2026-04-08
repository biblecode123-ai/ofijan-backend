<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the categories.
     */
    public function index(Request $request)
    {
        $query = Category::withCount('posts');

        // Show trashed for admin
        if ($request->user() && $request->user()->canPublishPosts() && $request->has('trashed')) {
            $query->withTrashed();
        }

        // Sorting
        $sortBy = $request->sort ?? 'name';
        $sortOrder = $request->order ?? 'asc';
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->per_page ?? 15;
        $categories = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $categories,
        ]);
    }

    /**
     * Display the specified category.
     */
    public function show(string $slug)
    {
        $category = Category::where('slug', $slug)
            ->with(['posts' => function ($query) {
                $query->published()->with(['author', 'categories']);
            }])
            ->first();

        if (! $category) {
            return response()->json([
                'success' => false,
                'message' => 'Category not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $category,
        ]);
    }

    /**
     * Store a newly created category.
     */
    public function store(Request $request)
    {
        // Check if user can publish posts
        if (! $request->user() || ! $request->user()->canPublishPosts()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Only Admin and Data Encoder can create categories.',
            ], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        // Generate slug
        $slug = Str::slug($request->name);
        $originalSlug = $slug;
        $counter = 1;

        while (Category::where('slug', $slug)->exists()) {
            $slug = $originalSlug.'-'.$counter;
            $counter++;
        }

        $validated['slug'] = $slug;

        $category = Category::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Category created successfully',
            'data' => $category,
        ], 201);
    }

    /**
     * Update the specified category.
     */
    public function update(Request $request, int $id)
    {
        // Check if user can publish posts
        if (! $request->user() || ! $request->user()->canPublishPosts()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Only Admin and Data Encoder can update categories.',
            ], 403);
        }

        $category = Category::find($id);

        if (! $category) {
            return response()->json([
                'success' => false,
                'message' => 'Category not found',
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
        ]);

        // Update slug if name changed
        if (isset($validated['name']) && $validated['name'] !== $category->name) {
            $slug = Str::slug($validated['name']);
            $originalSlug = $slug;
            $counter = 1;

            while (Category::where('slug', $slug)->where('id', '!=', $id)->exists()) {
                $slug = $originalSlug.'-'.$counter;
                $counter++;
            }

            $validated['slug'] = $slug;
        }

        $category->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Category updated successfully',
            'data' => $category,
        ]);
    }

    /**
     * Remove the specified category.
     */
    public function destroy(Request $request, int $id)
    {
        // Check if user can publish posts
        if (! $request->user() || ! $request->user()->canPublishPosts()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Only Admin and Data Encoder can delete categories.',
            ], 403);
        }

        $category = Category::find($id);

        if (! $category) {
            return response()->json([
                'success' => false,
                'message' => 'Category not found',
            ], 404);
        }

        // Soft delete (Laravel handles this via trait)
        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Category soft-deleted successfully',
        ]);
    }
}
