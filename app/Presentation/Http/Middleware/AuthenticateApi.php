<?php

declare(strict_types=1);

namespace App\Presentation\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Http\Request;

/** Sama seperti "auth" bawaan, tetapi API tidak pernah redirect. */
final class AuthenticateApi extends Authenticate
{
    protected function redirectTo(Request $request): ?string
    {
        return null;
    }
}
