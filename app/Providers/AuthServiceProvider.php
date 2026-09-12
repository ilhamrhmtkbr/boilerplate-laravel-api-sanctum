<?php

declare(strict_types=1);

namespace App\Providers;

use App\Application\Auth\Contracts\GoogleIdTokenVerifierInterface;
use App\Application\Auth\Contracts\RecaptchaVerifierInterface;
use App\Infrastructure\Auth\Services\GoogleAuthService;
use App\Infrastructure\Auth\Services\RecaptchaService;
use Illuminate\Support\ServiceProvider;

/** Auth Module — DI Bindings (contracts → Infrastructure implementations) */
class AuthServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(RecaptchaVerifierInterface::class, RecaptchaService::class);
        $this->app->bind(GoogleIdTokenVerifierInterface::class, GoogleAuthService::class);
    }

    public function boot(): void {}
}
