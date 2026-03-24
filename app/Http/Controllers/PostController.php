<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\StudentActivityLog;
use App\Services\AIManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * Display a listing of the posts.
     */
    public function index(Request $request)
    {
        $query = Post::with(['author', 'categories', 'tags', 'media']);

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        else {
            // Default to published only for public access
            $query->published();
        }

        // Filter by category
        if ($request->has('category')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Filter by tag
        if ($request->has('tag')) {
            $query->whereHas('tags', function ($q) use ($request) {
                $q->where('slug', $request->tag);
            });
        }

        // Featured posts
        if ($request->has('featured') && $request->featured) {
            $query->featured();
        }

        // Sorting
        $sortBy = $request->sort ?? 'published_at';
        $sortOrder = $request->order ?? 'desc';
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->per_page ?? 15;
        $posts = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $posts,
        ]);
    }

    /**
     * Display the specified post by slug or ID.
     */
    public function show(Request $request, string $slugOrId)
    {
        // Check if the parameter is numeric (ID) or string (slug)
        if (is_numeric($slugOrId)) {
            $post = Post::with([
                'author:id,name,email,avatar',
                'categories',
                'tags',
                'media',
                'comments' => function ($query) {
                $query->whereNull('parent_id')->with(['user', 'replies.user']);
            },
            ])->find($slugOrId);
        }
        else {
            $post = Post::with([
                'author:id,name,email,avatar',
                'categories',
                'tags',
                'media',
                'comments' => function ($query) {
                $query->whereNull('parent_id')->with(['user', 'replies.user']);
            },
            ])->where('slug', $slugOrId)->first();
        }

        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'Post not found',
            ], 404);
        }

        // Check if user has liked this post (only if user is authenticated)
        $post->is_liked = $request->user() ? $post->isLikedBy($request->user()) : false;

        // Get related posts
        $relatedPosts = $post->getRelatedPosts(5);

        return response()->json([
            'success' => true,
            'data' => $post,
            'related_posts' => $relatedPosts,
        ]);
    }

    /**
     * Store a newly created post.
     */
    public function store(Request $request)
    {
        // Check if user can publish posts
        if (!$request->user() || !$request->user()->canPublishPosts()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Only Admin and Data Encoder can publish posts.',
            ], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:500',
            'featured_image' => 'nullable|string',
            'status' => 'nullable|in:draft,published',
            'seo_title' => 'nullable|string|max:70',
            'seo_description' => 'nullable|string|max:160',
            'seo_keywords' => 'nullable|string|max:255',
            'is_featured' => 'nullable|boolean',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'exists:categories,id',
            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'exists:tags,id',
            'references' => 'nullable|string',
        ]);

        // Generate slug
        $slug = Str::slug($request->title);
        $originalSlug = $slug;
        $counter = 1;

        while (Post::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        $post = new Post($validated);
        $post->slug = $slug;
        $post->author_id = $request->user()->id;

        // Set published_at if status is published
        if ($request->status === 'published' && !$post->published_at) {
            $post->published_at = now();
        }

        // Use transaction to ensure data consistency
        DB::transaction(function () use ($post, $request) {
            $post->save();

            // Attach categories
            if ($request->has('category_ids')) {
                $post->categories()->attach($request->category_ids);
            }

            // Attach tags
            if ($request->has('tag_ids')) {
                $post->tags()->attach($request->tag_ids);
            }

            // Log activity
            StudentActivityLog::create([
                'student_id' => $request->user()->id,
                'activity_type' => 'post_creation',
                'description' => 'Created blog post: ' . $post->title,
                'reference_id' => $post->id,
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Post created successfully',
            'data' => $post->load(['author', 'categories', 'tags']),
        ], 201);
    }

    /**
     * Update the specified post.
     */
    public function update(Request $request, int $id)
    {
        // Check if user can publish posts
        if (!$request->user() || !$request->user()->canPublishPosts()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Only Admin and Data Encoder can update posts.',
            ], 403);
        }

        $post = Post::find($id);

        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'Post not found',
            ], 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'content' => 'sometimes|string',
            'excerpt' => 'nullable|string|max:500',
            'featured_image' => 'nullable|string',
            'status' => 'sometimes|in:draft,published',
            'seo_title' => 'nullable|string|max:70',
            'seo_description' => 'nullable|string|max:160',
            'seo_keywords' => 'nullable|string|max:255',
            'is_featured' => 'nullable|boolean',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'exists:categories,id',
            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'exists:tags,id',
            'references' => 'nullable|string',
        ]);

        // Update slug if title changed
        if (isset($validated['title']) && $validated['title'] !== $post->title) {
            $slug = Str::slug($validated['title']);
            $originalSlug = $slug;
            $counter = 1;

            while (Post::where('slug', $slug)->where('id', '!=', $id)->exists()) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }

            $validated['slug'] = $slug;
        }

        // Set published_at if status changed to published
        if (isset($validated['status']) && $validated['status'] === 'published' && !$post->published_at) {
            $validated['published_at'] = now();
        }

        $post->update($validated);

        // Update categories
        if ($request->has('category_ids')) {
            $post->categories()->sync($request->category_ids);
        }

        // Update tags
        if ($request->has('tag_ids')) {
            $post->tags()->sync($request->tag_ids);
        }

        return response()->json([
            'success' => true,
            'message' => 'Post updated successfully',
            'data' => $post->load(['author', 'categories', 'tags']),
        ]);
    }

    /**
     * Remove the specified post.
     */
    public function destroy(Request $request, int $id)
    {
        // Check if user can publish posts
        if (!$request->user() || !$request->user()->canPublishPosts()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Only Admin and Data Encoder can delete posts.',
            ], 403);
        }

        $post = Post::find($id);

        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'Post not found',
            ], 404);
        }

        $post->delete();

        return response()->json([
            'success' => true,
            'message' => 'Post deleted successfully',
        ]);
    }

    /**
     * Get featured posts for homepage.
     */
    public function featured()
    {
        $posts = Post::with(['author', 'categories'])
            ->published()
            ->featured()
            ->latest('published_at')
            ->limit(10)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $posts,
        ]);
    }

    /**
     * Get related posts for a specific post.
     *
     * @param  string  $slug
     * @return \Illuminate\Http\Response
     */
    public function related(string $slug)
    {
        $post = Post::where('slug', $slug)->first();

        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'Post not found',
            ], 404);
        }

        $relatedPosts = $post->getRelatedPosts(5);

        return response()->json([
            'success' => true,
            'data' => $relatedPosts,
        ]);
    }

    /**
     * Get all posts for admin panel (without pagination)
     *
     * @return \Illuminate\Http\Response
     */
    public function all(Request $request)
    {
        $query = Post::with(['author', 'categories', 'tags', 'media']);

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Sorting
        $sortBy = $request->sort ?? 'created_at';
        $sortOrder = $request->order ?? 'desc';
        $query->orderBy($sortBy, $sortOrder);

        $posts = $query->get();

        return response()->json([
            'success' => true,
            'data' => $posts,
        ]);
    }
    /**
     * Enhance blog content using AI.
     */
    public function enhanceBlog(Request $request, AIManager $aiManager)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:10000',
            'mode' => 'nullable|string|in:general,seo,professional,shorter',
        ]);

        $content = $validated['content'];
        $mode = $validated['mode'] ?? 'general';

        $result = $aiManager->enhanceContent($content, $mode);

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'data' => [
                    'enhanced_content' => $result['content'],
                    'provider' => $result['provider'],
                ]
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $result['message'],
        ], 500);
    }

    /**
     * Generate AI summary for a blog post.
     */
    public function generateSummary(int $id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'Post not found',
            ], 404);
        }

        // Use mock response for demo - replace with real AI call
        $summary = $this->generateMockSummary($post->content, $post->title);

        return response()->json([
            'success' => true,
            'summary' => $summary,
        ]);
    }

    /**
     * Generate study questions from blog post.
     */
    public function generateStudyQuestions(int $id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'Post not found',
            ], 404);
        }

        // Generate mock questions based on content
        $questions = [
            "What are the main concepts covered in this article about {$post->title}?",
            "How can students apply this knowledge in their studies?",
            "What are the key takeaways from this post?",
            "How does this content relate to exam preparation?",
            "What are the practical applications of these concepts?"
        ];

        return response()->json([
            'success' => true,
            'questions' => $questions,
        ]);
    }

    /**
     * Answer questions about a blog post via AI.
     */
    public function askAI(Request $request, int $id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'Post not found',
            ], 404);
        }

        $question = $request->input('question');

        if (!$question) {
            return response()->json([
                'success' => false,
                'message' => 'Question is required',
            ], 422);
        }

        // Generate mock answer - replace with real AI call
        $answer = $this->generateMockAnswer($question, $post->content);

        return response()->json([
            'success' => true,
            'answer' => $answer,
        ]);
    }

    /**
     * Helper to generate mock summary.
     */
    private function generateMockSummary(string $content, string $title): string
    {
        $excerpt = strlen($content) > 200 ? substr($content, 0, 200) . '...' : $content;

        return "## AI-Generated Summary\n\n**{$title}**\n\n{$excerpt}\n\n**Key Points:**\n1. This article covers important educational concepts\n2. The content provides valuable insights for students\n3. Practical applications are discussed throughout\n\n*This summary was generated by AI to help you quickly grasp the main ideas.*";
    }

    /**
     * Helper to generate mock answer.
     */
    private function generateMockAnswer(string $question, string $content): string
    {
        return "Based on the article, here's my answer to your question: \"{$question}\"\n\n" .
            "The content discusses key concepts that relate to your question. " .
            "For a more detailed explanation, please refer to the full article above. " .
            "If you need further clarification, feel free to ask more specific questions!";
    }
}
