<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOjtMonitoringAccess
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !$user->canAccessOjtMonitoring()) {
            abort(403, 'Unauthorized access to OJT Monitoring.');
        }

        return $next($request);
    }
}
