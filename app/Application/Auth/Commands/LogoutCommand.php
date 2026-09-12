<?php

declare(strict_types=1);

namespace App\Application\Auth\Commands;

use App\Models\User;

final class LogoutCommand
{
    public function __invoke(User $user): void
    {
        try {
            $user->currentAccessToken()?->delete();
        } catch (\Throwable) {
            // Best-effort revoke — the cookie is cleared by the caller regardless.
        }
    }
}
