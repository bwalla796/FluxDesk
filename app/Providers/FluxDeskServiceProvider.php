<?php

declare(strict_types=1);

namespace App\Providers;

use App\Http\Middleware\EnsureFluxDeskAgent;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class FluxDeskServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Route::aliasMiddleware('fluxdesk.agent', EnsureFluxDeskAgent::class);
    }
}
