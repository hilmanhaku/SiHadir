<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsStaff
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->isAdmin() || $request->user()?->role === 'guru', 403, 'Akses ini hanya untuk administrator dan guru.');

        return $next($request);
    }
}
