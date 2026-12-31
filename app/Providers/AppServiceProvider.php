<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        URL::forceHttps($this->app->isProduction());

        // Consulta escondida em laço e campo esquecido viram erro no computador e nos testes, nunca no ar.
        Model::shouldBeStrict(! $this->app->isProduction());

        RateLimiter::for('entrar', fn (Request $request) => Limit::perMinute(10)->by($request->ip()));
    }
}
