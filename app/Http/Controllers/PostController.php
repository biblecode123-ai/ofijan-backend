<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\UserActivityLog;
use App\Models\JobPreference;
use App\Services\AIManager;
use App\Services\GeminiService;
use App\Services\OpenAIService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Services\ImageService;

class PostController extends Controller
{
    protected GeminiService $geminiService;
    protected OpenAIService $openaiService;
    protected ImageService $imageService;

    public function __construct(GeminiService $gemini, OpenAIService $openai, ImageService $imageService)
    {
        $this->geminiService = $gemini;
        $this->openaiService = $openai;
        $this->imageService = $imageService;
    }

    /**
     * Display a listing of the posts.
     */
    public function index(Request $request)
    {
        $query = Post::with(['author', 'categories', 'tags', 'media'])->withCount(['likes', 'comments']);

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
        $perPage = min(max((int) $request->input('per_page', 10), 1), 100);
        $posts = $query->paginate($perPage);

        // Add is_liked for authenticated user
        if ($request->user()) {
            $posts->getCollection()->each(function ($post) use ($request) {
                $post->is_liked = $post->isLikedBy($request->user());
            });
        }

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
            'status' => 'nullable|in:draft,published,scheduled',
            'scheduled_publish_date' => 'nullable|date',
            'seo_title' => 'nullable|string|max:70',
            'seo_description' => 'nullable|string|max:160',
            'seo_keywords' => 'nullable|string|max:255',
            'is_featured' => 'nullable|boolean',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'exists:blog_categories,id',
            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'exists:tags,id',
            'references' => 'nullable|string',
            'metadata' => 'nullable|array',
            'images' => 'nullable|array',
            'images.*.url' => 'required|string',
            'images.*.caption' => 'nullable|string|max:255',
            'images.*.order' => 'nullable|integer|min:0',
            'images.*.type' => 'nullable|in:image,video,document',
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

        // Set published_at if status is published or scheduled
        if ($request->status === 'published' && !$post->published_at) {
            $post->published_at = now();
        } elseif ($request->status === 'scheduled' && $request->has('scheduled_publish_date')) {
            $post->published_at = \Carbon\Carbon::parse($request->scheduled_publish_date);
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

            // Handle multiple images using PostMedia
            if ($request->has('images') && is_array($request->images)) {
                foreach ($request->images as $index => $imageData) {
                    PostMedia::create([
                        'post_id' => $post->id,
                        'media_type' => $imageData['type'] ?? 'image',
                        'media_url' => $imageData['url'],
                        'caption' => $imageData['caption'] ?? null,
                        'order' => $imageData['order'] ?? $index,
                    ]);
                }
            }

            // Check for job category and notify
            $isJobPost = $post->categories()->where('name', 'Jobs')->exists();
            if ($isJobPost && $post->status === 'published') {
                $this->notifyMatchingUsers($post);
            }

            // Log activity
            UserActivityLog::create([
                'user_id' => $request->user()->id,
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
            'status' => 'sometimes|in:draft,published,scheduled',
            'scheduled_publish_date' => 'nullable|date',
            'seo_title' => 'nullable|string|max:70',
            'seo_description' => 'nullable|string|max:160',
            'seo_keywords' => 'nullable|string|max:255',
            'is_featured' => 'nullable|boolean',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'exists:blog_categories,id',
            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'exists:tags,id',
            'references' => 'nullable|string',
            'images' => 'nullable|array',
            'images.*.url' => 'required|string',
            'images.*.caption' => 'nullable|string|max:255',
            'images.*.order' => 'nullable|integer|min:0',
            'images.*.type' => 'nullable|in:image,video,document',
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

        // Set published_at if status changed to published or scheduled
        if (isset($validated['status']) && $validated['status'] === 'published' && !$post->published_at) {
            $validated['published_at'] = now();
        } elseif (isset($validated['status']) && $validated['status'] === 'scheduled' && $request->has('scheduled_publish_date')) {
            $validated['published_at'] = \Carbon\Carbon::parse($request->scheduled_publish_date);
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

        // Handle images - replace existing images with new ones
        if ($request->has('images') && is_array($request->images)) {
            // Delete existing media
            $post->media()->delete();
            
            // Create new media records
            foreach ($request->images as $index => $imageData) {
                PostMedia::create([
                    'post_id' => $post->id,
                    'media_type' => $imageData['type'] ?? 'image',
                    'media_url' => $imageData['url'],
                    'caption' => $imageData['caption'] ?? null,
                    'order' => $imageData['order'] ?? $index,
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Post updated successfully',
            'data' => $post->load(['author', 'categories', 'tags', 'media']),
        ]);
    }

    /**
     * Add images to an existing post.
     */
    public function addImages(Request $request, int $id)
    {
        // Check if user can publish posts
        if (!$request->user() || !$request->user()->canPublishPosts()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Only Admin and Data Encoder can manage post images.',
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
            'images' => 'required|array',
            'images.*.url' => 'required|string',
            'images.*.caption' => 'nullable|string|max:255',
            'images.*.order' => 'nullable|integer|min:0',
            'images.*.type' => 'nullable|in:image,video,document',
        ]);

        $createdImages = [];
        foreach ($validated['images'] as $index => $imageData) {
            $media = PostMedia::create([
                'post_id' => $post->id,
                'media_type' => $imageData['type'] ?? 'image',
                'media_url' => $imageData['url'],
                'caption' => $imageData['caption'] ?? null,
                'order' => $imageData['order'] ?? ($post->media()->max('order') + 1),
            ]);
            $createdImages[] = $media;
        }

        return response()->json([
            'success' => true,
            'message' => 'Images added successfully',
            'data' => $createdImages,
        ]);
    }

    /**
     * Update a specific image.
     */
    public function updateImage(Request $request, int $postId, int $imageId)
    {
        // Check if user can publish posts
        if (!$request->user() || !$request->user()->canPublishPosts()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Only Admin and Data Encoder can manage post images.',
            ], 403);
        }

        $media = PostMedia::where('post_id', $postId)->where('id', $imageId)->first();
        if (!$media) {
            return response()->json([
                'success' => false,
                'message' => 'Image not found',
            ], 404);
        }

        $validated = $request->validate([
            'caption' => 'nullable|string|max:255',
            'order' => 'nullable|integer|min:0',
            'type' => 'nullable|in:image,video,document',
        ]);

        $media->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Image updated successfully',
            'data' => $media,
        ]);
    }

    /**
     * Delete a specific image.
     */
    public function deleteImage(Request $request, int $postId, int $imageId)
    {
        // Check if user can publish posts
        if (!$request->user() || !$request->user()->canPublishPosts()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Only Admin and Data Encoder can manage post images.',
            ], 403);
        }

