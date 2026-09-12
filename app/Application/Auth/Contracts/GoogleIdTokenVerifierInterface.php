<?php

declare(strict_types=1);

namespace App\Application\Auth\Contracts;

interface GoogleIdTokenVerifierInterface
{
    /**
     * @return array{sub: string, email: string, name: string, picture: string, email_verified: bool}
     * @throws \DomainException if the token is invalid, expired, or the audience mismatches
     */
    public function validateIdToken(string $idToken): array;
}
