<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string  $role
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, $role)
    {
        try {
            if (! Auth::check()) {
                return response()->json([
                    'message' => 'Unauthenticated. Please login to access this resource.',
                ], 401);
            }

            $user = Auth::user();

            // Support both legacy role column and new roles relationship
            $hasRequiredRole = false;

            // Check new roles relationship first
            if (method_exists($user, 'hasRole')) {
                $hasRequiredRole = $user->hasRole($role);
            }

            // Fallback to legacy role column if relationship returns false
            if (! $hasRequiredRole) {
                $userRole = $user->getAttribute('role') ?? $user->role;
                
                // If it's a role object/model, compare the slug
                if (is_object($userRole) && isset($userRole->slug)) {
                    $hasRequiredRole = $userRole->slug === $role;
                } else {
                    $hasRequiredRole = $userRole === $role;
                }
            }

            if (! $hasRequiredRole) {
                return response()->json([
                    'message' => 'Unauthorized. You do not have permission to access this resource.',
                    'required_role' => $role,
                    'your_role' => $userRole,
                ], 403);
            }

            return $next($request);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error checking permissions.',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error',
            ], 500);
        }
    }
}