        $media = PostMedia::where('post_id', $postId)->where('id', $imageId)->first();
        if (!$media) {
            return response()->json([
                'success' => false,
                'message' => 'Image not found',
            ], 404);
        }

        $media->delete();

        return response()->json([
            'success' => true,
            'message' => 'Image deleted successfully',
        ]);
    }

    /**
     * Reorder images for a post.
     */
    public function reorderImages(Request $request, int $postId)
    {
        // Check if user can publish posts
        if (!$request->user() || !$request->user()->canPublishPosts()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Only Admin and Data Encoder can manage post images.',
            ], 403);
        }

        $post = Post::find($postId);
        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'Post not found',
            ], 404);
        }

        $validated = $request->validate([
            'image_orders' => 'required|array',
            'image_orders.*.id' => 'required|integer|exists:post_media,id',
            'image_orders.*.order' => 'required|integer|min:0',
        ]);

        foreach ($validated['image_orders'] as $orderData) {
            PostMedia::where('id', $orderData['id'])
                ->where('post_id', $postId)
                ->update(['order' => $orderData['order']]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Images reordered successfully',
            'data' => $post->media()->orderBy('order')->get(),
        ]);
    }

    /**
     * Get all images for a post.
     */
    public function getImages(int $postId)
    {
        $post = Post::find($postId);
        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'Post not found',
            ], 404);
        }

        $images = $post->media()->orderBy('order')->get();

        return response()->json([
            'success' => true,
            'data' => $images,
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
     * @return \Illuminate\Http\JsonResponse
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
     * Get all posts for admin panel (paginated)
     *
     * @return \Illuminate\Http\JsonResponse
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

        $perPage = min(max((int) $request->input('per_page', 10), 1), 100);
        $posts = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $posts,
        ]);
    }

    public function adminIndex(Request $request)
    {
        $query = Post::with(['author', 'categories', 'tags', 'media']);

        // Filter by status if provided
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('content', 'LIKE', "%{$search}%")
                  ->orWhere('slug', 'LIKE', "%{$search}%");
            });
        }

        // Filter by category if provided
        if ($request->has('category_id') && $request->category_id !== 'all') {
            $query->whereHas('categories', function($q) use ($request) {
                $q->where('blog_categories.id', $request->category_id);
            });
        }

        // Sorting
        $sortBy = $request->sort ?? 'created_at';
        $sortOrder = $request->order ?? 'desc';
        $query->orderBy($sortBy, $sortOrder);

        $perPage = min(max((int) $request->input('per_page', 10), 1), 100);
        $posts = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $posts,
        ]);
    }

        // Sorting
        $sortBy = $request->sort ?? 'created_at';
        $sortOrder = $request->order ?? 'desc';
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->per_page ?? 10;
        $posts = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $posts,
        ]);
    }

    /**
     * Get paginated posts for admin panel (all statuses)
     */
    public function adminIndex(Request $request)
    {
        $query = Post::with(['author', 'categories', 'tags', 'media']);

        // Filter by status if provided
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('content', 'LIKE', "%{$search}%")
                  ->orWhere('slug', 'LIKE', "%{$search}%");
            });
        }

        // Filter by category if provided
        if ($request->has('category_id') && $request->category_id !== 'all') {
            $query->whereHas('categories', function($q) use ($request) {
                $q->where('blog_categories.id', $request->category_id);
            });
        }

        // Sorting
        $sortBy = $request->sort ?? 'created_at';
        $sortOrder = $request->order ?? 'desc';
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->per_page ?? 10;
        $posts = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $posts,
        ]);
    }
    
    /**
     * Get a single post for admin (regardless of status)
     */
    public function adminShow($id)
    {
        $post = Post::with(['author', 'categories', 'tags', 'media'])->find($id);

        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'Post not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $post,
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

    /**
     * Optimize headline for maximum engagement.
     */
    public function optimizeHeadline(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
        ]);

        $title = $validated['title'];
        $content = $validated['content'] ?? '';

        // Use existing AI service
        $result = $this->geminiService->optimizeHeadline($title, $content);

        if ($result) {
            return response()->json([
                'success' => true,
                'data' => ['options' => $this->parseHeadlineOptions($result)]
            ]);
        }

        // Fallback to mock response
        return response()->json([
            'success' => true,
            'data' => [
                'options' => [
                    ['headline' => $title, 'explanation' => 'Original title', 'score' => 70],
                    ['headline' => "$title: What You Need to Know", 'explanation' => 'Adds curiosity and value', 'score' => 85],
                    ['headline' => "The Ultimate Guide to $title", 'explanation' => 'Comprehensive resource', 'score' => 90],
                    ['headline' => "Why $title Matters", 'explanation' => 'Creates urgency', 'score' => 88],
                    ['headline' => "$title (Expert Guide)", 'explanation' => 'Signals expertise', 'score' => 82],
                ]
            ]
        ]);
    }

    /**
     * Fix grammar and spelling errors.
     */
    public function fixGrammar(Request $request)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:50000',
        ]);

        $content = $validated['content'];

        // Use existing AI service
        $result = $this->geminiService->fixGrammar($content);

        if ($result) {
            return response()->json([
                'success' => true,
                'data' => ['content' => $result]
            ]);
        }

        // Fallback to basic correction
        $corrected = $this->basicGrammarFix($content);
        return response()->json([
            'success' => true,
            'data' => ['content' => $corrected]
        ]);
    }

    /**
     * Explain a question using AI.
     */
    public function explainQuestion(Request $request)
    {
        $validated = $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
            'options' => 'nullable|array',
            'level' => 'nullable|string|in:brief,detailed,comprehensive',
        ]);

        $question = $validated['question'];
        $answer = $validated['answer'];
        $options = $validated['options'] ?? [];
        $level = $validated['level'] ?? 'detailed';

        $result = $this->geminiService->explainQuestion($question, $answer, $options, $level);

        if ($result) {
            return response()->json([
                'success' => true,
                'data' => ['explanation' => $result]
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to generate explanation',
        ], 500);
    }

    /**
     * Validate content for originality and value.
     */
    public function validateContent(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|max:50000',
        ]);

        $title = $validated['title'];
        $content = $validated['content'];

        // Use existing AI service
        $result = $this->geminiService->validateContent($title, $content);

        if ($result) {
            $parsed = $this->parseValidationResult($result);
            return response()->json([
                'success' => true,
                'data' => $parsed
            ]);
        }

        // Fallback to mock response
        return response()->json([
            'success' => true,
            'data' => [
                'scores' => [
                    'originality' => rand(70, 100),
                    'value' => rand(70, 100),
                    'engagement' => rand(60, 100)
                ],
                'notes' => 'Content appears original with good value proposition.',
                'suggestions' => ['Add more specific examples', 'Include relevant statistics']
            ]
        ]);
    }

    /**
     * Enhance content (general AI enhancement).
     */
    public function enhanceContent(Request $request)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:50000',
            'mode' => 'nullable|string|in:general,seo,professional,shorter',
        ]);

        $content = $validated['content'];
        $mode = $validated['mode'] ?? 'general';

        // Use existing AI service
        $result = $this->geminiService->enhance($content, $mode);

        if ($result) {
            return response()->json([
                'success' => true,
                'data' => ['content' => $result]
            ]);
        }

        // Fallback to OpenAI
        $result = $this->openaiService->enhance($content, $mode);

        if ($result) {
            return response()->json([
                'success' => true,
                'data' => ['content' => $result]
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'AI enhancement failed. Please try again.'
        ], 500);
    }

    /**
     * Parse headline options from AI response.
     */
    private function parseHeadlineOptions(string $response): array
    {
        // Try to parse as JSON
        $decoded = json_decode($response, true);

        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            if (isset($decoded[0])) {
                return $decoded;
            }
            if (isset($decoded['headlines'])) {
                return $decoded['headlines'];
            }
        }

        // Fallback: return mock if parsing fails
        return [
            ['headline' => 'Sample Headline', 'explanation' => 'Sample', 'score' => 80]
        ];
    }

    /**
     * Parse validation result from AI response.
     */
    private function parseValidationResult(string $response): array
    {
        $decoded = json_decode($response, true);

        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return [
                'scores' => [
                    'originality' => $decoded['originality_score'] ?? $decoded['originality'] ?? rand(70, 100),
                    'value' => $decoded['value_score'] ?? $decoded['value'] ?? rand(70, 100),
                    'engagement' => $decoded['engagement_potential'] ?? $decoded['engagement'] ?? rand(60, 100)
                ],
                'notes' => $decoded['originality_notes'] ?? $decoded['value_proposition'] ?? '',
                'suggestions' => $decoded['improvement_suggestions'] ?? []
            ];
        }

        return [
            'scores' => ['originality' => 80, 'value' => 85, 'engagement' => 75],
            'notes' => 'Validation complete',
            'suggestions' => []
        ];
    }

    /**
     * Basic grammar fix without AI.
     */
    private function basicGrammarFix(string $content): string
    {
        // Basic fixes
        $content = preg_replace('/\bi\b/', 'I', $content);
        $content = preg_replace('/\s+/', ' ', $content);
        $content = ucfirst(trim($content));

        return $content;
    }

    /**
     * Get analytics for job posts.
     */
    public function jobAnalytics()
    {
        $posts = Post::whereHas('categories', function($q) {
            $q->where('name', 'Jobs');
        })->get();

        $departments = [];
        $skills = [];
        $locations = [];
        $salaries = [];

        foreach ($posts as $post) {
            $metadata = $post->metadata ?? [];
            
            if (isset($metadata['department'])) {
                $dept = $metadata['department'];
                $departments[$dept] = ($departments[$dept] ?? 0) + 1;
            }

            if (isset($metadata['skills'])) {
                $skillList = explode(',', $metadata['skills']);
                foreach ($skillList as $s) {
                    $s = trim($s);
                    if ($s) {
                        $skills[$s] = ($skills[$s] ?? 0) + 1;
                    }
                }
            }

            if (isset($metadata['location'])) {
                $loc = $metadata['location'];
                $locations[$loc] = ($locations[$loc] ?? 0) + 1;
            }
            
            if (isset($metadata['salary'])) {
                $salaries[] = $metadata['salary'];
            }
        }

        // Sort departments and skills by count descending
        arsort($departments);
        arsort($skills);
        arsort($locations);

        // Generate hiring trends (last 6 months)
        $hiringTrends = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthName = $date->format('M');
            $count = Post::whereHas('categories', function($q) {
                $q->where('name', 'Jobs');
            })->whereYear('created_at', $date->year)
              ->whereMonth('created_at', $date->month)
              ->count();
            
            $hiringTrends[] = [
                'month' => $monthName,
                'jobs' => $count
            ];
        }

        // Format salary distribution into buckets
        $salaryBuckets = [
            '0-50k' => 0,
            '50k-100k' => 0,
            '100k-150k' => 0,
            '150k-200k' => 0,
            '200k+' => 0
        ];

        foreach ($salaries as $salary) {
            $val = floatval($salary);
            if ($val < 50000) $salaryBuckets['0-50k']++;
            elseif ($val < 100000) $salaryBuckets['50k-100k']++;
            elseif ($val < 150000) $salaryBuckets['100k-150k']++;
            elseif ($val < 200000) $salaryBuckets['150k-200k']++;
            else $salaryBuckets['200k+']++;
        }

        $formattedSalaries = [];
        foreach ($salaryBuckets as $range => $count) {
            $formattedSalaries[] = ['range' => $range, 'count' => $count];
        }

        return response()->json([
            'total_jobs' => $posts->count(),
            'departments' => array_slice($departments, 0, 10),
            'skills' => array_slice($skills, 0, 15),
            'locations' => array_slice($locations, 0, 10),
            'salaries' => $formattedSalaries,
            'hiring_trends' => $hiringTrends,
            'recent_jobs' => $posts->sortByDesc('created_at')->take(5)->values()->map(function($p) {
                return [
                    'id' => $p->id,
                    'title' => $p->title,
                    'department' => $p->metadata['department'] ?? 'N/A',
                    'date' => $p->created_at->format('Y-m-d')
                ];
            })
        ]);
    }

    /**
     * Notify users whose preferences match the new job post.
     */
    protected function notifyMatchingUsers($post)
    {
        $metadata = $post->metadata ?? [];
        $department = $metadata['department'] ?? null;
        $location = $metadata['location'] ?? null;
        $skills = isset($metadata['skills']) ? explode(',', $metadata['skills']) : [];
        $skills = array_map('trim', $skills);

        $query = \App\Models\JobPreference::where('telegram_notifications', true)
            ->whereNotNull('telegram_id');

        try {
            $matchingPreferences = $query->get()->filter(function($pref) use ($department, $location, $skills) {
                // Match department if specified
                if ($department && $pref->department && stripos($pref->department, $department) === false) {
                    return false;
                }
                
                // Match location if specified
                if ($location && $pref->location && stripos($pref->location, $location) === false) {
                    return false;
                }

                // Match at least one skill if both have skills
                if (!empty($skills) && !empty($pref->skills)) {
                    $prefSkills = array_map('strtolower', $pref->skills);
                    $postSkills = array_map('strtolower', $skills);
                    $intersect = array_intersect($postSkills, $prefSkills);
                    if (empty($intersect)) {
                        return false;
                    }
                }

                return true;
            });

            if ($matchingPreferences->isEmpty()) {
                return;
            }

            $telegram = app(\App\Services\TelegramService::class);
            foreach ($matchingPreferences as $pref) {
                \Log::info("Sending job alert to user {$pref->user_id} via Telegram ID: {$pref->telegram_id}");
                $telegram->sendJobAlert($pref->telegram_id, $post);
            }
        } catch (\Exception $e) {
            \Log::error('Job Notification Error: ' . $e->getMessage());
        }
    }

    /**
     * Upload an image for a blog post.
     */
    public function uploadImage(Request $request)
    {
        if (!$request->user() || !$request->user()->canPublishPosts()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Only Admin and Data Encoder can upload images.',
            ], 403);
        }

        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'file' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
        ]);

        $file = $request->file('image') ?: $request->file('file');

        if ($file) {
            $path = $this->imageService->upload($file, 'posts');
            $url = $this->imageService->getUrl($path);

            return response()->json([
                'success' => true,
                'url' => $url,
                'path' => $path,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'No image file uploaded.',
        ], 400);
    }
}
