<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePersonnelOfficer
{
    /**
     * Allow access to super admins or users with the Personnel Officer role.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            abort(403, 'Unauthorized.');
        }

        if ($user->isSuperAdmin() || $user->hasRole('module.personnel.manage')) {
            return $next($request);
        }

        abort(403, 'Unauthorized access. Personnel Officer privileges required.');
    }
}
