<?php

namespace App\Http\Middleware;

use App\Models\Exam;
use App\Models\ExamCategory;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckExamCategoryAuth
{
    protected array $protectedCategories = ['quiz', 'real-exam'];

    public function handle(Request $request, Closure $next): Response
    {
        $id = $request->route('id');
        $slug = $request->route('slug');
        $categoryId = $request->route('categoryId');

        if ($slug) {
            if ($this->isProtectedCategory($slug)) {
                return $this->requireAuth();
            }

            return $next($request);
        }

        if ($categoryId) {
            $category = ExamCategory::find($categoryId);
            if ($category && $this->isProtectedCategory($category->slug ?? $category->category_name ?? '')) {
                return $this->requireAuth();
            }
        }

        if ($id) {
            $category = ExamCategory::find($id);
            if ($category && $this->isProtectedCategory($category->slug ?? $category->category_name ?? '')) {
                return $this->requireAuth();
            }

            $exam = Exam::find($id);
            if ($exam && $this->isProtectedCategory($exam->category?->slug ?? $exam->category?->category_name ?? '')) {
                return $this->requireAuth();
            }
        }

        return $next($request);
    }

    protected function isProtectedCategory(string $name): bool
    {
        $normalized = strtolower(trim($name));

        return in_array($normalized, $this->protectedCategories);
    }

    protected function requireAuth(): Response
    {
        if (! Auth::check()) {
            return response()->json([
                'message' => 'Unauthenticated. Please login to access this resource.',
            ], 401);
        }

        return response()->json([
            'message' => 'Unauthorized. You do not have permission to access this exam category.',
        ], 403);
    }
}
