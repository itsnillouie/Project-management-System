<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAssignedUser
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            abort(401, 'Unauthenticated.');
        }

        if (!$user->is_active) {
            abort(403, 'Your account is inactive.');
        }

        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        if (!$user->isAssignedUser()) {
            abort(403, 'Your account has no assigned title or role yet. Contact an administrator.');
        }

        return $next($request);
    }
}
