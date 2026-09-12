<?php

declare(strict_types=1);

namespace App\Application\Auth\Commands;

use App\Application\Auth\Contracts\GoogleIdTokenVerifierInterface;
use App\Application\Auth\Contracts\RecaptchaVerifierInterface;
use App\Models\User;
use Illuminate\Support\Str;

final class LoginWithGoogleCommand
{
    public function __construct(
        private readonly RecaptchaVerifierInterface $recaptcha,
        private readonly GoogleIdTokenVerifierInterface $google,
    ) {}

    /**
     * @return array{token: string, user: User}
     * @throws \DomainException
     */
    public function __invoke(string $idToken, string $recaptchaToken): array
    {
        $this->recaptcha->validate($recaptchaToken, 'login_google');

        $payload = $this->google->validateIdToken($idToken);

        $user = User::firstOrCreate(
            ['google_sub' => $payload['sub']],
            [
                'name'              => $payload['name'],
                'email'             => $payload['email'],
                'avatar'            => $payload['picture'],
                'email_verified_at' => now(),
                'password'          => bcrypt(Str::random(40)), // unusable password for OAuth users
                'google_sub'        => $payload['sub'],
            ]
        );

        if ($user->email !== $payload['email']) {
            $user->update(['email' => $payload['email']]);
        }

        $user->tokens()->where('name', 'google_auth_token')->delete();
        $token = $user->createToken('google_auth_token')->plainTextToken;

        return ['token' => $token, 'user' => $user];
    }
}
