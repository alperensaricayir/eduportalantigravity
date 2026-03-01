<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware: AdminOrEditorMiddleware
 *
 * Ensures that the authenticated user has the 'admin' or 'editor' role.
 * Redirects others to the home page or returns 403.
 */
class AdminOrEditorMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->isAdminOrEditor()) {
            abort(403, 'Unauthorized. Admin or Editor access required.');
        }

        return $next($request);
    }
}
