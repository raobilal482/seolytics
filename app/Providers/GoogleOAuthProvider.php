<?php

namespace App\Providers;

use App\OAuth\GoogleOauth;
use Illuminate\Console\Application;
use Illuminate\Support\ServiceProvider;

class GoogleOAuthProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
      $this->app->singleton(GoogleOauth::class, function () {
        return new GoogleOauth();
    });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
