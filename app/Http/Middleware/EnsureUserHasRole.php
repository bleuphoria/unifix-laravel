<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Ensures the authenticated user possesses one of the required roles.
 * Usage in routes: ->middleware('role:admin') or ->middleware('role:maintenance,admin')
 */
class EnsureUserHasRole
{
    /**
     * @param  array<int, string>  $roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login')
                ->with('error', 'Please sign in to access this page.');
        }

        if (! in_array($user->role, $roles, true)) {
            abort(403, 'Your account role (' . $user->role . ') does not have authorization to access this module.');
        }

        return $next($request);
    }
}
