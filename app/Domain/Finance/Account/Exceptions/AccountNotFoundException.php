<?php

declare(strict_types=1);

namespace App\Domain\Finance\Account\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class AccountNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Account {$id} was not found.");
    }
}
