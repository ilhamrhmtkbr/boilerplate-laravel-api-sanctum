<?php

declare(strict_types=1);

namespace App\Domain\Finance\ExpenseClaim\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class ExpenseClaimNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Expense Claim {$id} was not found.");
    }
}
