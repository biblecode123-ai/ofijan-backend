<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Exam;
use App\Models\Post;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ApiBulkTest extends TestCase
{
    use DatabaseTransactions;

    /** @var User */
    private $admin;

    /** @var User */
    private $student;

    /** @var User */
    private $encoder;

    /** @var Post */
    private $testPost;

    /** @var Category */
    private $testCategory;

    /**
     * This test automatically finds EVERY route starting with 'api/'
     * and attempts to hit it based on the required role.
     *
     * Uses DatabaseTransactions to preserve existing data while rolling back test changes.
     */
    public function test_every_single_api_route()
    {
        // 1. Create our Test Actors
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->student = User::factory()->create(['role' => 'student']);
        $this->encoder = User::factory()->create(['role' => 'encoder']);

        // 2. Create test data for dynamic parameters
        $this->testPost = Post::first() ?? Post::factory()->create();
        $this->testCategory = Category::first() ?? Category::factory()->create();

        // Ensure we have an exam for testing
        $exam = Exam::first();
        if (!$exam) {
            $exam = Exam::factory()->create();
        }

        // Ensure we have a topic for testing
        $topic = Topic::first();
        if (!$topic) {
            $topic = Topic::factory()->create();
        }

        // 3. Get all registered routes
        $routes = Route::getRoutes();

        foreach ($routes as $route) {
            $uri = $route->uri();

            // Only test API routes, skip internal Laravel routes
            if (! str_starts_with($uri, 'api/')) {
                continue;
            }

            // Skip binary/stream routes or specific auth redirects if necessary
            if (str_contains($uri, 'auth/google')) {
                continue;
            }

            $method = $route->methods()[0];
            $processedUrl = $this->resolveDynamicParams($uri);

            // 4. Determine which user to use based on the URL path
            $actor = $this->getActorForRoute($uri);

            // 5. Execute the Request
            $response = $this->executeRequest($method, $processedUrl, $actor);

            // 6. Log Results with Status Icon, Method, and URL
            $status = $response->status();
            $icon = ($status >= 200 && $status < 300) ? '✅' : '❌';

            dump("$icon $method $processedUrl | Status: $status");

            // Basic assertion: Ensure it's not a 500 Server Error
            $this->assertNotEquals(500, $status, "Route /$uri crashed with 500 error.");
        }
    }

    /**
     * Determine which user (actor) to use based on the route URI.
     *
     * @param  string  $uri The route URI
     * @return User|null
     */
    private function getActorForRoute($uri)
    {
        if (str_contains($uri, 'api/admin')) {
            return $this->admin;
        }
        if (str_contains($uri, 'api/student')) {
            return $this->student;
        }
        if (str_contains($uri, 'api/encoder')) {
            return $this->encoder;
        }

        return null; // Guest for public routes
    }

    /**
     * Execute the HTTP request with the appropriate method.
     *
     * @param  string  $method HTTP method (GET, POST, PUT, DELETE)
     * @param  string  $url The processed URL with parameters
     * @param  User|null  $user The authenticated user or null for guest
     * @return \Illuminate\Foundation\Testing\TestResponse
     */
    private function executeRequest($method, $url, $user)
    {
        $request = $user ? $this->actingAs($user, 'api') : $this;
        $url = '/'.ltrim($url, '/');

        return match ($method) {
            'GET' => $request->getJson($url),
            'POST' => $request->postJson($url, $this->getDummyData($method, $url)),
            'PUT' => $request->putJson($url, $this->getDummyData($method, $url)),
            'PATCH' => $request->patchJson($url, $this->getDummyData($method, $url)),
            'DELETE' => $request->deleteJson($url),
            default => $request->getJson($url),
        };
    }

    /**
     * Get dummy data for POST and PUT requests.
     *
     * @param  string  $method HTTP method
     * @param  string  $url The route URL
     * @return array
     */
    private function getDummyData($method, $url)
    {
        // Generic dummy data to satisfy basic validation
        return [
            'name' => 'test',
            'title' => 'test title',
            'description' => 'test description',
            'email' => 'test@example.com',
            'password' => 'password123',
        ];
    }

    /**
     * Resolve dynamic parameters in the route URI.
     *
     * This helper replaces route placeholders with actual values from the database,
     * or creates new records using factories if no records exist.
     *
     * @param  string  $uri The route URI with placeholders
     * @return string The processed URL with resolved parameters
     */
    private function resolveDynamicParams($uri)
    {
        return preg_replace_callback('/\{([a-zA-Z_]+)\}/', function ($matches) {
            $param = $matches[1];

            return $this->resolveParam($param);
        }, $uri);
    }

    /**
     * Resolve a single parameter to its appropriate value.
     *
     * @param  string  $param The parameter name
     * @return int|string The resolved value
     */
    private function resolveParam($param)
    {
        return match ($param) {
            // Exam-related parameters
            'id', 'examId', 'exam' => $this->getExamId(),

            // Student-related parameters
            'studentId' => $this->getStudentId(),

            // Post-related parameters
            'slug' => $this->getSlug(),

            // Category-related parameters
            'categoryId', 'category' => $this->getCategoryId(),

            // Topic-related parameters
            'topicId', 'topic' => $this->getTopicId(),

            // Default fallback
            default => 1,
        };
    }

    /**
     * Get an exam ID from database or create a new one.
     *
     * @return int
     */
    private function getExamId()
    {
        $exam = Exam::first();
        if (!$exam) {
            $exam = Exam::factory()->create();
        }
        return $exam->id;
    }

    /**
     * Get a student user ID from database or create a new one.
     *
     * @return int
     */
    private function getStudentId()
    {
        $student = User::where('role', 'student')->first();
        if (!$student) {
            $student = User::factory()->create(['role' => 'student']);
        }
        return $student->id;
    }

    /**
     * Get a post slug - always returns a real slug from existing post.
     *
     * @return string
     */
    private function getSlug()
    {
        // Always use the testPost we created
        return $this->testPost->slug;
    }

    /**
     * Get a category ID - always returns a real ID from existing category.
     *
     * @return int
     */
    private function getCategoryId()
    {
        // Always use the testCategory we created
        return $this->testCategory->id;
    }

    /**
     * Get a topic ID from database or create a new one.
     *
     * @return int
     */
    private function getTopicId()
    {
        $topic = Topic::first();
        if (!$topic) {
            $topic = Topic::factory()->create();
        }
        return $topic->id;
    }
}
