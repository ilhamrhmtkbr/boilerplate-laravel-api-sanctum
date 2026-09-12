<?php

declare(strict_types=1);

namespace Tests\Feature\Concerns;

use App\Models\User;

/**
 * Assumes the standard Laravel `database/factories/UserFactory.php` already
 * exists in this project (ships by default with every Laravel install).
 */
trait AuthenticatesWithSanctumCookie
{
    protected function actingAsSanctumUser(array $attributes = []): User
    {
        $user  = User::factory()->create($attributes);
        $token = $user->createToken('test_token')->plainTextToken;

        $this->withCookie('sanctum_token', $token);

        return $user;
    }
}
