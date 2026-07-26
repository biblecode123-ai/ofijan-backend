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
     * @param  string  $roles  Comma-separated list of allowed role slugs (e.g. "admin,encoder")
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, $roles)
    {
        try {
            if (! Auth::check()) {
                return response()->json([
                    'message' => 'Unauthenticated. Please login to access this resource.',
                ], 401);
            }

            $user = Auth::user();

            // Split comma-separated roles into an array
            $allowedRoles = array_map('trim', explode(',', $roles));

            // Support both legacy role column and new roles relationship
            $hasRequiredRole = false;
            $userRoleName = null;

            // Check new roles relationship first
            if (method_exists($user, 'hasAnyRole')) {
                $hasRequiredRole = $user->hasAnyRole($allowedRoles);
            }

            // Fallback to legacy role column if relationship returns false
            if (! $hasRequiredRole) {
                $userRole = $user->getAttribute('role') ?? $user->role;
                
                // Extract the role name/slug from the user object
                if (is_object($userRole) && isset($userRole->slug)) {
                    $userRoleName = $userRole->slug;
                    $hasRequiredRole = in_array($userRole->slug, $allowedRoles);
                } elseif (is_string($userRole)) {
                    $userRoleName = $userRole;
                    $hasRequiredRole = in_array($userRole, $allowedRoles);
                } else {
                    $userRoleName = is_object($userRole) ? get_class($userRole) : gettype($userRole);
                }
            }

            if (! $hasRequiredRole) {
                return response()->json([
                    'message' => 'Unauthorized. You do not have permission to access this resource.',
                    'required_roles' => $allowedRoles,
                    'your_role' => $userRoleName,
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
