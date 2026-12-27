<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCanOpen
{
    public function handle(Request $request, Closure $next, string $page): Response
    {
        abort_unless($request->user()->canOpen($page), 403);

        return $next($request);
    }
}
