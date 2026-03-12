<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostLike;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    /**
     * Like or unlike a post.
     */
    public function toggle(Request $request, int $postId)
    {
        // Check if user is authenticated
        if (! $request->user()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Please login to like posts.',
            ], 401);
        }

        $post = Post::find($postId);

        if (! $post) {
            return response()->json([
                'success' => false,
                'message' => 'Post not found',
            ], 404);
        }

        // Check if user already liked the post
        $existingLike = PostLike::where('post_id', $postId)
            ->where('user_id', $request->user()->id)
            ->first();

        if ($existingLike) {
            // Unlike - remove the like
            $existingLike->delete();

            return response()->json([
                'success' => true,
                'message' => 'Post unliked successfully',
                'liked' => false,
                'likes_count' => $post->likes()->count(),
            ]);
        } else {
            // Like - create new like
            PostLike::create([
                'post_id' => $postId,
                'user_id' => $request->user()->id,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Post liked successfully',
                'liked' => true,
                'likes_count' => $post->likes()->count(),
            ]);
        }
    }

    /**
     * Check if user has liked a post.
     */
    public function check(Request $request, int $postId)
    {
        if (! $request->user()) {
            return response()->json([
                'success' => true,
                'liked' => false,
            ]);
        }

        $liked = PostLike::where('post_id', $postId)
            ->where('user_id', $request->user()->id)
            ->exists();

        $post = Post::find($postId);

        return response()->json([
            'success' => true,
            'liked' => $liked,
            'likes_count' => $post ? $post->likes()->count() : 0,
        ]);
    }

    /**
     * Get all likes for a post.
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

        $likesCount = $post->likes()->count();

        // Only return user details if authenticated
        if ($request->user()) {
            $likes = $post->likes()->with('user:id,name,avatar')->get();
            
            return response()->json([
                'success' => true,
                'data' => $likes,
                'likes_count' => $likesCount,
            ]);
        }

        // For unauthenticated users, only return count (privacy)
        return response()->json([
            'success' => true,
            'likes_count' => $likesCount,
        ]);
    }
}
