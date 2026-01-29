<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureFluxDeskAgent
{
    public function handle(Request $request, Closure $next): Response
    {
        // TODO(fullstack): Adjust authorization logic to match your app.
        // Default behavior: allow any authenticated user.
        return $next($request);
    }
}
