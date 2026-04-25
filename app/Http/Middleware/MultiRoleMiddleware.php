<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MultiRoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string  ...$roles
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        try {
            // Prevent recursive calls by checking if role check was already done
            if ($request->attributes->has('_role_check_done')) {
                return $next($request); // Already checked, skip to avoid recursion
            }
            $request->attributes->set('_role_check_done', true);

            if (!Auth::check()) {
                return response()->json([
                    'message' => 'Unauthenticated. Please login to access this resource.'
                ], 401);
            }

            // Get user with minimal attributes to avoid triggering relationships
            $user = Auth::user();
            
            // Access role directly without triggering any accessors
            $userRole = $user->getAttribute('role');

            // Check if user has any of the required roles
            $hasAccess = false;
            if (method_exists($user, 'hasAnyRole')) {
                $hasAccess = $user->hasAnyRole($roles);
            } else {
                // Manual fallback check
                $userRoleSlug = is_object($userRole) && isset($userRole->slug) ? $userRole->slug : (string)$userRole;
                $hasAccess = in_array($userRoleSlug, $roles);
            }

            if (!$hasAccess) {
                return response()->json([
                    'message' => 'Unauthorized. You do not have permission to access this resource.',
                    'required_roles' => $roles,
                    'your_role' => is_object($userRole) && isset($userRole->slug) ? $userRole->slug : $userRole
                ], 403);
            }

            return $next($request);
        } catch (\Exception $e) {
            // Log the error for debugging
            \Illuminate\Support\Facades\Log::error('MultiRoleMiddleware error: ' . $e->getMessage(), [
                'exception' => $e,
                'request_url' => $request->fullUrl(),
            ]);

            return response()->json([
                'message' => 'An error occurred while checking your permissions.',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }
}
