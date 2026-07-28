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
     * @param  string  $roles  Comma-separated list of allowed role slugs (e.g. "admin,encoder")
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, $roles = '')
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

            // Split comma-separated roles into an array
            $allowedRoles = array_map('trim', explode(',', $roles));

            // Get user with minimal attributes to avoid triggering relationships
            $user = Auth::user();
            
            // Access role directly without triggering any accessors
            $userRole = $user->getAttribute('role');

            // Check if user has any of the required roles
            $hasAccess = false;
            $userRoleName = null;

            if (method_exists($user, 'hasAnyRole')) {
                $hasAccess = $user->hasAnyRole($allowedRoles);
            } else {
                // Manual fallback check
                if (is_object($userRole) && isset($userRole->slug)) {
                    $userRoleName = $userRole->slug;
                    $hasAccess = in_array($userRole->slug, $allowedRoles);
                } else {
                    $userRoleName = (string)$userRole;
                    $hasAccess = in_array((string)$userRole, $allowedRoles);
                }
            }

            if (!$hasAccess) {
                return response()->json([
                    'message' => 'Unauthorized. You do not have permission to access this resource.',
                    'required_roles' => $allowedRoles,
                    'your_role' => $userRoleName,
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
