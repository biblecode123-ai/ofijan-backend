<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostComment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Display comments for a post.
     */
    public function index(Request $request, int $postId)
    {
        $post = Post::find($postId);

        if (! $post) {
            return response()->json([
                'success' => false,
                'message' => 'Post not found',
            ], 404);
        }

        // Get top-level comments with replies
        $comments = PostComment::where('post_id', $postId)
            ->whereNull('parent_id')
            ->with(['user:id,name,avatar', 'replies.user:id,name,avatar'])
            ->orderBy('created_at', 'desc')
            ->paginate($request->per_page ?? 10);

        return response()->json([
            'success' => true,
            'data' => $comments,
            'comments_count' => $post->comments()->count(),
        ]);
    }

    /**
     * Store a new comment on a post.
     */
    public function store(Request $request, int $postId)
    {
        // Check if user is authenticated
        if (! $request->user()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Please login to comment.',
            ], 401);
        }

        $post = Post::find($postId);

        if (! $post) {
            return response()->json([
                'success' => false,
                'message' => 'Post not found',
            ], 404);
        }

        $validated = $request->validate([
            'comment' => 'required|string|max:1000',
            'parent_id' => 'nullable|exists:post_comments,id',
        ]);

        // If parent_id is provided, verify it belongs to the same post
        if (! empty($validated['parent_id'])) {
            $parentComment = PostComment::where('id', $validated['parent_id'])
                ->where('post_id', $postId)
                ->first();

            if (! $parentComment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parent comment not found for this post',
                ], 404);
            }
        }

        $comment = PostComment::create([
            'post_id' => $postId,
            'user_id' => $request->user()->id,
            'comment' => $validated['comment'],
            'parent_id' => $validated['parent_id'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Comment added successfully',
            'data' => $comment->load('user:id,name,avatar'),
        ], 201);
    }

    /**
     * Update a comment.
     */
    public function update(Request $request, int $id)
    {
        // Check if user is authenticated
        if (! $request->user()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Please login to update comments.',
            ], 401);
        }

        $comment = PostComment::find($id);

        if (! $comment) {
            return response()->json([
                'success' => false,
                'message' => 'Comment not found',
            ], 404);
        }

        // Check if user owns the comment or is admin
        if ($comment->user_id !== $request->user()->id && $request->user()->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. You can only edit your own comments.',
            ], 403);
        }

        $validated = $request->validate([
            'comment' => 'required|string|max:1000',
        ]);

        $comment->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Comment updated successfully',
            'data' => $comment->load('user:id,name,avatar'),
        ]);
    }

    /**
     * Delete a comment.
     */
    public function destroy(Request $request, int $id)
    {
        // Check if user is authenticated
        if (! $request->user()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Please login to delete comments.',
            ], 401);
        }

        $comment = PostComment::find($id);

        if (! $comment) {
            return response()->json([
                'success' => false,
                'message' => 'Comment not found',
            ], 404);
        }

        // Check if user owns the comment or is admin
        if ($comment->user_id !== $request->user()->id && $request->user()->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. You can only delete your own comments.',
            ], 403);
        }

        // Delete replies first
        $comment->replies()->delete();
        $comment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Comment deleted successfully',
        ]);
    }
}
