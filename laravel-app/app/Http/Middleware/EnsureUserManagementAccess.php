<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserManagementAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! in_array($user->role, ['super_user', 'administrator', 'manager'], true)) {
            abort(403, 'You do not have permission to access user management.');
        }

        return $next($request);
    }
}
