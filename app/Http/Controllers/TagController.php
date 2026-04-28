<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TagController extends Controller
{
    /**
     * Display a listing of the tags.
     */
    public function index(Request $request)
    {
        $query = Tag::withCount('posts');

        // Sorting
        $sortBy = $request->sort ?? 'name';
        $sortOrder = $request->order ?? 'asc';
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->per_page ?? 10;
        $tags = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $tags,
        ]);
    }

    /**
     * Display the specified tag.
     */
    public function show(string $slug)
    {
        $tag = Tag::where('slug', $slug)
            ->with(['posts' => function ($query) {
                $query->published()->with(['author', 'tags']);
            }])
            ->first();

        if (! $tag) {
            return response()->json([
                'success' => false,
                'message' => 'Tag not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $tag,
        ]);
    }

    /**
     * Store a newly created tag.
     */
    public function store(Request $request)
    {
        // Check if user can publish posts
        if (! $request->user() || ! $request->user()->canPublishPosts()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Only Admin and Data Encoder can create tags.',
            ], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Generate slug
        $slug = Str::slug($request->name);
        $originalSlug = $slug;
        $counter = 1;

        while (Tag::where('slug', $slug)->exists()) {
            $slug = $originalSlug.'-'.$counter;
            $counter++;
        }

        $validated['slug'] = $slug;

        $tag = Tag::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Tag created successfully',
            'data' => $tag,
        ], 201);
    }

    /**
     * Update the specified tag.
     */
    public function update(Request $request, int $id)
    {
        // Check if user can publish posts
        if (! $request->user() || ! $request->user()->canPublishPosts()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Only Admin and Data Encoder can update tags.',
            ], 403);
        }

        $tag = Tag::find($id);

        if (! $tag) {
            return response()->json([
                'success' => false,
                'message' => 'Tag not found',
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
        ]);

        // Update slug if name changed
        if (isset($validated['name']) && $validated['name'] !== $tag->name) {
            $slug = Str::slug($validated['name']);
            $originalSlug = $slug;
            $counter = 1;

            while (Tag::where('slug', $slug)->where('id', '!=', $id)->exists()) {
                $slug = $originalSlug.'-'.$counter;
                $counter++;
            }

            $validated['slug'] = $slug;
        }

        $tag->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Tag updated successfully',
            'data' => $tag,
        ]);
    }

    /**
     * Remove the specified tag.
     */
    public function destroy(Request $request, int $id)
    {
        // Check if user can publish posts
        if (! $request->user() || ! $request->user()->canPublishPosts()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Only Admin and Data Encoder can delete tags.',
            ], 403);
        }

        $tag = Tag::find($id);

        if (! $tag) {
            return response()->json([
                'success' => false,
                'message' => 'Tag not found',
            ], 404);
        }

        // Detach posts before deleting
        $tag->posts()->detach();
        $tag->delete();

        return response()->json([
            'success' => true,
            'message' => 'Tag deleted successfully',
        ]);
    }
}
