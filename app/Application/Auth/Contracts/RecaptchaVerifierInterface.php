<?php

declare(strict_types=1);

namespace App\Application\Auth\Contracts;

interface RecaptchaVerifierInterface
{
    /**
     * @throws \DomainException when validation fails, score too low, or service unavailable
     */
    public function validate(string $token, string $action = 'login'): void;
}
