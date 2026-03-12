<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostMedia;
use Illuminate\Http\Request;

class PostMediaController extends Controller
{
    /**
     * Display media for a post.
     */
    public function index(int $postId)
    {
        $post = Post::find($postId);

        if (! $post) {
            return response()->json([
                'success' => false,
                'message' => 'Post not found',
            ], 404);
        }

        $media = $post->media()->orderBy('order')->get();

        return response()->json([
            'success' => true,
            'data' => $media,
        ]);
    }

    /**
     * Add media to a post.
     */
    public function store(Request $request, int $postId)
    {
        // Check if user can publish posts
        if (! $request->user() || ! $request->user()->canPublishPosts()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Only Admin and Data Encoder can add media.',
            ], 403);
        }

        $post = Post::find($postId);

        if (! $post) {
            return response()->json([
                'success' => false,
                'message' => 'Post not found',
            ], 404);
        }

        $validated = $request->validate([
            'media_type' => 'required|in:image,video,file',
            'media_url' => 'required|url',
            'caption' => 'nullable|string|max:255',
            'order' => 'nullable|integer|min:0',
        ]);

        $validated['post_id'] = $postId;

        $media = PostMedia::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Media added successfully',
            'data' => $media,
        ], 201);
    }

    /**
     * Update media.
     */
    public function update(Request $request, int $id)
    {
        // Check if user can publish posts
        if (! $request->user() || ! $request->user()->canPublishPosts()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Only Admin and Data Encoder can update media.',
            ], 403);
        }

        $media = PostMedia::find($id);

        if (! $media) {
            return response()->json([
                'success' => false,
                'message' => 'Media not found',
            ], 404);
        }

        $validated = $request->validate([
            'media_type' => 'sometimes|in:image,video,file',
            'media_url' => 'sometimes|string',
            'caption' => 'nullable|string|max:255',
            'order' => 'nullable|integer|min:0',
        ]);

        $media->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Media updated successfully',
            'data' => $media,
        ]);
    }

    /**
     * Delete media.
     */
    public function destroy(Request $request, int $id)
    {
        // Check if user can publish posts
        if (! $request->user() || ! $request->user()->canPublishPosts()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Only Admin and Data Encoder can delete media.',
            ], 403);
        }

        $media = PostMedia::find($id);

        if (! $media) {
            return response()->json([
                'success' => false,
                'message' => 'Media not found',
            ], 404);
        }

        $media->delete();

        return response()->json([
            'success' => true,
            'message' => 'Media deleted successfully',
        ]);
    }
}
