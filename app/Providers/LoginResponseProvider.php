<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Actions\Fortify\CustomLoginResponse;
use Laravel\Fortify\Contracts\LoginResponse;

class LoginResponseProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Sobrescreve o contrato de LoginResponse do Fortify
        $this->app->singleton(LoginResponse::class, CustomLoginResponse::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
