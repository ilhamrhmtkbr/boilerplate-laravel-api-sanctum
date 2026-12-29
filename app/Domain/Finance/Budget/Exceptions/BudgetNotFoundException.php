<?php

declare(strict_types=1);

namespace App\Domain\Finance\Budget\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class BudgetNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Budget {$id} was not found.");
    }
}
