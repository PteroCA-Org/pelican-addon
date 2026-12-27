<?php

namespace Pteroca\PelicanAddon\Providers;

use App\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Route;
use Pteroca\PelicanAddon\Http\Controllers\ApiKeyController;
use Pteroca\PelicanAddon\Http\Controllers\AuthorizeController;
use Pteroca\PelicanAddon\Http\Controllers\UserController;
use Pteroca\PelicanAddon\Http\Controllers\VersionController;

class PterocaRoutesProvider extends RouteServiceProvider
{
    public function boot(): void
    {
        $this->routes(function () {
            Route::middleware(['api', 'application-api', 'throttle:api.application'])
                ->prefix('/api/application/pteroca')
                ->group(function () {
                    Route::get('/version', VersionController::class);
                    Route::patch('/users/{user:id}', [UserController::class, 'update']);
                    Route::delete('/users/{user:id}', [UserController::class, 'delete']);
                    Route::post('/users/{user:id}/api-keys', [ApiKeyController::class, 'store']);
                    Route::delete('/users/{user:id}/api-keys/{identifier}', [ApiKeyController::class, 'delete']);
                });

            // The signed token authenticates this cross-site form post, so it carries no CSRF token.
            Route::middleware('web')
                ->withoutMiddleware(PreventRequestForgery::class)
                ->post('/pteroca/authorize', AuthorizeController::class);
        });
    }
}
