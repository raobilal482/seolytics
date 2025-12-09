<?php

namespace App\Providers;

use App\OAuth\FacebookOAuth;
use Illuminate\Support\ServiceProvider;

class FacebookOAuthProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
      $this->app->singleton(FacebookOAuth::class, function () {
        return new FacebookOAuth();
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
