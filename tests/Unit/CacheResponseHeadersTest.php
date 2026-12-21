<?php

namespace Tests\Unit;

use App\Http\Middleware\CacheResponseHeaders;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use PHPUnit\Framework\TestCase;

class CacheResponseHeadersTest extends TestCase
{
    private function runMiddleware(Request $request, Response $response): Response
    {
        $cache = new CacheResponseHeaders();
        $security = new SecurityHeaders();

        $cachedResponse = $cache->handle($request, fn () => $response);

        return $security->handle($request, fn () => $cachedResponse);
    }

    public function test_allowlisted_department_get_can_be_publicly_cached(): void
    {
        $request = Request::create('/api/v1/departments/list-all', 'GET');
        $response = $this->runMiddleware($request, new Response('{"departments":[]}'));

        $this->assertSame(200, $response->getStatusCode());
        $this->assertStringContainsString('public', $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('max-age=3600', $response->headers->get('Cache-Control'));
        $this->assertNotSame('', $response->headers->get('ETag'));
    }

    public function test_non_allowlisted_api_get_remains_no_store(): void
    {
        $request = Request::create('/api/v1/student/profile', 'GET');
        $response = $this->runMiddleware($request, new Response('{"name":"Student"}'));

        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('private', $response->headers->get('Cache-Control'));
    }

    public function test_allowlisted_department_supports_weak_etag_revalidation(): void
    {
        $body = '{"departments":[]}';
        $etag = '"' . md5($body) . '"';
        $request = Request::create('/api/v1/departments/list-all', 'GET', [], [], [], [
            'HTTP_IF_NONE_MATCH' => 'W/' . $etag,
        ]);

        $response = $this->runMiddleware($request, new Response($body));

        $this->assertSame(304, $response->getStatusCode());
        $this->assertStringContainsString('public', $response->headers->get('Cache-Control'));
        $this->assertSame($etag, $response->headers->get('ETag'));
    }

    public function test_non_get_api_request_remains_no_store(): void
    {
        $request = Request::create('/api/v1/departments/list-all', 'POST');
        $response = $this->runMiddleware($request, new Response('{"ok":true}'));

        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('private', $response->headers->get('Cache-Control'));
    }

    /**
     * These routes are authenticated or gated and must never inherit public
     * caching merely because their paths share a resource prefix.
     *
     * @dataProvider protectedRouteProvider
     */
    public function test_protected_resource_paths_are_not_publicly_cached(string $path): void
    {
        $request = Request::create($path, 'GET');
        $response = $this->runMiddleware($request, new Response('{"sensitive":true}'));

        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('private', $response->headers->get('Cache-Control'));
        $this->assertStringNotContainsString('public', $response->headers->get('Cache-Control'));
    }

    public static function protectedRouteProvider(): array
    {
        return [
            'authenticated leaderboard' => ['/api/v1/leaderboard'],
            'protected exam category search' => ['/api/v1/exam-categories/search'],
            'protected exam category detail' => ['/api/v1/exam-categories/7'],
            'protected topic questions' => ['/api/v1/topics/12/questions'],
            'gated public exam questions' => ['/api/v1/exams/public/12/questions'],
            'gated public exam detail' => ['/api/v1/exams/public/12'],
            'legacy protected topic questions' => ['/api/topics/12/questions'],
            'prefix lookalike' => ['/api/v1/departments-private'],
        ];
    }

    public function test_lightweight_homepage_most_attempted_endpoint_is_cacheable(): void
    {
        $request = Request::create('/api/v1/homepage/most-attempted', 'GET');
        $response = $this->runMiddleware($request, new Response('{"most_attempted_exams":[]}'));

        $this->assertStringContainsString('public', $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('max-age=60', $response->headers->get('Cache-Control'));
    }

    public function test_lightweight_homepage_departments_endpoint_is_cacheable(): void
    {
        $request = Request::create('/api/v1/homepage/departments', 'GET');
        $response = $this->runMiddleware($request, new Response('{"departments":[]}'));

        $this->assertStringContainsString('public', $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('max-age=60', $response->headers->get('Cache-Control'));
    }

    public function test_public_exam_category_listing_remains_cacheable(): void
    {
        $request = Request::create('/api/v1/exams/public/category/7', 'GET');
        $response = $this->runMiddleware($request, new Response('{"exams":[]}'));

        $this->assertStringContainsString('public', $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('max-age=300', $response->headers->get('Cache-Control'));
    }
}
