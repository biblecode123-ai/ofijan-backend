<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckAudienceEntitlement
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // Try to get the model from the route
        $exam = $request->route('exam');
        $studyMaterial = $request->route('study_material');

        $audience = 'public'; // default to public if nothing found, or we could handle differently

        if ($exam) {
            if (is_numeric($exam)) {
                $exam = \App\Models\Exam::find($exam);
            }
            $audience = $exam ? ($exam->audience ?? 'public') : 'public';
        } elseif ($studyMaterial) {
            if (is_numeric($studyMaterial)) {
                $studyMaterial = \App\Models\StudyMaterial::find($studyMaterial);
            }
            $audience = $studyMaterial ? ($studyMaterial->audience ?? 'public') : 'public';
        } else {
            // Also check 'id' parameter since many routes use {id} instead of {exam}
            $id = $request->route('id');
            if ($id && is_numeric($id)) {
                // Determine model based on route or controller
                if (str_contains($request->path(), 'exam')) {
                    $exam = \App\Models\Exam::find($id);
                    $audience = $exam ? ($exam->audience ?? 'public') : 'public';
                } elseif (str_contains($request->path(), 'study-material')) {
                    $studyMaterial = \App\Models\StudyMaterial::find($id);
                    $audience = $studyMaterial ? ($studyMaterial->audience ?? 'public') : 'public';
                }
            }
        }

        if (!\App\Services\EntitlementService::canAccess($request->user('sanctum') ?? $request->user(), $audience)) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have the required subscription plan to access this content.',
                'error_code' => 'INSUFFICIENT_ENTITLEMENT'
            ], 403);
        }

        return $next($request);
    }
}
