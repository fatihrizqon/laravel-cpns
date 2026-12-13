<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !$user->hasAnyRole(['superadmin', 'owner', 'admin', 'accountant', 'staff'])) {
            abort(403, 'Unauthorized.');
        }

        return $next($request);
    }
}
