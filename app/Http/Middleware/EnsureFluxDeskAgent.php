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
        if(auth()->user()->email !== 'agent@example.com' && auth()->user()->email !== 'admin@example.com') {
            throw new \RuntimeException('Unauthorized: Not a FluxDesk agent.');
        }
        return $next($request);
    }
}
