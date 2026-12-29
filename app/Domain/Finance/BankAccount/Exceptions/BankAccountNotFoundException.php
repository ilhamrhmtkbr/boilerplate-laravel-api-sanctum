<?php

declare(strict_types=1);

namespace App\Domain\Finance\BankAccount\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class BankAccountNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Bank Account {$id} was not found.");
    }
}
