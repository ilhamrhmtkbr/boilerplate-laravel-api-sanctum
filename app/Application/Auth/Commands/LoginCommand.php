<?php

declare(strict_types=1);

namespace App\Application\Auth\Commands;

use App\Application\Auth\Contracts\RecaptchaVerifierInterface;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

final class LoginCommand
{
    public function __construct(private readonly RecaptchaVerifierInterface $recaptcha) {}

    /**
     * @return array{token: string, user: User}
     * @throws \DomainException
     */
    public function __invoke(string $email, string $password, string $recaptchaToken): array
    {
        $this->recaptcha->validate($recaptchaToken, 'login');

        $user = User::where('email', $email)->first();

        if (!$user || !Hash::check($password, $user->password)) {
            throw new \DomainException('Invalid email or password.', 401);
        }

        // Revoke previous tokens of the same kind to prevent accumulation
        $user->tokens()->where('name', 'auth_token')->delete();

        $token = $user->createToken('auth_token')->plainTextToken;

        return ['token' => $token, 'user' => $user];
    }
}
