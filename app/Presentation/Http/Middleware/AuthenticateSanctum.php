<?php

declare(strict_types=1);

namespace App\Presentation\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Http\Request;

/**
 * auth:sanctum tanpa redirect ke route "login". Tamu selalu mendapat 401,
 * juga saat browser membuka link PDF/Excel langsung.
 */
final class AuthenticateSanctum extends Authenticate
{
    protected function authenticate($request, array $guards): void
    {
        parent::authenticate($request, ['sanctum']);
    }

    protected function redirectTo(Request $request): ?string
    {
        return null;
    }
}
