<?php

declare(strict_types=1);

namespace App\Application\Auth\Commands;

use App\Models\User;

final class RefreshTokenCommand
{
    /**
     * @return array{token: string, user: User}
     */
    public function __invoke(User $user): array
    {
        $tokenName = $user->currentAccessToken()->name ?? 'auth_token';

        $user->currentAccessToken()->delete();
        $newToken = $user->createToken($tokenName)->plainTextToken;

        return ['token' => $newToken, 'user' => $user];
    }
}
