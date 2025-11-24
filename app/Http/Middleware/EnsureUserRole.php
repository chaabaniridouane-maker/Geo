<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class EnsureUserRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (! $request->user()) {
            abort(403);
        }

        if (! in_array($request->user()->role, $roles, true)) {
            throw new AccessDeniedHttpException('You do not have permission to access this resource.');
        }

        return $next($request);
    }
}
