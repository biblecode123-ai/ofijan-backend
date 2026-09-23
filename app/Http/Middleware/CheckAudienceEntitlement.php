<?php

namespace App\Http\Middleware;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\StudyMaterial;
use App\Services\EntitlementService;
use Closure;
use Illuminate\Http\Request;

class CheckAudienceEntitlement
{
    /**
     * Handle an incoming request.
     *
     * Resolves the content model from the route (exam, study material, or an
     * exam attempt for submit routes) and denies access when the user's
     * entitlement does not cover the content's audience.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user('sanctum') ?? $request->user();

        $model = $this->resolveModel($request);

        // No content model found in the route — nothing to gate (e.g. list routes).
        if ($model === null) {
            return $next($request);
        }

        $audience = $model->audience ?? 'public';

        if (! EntitlementService::canAccess($user, $audience, $model)) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have the required subscription plan to access this content.',
                'error_code' => 'INSUFFICIENT_ENTITLEMENT',
            ], 403);
        }

        return $next($request);
    }

    /**
     * Resolve the gated content model from the current route.
     *
     * Handles:
     *  - {exam} route-model binding (numeric or bound model)
     *  - {studyMaterial} / {study_material} route-model binding
     *  - {id} routes for exams and study materials
     *  - {id} routes on /attempt/ submit endpoints (id is an ExamAttempt id)
     */
    private function resolveModel(Request $request)
    {
        $exam = $request->route('exam');
        if ($exam) {
            return is_numeric($exam) ? Exam::find($exam) : $exam;
        }

        $material = $request->route('studyMaterial') ?? $request->route('study_material');
        if ($material) {
            return is_numeric($material) ? StudyMaterial::find($material) : $material;
        }

        $id = $request->route('id');
        if ($id && is_numeric($id)) {
            $path = $request->path();

            // Submit-attempt routes pass an ATTEMPT id, not an exam id.
            if (str_contains($path, 'attempt')) {
                $attempt = ExamAttempt::find($id);

                return $attempt ? Exam::find($attempt->exam_id) : null;
            }

            if (str_contains($path, 'study-material')) {
                return StudyMaterial::find($id);
            }

            if (str_contains($path, 'exam')) {
                return Exam::find($id);
            }
        }

        return null;
    }
}
