<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request and ensure the authenticated user has one of the required roles.
     * Accepts either a single role, a comma-separated list ("admin,planner"), or variadic roles.
     *
     * Usage in routes:
     * - middleware('role:admin')
     * - middleware('role:planner,vendor')
     * - middleware([RoleMiddleware::class . ':admin'])
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // If roles provided as a single comma-separated string, split it
        if (count($roles) === 1 && is_string($roles[0]) && str_contains($roles[0], ',')) {
            $roles = array_map('trim', explode(',', $roles[0]));
        }

        $user = Auth::user();

        // If no roles specified, allow authenticated users
        if (empty($roles)) {
            return $next($request);
        }

        if (!in_array($user->role, $roles, true)) {
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }

}

