<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $host = request()->getHost();
        if (str_contains($host, 'ngrok') || str_contains($host, 'railway.app') || app()->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
